<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * التحقق من صلاحية المستخدم
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // التحقق من أن المستخدم نشط
        if (!$user->is_active) {
            auth()->logout();
            return redirect()->route('login')
                ->with('error', 'حسابك معطل. يرجى التواصل مع المدير.');
        }

        // التحقق من الصلاحية
        if (!in_array($user->role, $roles)) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'error' => 'ليس لديك صلاحية للوصول'
                ], 403);
            }

            return redirect()->route('dashboard')
                ->with('error', 'ليس لديك صلاحية للوصول إلى هذه الصفحة');
        }

        return $next($request);
    }
}









