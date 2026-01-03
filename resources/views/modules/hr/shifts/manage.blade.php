@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'إدارة الورديات' : 'Shift Management')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-calendar3 me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'إدارة الورديات' : 'Shift Management' }}
        </h2>
        <button class="btn btn-merp">
            <i class="bi bi-plus-circle me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'وردية جديدة' : 'New Shift' }}
        </button>
    </div>

    <div class="card-merp-modern text-center py-5">
        <i class="bi bi-calendar3" style="font-size: 4rem; color: #94a3b8;"></i>
        <p class="mt-3 text-muted">
            {{ app()->getLocale() === 'ar' ? 'قريباً: نظام إدارة الورديات' : 'Coming Soon: Shift Management System' }}
        </p>
    </div>
</div>
@endsection




