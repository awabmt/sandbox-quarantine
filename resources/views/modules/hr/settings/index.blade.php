@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'الإعدادات' : 'Settings')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-gear me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'إعدادات الموارد البشرية' : 'HR Settings' }}
        </h2>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card-merp-modern">
                <h5 class="mb-3" style="color: #1e3a5f; font-weight: 800;">
                    <i class="bi bi-clock me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'إعدادات الحضور' : 'Attendance Settings' }}
                </h5>
                <p class="text-muted">{{ app()->getLocale() === 'ar' ? 'تكوين أوقات العمل وقواعد الحضور' : 'Configure working hours and attendance rules' }}</p>
                <a href="{{ route('modules.hr.settings.attendance') }}" class="btn btn-merp-outline btn-sm">
                    {{ app()->getLocale() === 'ar' ? 'تعديل الإعدادات' : 'Edit Settings' }}
                </a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card-merp-modern">
                <h5 class="mb-3" style="color: #1e3a5f; font-weight: 800;">
                    <i class="bi bi-calendar-event me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'إعدادات الإجازات' : 'Leave Settings' }}
                </h5>
                <p class="text-muted">{{ app()->getLocale() === 'ar' ? 'تكوين أنواع الإجازات والحدود المسموحة' : 'Configure leave types and limits' }}</p>
                <a href="{{ route('modules.hr.settings.leaves') }}" class="btn btn-merp-outline btn-sm">
                    {{ app()->getLocale() === 'ar' ? 'تعديل الإعدادات' : 'Edit Settings' }}
                </a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card-merp-modern">
                <h5 class="mb-3" style="color: #1e3a5f; font-weight: 800;">
                    <i class="bi bi-cash-stack me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'إعدادات الرواتب' : 'Payroll Settings' }}
                </h5>
                <p class="text-muted">{{ app()->getLocale() === 'ar' ? 'تكوين قواعد حساب الرواتب والبدلات' : 'Configure payroll calculation rules' }}</p>
                <a href="{{ route('modules.hr.settings.payroll') }}" class="btn btn-merp-outline btn-sm">
                    {{ app()->getLocale() === 'ar' ? 'تعديل الإعدادات' : 'Edit Settings' }}
                </a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card-merp-modern">
                <h5 class="mb-3" style="color: #1e3a5f; font-weight: 800;">
                    <i class="bi bi-shield-check me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'إعدادات GOSI' : 'GOSI Settings' }}
                </h5>
                <p class="text-muted">{{ app()->getLocale() === 'ar' ? 'تكوين نسبة التأمينات الاجتماعية' : 'Configure GOSI contribution rates' }}</p>
                <a href="{{ route('modules.hr.settings.gosi') }}" class="btn btn-merp-outline btn-sm">
                    {{ app()->getLocale() === 'ar' ? 'تعديل الإعدادات' : 'Edit Settings' }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection




