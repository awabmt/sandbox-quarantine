<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * تعيين اللغة بناءً على الجلسة أو المتصفح
     */
    public function handle(Request $request, Closure $next): Response
    {
        // اللغة من الجلسة
        $locale = session('locale');

        // إذا لم توجد، من المتصفح
        if (!$locale) {
            $browserLocale = substr($request->server('HTTP_ACCEPT_LANGUAGE', 'ar'), 0, 2);
            // اللغة الافتراضية هي العربية
            $locale = in_array($browserLocale, ['ar', 'en']) ? $browserLocale : 'ar';
            session(['locale' => $locale]);
        }
        
        // التأكد من أن اللغة الافتراضية هي العربية إذا لم تكن محددة
        if (!$locale) {
            $locale = 'ar';
            session(['locale' => 'ar']);
        }

        app()->setLocale($locale);

        // مشاركة اتجاه النص مع جميع الـ Views
        view()->share('direction', $locale === 'ar' ? 'rtl' : 'ltr');
        view()->share('locale', $locale);
        view()->share('isRtl', $locale === 'ar');

        return $next($request);
    }
}



