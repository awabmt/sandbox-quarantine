@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'التقارير' : 'Reports')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-file-earmark-bar-graph me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'التقارير' : 'Reports' }}
        </h2>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card-merp-modern text-center p-4">
                <div class="module-icon-modern mx-auto mb-3" style="background: linear-gradient(135deg, #17a2b8 0%, #2563eb 100%); color: white;">
                    <i class="bi bi-people-fill"></i>
                </div>
                <h5 class="fw-bold mb-2">{{ app()->getLocale() === 'ar' ? 'تقرير الموظفين' : 'Employees Report' }}</h5>
                <p class="small text-muted mb-3">{{ app()->getLocale() === 'ar' ? 'تقرير شامل عن جميع الموظفين' : 'Comprehensive report on all employees' }}</p>
                <button class="btn btn-merp-outline btn-sm">
                    <i class="bi bi-download me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'تحميل' : 'Download' }}
                </button>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-merp-modern text-center p-4">
                <div class="module-icon-modern mx-auto mb-3" style="background: linear-gradient(135deg, #10b981 0%, #34d399 100%); color: white;">
                    <i class="bi bi-clock-history"></i>
                </div>
                <h5 class="fw-bold mb-2">{{ app()->getLocale() === 'ar' ? 'تقرير الحضور' : 'Attendance Report' }}</h5>
                <p class="small text-muted mb-3">{{ app()->getLocale() === 'ar' ? 'تقرير تفصيلي عن الحضور والانصراف' : 'Detailed attendance report' }}</p>
                <button class="btn btn-merp-outline btn-sm">
                    <i class="bi bi-download me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'تحميل' : 'Download' }}
                </button>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-merp-modern text-center p-4">
                <div class="module-icon-modern mx-auto mb-3" style="background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%); color: white;">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <h5 class="fw-bold mb-2">{{ app()->getLocale() === 'ar' ? 'تقرير الرواتب' : 'Payroll Report' }}</h5>
                <p class="small text-muted mb-3">{{ app()->getLocale() === 'ar' ? 'تقرير شامل عن الرواتب والمستحقات' : 'Comprehensive payroll report' }}</p>
                <button class="btn btn-merp-outline btn-sm">
                    <i class="bi bi-download me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'تحميل' : 'Download' }}
                </button>
            </div>
        </div>
    </div>
</div>
@endsection




