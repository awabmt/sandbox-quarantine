<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSubscription
{
    /**
     * التحقق من أن المستخدم مشترك في الباقة المطلوبة وله صلاحية الوصول
     */
    public function handle(Request $request, Closure $next, string $packageCode): Response
    {
        $tenant = app('tenant');
        $user = auth()->user();

        if (!$tenant) {
            return redirect()->route('launcher')
                ->with('error', app()->getLocale() === 'ar' ? 'يجب تسجيل الدخول أولاً' : 'Please login first');
        }

        // التحقق من الاشتراك النشط
        $isSubscribed = $tenant->subscriptions()
            ->whereHas('package', fn($q) => $q->where('code', $packageCode))
            ->where('status', 'active')
            ->where('end_date', '>', now())
            ->exists();

        // التحقق من صلاحية المستخدم للوصول للباقة
        $canAccess = $user->canAccessPackage($packageCode);

        if (!$isSubscribed || !$canAccess) {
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
    }
}









