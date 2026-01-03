@extends('layouts.module')

@section('module-title', app()->getLocale() === 'ar' ? 'نظام الموارد البشرية' : 'HR Management System')
@section('module-color', '#00A89C')
@section('module-icon', 'bi-people-fill')

@section('module-content')
<div class="row g-4">
    <!-- الإحصائيات -->
    <div class="col-md-3">
        <a href="{{ route('modules.hr.employees') }}" class="text-decoration-none">
            <div class="stat-card" style="background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);">
                <div class="stat-icon">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $stats['total_employees'] ?? 0 }}</h3>
                    <p>{{ app()->getLocale() === 'ar' ? 'الموظفين' : 'Employees' }}</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <a href="{{ route('modules.hr.departments') }}" class="text-decoration-none">
            <div class="stat-card" style="background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);">
                <div class="stat-icon">
                    <i class="bi bi-building"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $stats['total_departments'] ?? 0 }}</h3>
                    <p>{{ app()->getLocale() === 'ar' ? 'الإدارات' : 'Departments' }}</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <a href="{{ route('modules.hr.attendance') }}" class="text-decoration-none">
            <div class="stat-card" style="background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);">
                <div class="stat-icon">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $stats['active_contracts'] ?? 0 }}</h3>
                    <p>{{ app()->getLocale() === 'ar' ? 'العقود النشطة' : 'Active Contracts' }}</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <a href="{{ route('modules.hr.leaves') }}" class="text-decoration-none">
            <div class="stat-card" style="background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);">
                <div class="stat-icon">
                    <i class="bi bi-calendar-event"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $stats['pending_leaves'] ?? 0 }}</h3>
                    <p>{{ app()->getLocale() === 'ar' ? 'طلبات إجازة' : 'Leave Requests' }}</p>
                </div>
            </div>
        </a>
    </div>

    <!-- Quick Actions -->
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-lightning-fill"></i>
                    {{ app()->getLocale() === 'ar' ? 'الإجراءات السريعة' : 'Quick Actions' }}
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <a href="{{ route('modules.hr.employees') }}" class="btn btn-outline-primary w-100 py-3">
                            <i class="bi bi-person-plus fs-3 d-block mb-2"></i>
                            {{ app()->getLocale() === 'ar' ? 'إضافة موظف' : 'Add Employee' }}
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('modules.hr.attendance') }}" class="btn btn-outline-success w-100 py-3">
                            <i class="bi bi-clock-history fs-3 d-block mb-2"></i>
                            {{ app()->getLocale() === 'ar' ? 'تسجيل حضور' : 'Mark Attendance' }}
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('modules.hr.payroll') }}" class="btn btn-outline-info w-100 py-3">
                            <i class="bi bi-cash-stack fs-3 d-block mb-2"></i>
                            {{ app()->getLocale() === 'ar' ? 'الرواتب' : 'Payroll' }}
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('modules.hr.leaves') }}" class="btn btn-outline-warning w-100 py-3">
                            <i class="bi bi-calendar-plus fs-3 d-block mb-2"></i>
                            {{ app()->getLocale() === 'ar' ? 'طلب إجازة' : 'Request Leave' }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- System Info -->
    <div class="col-12">
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill"></i>
            <strong>{{ app()->getLocale() === 'ar' ? 'نظام HR متكامل!' : 'Complete HR System!' }}</strong>
            <p class="mb-0">
                {{ app()->getLocale() === 'ar' 
                    ? 'نظام متكامل لإدارة الموارد البشرية يشمل: إدارة الموظفين، الحضور والانصراف، الإجازات، الرواتب مع حسابات GOSI التلقائية'
                    : 'Complete HR system including: Employee Management, Attendance, Leaves, Payroll with automatic GOSI calculations' }}
            </p>
        </div>
    </div>
</div>
@endsection

