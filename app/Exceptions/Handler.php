<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * Render an exception into an HTTP response.
     */
    public function render($request, Throwable $exception)
    {
        // معالجة أخطاء Method Not Found
        if ($exception instanceof \BadMethodCallException || 
            $exception instanceof \Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException) {
            return back()->with('error', app()->getLocale() === 'ar' 
                ? 'الطريقة المطلوبة غير موجودة. يرجى المحاولة مرة أخرى.' 
                : 'The requested method does not exist. Please try again.');
        }

        // معالجة أخطاء Model Not Found
        if ($exception instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
            return back()->with('error', app()->getLocale() === 'ar' 
                ? 'السجل المطلوب غير موجود.' 
                : 'The requested record was not found.');
        }

        // معالجة أخطاء 404
        if ($exception instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => app()->getLocale() === 'ar' ? 'الصفحة غير موجودة' : 'Page not found'
                ], 404);
            }
            return back()->with('error', app()->getLocale() === 'ar' 
                ? 'الصفحة المطلوبة غير موجودة.' 
                : 'The requested page was not found.');
        }

        // معالجة أخطاء 403 (Forbidden)
        if ($exception instanceof \Illuminate\Auth\Access\AuthorizationException || 
            $exception instanceof \Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException) {
            return back()->with('error', app()->getLocale() === 'ar' 
                ? 'ليس لديك صلاحية للوصول إلى هذه الصفحة.' 
                : 'You do not have permission to access this page.');
        }

        // معالجة أخطاء قاعدة البيانات
        if ($exception instanceof \Illuminate\Database\QueryException) {
            \Log::error('Database error: ' . $exception->getMessage());
            return back()->withInput()
                ->with('error', app()->getLocale() === 'ar' 
                    ? 'حدث خطأ في قاعدة البيانات. يرجى المحاولة مرة أخرى.' 
                    : 'A database error occurred. Please try again.');
        }

        // معالجة أخطاء التحقق (Validation)
        if ($exception instanceof \Illuminate\Validation\ValidationException) {
            return back()->withInput()
                ->withErrors($exception->validator)
                ->with('error', app()->getLocale() === 'ar' 
                    ? 'يرجى التحقق من البيانات المدخلة.' 
                    : 'Please check the entered data.');
        }

        // للطلبات الأخرى، استخدم المعالجة الافتراضية
        return parent::render($request, $exception);
    }
}
