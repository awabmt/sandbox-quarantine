<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Package;

/**
 * CheckModuleEnabled Middleware
 * 
 * حسب المواصفات في MERP.1.2026.md:
 * - يتحقق من أن الوحدة مفعّلة للمستأجر
 * - يجب أن يكون بعد TenantContext و Auth و TenantMiddleware
 */
class CheckSubscription
{
    /**
     * التحقق من أن المستخدم مشترك في الباقة المطلوبة وله صلاحية الوصول
     */
    public function handle(Request $request, Closure $next, string $packageCode): Response
    {
        try {
            $tenant = app('tenant');
            $user = auth()->user();

            if (!$tenant) {
                return redirect()->route('launcher')
                    ->with('error', app()->getLocale() === 'ar' ? 'يجب تسجيل الدخول أولاً' : 'Please login first');
            }

            if (!$user) {
                return redirect()->route('login')
                    ->with('error', app()->getLocale() === 'ar' ? 'يجب تسجيل الدخول أولاً' : 'Please login first');
            }

            // التحقق من الاشتراك النشط - طريقة محسّنة
            $package = Package::where('code', $packageCode)->first();
            
            if (!$package) {
                Log::error('[CheckSubscription] Package not found', [
                    'package_code' => $packageCode,
                    'tenant_id' => $tenant->id,
                ]);
                
                return redirect()->route('launcher')
                    ->with('error', app()->getLocale() === 'ar' 
                        ? 'الباقة المطلوبة غير موجودة.' 
                        : 'Requested package not found.');
            }

            // البحث عن الاشتراك النشط
            try {
                $activeSubscription = $tenant->subscriptions()
                    ->where('package_id', $package->id)
                    ->where('status', 'active')
                    ->whereNotNull('end_date')
                    ->where('end_date', '>', now())
                    ->first();

                $isSubscribed = (bool) $activeSubscription;
            } catch (\Illuminate\Database\QueryException $e) {
                Log::error('[CheckSubscription] Database error checking subscription', [
                    'package_code' => $packageCode,
                    'tenant_id' => $tenant->id,
                    'error' => $e->getMessage(),
                ]);
                
                // في حالة خطأ قاعدة البيانات، السماح بالوصول للمالك (للتجربة)
                if ($user->isOwner() || $user->isAdmin()) {
                    Log::warning('[CheckSubscription] Allowing access to owner/admin despite DB error');
                    return $next($request);
                }
                
                return redirect()->route('launcher')
                    ->with('error', app()->getLocale() === 'ar' 
                        ? 'حدث خطأ في قاعدة البيانات. يرجى المحاولة مرة أخرى.' 
                        : 'Database error occurred. Please try again.');
            }

        // Log للتحقق من المشكلة (فقط في حالة عدم وجود اشتراك)
        if (!$isSubscribed) {
            $allSubscriptions = $tenant->subscriptions()
                ->where('package_id', $package->id)
                ->with('package')
                ->get();
            
            Log::warning('[CheckSubscription] No active subscription found', [
                'tenant_id' => $tenant->id,
                'package_code' => $packageCode,
                'package_id' => $package->id,
                'user_id' => $user->id,
                'user_role' => $user->role,
                'subscriptions_count' => $allSubscriptions->count(),
                'subscriptions' => $allSubscriptions->map(function($sub) {
                    return [
                        'id' => $sub->id,
                        'status' => $sub->status,
                        'start_date' => $sub->start_date?->format('Y-m-d H:i:s'),
                        'end_date' => $sub->end_date?->format('Y-m-d H:i:s'),
                        'end_date_is_null' => is_null($sub->end_date),
                        'end_date_is_future' => $sub->end_date ? $sub->end_date > now() : false,
                        'package_code' => $sub->package->code ?? 'N/A',
                    ];
                })->toArray(),
            ]);
        } else {
            // Log عند نجاح التحقق (للتأكد من أن كل شيء يعمل)
            Log::debug('[CheckSubscription] Active subscription found', [
                'tenant_id' => $tenant->id,
                'package_code' => $packageCode,
                'subscription_id' => $activeSubscription->id,
                'user_id' => $user->id,
            ]);
        }

        // إذا لم يكن هناك اشتراك نشط، رفض الوصول مباشرة
        if (!$isSubscribed) {
            // السماح للمالك والمدير بالوصول حتى بدون اشتراك (للتطوير والتجربة)
            if ($user->isOwner() || $user->isAdmin()) {
                Log::info('[CheckSubscription] Allowing owner/admin access without subscription', [
                    'package_code' => $packageCode,
                    'user_id' => $user->id,
                    'user_role' => $user->role,
                ]);
                return $next($request);
            }
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'error' => app()->getLocale() === 'ar' 
                        ? 'لا تملك اشتراكاً نشطاً في هذا البرنامج. يرجى الاشتراك أولاً.' 
                        : 'You do not have an active subscription to this module. Please subscribe first.',
                    'package' => $packageCode,
                    'subscribe_url' => route('subscriptions.create', ['package' => $packageCode])
                ], 403);
            }

            return redirect()->route('launcher')
                ->with('error', app()->getLocale() === 'ar' 
                    ? 'لا تملك اشتراكاً نشطاً في هذا البرنامج. يرجى الاشتراك أولاً.' 
                    : 'You do not have an active subscription to this module. Please subscribe first.')
                ->with('required_package', $packageCode);
        }

        // التحقق من صلاحية المستخدم للوصول للباقة
        // المالك والمدير لهم صلاحية كاملة
        $canAccess = ($user->isOwner() || $user->isAdmin()) ? true : $user->canAccessPackage($packageCode);

        if (!$canAccess) {
            // إذا كان طلب AJAX
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'error' => app()->getLocale() === 'ar' 
                        ? 'لا تملك صلاحيات الوصول لهذا البرنامج. الرجاء مراجعة الإدارة.' 
                        : 'You do not have permission to access this module. Please contact administration.',
                    'package' => $packageCode,
                    'subscribe_url' => route('subscriptions.create', ['package' => $packageCode])
                ], 403);
            }

            return redirect()->route('launcher')
                ->with('error', app()->getLocale() === 'ar' 
                    ? 'لا تملك صلاحيات الوصول لهذا البرنامج. الرجاء مراجعة الإدارة.' 
                    : 'You do not have permission to access this module. Please contact administration.')
                ->with('required_package', $packageCode);
        }

            return $next($request);
            
        } catch (\Exception $e) {
            Log::error('[CheckSubscription] Unexpected error', [
                'package_code' => $packageCode ?? 'unknown',
                'tenant_id' => app('tenant')?->id,
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            // في حالة خطأ غير متوقع، السماح بالوصول للمالك (للتجربة)
            $user = auth()->user();
            if ($user && ($user->isOwner() || $user->isAdmin())) {
                Log::warning('[CheckSubscription] Allowing access to owner/admin despite error');
                return $next($request);
            }
            
            return redirect()->route('launcher')
                ->with('error', app()->getLocale() === 'ar' 
                    ? 'حدث خطأ غير متوقع. يرجى المحاولة مرة أخرى.' 
                    : 'An unexpected error occurred. Please try again.');
        }
    }
}









