@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'الإجازات' : 'Leaves')

@section('content')
<div class="container-fluid py-4">
    <div class="card-merp-modern mb-4 text-center">
        <h3 class="mb-3" style="color: #1e3a5f; font-weight: 800;">
            {{ app()->getLocale() === 'ar' ? 'إدارة الإجازات' : 'Leaves Management' }}
        </h3>
        <p class="text-muted mb-4">
            {{ app()->getLocale() === 'ar' ? 'اختر القسم الذي تريد إدارته' : 'Choose the section you want to manage' }}
        </p>
        <div class="row g-3">
            <div class="col-md-4">
                <a href="{{ route('modules.hr.leaves.requests') }}" class="card-merp-modern text-decoration-none d-block text-center p-4" style="transition: all 0.3s;">
                    <div class="module-icon-modern mx-auto mb-3" style="background: linear-gradient(135deg, #17a2b8 0%, #2563eb 100%); color: white;">
                        <i class="bi bi-calendar-event"></i>
                    </div>
                    <h5 class="fw-bold mb-2">{{ app()->getLocale() === 'ar' ? 'طلبات الإجازة' : 'Leave Requests' }}</h5>
                    <p class="mb-0 small text-muted">{{ app()->getLocale() === 'ar' ? 'عرض وإدارة جميع الطلبات' : 'View and manage all requests' }}</p>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('modules.hr.leaves.permissions') }}" class="card-merp-modern text-decoration-none d-block text-center p-4" style="transition: all 0.3s;">
                    <div class="module-icon-modern mx-auto mb-3" style="background: linear-gradient(135deg, #10b981 0%, #34d399 100%); color: white;">
                        <i class="bi bi-file-check"></i>
                    </div>
                    <h5 class="fw-bold mb-2">{{ app()->getLocale() === 'ar' ? 'أذونات الإجازة' : 'Leave Permissions' }}</h5>
                    <p class="mb-0 small text-muted">{{ app()->getLocale() === 'ar' ? 'إدارة الأذونات اليومية' : 'Manage daily permissions' }}</p>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('modules.hr.leaves.balance') }}" class="card-merp-modern text-decoration-none d-block text-center p-4" style="transition: all 0.3s;">
                    <div class="module-icon-modern mx-auto mb-3" style="background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%); color: white;">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <h5 class="fw-bold mb-2">{{ app()->getLocale() === 'ar' ? 'رصيد الإجازات' : 'Leave Balance' }}</h5>
                    <p class="mb-0 small text-muted">{{ app()->getLocale() === 'ar' ? 'عرض الرصيد المتبقي' : 'View remaining balance' }}</p>
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.card-merp-modern:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 35px rgba(23, 162, 184, 0.2);
}
</style>
@endsection




