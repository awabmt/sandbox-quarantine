<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\HR\Employee;

class CheckEmployee
{
    /**
     * Handle an incoming request.
     * يتحقق من أن المستخدم موظف وله صلاحية الوصول
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        $tenant = app('tenant');

        if (!$user || !$tenant) {
            return redirect()->route('login')->with('error', app()->getLocale() === 'ar' ? 'يجب تسجيل الدخول أولاً' : 'Please login first');
        }

        // التحقق من أن المستخدم موظف
        $employee = Employee::where('tenant_id', $tenant->id)
            ->where('user_id', $user->id)
            ->first();

        if (!$employee) {
            // إذا لم يكن موظفاً، يتحقق من صلاحيات المدير
            if ($user->isOwner() || $user->isAdmin()) {
                return $next($request);
            }
            
            return redirect()->route('launcher')
                ->with('error', app()->getLocale() === 'ar' 
                    ? 'ليس لديك صلاحية للوصول إلى هذه الصفحة' 
                    : 'You do not have permission to access this page');
        }

        // حفظ معلومات الموظف في الجلسة
        $request->attributes->set('employee', $employee);

        return $next($request);
    }
}

