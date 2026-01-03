@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'الورديات المخصصة' : 'Custom Shifts')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-calendar-range me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'الورديات المخصصة' : 'Custom Shifts' }}
        </h2>
        <button class="btn btn-merp">
            <i class="bi bi-plus-circle me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'وردية مخصصة جديدة' : 'New Custom Shift' }}
        </button>
    </div>

    <div class="card-merp-modern text-center py-5">
        <i class="bi bi-calendar-range" style="font-size: 4rem; color: #94a3b8;"></i>
        <p class="mt-3 text-muted">
            {{ app()->getLocale() === 'ar' ? 'قريباً: نظام الورديات المخصصة' : 'Coming Soon: Custom Shifts System' }}
        </p>
    </div>
</div>
@endsection




