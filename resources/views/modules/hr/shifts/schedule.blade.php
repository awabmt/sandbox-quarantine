@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'جدول الورديات' : 'Shift Schedule')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-calendar4-week me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'جدول الورديات' : 'Shift Schedule' }}
        </h2>
        <button class="btn btn-merp-outline">
            <i class="bi bi-download me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'تصدير' : 'Export' }}
        </button>
    </div>

    <div class="card-merp-modern text-center py-5">
        <i class="bi bi-calendar4-week" style="font-size: 4rem; color: #94a3b8;"></i>
        <p class="mt-3 text-muted">
            {{ app()->getLocale() === 'ar' ? 'قريباً: جدول الورديات التفاعلي' : 'Coming Soon: Interactive Shift Schedule' }}
        </p>
    </div>
</div>
@endsection




