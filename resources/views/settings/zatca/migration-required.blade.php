@extends('layouts.dashboard')

@section('title', app()->getLocale() === 'ar' ? 'ZATCA - مطلوب ترحيل' : 'ZATCA - Migration Required')

@section('content')
<div class="container-fluid" style="max-width: 600px; margin: 0 auto;">
    <div class="card shadow border-0" style="border-radius: 16px; overflow: hidden;">
        <div class="card-header text-white py-4" style="background: linear-gradient(135deg, #1e3a5f 0%, #0f1f2e 100%);">
            <h5 class="mb-0"><i class="bi bi-database-exclamation me-2"></i>{{ app()->getLocale() === 'ar' ? 'جدول ZATCA غير موجود' : 'ZATCA Tables Not Found' }}</h5>
        </div>
        <div class="card-body p-4">
            <p class="text-muted mb-3">
                {{ app()->getLocale() === 'ar'
                    ? 'يجب تشغيل ترحيلات قاعدة البيانات الخاصة بـ ZATCA (جدول zatca_devices وغيرها) قبل استخدام صفحة الربط.'
                    : 'ZATCA database migrations (zatca_devices table, etc.) must be run before using the ZATCA settings page.' }}
            </p>
            <p class="mb-0 small text-secondary">
                {{ app()->getLocale() === 'ar' ? 'نفّذ الأمر:' : 'Run:' }}
                <code class="d-block mt-2 p-2 bg-light rounded">php artisan migrate</code>
            </p>
        </div>
    </div>
</div>
@endsection
