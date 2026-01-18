<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckUserExists
{
    /**
     * التحقق من وجود المستخدم في قاعدة البيانات
     * تسجيل الخروج تلقائياً في الحالات التالية:
     * - عدم وجود المستخدم في قاعدة البيانات (User Not Found)
     * - حذف المستخدم أثناء وجود جلسة نشطة (Active Session)
     */
    public function handle(Request $request, Closure $next): Response
    {
        // التحقق من وجود مستخدم مسجل
        if (Auth::check()) {
            $userId = Auth::id();
            
            // التحقق من وجود المستخدم في قاعدة البيانات
            $user = User::find($userId);
            
            if (!$user) {
                // المستخدم غير موجود - تسجيل الخروج
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                
                return redirect()->route('login')
                    ->with('error', app()->getLocale() === 'ar' 
                        ? 'تم تسجيل خروجك تلقائياً. المستخدم غير موجود في النظام.'
                        : 'You have been logged out automatically. User not found in the system.');
            }
            
            // التحقق من أن المستخدم نشط (غير محذوف أو معطل)
            if ($user->deleted_at !== null) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                
                return redirect()->route('login')
                    ->with('error', app()->getLocale() === 'ar' 
                        ? 'تم تسجيل خروجك تلقائياً. الحساب تم حذفه.'
                        : 'You have been logged out automatically. Account has been deleted.');
            }
            
            // التحقق من حالة is_active إذا كانت موجودة
            if (property_exists($user, 'is_active') && $user->is_active === false) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                
                return redirect()->route('login')
                    ->with('error', app()->getLocale() === 'ar' 
                        ? 'تم تسجيل خروجك تلقائياً. الحساب معطل.'
                        : 'You have been logged out automatically. Account has been deactivated.');
            }
        }

        return $next($request);
    }
}

