<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSubscription
{
    /**
     * التحقق من أن المستخدم مشترك في الباقة المطلوبة
     */
    public function handle(Request $request, Closure $next, string $packageCode): Response
    {
        $tenant = app('tenant');

        if (!$tenant) {
            return redirect()->route('dashboard')
                ->with('error', 'يجب تسجيل الدخول أولاً');
        }

        // التحقق من الاشتراك النشط
        $isSubscribed = $tenant->subscriptions()
            ->whereHas('package', fn($q) => $q->where('code', $packageCode))
            ->where('status', 'active')
            ->where('end_date', '>', now())
            ->exists();

        if (!$isSubscribed) {
            // إذا كان طلب AJAX
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'error' => 'غير مشترك في هذه الباقة',
                    'package' => $packageCode,
                    'subscribe_url' => route('subscriptions.create', ['package' => $packageCode])
                ], 403);
            }

            return redirect()->route('dashboard')
                ->with('error', 'يرجى الاشتراك في الباقة للوصول إلى هذه الميزة')
                ->with('required_package', $packageCode);
        }

        return $next($request);
    }
}









