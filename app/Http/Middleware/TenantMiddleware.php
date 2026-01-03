<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class TenantMiddleware
{
    /**
     * تحديد الحساب (Tenant) بناءً على المستخدم المسجل
     */
    public function handle(Request $request, Closure $next): Response
    {
        // التحقق من وجود مستخدم مسجل
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // التحقق من وجود حساب للمستخدم
        if (!$user->tenant_id) {
            auth()->logout();
            return redirect()->route('login')
                ->with('error', 'لا يوجد حساب مرتبط بهذا المستخدم');
        }

        // الحصول على الحساب
        $tenant = Tenant::find($user->tenant_id);

        if (!$tenant) {
            auth()->logout();
            return redirect()->route('login')
                ->with('error', 'الحساب غير موجود');
        }

        // التحقق من أن الحساب نشط
        if (!$tenant->isActive()) {
            auth()->logout();
            return redirect()->route('login')
                ->with('error', 'الحساب معلق أو غير نشط. يرجى التواصل مع الدعم الفني.');
        }

        // تخزين الحساب في Container
        app()->instance('tenant', $tenant);

        // تعيين tenant_id في PostgreSQL لـ RLS
        // يُستخدم فقط مع PostgreSQL
        if (config('database.default') === 'pgsql') {
            DB::statement("SET LOCAL app.tenant_id = ?", [$tenant->id]);
        }

        // إضافة الحساب للـ View
        view()->share('currentTenant', $tenant);

        return $next($request);
    }
}









