<?php

namespace App\Core\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class TenantMiddleware
{
    /**
     * تحديد الحساب (Tenant) بناءً على session (الذي ضبطه TenantContext)
     * 
     * حسب المواصفات في MERP.1.2026.md:
     * - TenantMiddleware يعمل بعد TenantContext و Auth
     * - يعتمد على tenant_id من session (الذي ضبطه TenantContext)
     * - يضبط tenant_id في PostgreSQL لـ RLS
     */
    public function handle(Request $request, Closure $next): Response
    {
        // التحقق من وجود مستخدم مسجل (يجب أن يكون Auth middleware قد تم تنفيذه)
        if (!auth()->check()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Unauthenticated. Please provide valid credentials.'
                ], 401);
            }
            return redirect()->route('login');
        }

        // محاولة الحصول على tenant من container (إذا كان TenantContext قد ضبطه)
        $tenant = app()->bound('tenant') ? app('tenant') : null;
        
        // إذا لم يكن موجوداً في container، احصل من session (الذي ضبطه TenantContext)
        if (!$tenant && session()->has('tenant_id')) {
            $tenant = Tenant::find(session('tenant_id'));
        }
        
        // Fallback: احصل من user (للتوافق مع الكود القديم)
        if (!$tenant) {
            $user = auth()->user();
            if ($user && $user->tenant_id) {
                $tenant = Tenant::find($user->tenant_id);
            }
        }

        if (!$tenant) {
            auth()->logout();
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Tenant not found.'
                ], 403);
            }
            return redirect()->route('login')
                ->with('error', 'الحساب غير موجود');
        }

        // التحقق من أن الحساب نشط
        if (!$tenant->isActive()) {
            auth()->logout();
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Tenant is inactive or suspended. Please contact support.'
                ], 403);
            }
            return redirect()->route('login')
                ->with('error', 'الحساب معلق أو غير نشط. يرجى التواصل مع الدعم الفني.');
        }

        // تخزين الحساب في Container
        app()->instance('tenant', $tenant);

        // تعيين tenant_id في PostgreSQL لـ RLS
        // استخدام set_config بدلاً من SET LOCAL حسب المواصفات
        if (config('database.default') === 'pgsql') {
            DB::statement("SELECT set_config('app.tenant_id', ?, false)", [$tenant->id]);
        }

        // إضافة الحساب للـ View
        view()->share('currentTenant', $tenant);

        return $next($request);
    }

    /**
     * إزالة سياق المستأجر بعد انتهاء الطلب
     */
    public function terminate(Request $request, Response $response): void
    {
        $tenantId = app()->bound('tenant') ? app('tenant')->id : null;

        if (config('database.default') === 'pgsql') {
            try {
                DB::statement("RESET app.tenant_id");
            } catch (\Exception $e) {
                Log::warning('[CorePlatform][TenantMiddleware] Failed to RESET app.tenant_id', [
                    'tenant_id' => $tenantId ?? null,
                    'error' => $e->getMessage(),
                    'request_id' => request()?->header('X-Request-Id'),
                ]);
                return;
            }
        }

        Log::info('[CorePlatform][TenantMiddleware] Tenant context RESET executed', [
            'tenant_id' => $tenantId ?? null,
            'request_id' => request()?->header('X-Request-Id'),
        ]);
    }
}
