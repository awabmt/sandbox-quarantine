@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Dashboard')

@section('styles')
<style>
    :root {
        --hr-navy: #1e3a5f;
        --hr-primary: #1A237E;
        --hr-teal: #00A89C;
        --hr-cyan: #26C6DA;
        --hr-blue: #1E88E5;
        --hr-blue-light: #3B82F6;
        --hr-gradient: linear-gradient(135deg, #00A89C 0%, #1E88E5 100%);
        --hr-gradient-soft: linear-gradient(135deg, rgba(0,168,156,0.08) 0%, rgba(30,136,229,0.08) 100%);
        --hr-shadow: 0 4px 14px rgba(26, 35, 126, 0.08);
        --hr-shadow-hover: 0 8px 24px rgba(26, 35, 126, 0.12);
        --hr-radius: 12px;
        --hr-radius-sm: 8px;
    }
    .hr-dashboard-page { font-family: 'Cairo', sans-serif; }
    /* ========== بطاقة الحضور - ألوان منسقة (تيل/أخضر زمردي) ========== */
    :root {
        --att-primary: #0d9488;
        --att-primary-dark: #0f766e;
        --att-primary-light: #14b8a6;
        --att-bg: #f0fdfa;
        --att-bg-strong: #ccfbf1;
        --att-text: #134e4a;
        --att-text-muted: #0f766e;
        --att-border: #99f6e4;
        --att-success: #059669;
        --att-warning: #d97706;
    }
    .hr-attendance-card {
        background: #fff;
        border-radius: 16px;
        padding: 0;
        box-shadow: 0 4px 20px rgba(13, 148, 136, 0.12);
        border: 1px solid var(--att-border);
        overflow: hidden;
        transition: box-shadow 0.3s ease;
    }
    .hr-attendance-card:hover {
        box-shadow: 0 8px 28px rgba(13, 148, 136, 0.18);
    }
    .hr-attendance-card-inner {
        display: flex;
        flex-wrap: wrap;
        align-items: stretch;
        min-height: 160px;
    }
    .hr-attendance-left {
        flex: 1 1 280px;
        padding: 24px 28px;
        background: linear-gradient(135deg, var(--att-primary) 0%, var(--att-primary-dark) 100%);
        color: #fff;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .hr-attendance-left .hr-attendance-icon-wrap {
        background: rgba(255,255,255,0.2);
        color: #fff;
    }
    .hr-attendance-left .hr-attendance-title { color: #fff; }
    .hr-attendance-left .hr-attendance-meta { color: rgba(255,255,255,0.9); }
    .hr-attendance-left .hr-attendance-meta strong { color: #fff; }
    .hr-attendance-right {
        flex: 0 0 auto;
        min-width: 260px;
        padding: 24px 28px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 18px;
        background: var(--att-bg);
        border-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 2px solid var(--att-border);
    }
    .hr-attendance-icon-wrap {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: var(--att-bg-strong);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        color: var(--att-primary-dark);
        margin-bottom: 12px;
    }
    .hr-attendance-title {
        font-weight: 800;
        font-size: 1.1rem;
        color: var(--att-text);
        margin-bottom: 10px;
    }
    .hr-attendance-meta {
        color: var(--att-text-muted);
        font-size: 0.85rem;
        font-weight: 500;
    }
    .hr-attendance-meta strong { color: var(--att-text); }
    .hr-attendance-status-box {
        width: 100%;
        max-width: 300px;
        padding: 14px 18px;
        border-radius: 12px;
        background: #fff;
        border: 1px solid var(--att-border);
        box-shadow: 0 1px 4px rgba(13, 148, 136, 0.08);
    }
    .hr-attendance-status-box.leave {
        background: #fffbeb;
        border-color: #fcd34d;
    }
    .hr-attendance-status-box.checked-in {
        background: #ecfdf5;
        border-color: #6ee7b7;
    }
    .hr-attendance-status-box.pending {
        background: #fff;
        border-color: var(--att-border);
    }
    #attendanceStatus { width: 100%; }
    #attendanceStatus .status-title { font-weight: 700; font-size: 0.9rem; color: var(--att-text); }
    #attendanceStatus .status-desc { font-size: 0.8rem; color: var(--att-text-muted); margin-top: 4px; }
    #attendanceStatus .status-time { font-weight: 800; font-size: 1.05rem; color: var(--att-primary-dark); }
    #checkAttendanceBtn {
        width: 100%;
        max-width: 220px;
        padding: 12px 20px;
        font-weight: 700;
        font-size: 0.95rem;
        border-radius: 12px;
        border: none;
        background: linear-gradient(135deg, var(--att-primary) 0%, var(--att-primary-dark) 100%);
        color: #fff;
        box-shadow: 0 3px 12px rgba(13, 148, 136, 0.35);
        transition: all 0.25s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    #checkAttendanceBtn:hover {
        background: linear-gradient(135deg, var(--att-primary-dark) 0%, #115e59 100%);
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(13, 148, 136, 0.4);
    }
    #checkAttendanceBtn:active { transform: translateY(0); }
    #checkAttendanceBtn:disabled {
        background: #94a3b8;
        box-shadow: none;
        cursor: not-allowed;
        opacity: 0.75;
    }
    @media (max-width: 768px) {
        .hr-attendance-left { padding: 20px; }
        .hr-attendance-right { min-width: 100%; border-right: none; border-left: none; border-top: 2px solid var(--att-border); }
    }
    .hr-stat-card-modern {
        background: #fff;
        border-radius: var(--hr-radius);
        padding: 20px;
        border: 1px solid rgba(26, 35, 126, 0.08);
        box-shadow: var(--hr-shadow);
        transition: all 0.3s ease;
        height: 100%;
    }
    .hr-stat-card-modern:hover {
        transform: translateY(-4px);
        box-shadow: var(--hr-shadow-hover);
        border-color: rgba(0, 168, 156, 0.2);
    }
    .hr-stat-icon-modern {
        width: 48px;
        height: 48px;
        border-radius: var(--hr-radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        margin-bottom: 12px;
    }
    .hr-stat-value-modern { font-weight: 800; font-size: 1.75rem; color: var(--hr-primary); line-height: 1.2; }
    .hr-stat-label-modern { font-size: 0.875rem; color: #64748b; font-weight: 600; margin: 0; }
    .hr-section-card {
        background: #fff;
        border-radius: var(--hr-radius);
        border: 1px solid rgba(26, 35, 126, 0.08);
        box-shadow: var(--hr-shadow);
        overflow: hidden;
        transition: all 0.3s ease;
        height: 100%;
    }
    .hr-section-card:hover { box-shadow: var(--hr-shadow-hover); }
    .hr-section-header {
        padding: 18px 20px;
        border-bottom: 1px solid rgba(26, 35, 126, 0.06);
        background: var(--hr-gradient-soft);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .hr-section-title { font-weight: 800; font-size: 1.05rem; color: var(--hr-primary); margin: 0; display: flex; align-items: center; gap: 8px; }
    .hr-section-body { padding: 20px; }
    .hr-btn-outline-teal {
        background: transparent;
        border: 1px solid var(--hr-teal);
        color: var(--hr-teal);
        border-radius: var(--hr-radius-sm);
        padding: 6px 14px;
        font-weight: 700;
        font-size: 0.8rem;
        transition: all 0.3s ease;
    }
    .hr-btn-outline-teal:hover { background: rgba(0,168,156,0.1); color: var(--hr-primary); }
    .hr-btn-primary-modern {
        background: var(--hr-blue);
        border: none;
        color: white;
        border-radius: var(--hr-radius-sm);
        padding: 6px 14px;
        font-weight: 700;
        font-size: 0.8rem;
        box-shadow: 0 2px 8px rgba(30,136,229,0.35);
        transition: all 0.3s ease;
    }
    .hr-btn-primary-modern:hover { background: var(--hr-primary); transform: translateY(-1px); }
    .hr-position-card-modern {
        padding: 16px;
        border-radius: var(--hr-radius-sm);
        background: var(--hr-gradient-soft);
        border: 1px solid rgba(26, 35, 126, 0.06);
        transition: all 0.3s ease;
    }
    .hr-position-card-modern:hover { border-color: rgba(0,168,156,0.2); }
    .hr-list-item-modern {
        padding: 14px 16px;
        border-radius: var(--hr-radius-sm);
        background: #f8fafc;
        border: 1px solid rgba(26, 35, 126, 0.06);
        margin-bottom: 8px;
        transition: all 0.3s ease;
    }
    .hr-list-item-modern:hover { background: #f1f5f9; }
    .hr-avatar-modern {
        width: 44px;
        height: 44px;
        background: var(--hr-gradient);
        border-radius: var(--hr-radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 800;
        font-size: 0.95rem;
    }
    .hr-contract-badge-modern {
        background: #fff;
        border: 1px solid rgba(26, 35, 126, 0.08);
        border-radius: var(--hr-radius-sm);
        padding: 16px;
        text-align: center;
        transition: all 0.3s ease;
    }
    .hr-contract-badge-modern:hover { box-shadow: var(--hr-shadow); }
    @media (max-width: 768px) {
        .hr-stat-value-modern { font-size: 1.5rem; }
    }
</style>
@endsection

@section('content')
<div class="hr-dashboard-page">
    <div class="row g-4">
        {{-- تسجيل الحضور السريع --}}
        <div class="col-12">
            <div class="hr-attendance-card">
                <div class="hr-attendance-card-inner">
                    {{-- القسم الأيسر: بيانات الموظف والتاريخ --}}
                    <div class="hr-attendance-left">
                        <div class="hr-attendance-icon-wrap">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <h4 class="hr-attendance-title">
                            {{ app()->getLocale() === 'ar' ? 'تسجيل حضوري' : 'My Attendance' }}
                        </h4>
                        <p class="hr-attendance-meta mb-1">
                            <i class="bi bi-person-circle me-2"></i>
                            <strong>{{ app()->getLocale() === 'ar' ? 'الموظف:' : 'Employee:' }}</strong>
                            {{ $employee ? ($employee->full_name ?? ($employee->first_name . ' ' . $employee->last_name)) : (auth()->user()->name ?? 'N/A') }}
                            @if($employee && $employee->employee_number)
                                <span class="badge bg-secondary opacity-75 ms-2" style="font-size: 10px; font-weight: 600;">{{ $employee->employee_number }}</span>
                            @endif
                        </p>
                        <p class="hr-attendance-meta mb-0">
                            <i class="bi bi-calendar3 me-2"></i>
                            {{ now()->format(app()->getLocale() === 'ar' ? 'Y/m/d' : 'd/m/Y') }}
                            <span class="ms-2 fw-bold" id="currentTime"></span>
                        </p>
                    </div>
                    {{-- القسم الأيمن: الحالة والزر --}}
                    <div class="hr-attendance-right">
                        <div class="hr-attendance-status-box {{ $hasLeaveToday ? 'leave' : ($todayAttendance && $todayAttendance->check_in ? 'checked-in' : 'pending') }}">
                            <div id="attendanceStatus">
                                @if($hasLeaveToday)
                                    <div class="d-flex align-items-start gap-2">
                                        <i class="bi bi-calendar-x text-warning" style="font-size: 1.25rem; margin-top: 2px;"></i>
                                        <div>
                                            <div class="status-title">{{ app()->getLocale() === 'ar' ? 'إجازة معتمدة اليوم' : 'Approved Leave Today' }}</div>
                                            <p class="status-desc mb-0">{{ app()->getLocale() === 'ar' ? 'لا يمكنك تسجيل الحضور أثناء الإجازة' : 'Cannot check in during leave' }}</p>
                                        </div>
                                    </div>
                                @elseif($todayAttendance && $todayAttendance->check_in)
                                    <div class="d-flex flex-column gap-2">
                                        <div class="d-flex align-items-center gap-2 flex-wrap">
                                            <i class="bi bi-{{ $todayAttendance->check_out ? 'check-circle-fill' : 'clock-fill' }} text-success" style="font-size: 1.1rem;"></i>
                                            <span class="status-title">{{ app()->getLocale() === 'ar' ? 'حضور:' : 'Check In:' }}</span>
                                            <span id="checkInTime" class="status-time">{{ $todayAttendance->check_in }}</span>
                                        </div>
                                        @if($todayAttendance->check_out)
                                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                                <i class="bi bi-box-arrow-right text-success" style="font-size: 1rem;"></i>
                                                <span class="status-title">{{ app()->getLocale() === 'ar' ? 'انصراف:' : 'Check Out:' }}</span>
                                                <span id="checkOutTime" class="status-time">{{ $todayAttendance->check_out }}</span>
                                            </div>
                                        @endif
                                        @if($todayAttendance->late_minutes && $todayAttendance->late_minutes > 0)
                                            <span class="badge bg-warning text-dark" style="font-size: 10px; padding: 4px 8px; border-radius: 8px; width: fit-content;">{{ app()->getLocale() === 'ar' ? 'تأخير' : 'Late' }}: {{ $todayAttendance->late_minutes }} {{ app()->getLocale() === 'ar' ? 'د' : 'min' }}</span>
                                        @endif
                                        @if($todayAttendance->working_hours)
                                            <span class="badge bg-info text-white" style="font-size: 10px; padding: 4px 8px; border-radius: 8px; width: fit-content;">{{ app()->getLocale() === 'ar' ? 'ساعات العمل' : 'Hours' }}: {{ $todayAttendance->working_hours }}</span>
                                        @endif
                                    </div>
                                @else
                                    <div class="d-flex align-items-start gap-2">
                                        <i class="bi bi-dash-circle text-secondary" style="font-size: 1.25rem; margin-top: 2px;"></i>
                                        <div>
                                            <div class="status-title">{{ app()->getLocale() === 'ar' ? 'لم يتم تسجيل الحضور بعد' : 'No attendance recorded yet' }}</div>
                                            <p class="status-desc mb-0">{{ app()->getLocale() === 'ar' ? 'اضغط على الزر أدناه لتسجيل الحضور' : 'Click the button below to check in' }}</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                        @if($hasLeaveToday)
                            <button type="button" id="checkAttendanceBtn" class="btn btn-lg px-4 py-3" disabled>
                                <i class="bi bi-calendar-x"></i>
                                <span id="checkBtnText">{{ app()->getLocale() === 'ar' ? 'إجازة اليوم' : 'On Leave' }}</span>
                            </button>
                        @else
                            <button type="button" id="checkAttendanceBtn" class="btn btn-lg px-4 py-3">
                                <i class="bi bi-{{ $todayAttendance && $todayAttendance->check_in && !$todayAttendance->check_out ? 'box-arrow-right' : 'check-circle' }}"></i>
                                <span id="checkBtnText">
                                    {{ $todayAttendance && $todayAttendance->check_in && !$todayAttendance->check_out ? (app()->getLocale() === 'ar' ? 'تسجيل انصراف' : 'Check Out') : (app()->getLocale() === 'ar' ? 'تسجيل حضور' : 'Check In') }}
                                </span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- الإحصائيات السريعة --}}
        <div class="col-lg-3 col-md-6">
            <div class="hr-stat-card-modern">
                <div class="hr-stat-icon-modern" style="background: rgba(0,168,156,0.12); color: var(--hr-teal);"><i class="bi bi-people-fill"></i></div>
                <div class="hr-stat-value-modern">{{ number_format($stats['total_employees'] ?? 0) }}</div>
                <p class="hr-stat-label-modern">{{ app()->getLocale() === 'ar' ? 'إجمالي الموظفين' : 'Total Employees' }}</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="hr-stat-card-modern">
                <div class="hr-stat-icon-modern" style="background: rgba(30,136,229,0.12); color: var(--hr-blue);"><i class="bi bi-briefcase-fill"></i></div>
                <div class="hr-stat-value-modern">{{ number_format($stats['total_positions'] ?? 0) }}</div>
                <p class="hr-stat-label-modern">{{ app()->getLocale() === 'ar' ? 'المناصب النشطة' : 'Active Positions' }}</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="hr-stat-card-modern">
                <div class="hr-stat-icon-modern" style="background: rgba(26,35,126,0.12); color: var(--hr-primary);"><i class="bi bi-building"></i></div>
                <div class="hr-stat-value-modern">{{ number_format($stats['total_departments'] ?? 0) }}</div>
                <p class="hr-stat-label-modern">{{ app()->getLocale() === 'ar' ? 'الأقسام النشطة' : 'Active Departments' }}</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="hr-stat-card-modern">
                <div class="hr-stat-icon-modern" style="background: rgba(220,53,69,0.1); color: #dc3545;"><i class="bi bi-inbox-fill"></i></div>
                <div class="hr-stat-value-modern">{{ number_format($stats['pending_leaves'] ?? 0) }}</div>
                <p class="hr-stat-label-modern">{{ app()->getLocale() === 'ar' ? 'طلبات معلقة' : 'Pending Requests' }}</p>
            </div>
        </div>

    {{-- المناصب الحديثة --}}
    <div class="col-12">
        <div class="hr-section-card">
            <div class="hr-section-header">
                <h5 class="hr-section-title">
                    <i class="bi bi-briefcase-fill" style="color: var(--hr-teal);"></i>
                    {{ app()->getLocale() === 'ar' ? 'المناصب النشطة' : 'Active Positions' }}
                </h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('modules.hr.positions') }}" class="hr-btn-outline-teal text-decoration-none">
                        <i class="bi bi-eye me-1"></i>
                        {{ app()->getLocale() === 'ar' ? 'عرض الكل' : 'View All' }}
                    </a>
                    <a href="{{ route('modules.hr.positions.create') }}" class="hr-btn-primary-modern text-decoration-none">
                        <i class="bi bi-plus-circle me-1"></i>
                        {{ app()->getLocale() === 'ar' ? 'إضافة منصب' : 'Add Position' }}
                    </a>
                </div>
            </div>
            <div class="hr-section-body">
                @if($recent_positions && $recent_positions->count() > 0)
                <div class="row g-3">
                    @foreach($recent_positions as $position)
                    <div class="col-md-6 col-lg-4">
                        <div class="hr-position-card-modern">
                            <div class="d-flex align-items-start gap-3">
                                <div class="hr-avatar-modern" style="width: 48px; height: 48px; font-size: 1.25rem;"><i class="bi bi-briefcase"></i></div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 fw-bold" style="color: var(--hr-primary); font-size: 1rem;">{{ $position->title }}</h6>
                                    @if($position->department)
                                        <p class="mb-1 small text-muted" style="font-size: 0.8rem;"><i class="bi bi-building me-1"></i>{{ $position->department->name }}</p>
                                    @endif
                                    @if($position->code)
                                        <p class="mb-0 small text-muted" style="font-size: 0.8rem;"><i class="bi bi-hash me-1"></i>{{ $position->code }}</p>
                                    @endif
                                </div>
                                @if($position->is_active)
                                    <span class="badge bg-success" style="font-size: 11px; padding: 4px 8px; border-radius: 6px;">{{ app()->getLocale() === 'ar' ? 'نشط' : 'Active' }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-5">
                    <i class="bi bi-inbox" style="font-size: 2.5rem; color: #94a3b8;"></i>
                    <h5 class="mt-3 mb-2" style="color: var(--hr-primary); font-weight: 700;">{{ app()->getLocale() === 'ar' ? 'لا توجد مناصب نشطة' : 'No active positions found' }}</h5>
                    <p class="text-muted mb-3 small">{{ app()->getLocale() === 'ar' ? 'ابدأ بإضافة منصب جديد' : 'Start by adding a new position' }}</p>
                    <a href="{{ route('modules.hr.positions.create') }}" class="hr-btn-primary-modern text-decoration-none">
                        <i class="bi bi-plus-circle me-2"></i>
                        {{ app()->getLocale() === 'ar' ? 'إضافة منصب جديد' : 'Add New Position' }}
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ملخص العقود --}}
    <div class="col-12">
        <div class="hr-section-card">
            <div class="hr-section-header">
                <h5 class="hr-section-title">
                    <i class="bi bi-file-earmark-text" style="color: var(--hr-teal);"></i>
                    {{ app()->getLocale() === 'ar' ? 'ملخص حالة العقود' : 'Contracts Summary' }}
                </h5>
                <a href="{{ route('modules.hr.contracts') }}" class="hr-btn-outline-teal text-decoration-none">
                    <i class="bi bi-eye me-1"></i>
                    {{ app()->getLocale() === 'ar' ? 'عرض التفاصيل' : 'View Details' }}
                </a>
            </div>
            <div class="hr-section-body">
                <div class="row g-3">
                    <div class="col-lg-2 col-md-4 col-6">
                        <div class="hr-contract-badge-modern">
                            <div class="mb-2"><i class="bi bi-check-circle-fill" style="font-size: 1.4rem; color: #22c55e;"></i></div>
                            <h3 class="mb-1" style="color: #22c55e; font-size: 1.5rem; font-weight: 800;">{{ number_format($contractStats['active'] ?? 0) }}</h3>
                            <p class="hr-stat-label-modern mb-0">{{ app()->getLocale() === 'ar' ? 'نشط' : 'Active' }}</p>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-6">
                        <div class="hr-contract-badge-modern">
                            <div class="mb-2"><i class="bi bi-x-circle-fill" style="font-size: 1.4rem; color: #ef4444;"></i></div>
                            <h3 class="mb-1" style="color: #ef4444; font-size: 1.5rem; font-weight: 800;">{{ number_format($contractStats['expired'] ?? 0) }}</h3>
                            <p class="hr-stat-label-modern mb-0">{{ app()->getLocale() === 'ar' ? 'منتهي' : 'Expired' }}</p>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-6">
                        <div class="hr-contract-badge-modern">
                            <div class="mb-2"><i class="bi bi-hourglass-split" style="font-size: 1.4rem; color: #f59e0b;"></i></div>
                            <h3 class="mb-1" style="color: #f59e0b; font-size: 1.5rem; font-weight: 800;">{{ number_format($contractStats['pending'] ?? 0) }}</h3>
                            <p class="hr-stat-label-modern mb-0">{{ app()->getLocale() === 'ar' ? 'قيد المراجعة' : 'Pending' }}</p>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-6">
                        <div class="hr-contract-badge-modern">
                            <div class="mb-2"><i class="bi bi-arrow-repeat" style="font-size: 1.4rem; color: var(--hr-cyan);"></i></div>
                            <h3 class="mb-1" style="color: var(--hr-cyan); font-size: 1.5rem; font-weight: 800;">{{ number_format($contractStats['replaced'] ?? 0) }}</h3>
                            <p class="hr-stat-label-modern mb-0">{{ app()->getLocale() === 'ar' ? 'مستبدل' : 'Replaced' }}</p>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-6">
                        <div class="hr-contract-badge-modern">
                            <div class="mb-2"><i class="bi bi-pause-circle-fill" style="font-size: 1.4rem; color: #8b5cf6;"></i></div>
                            <h3 class="mb-1" style="color: #8b5cf6; font-size: 1.5rem; font-weight: 800;">{{ number_format($contractStats['suspended'] ?? 0) }}</h3>
                            <p class="hr-stat-label-modern mb-0">{{ app()->getLocale() === 'ar' ? 'موقوف' : 'Suspended' }}</p>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-6">
                        <div class="hr-contract-badge-modern">
                            <div class="mb-2"><i class="bi bi-file-earmark" style="font-size: 1.4rem; color: #64748b;"></i></div>
                            <h3 class="mb-1" style="color: #64748b; font-size: 1.5rem; font-weight: 800;">{{ number_format($contractStats['draft'] ?? 0) }}</h3>
                            <p class="hr-stat-label-modern mb-0">{{ app()->getLocale() === 'ar' ? 'مسودة' : 'Draft' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- العقود التي ستنتهي --}}
    <div class="col-lg-6">
        <div class="hr-section-card h-100">
            <div class="hr-section-header">
                <h5 class="hr-section-title">
                    <i class="bi bi-exclamation-triangle-fill" style="color: #f59e0b;"></i>
                    {{ app()->getLocale() === 'ar' ? 'عقود قرب الانتهاء' : 'Expiring Contracts' }}
                </h5>
                <a href="{{ route('modules.hr.contracts') }}" class="hr-btn-outline-teal text-decoration-none" style="padding: 4px 10px; font-size: 0.8rem;">
                    {{ app()->getLocale() === 'ar' ? 'عرض الكل' : 'View All' }}
                </a>
            </div>
            <div class="hr-section-body">
                @if($expiringContracts && $expiringContracts->count() > 0)
                    @foreach($expiringContracts->take(3) as $contract)
                        @php
                            $employee = $contract->employee;
                            $employeeName = $employee ? ($employee->full_name ?? ($employee->first_name . ' ' . $employee->last_name)) : 'N/A';
                            $employeeNumber = $employee ? ($employee->employee_number ?? '') : '';
                            $firstLetter = mb_substr($employeeName, 0, 1, 'UTF-8');
                            $daysRemaining = $contract->end_date ? today()->diffInDays($contract->end_date, false) : 0;
                            $badgeColor = $daysRemaining <= 14 ? '#DC3545' : ($daysRemaining <= 30 ? '#f59e0b' : '#1E88E5');
                        @endphp
                        <div class="hr-list-item-modern">
                            <div class="d-flex align-items-center gap-3">
                                <div class="hr-avatar-modern">{{ $firstLetter }}</div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0 fw-bold" style="color: var(--hr-primary); font-size: 0.95rem;">{{ $employeeName }} @if($employeeNumber)<span class="text-muted small fw-normal">#{{ $employeeNumber }}</span>@endif</h6>
                                    <p class="mb-0 small text-muted" style="font-size: 0.8rem;"><i class="bi bi-file-earmark-text me-1"></i>{{ app()->getLocale() === 'ar' ? 'عقد' : 'Contract' }} @if($contract->contract_number)#{{ $contract->contract_number }}@endif</p>
                                </div>
                                <div class="text-end">
                                    <span class="badge" style="background: {{ $badgeColor }}; color: white; border-radius: 6px; padding: 4px 8px; font-size: 11px; font-weight: 700;">{{ abs($daysRemaining) }} {{ app()->getLocale() === 'ar' ? 'يوم' : 'days' }}</span>
                                    <p class="mb-0 small mt-1 text-muted" style="font-size: 0.75rem;">{{ $contract->end_date ? $contract->end_date->format('Y-m-d') : 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-inbox" style="font-size: 2rem; color: #94a3b8;"></i>
                        <p class="mt-2 mb-0 text-muted small">{{ app()->getLocale() === 'ar' ? 'لا توجد عقود قرب الانتهاء' : 'No expiring contracts found' }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- الطلبات المعلقة --}}
    <div class="col-lg-6">
        <div class="hr-section-card h-100">
            <div class="hr-section-header">
                <h5 class="hr-section-title">
                    <i class="bi bi-inbox-fill" style="color: var(--hr-blue);"></i>
                    {{ app()->getLocale() === 'ar' ? 'الطلبات المعلقة' : 'Pending Requests' }}
                    @if($pendingRequests && $pendingRequests->count() > 0)
                    <span class="badge bg-danger ms-1" style="font-size: 10px; padding: 2px 6px;">{{ $pendingRequests->count() }}</span>
                    @endif
                </h5>
                <a href="{{ route('modules.hr.leaves.requests') }}" class="hr-btn-outline-teal text-decoration-none" style="padding: 4px 10px; font-size: 0.8rem;">
                    {{ app()->getLocale() === 'ar' ? 'عرض الكل' : 'View All' }}
                </a>
            </div>
            <div class="hr-section-body">
                @if($pendingRequests && $pendingRequests->count() > 0)
                    @foreach($pendingRequests->take(3) as $request)
                        @php
                            $employee = $request->employee;
                            $employeeName = $employee ? ($employee->full_name ?? ($employee->first_name . ' ' . $employee->last_name)) : 'N/A';
                            $employeeNumber = $employee ? ($employee->employee_number ?? '') : '';
                            $firstLetter = mb_substr($employeeName, 0, 1, 'UTF-8');
                            $leaveTypeLabels = [
                                'annual' => app()->getLocale() === 'ar' ? 'إجازة سنوية' : 'Annual Leave',
                                'sick' => app()->getLocale() === 'ar' ? 'إجازة مرضية' : 'Sick Leave',
                                'emergency' => app()->getLocale() === 'ar' ? 'إجازة طارئة' : 'Emergency Leave',
                                'unpaid' => app()->getLocale() === 'ar' ? 'إجازة بدون راتب' : 'Unpaid Leave',
                                'سنوية' => app()->getLocale() === 'ar' ? 'إجازة سنوية' : 'Annual Leave',
                                'مرضية' => app()->getLocale() === 'ar' ? 'إجازة مرضية' : 'Sick Leave',
                                'طارئة' => app()->getLocale() === 'ar' ? 'إجازة طارئة' : 'Emergency Leave',
                                'بدون_راتب' => app()->getLocale() === 'ar' ? 'إجازة بدون راتب' : 'Unpaid Leave',
                            ];
                            $leaveTypeLabel = $leaveTypeLabels[$request->leave_type ?? 'annual'] ?? (app()->getLocale() === 'ar' ? 'طلب إجازة' : 'Leave Request');
                        @endphp
                        <div class="hr-list-item-modern">
                            <div class="d-flex align-items-center gap-3">
                                <div class="hr-avatar-modern">{{ $firstLetter }}</div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0 fw-bold" style="color: var(--hr-primary); font-size: 0.95rem;">{{ $employeeName }} @if($employeeNumber)<span class="text-muted small fw-normal">#{{ $employeeNumber }}</span>@endif</h6>
                                    <p class="mb-0 small text-muted" style="font-size: 0.8rem;"><i class="bi bi-calendar-event me-1"></i>{{ $leaveTypeLabel }}</p>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-warning text-dark" style="border-radius: 6px; padding: 4px 8px; font-size: 11px; font-weight: 700;">{{ app()->getLocale() === 'ar' ? 'معلق' : 'Pending' }}</span>
                                    <p class="mb-0 small mt-1 text-muted" style="font-size: 0.75rem;">{{ $request->created_at ? $request->created_at->format('Y-m-d') : 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-inbox" style="font-size: 2rem; color: #94a3b8;"></i>
                        <p class="mt-2 mb-0 text-muted small">{{ app()->getLocale() === 'ar' ? 'لا توجد طلبات معلقة' : 'No pending requests found' }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ملخص الرواتب --}}
    <div class="col-lg-6">
        <div class="hr-section-card h-100">
            <div class="hr-section-header">
                <h5 class="hr-section-title">
                    <i class="bi bi-cash-stack" style="color: #22c55e;"></i>
                    {{ app()->getLocale() === 'ar' ? 'ملخص الرواتب' : 'Payroll Summary' }}
                </h5>
                <a href="{{ route('modules.hr.payroll') }}" class="hr-btn-outline-teal text-decoration-none" style="padding: 4px 10px; font-size: 0.8rem;">
                    {{ app()->getLocale() === 'ar' ? 'التقرير الكامل' : 'Full Report' }}
                </a>
            </div>
            <div class="hr-section-body">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-calendar-range" style="color: #6c757d;"></i>
                    <p class="small mb-0" style="color: #6c757d; font-size: 14px; line-height: 1.6;">
                        {{ app()->getLocale() === 'ar' ? 'آخر 30 يوم' : 'Last 30 Days' }} | <strong>{{ today()->subDays(30)->format('Y-m-d') }} - {{ today()->format('Y-m-d') }}</strong>
                    </p>
                </div>
                
                <div class="row g-2">
                    <div class="col-6">
                        <div class="hr-mini-stat" style="background: #F5F5F5; border: 1px solid #DEE2E6; border-radius: 4px; padding: 16px; border-left: 3px solid #28a745; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                            <h4 class="mb-1" style="color: #28a745; font-weight: 700; font-size: 20px; line-height: 1;">{{ number_format($payrollSummary['total_paid'] ?? 0, 2) }}</h4>
                            <p class="mb-0 small" style="color: #6c757d; font-size: 14px; line-height: 1.6;">{{ app()->getLocale() === 'ar' ? 'إجمالي المدفوع' : 'Total Paid' }} (SAR)</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="hr-mini-stat" style="background: #F5F5F5; border: 1px solid #DEE2E6; border-radius: 4px; padding: 16px; border-left: 3px solid #DC3545; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                            <h4 class="mb-1" style="color: #DC3545; font-weight: 700; font-size: 20px; line-height: 1;">{{ number_format($payrollSummary['total_deductions'] ?? 0, 2) }}</h4>
                            <p class="mb-0 small" style="color: #6c757d; font-size: 14px; line-height: 1.6;">{{ app()->getLocale() === 'ar' ? 'الخصومات' : 'Deductions' }} (SAR)</p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="hr-mini-stat" style="background: #F5F5F5; border: 1px solid #DEE2E6; border-radius: 4px; padding: 16px; border-left: 4px solid #26C6DA; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                            <h4 class="mb-1" style="color: #26C6DA; font-weight: 700; font-size: 20px; line-height: 1;">{{ number_format($payrollSummary['net_salary'] ?? 0, 2) }}</h4>
                            <p class="mb-0 small fw-bold" style="color: #1A237E; font-size: 14px; line-height: 1.6;">{{ app()->getLocale() === 'ar' ? 'صافي الأجر' : 'Net Salary' }} (SAR)</p>
                        </div>
                    </div>
                </div>
                
                <button class="btn btn-sm w-100 mt-3" style="background: #1E88E5; border: none; color: white; border-radius: 4px; padding: 8px 16px; font-weight: 700; font-size: 14px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); transition: all 300ms ease-in-out;">
                    <i class="bi bi-plus-circle me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'إنشاء مسير راتب جديد' : 'Create Payslip' }}
                </button>
            </div>
        </div>
    </div>

    {{-- الإقامات التي ستنتهي --}}
    <div class="col-lg-6">
        <div class="hr-section-card h-100">
            <div class="hr-section-header">
                <h5 class="hr-section-title">
                    <i class="bi bi-card-text" style="color: #f59e0b;"></i>
                    {{ app()->getLocale() === 'ar' ? 'الإقامات قرب الانتهاء' : 'Expiring Residencies' }}
                </h5>
                <a href="{{ route('modules.hr.muqeem.iqama-renewal') }}" class="hr-btn-outline-teal text-decoration-none" style="padding: 4px 10px; font-size: 0.8rem;">
                    {{ app()->getLocale() === 'ar' ? 'عرض الكل' : 'View All' }}
                </a>
            </div>
            <div class="hr-section-body">
                @if($expiringResidencies && $expiringResidencies->count() > 0)
                    @foreach($expiringResidencies as $residency)
                        @php
                            $daysRemaining = $residency->iqama_expiry_date ? today()->diffInDays($residency->iqama_expiry_date, false) : 0;
                            $badgeColor = $daysRemaining <= 14 ? '#ef4444' : ($daysRemaining <= 30 ? '#f59e0b' : 'var(--hr-blue)');
                            $employeeName = $residency->employee ? ($residency->employee->full_name ?? ($residency->employee->first_name . ' ' . $residency->employee->last_name)) : 'N/A';
                            $employeeNumber = $residency->employee ? ($residency->employee->employee_number ?? '') : '';
                            $firstLetter = mb_substr($employeeName, 0, 1, 'UTF-8');
                        @endphp
                        <div class="hr-list-item-modern">
                            <div class="d-flex align-items-center gap-3">
                                <div class="hr-avatar-modern">{{ $firstLetter }}</div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0 fw-bold" style="color: var(--hr-primary); font-size: 0.95rem;">{{ $employeeName }} @if($employeeNumber)<span class="text-muted small fw-normal">#{{ $employeeNumber }}</span>@endif</h6>
                                    <p class="mb-0 small text-muted" style="font-size: 0.8rem;"><i class="bi bi-calendar-x me-1"></i>{{ app()->getLocale() === 'ar' ? 'تنتهي:' : 'Expires:' }} {{ $residency->iqama_expiry_date ? $residency->iqama_expiry_date->format('Y-m-d') : 'N/A' }}</p>
                                </div>
                                <div class="text-end">
                                    <span class="badge" style="background: {{ $badgeColor }}; color: white; border-radius: 6px; padding: 4px 8px; font-size: 11px; font-weight: 700;">{{ abs($daysRemaining) }} {{ app()->getLocale() === 'ar' ? 'يوم' : 'days' }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-inbox" style="font-size: 2rem; color: #94a3b8;"></i>
                        <p class="mt-2 mb-0 text-muted small">{{ app()->getLocale() === 'ar' ? 'لا توجد إقامات قرب الانتهاء' : 'No expiring residencies found' }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ملخص الحضور --}}
    <div class="col-lg-8">
        <div class="hr-section-card h-100">
            <div class="hr-section-header">
                <h5 class="hr-section-title">
                    <i class="bi bi-clock-history" style="color: var(--hr-blue);"></i>
                    {{ app()->getLocale() === 'ar' ? 'ملخص الحضور والانصراف' : 'Attendance Summary' }}
                </h5>
                <a href="{{ route('modules.hr.attendance.records') }}" class="hr-btn-outline-teal text-decoration-none" style="padding: 4px 10px; font-size: 0.8rem;">
                    {{ app()->getLocale() === 'ar' ? 'التقرير التفصيلي' : 'Detailed Report' }}
                </a>
            </div>
            <div class="hr-section-body">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-calendar-range" style="color: #6c757d;"></i>
                    <p class="small mb-0" style="color: #6c757d; font-size: 14px; line-height: 1.6;">
                        {{ app()->getLocale() === 'ar' ? 'آخر 30 يوم' : 'Last 30 Days' }} | <strong>{{ today()->subDays(30)->format('Y-m-d') }} - {{ today()->format('Y-m-d') }}</strong>
                    </p>
                </div>
                
                @php
                    $totalDays = ($attendanceStats['present'] ?? 0) + ($attendanceStats['absent'] ?? 0) + ($attendanceStats['leave'] ?? 0) + ($attendanceStats['holiday'] ?? 0);
                    $presentPercentage = $totalDays > 0 ? round((($attendanceStats['present'] ?? 0) / $totalDays) * 100) : 0;
                    $absentPercentage = $totalDays > 0 ? round((($attendanceStats['absent'] ?? 0) / $totalDays) * 100) : 0;
                    $leavePercentage = $totalDays > 0 ? round((($attendanceStats['leave'] ?? 0) / $totalDays) * 100) : 0;
                    $holidayPercentage = $totalDays > 0 ? round((($attendanceStats['holiday'] ?? 0) / $totalDays) * 100) : 0;
                    $totalHours = round(($attendanceStats['total_hours'] ?? 0) / 60, 1);
                    $totalWorkingHours = round(($attendanceStats['total_working_hours'] ?? 0) / 60, 1);
                    $hoursPercentage = $totalWorkingHours > 0 ? round(($totalHours / $totalWorkingHours) * 100) : 0;
                @endphp
                
                <div class="row g-2 mb-3">
                    <div class="col-md-3 col-6">
                        <div class="hr-attendance-stat" style="background: #F5F5F5; border: 1px solid #DEE2E6; border-radius: 4px; padding: 16px; text-align: center; box-shadow: 0 2px 4px rgba(0,0,0,0.1); transition: all 300ms ease-in-out;">
                            <div class="hr-stat-circle" style="width: 48px; height: 48px; background: linear-gradient(135deg, #28a745 0%, #34d399 100%); border-radius: 4px; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; color: white; font-size: 1.3rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>
                            <h4 style="color: #1A237E; font-weight: 700; font-size: 24px; margin: 8px 0 4px; line-height: 1;">{{ number_format($attendanceStats['present'] ?? 0) }}</h4>
                            <p style="color: #1A237E; font-size: 14px; font-weight: 400; margin: 0 0 4px; line-height: 1.6;">{{ app()->getLocale() === 'ar' ? 'حاضر' : 'Present' }}</p>
                            <small style="color: #6c757d; font-size: 12px; line-height: 1.6;">{{ $presentPercentage }}%</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="hr-attendance-stat" style="background: #F5F5F5; border: 1px solid #DEE2E6; border-radius: 4px; padding: 16px; text-align: center; box-shadow: 0 2px 4px rgba(0,0,0,0.1); transition: all 300ms ease-in-out;">
                            <div class="hr-stat-circle" style="width: 48px; height: 48px; background: linear-gradient(135deg, #DC3545 0%, #f87171 100%); border-radius: 4px; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; color: white; font-size: 1.3rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                <i class="bi bi-x-circle-fill"></i>
                            </div>
                            <h4 style="color: #1A237E; font-weight: 700; font-size: 24px; margin: 8px 0 4px; line-height: 1;">{{ number_format($attendanceStats['absent'] ?? 0) }}</h4>
                            <p style="color: #1A237E; font-size: 14px; font-weight: 400; margin: 0 0 4px; line-height: 1.6;">{{ app()->getLocale() === 'ar' ? 'غائب' : 'Absent' }}</p>
                            <small style="color: #6c757d; font-size: 12px; line-height: 1.6;">{{ $absentPercentage }}%</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="hr-attendance-stat" style="background: #F5F5F5; border: 1px solid #DEE2E6; border-radius: 4px; padding: 16px; text-align: center; box-shadow: 0 2px 4px rgba(0,0,0,0.1); transition: all 300ms ease-in-out;">
                            <div class="hr-stat-circle" style="width: 48px; height: 48px; background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%); border-radius: 4px; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; color: white; font-size: 1.3rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                <i class="bi bi-calendar-event-fill"></i>
                            </div>
                            <h4 style="color: #1A237E; font-weight: 700; font-size: 24px; margin: 8px 0 4px; line-height: 1;">{{ number_format($attendanceStats['leave'] ?? 0) }}</h4>
                            <p style="color: #1A237E; font-size: 14px; font-weight: 400; margin: 0 0 4px; line-height: 1.6;">{{ app()->getLocale() === 'ar' ? 'إجازة' : 'Leave' }}</p>
                            <small style="color: #6c757d; font-size: 12px; line-height: 1.6;">{{ $leavePercentage }}%</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="hr-attendance-stat" style="background: #F5F5F5; border: 1px solid #DEE2E6; border-radius: 4px; padding: 16px; text-align: center; box-shadow: 0 2px 4px rgba(0,0,0,0.1); transition: all 300ms ease-in-out;">
                            <div class="hr-stat-circle" style="width: 48px; height: 48px; background: linear-gradient(135deg, #8b5cf6 0%, #a78bfa 100%); border-radius: 4px; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; color: white; font-size: 1.3rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                <i class="bi bi-calendar-x-fill"></i>
                            </div>
                            <h4 style="color: #1A237E; font-weight: 700; font-size: 24px; margin: 8px 0 4px; line-height: 1;">{{ number_format($attendanceStats['holiday'] ?? 0) }}</h4>
                            <p style="color: #1A237E; font-size: 14px; font-weight: 400; margin: 0 0 4px; line-height: 1.6;">{{ app()->getLocale() === 'ar' ? 'عطلة' : 'Holiday' }}</p>
                            <small style="color: #6c757d; font-size: 12px; line-height: 1.6;">{{ $holidayPercentage }}%</small>
                        </div>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between align-items-center p-3" style="background: #F5F5F5; border: 1px solid #DEE2E6; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="bi bi-alarm" style="color: #26C6DA; font-size: 1.2rem;"></i>
                            <h5 class="mb-0" style="color: #1A237E; font-weight: 700; font-size: 20px;">{{ number_format($totalHours, 1) }} {{ app()->getLocale() === 'ar' ? 'ساعة' : 'hours' }}</h5>
                        </div>
                        <small style="color: #6c757d; font-size: 14px; line-height: 1.6;">{{ $hoursPercentage }}% {{ app()->getLocale() === 'ar' ? 'من إجمالي ساعات العمل' : 'of total working hours' }} ({{ number_format($totalWorkingHours, 1) }}h)</small>
                    </div>
                    <button class="btn btn-sm" style="background: #1E88E5; border: none; color: white; border-radius: 4px; padding: 6px 16px; font-weight: 700; font-size: 14px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); transition: all 300ms ease-in-out;">
                        <i class="bi bi-calculator me-2"></i>
                        {{ app()->getLocale() === 'ar' ? 'احسب التفاصيل' : 'Calculate Details' }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- المخالفات --}}
    <div class="col-lg-4">
        <div class="hr-section-card h-100">
            <div class="hr-section-header">
                <h5 class="hr-section-title">
                    <i class="bi bi-graph-down" style="color: #ef4444;"></i>
                    {{ app()->getLocale() === 'ar' ? 'المخالفات' : 'Violations' }}
                </h5>
            </div>
            <div class="hr-section-body">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-calendar-range" style="color: #6c757d;"></i>
                    <p class="small mb-0" style="color: #6c757d; font-size: 14px; line-height: 1.6;">
                        {{ app()->getLocale() === 'ar' ? 'آخر 30 يوم' : 'Last 30 Days' }}
                    </p>
                </div>
                
                <div class="hr-violation-item mb-3" style="padding: 16px; background: #F5F5F5; border: 1px solid #DEE2E6; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div style="width: 40px; height: 40px; background: #F5F5F5; border: 1px solid #DEE2E6; border-radius: 4px; display: flex; align-items: center; justify-content: center; color: #DC3545; font-size: 1.2rem;">
                            <i class="bi bi-clock"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="mb-0" style="color: #DC3545; font-weight: 700; font-size: 18px; line-height: 1;">{{ number_format($violations['total_late_minutes'] ?? 0) }} {{ app()->getLocale() === 'ar' ? 'دقيقة' : 'minutes' }}</h5>
                            <p class="mb-0 small" style="color: #6c757d; font-size: 14px; line-height: 1.6; font-weight: 400;">{{ app()->getLocale() === 'ar' ? 'إجمالي التأخير' : 'Total Late' }}</p>
                        </div>
                    </div>
                    <p class="mb-0 small" style="color: #6c757d; font-size: 14px; line-height: 1.6;"><i class="bi bi-calendar-week me-1"></i>{{ app()->getLocale() === 'ar' ? 'عدد الأيام:' : 'Days:' }} <strong>{{ number_format($violations['late_days'] ?? 0) }} {{ app()->getLocale() === 'ar' ? 'أيام' : 'days' }}</strong></p>
                </div>
                
                <hr style="border-color: #DEE2E6; margin: 16px 0;">
                
                <div class="hr-violation-item" style="padding: 16px; background: #F5F5F5; border: 1px solid #DEE2E6; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div style="width: 40px; height: 40px; background: #F5F5F5; border: 1px solid #DEE2E6; border-radius: 4px; display: flex; align-items: center; justify-content: center; color: #f59e0b; font-size: 1.2rem;">
                            <i class="bi bi-box-arrow-right"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="mb-0" style="color: #f59e0b; font-weight: 700; font-size: 18px; line-height: 1;">{{ number_format($violations['total_early_leave_minutes'] ?? 0) }} {{ app()->getLocale() === 'ar' ? 'دقيقة' : 'minutes' }}</h5>
                            <p class="mb-0 small" style="color: #6c757d; font-size: 14px; line-height: 1.6; font-weight: 400;">{{ app()->getLocale() === 'ar' ? 'انصراف مبكر' : 'Early Leave' }}</p>
                        </div>
                    </div>
                    <p class="mb-0 small" style="color: #6c757d; font-size: 14px; line-height: 1.6;"><i class="bi bi-calendar-week me-1"></i>{{ app()->getLocale() === 'ar' ? 'عدد الأيام:' : 'Days:' }} <strong>{{ number_format($violations['early_leave_days'] ?? 0) }} {{ app()->getLocale() === 'ar' ? 'يوم' : 'days' }}</strong></p>
                </div>
            </div>
        </div>
    </div>

        {{-- ملخص الإجازات --}}
        <div class="col-lg-12">
            <div class="card-merp-modern">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h6 style="color: #1e3a5f; font-weight: 800; display: flex; align-items: center; gap: 8px;">
                        <i class="bi bi-calendar-check text-success"></i>
                        {{ app()->getLocale() === 'ar' ? 'ملخص رصيد الإجازات' : 'Leave Balance Summary' }}
                    </h6>
                    <div class="d-flex gap-2">
                        <a href="#" class="auth-link small me-2">
                            {{ app()->getLocale() === 'ar' ? 'التقرير الكامل' : 'Full Report' }}
                        </a>
                        <button class="btn btn-merp btn-sm">
                            <i class="bi bi-plus-circle me-2"></i>
                            {{ app()->getLocale() === 'ar' ? 'طلب إجازة' : 'Request Leave' }}
                        </button>
                    </div>
                </div>
                
                @php
                    $annualPercentage = $leaveBalance['annual']['percentage'] ?? 0;
                    $annualDashOffset = 314 - (314 * $annualPercentage / 100);
                    $sickPercentage = $leaveBalance['sick']['percentage'] ?? 0;
                    $sickDashOffset = 314 - (314 * $sickPercentage / 100);
                    $emergencyPercentage = $leaveBalance['emergency']['percentage'] ?? 0;
                    $emergencyDashOffset = 314 - (314 * $emergencyPercentage / 100);
                    $unpaidPercentage = $leaveBalance['unpaid']['percentage'] ?? 0;
                    $unpaidDashOffset = 314 - (314 * $unpaidPercentage / 100);
                @endphp
                <div class="row g-4">
                    <div class="col-md-3">
                        <div class="text-center">
                            <div class="position-relative d-inline-block mb-3">
                                <svg width="120" height="120" viewBox="0 0 120 120">
                                    <circle cx="60" cy="60" r="50" fill="none" stroke="#F5F5F5" stroke-width="10"/>
                                    <circle cx="60" cy="60" r="50" fill="none" stroke="url(#grad1)" stroke-width="10"
                                            stroke-dasharray="314" stroke-dashoffset="{{ $annualDashOffset }}"
                                            transform="rotate(-90 60 60)"/>
                                    <defs>
                                        <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="0%">
                                            <stop offset="0%" style="stop-color:#26C6DA;stop-opacity:1" />
                                            <stop offset="100%" style="stop-color:#1E88E5;stop-opacity:1" />
                                        </linearGradient>
                                    </defs>
                                </svg>
                                <div class="position-absolute top-50 start-50 translate-middle">
                                    <h3 class="mb-0" style="color: #26C6DA; font-weight: 700; font-size: 24px;">{{ $annualPercentage }}%</h3>
                                </div>
                            </div>
                            <h6 class="fw-bold mb-1" style="color: #1A237E; font-size: 18px; font-weight: 700;">{{ app()->getLocale() === 'ar' ? 'إجازة سنوية' : 'Annual Leave' }}</h6>
                            <p class="small mb-0" style="color: #6c757d; font-size: 14px; line-height: 1.6;">{{ app()->getLocale() === 'ar' ? 'مستخدم:' : 'Used:' }} {{ number_format($leaveBalance['annual']['used'] ?? 0, 1) }} {{ app()->getLocale() === 'ar' ? 'من' : 'of' }} {{ $leaveBalance['annual']['total'] ?? 30 }} {{ app()->getLocale() === 'ar' ? 'يوم' : 'days' }}</p>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="text-center">
                            <div class="position-relative d-inline-block mb-3">
                                <svg width="120" height="120" viewBox="0 0 120 120">
                                    <circle cx="60" cy="60" r="50" fill="none" stroke="#F5F5F5" stroke-width="10"/>
                                    <circle cx="60" cy="60" r="50" fill="none" stroke="#28a745" stroke-width="10"
                                            stroke-dasharray="314" stroke-dashoffset="{{ $sickDashOffset }}"
                                            transform="rotate(-90 60 60)"/>
                                </svg>
                                <div class="position-absolute top-50 start-50 translate-middle">
                                    <h3 class="mb-0" style="color: #28a745; font-weight: 700; font-size: 24px;">{{ $sickPercentage }}%</h3>
                                </div>
                            </div>
                            <h6 class="fw-bold mb-1" style="color: #1A237E; font-size: 18px; font-weight: 700;">{{ app()->getLocale() === 'ar' ? 'إجازة مرضية' : 'Sick Leave' }}</h6>
                            <p class="small mb-0" style="color: #6c757d; font-size: 14px; line-height: 1.6;">{{ app()->getLocale() === 'ar' ? 'مستخدم:' : 'Used:' }} {{ number_format($leaveBalance['sick']['used'] ?? 0, 1) }} {{ app()->getLocale() === 'ar' ? 'من' : 'of' }} {{ $leaveBalance['sick']['total'] ?? 10 }} {{ app()->getLocale() === 'ar' ? 'أيام' : 'days' }}</p>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="text-center">
                            <div class="position-relative d-inline-block mb-3">
                                <svg width="120" height="120" viewBox="0 0 120 120">
                                    <circle cx="60" cy="60" r="50" fill="none" stroke="#F5F5F5" stroke-width="10"/>
                                    <circle cx="60" cy="60" r="50" fill="none" stroke="#f59e0b" stroke-width="10"
                                            stroke-dasharray="314" stroke-dashoffset="{{ $emergencyDashOffset }}"
                                            transform="rotate(-90 60 60)"/>
                                </svg>
                                <div class="position-absolute top-50 start-50 translate-middle">
                                    <h3 class="mb-0" style="color: #f59e0b; font-weight: 700; font-size: 24px;">{{ $emergencyPercentage }}%</h3>
                                </div>
                            </div>
                            <h6 class="fw-bold mb-1" style="color: #1A237E; font-size: 18px; font-weight: 700;">{{ app()->getLocale() === 'ar' ? 'إجازة طارئة' : 'Emergency Leave' }}</h6>
                            <p class="small mb-0" style="color: #6c757d; font-size: 14px; line-height: 1.6;">{{ app()->getLocale() === 'ar' ? 'مستخدم:' : 'Used:' }} {{ number_format($leaveBalance['emergency']['used'] ?? 0, 1) }} {{ app()->getLocale() === 'ar' ? 'من' : 'of' }} {{ $leaveBalance['emergency']['total'] ?? 5 }} {{ app()->getLocale() === 'ar' ? 'أيام' : 'days' }}</p>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="text-center">
                            <div class="position-relative d-inline-block mb-3">
                                <svg width="120" height="120" viewBox="0 0 120 120">
                                    <circle cx="60" cy="60" r="50" fill="none" stroke="#F5F5F5" stroke-width="10"/>
                                    <circle cx="60" cy="60" r="50" fill="none" stroke="#8b5cf6" stroke-width="10"
                                            stroke-dasharray="314" stroke-dashoffset="{{ $unpaidDashOffset }}"
                                            transform="rotate(-90 60 60)"/>
                                </svg>
                                <div class="position-absolute top-50 start-50 translate-middle">
                                    <h3 class="mb-0" style="color: #8b5cf6; font-weight: 700; font-size: 24px;">{{ $unpaidPercentage }}%</h3>
                                </div>
                            </div>
                            <h6 class="fw-bold mb-1" style="color: #1A237E; font-size: 18px; font-weight: 700;">{{ app()->getLocale() === 'ar' ? 'إجازة بدون راتب' : 'Unpaid Leave' }}</h6>
                            <p class="small mb-0" style="color: #6c757d; font-size: 14px; line-height: 1.6;">{{ app()->getLocale() === 'ar' ? 'مستخدم:' : 'Used:' }} {{ number_format($leaveBalance['unpaid']['used'] ?? 0, 1) }} {{ app()->getLocale() === 'ar' ? 'من' : 'of' }} {{ $leaveBalance['unpaid']['total'] ?? 5 }} {{ app()->getLocale() === 'ar' ? 'أيام' : 'days' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* HR Dashboard - legacy/fallback classes */
/* الألوان: #1A237E (Primary), #26C6DA (Accent 1), #1E88E5 (Accent 2) */
/* Border Radius: 4px, Shadows: 0 2px 4px rgba(0,0,0,0.1), Spacing: 8px Grid */

/* HR Stat Cards - نفس تصميم Accounting */
.hr-stat-card {
    background: white;
    border-radius: 4px;
    padding: 24px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    transition: all 300ms ease-in-out;
    position: relative;
    overflow: hidden;
    border: 1px solid #DEE2E6;
    height: 100%;
}

.hr-stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    {{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 0;
    width: 100%;
    height: 4px;
    background: currentColor;
    transform: scaleX(0);
    transform-origin: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};
    transition: transform 300ms ease-in-out;
}

.hr-stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.hr-stat-card:hover::before {
    transform: scaleX(1);
}

.hr-stat-icon {
    width: 64px;
    height: 64px;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    margin-bottom: 16px;
    position: relative;
    transition: all 300ms ease-in-out;
}

.hr-stat-card:hover .hr-stat-icon {
    transform: scale(1.05);
}

.hr-stat-value {
    font-size: 2rem;
    font-weight: 700;
    line-height: 1;
    margin-bottom: 8px;
    color: #1A237E;
}

.hr-stat-label {
    color: #6c757d;
    font-size: 14px;
    font-weight: 400;
    margin: 0;
    line-height: 1.6;
}

/* HR Table - نفس تصميم Accounting */
.hr-table {
    background: white;
    border-radius: 4px;
    overflow: hidden;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    border: 1px solid #DEE2E6;
}

.hr-card-header {
    background: #F5F5F5;
    border-bottom: 1px solid #DEE2E6;
    padding: 16px 24px;
}

.hr-card-header h5 {
    margin: 0;
    font-weight: 700;
    font-size: 18px;
    color: #1A237E;
}

.hr-card-header i {
    color: #26C6DA;
    margin-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}: 8px;
}

.hr-card-body {
    padding: 24px;
}

/* HR Attendance Card */
.hr-attendance-card {
    transition: all 300ms ease-in-out;
}

.hr-attendance-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

/* HR Position Card */
.hr-position-card {
    cursor: pointer;
}

.hr-position-card:hover {
    background: #EEEEEE !important;
    border-color: #26C6DA !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

/* HR Contract Badge */
.hr-contract-badge {
    cursor: pointer;
}

.hr-contract-badge:hover {
    background: #EEEEEE !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

/* HR List Item */
.hr-list-item {
    cursor: pointer;
}

.hr-list-item:hover {
    background: #EEEEEE !important;
    border-color: #26C6DA !important;
    transform: translateX({{ app()->getLocale() === 'ar' ? '-2px' : '2px' }});
}

/* HR Mini Stat */
.hr-mini-stat {
    transition: all 300ms ease-in-out;
}

.hr-mini-stat:hover {
    background: #EEEEEE !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

/* HR Attendance Stat */
.hr-attendance-stat {
    cursor: pointer;
}

.hr-attendance-stat:hover {
    background: #EEEEEE !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

/* HR Violation Item */
.hr-violation-item {
    transition: all 300ms ease-in-out;
}

.hr-violation-item:hover {
    background: #EEEEEE !important;
    border-color: #26C6DA !important;
}

/* Buttons - مطابقة مع الوثيقة */
.btn-primary {
    background: #1E88E5 !important;
    border: none !important;
    color: white !important;
    border-radius: 4px !important;
    padding: 8px 16px !important;
    font-weight: 700 !important;
    font-size: 14px !important;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1) !important;
    transition: all 300ms ease-in-out !important;
}

.btn-primary:hover {
    background: #1976D2 !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 6px rgba(0,0,0,0.1) !important;
}

.btn-secondary {
    background: transparent !important;
    border: 1px solid #26C6DA !important;
    color: #26C6DA !important;
    border-radius: 4px !important;
    padding: 8px 16px !important;
    font-weight: 700 !important;
    font-size: 14px !important;
    transition: all 300ms ease-in-out !important;
}

.btn-secondary:hover {
    background: #26C6DA !important;
    color: white !important;
}

/* Typography - مطابقة مع الوثيقة */
h1, h2, h3, h4, h5, h6 {
    font-family: 'Cairo', sans-serif !important;
    font-weight: 700 !important;
    color: #1A237E !important;
    line-height: 1.6 !important;
}

p, span, div {
    font-family: 'Cairo', sans-serif !important;
    line-height: 1.6 !important;
}

/* Responsive */
@media (max-width: 768px) {
    .hr-stat-value {
        font-size: 1.5rem;
    }
    
    .hr-attendance-stat h4 {
        font-size: 1.5rem;
    }
    
    .hr-mini-stat h4 {
        font-size: 1.3rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Update current time every second
    const currentTimeEl = document.getElementById('currentTime');
    if (currentTimeEl) {
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('{{ app()->getLocale() === "ar" ? "ar-SA" : "en-US" }}', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            currentTimeEl.textContent = timeString;
        }
        updateTime();
        setInterval(updateTime, 1000);
    }
    
    const checkBtn = document.getElementById('checkAttendanceBtn');
    const attendanceStatus = document.getElementById('attendanceStatus');
    const checkBtnText = document.getElementById('checkBtnText');
    
    // Add ripple effect to button
    if (checkBtn) {
        checkBtn.addEventListener('click', function(e) {
            const ripple = this.querySelector('.ripple-effect');
            if (ripple) {
                ripple.style.display = 'block';
                ripple.style.left = (e.offsetX - 50) + 'px';
                ripple.style.top = (e.offsetY - 50) + 'px';
                setTimeout(() => {
                    ripple.style.display = 'none';
                }, 600);
            }
        });
    }
    
    if (checkBtn) {
        checkBtn.addEventListener('click', function() {
            const btn = this;
            if (btn.disabled) return;
            const originalHTML = btn.innerHTML;
            
            // Disable button and show loading
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm" style="width:1rem;height:1rem;"></span><span class="ms-2">{{ app()->getLocale() === "ar" ? "جاري المعالجة..." : "Processing..." }}</span>';
            
            // Make AJAX request
            fetch('{{ route("modules.hr.attendance.check") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({})
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success notification
                    showNotification(data.message, 'success');
                    
                    // Update UI (تصميم جديد: status-title, status-time)
                    const statusBox = attendanceStatus.closest('.hr-attendance-status-box');
                    if (statusBox) statusBox.classList.remove('pending');
                    if (statusBox) statusBox.classList.add('checked-in');
                    if (data.action === 'check_in') {
                        let statusHTML = `
                            <div class="d-flex flex-column gap-2">
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <i class="bi bi-clock-fill text-success" style="font-size: 1.1rem;"></i>
                                    <span class="status-title">{{ app()->getLocale() === 'ar' ? 'حضور:' : 'Check In:' }}</span>
                                    <span id="checkInTime" class="status-time">${data.attendance.check_in}</span>
                                </div>
                        `;
                        if (data.attendance.late_minutes && data.attendance.late_minutes > 0) {
                            statusHTML += `<span class="badge bg-warning text-dark" style="font-size: 10px; padding: 4px 8px; border-radius: 8px; width: fit-content;">{{ app()->getLocale() === 'ar' ? 'تأخير' : 'Late' }}: ${data.attendance.late_minutes} {{ app()->getLocale() === 'ar' ? 'د' : 'min' }}</span>`;
                        }
                        statusHTML += `</div>`;
                        attendanceStatus.innerHTML = statusHTML;
                        btn.innerHTML = '<i class="bi bi-box-arrow-right"></i><span id="checkBtnText">{{ app()->getLocale() === "ar" ? "تسجيل انصراف" : "Check Out" }}</span>';
                        btn.disabled = false;
                    } else if (data.action === 'check_out') {
                        let statusHTML = `
                            <div class="d-flex flex-column gap-2">
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <i class="bi bi-clock-fill text-success" style="font-size: 1rem;"></i>
                                    <span class="status-title">{{ app()->getLocale() === 'ar' ? 'حضور:' : 'Check In:' }}</span>
                                    <span id="checkInTime" class="status-time">${data.attendance.check_in}</span>
                                </div>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <i class="bi bi-box-arrow-right text-success" style="font-size: 1rem;"></i>
                                    <span class="status-title">{{ app()->getLocale() === 'ar' ? 'انصراف:' : 'Check Out:' }}</span>
                                    <span id="checkOutTime" class="status-time">${data.attendance.check_out}</span>
                                </div>
                        `;
                        if (data.attendance.working_hours) {
                            statusHTML += `<span class="badge bg-info text-white" style="font-size: 10px; padding: 4px 8px; border-radius: 8px; width: fit-content;">{{ app()->getLocale() === 'ar' ? 'ساعات العمل' : 'Hours' }}: ${data.attendance.working_hours}</span>`;
                        }
                        statusHTML += `</div>`;
                        attendanceStatus.innerHTML = statusHTML;
                        if (checkBtnText) checkBtnText.textContent = '{{ app()->getLocale() === "ar" ? "تم التسجيل" : "Already Recorded" }}';
                        btn.disabled = true;
                        btn.style.opacity = '0.7';
                        btn.style.cursor = 'not-allowed';
                    }
                } else {
                    showNotification(data.message, 'error');
                    btn.innerHTML = originalHTML;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('{{ app()->getLocale() === "ar" ? "حدث خطأ أثناء تسجيل الحضور" : "An error occurred while checking attendance" }}', 'error');
                btn.disabled = false;
                btn.innerHTML = originalHTML;
            })
            .finally(() => {
                const txt = document.getElementById('checkBtnText');
                if (txt && txt.textContent !== '{{ app()->getLocale() === "ar" ? "تم التسجيل" : "Already Recorded" }}') {
                    btn.disabled = false;
                }
            });
        });
    }
    
    function showNotification(message, type) {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show`;
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            {{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 20px;
            z-index: 10000;
            min-width: 300px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border-radius: 12px;
            animation: slideIn 0.3s ease;
        `;
        notification.innerHTML = `
            <i class="bi bi-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(notification);
        
        // Auto remove after 4 seconds
        setTimeout(() => {
            notification.classList.add('fade');
            setTimeout(() => {
                notification.remove();
            }, 300);
        }, 4000);
    }
});
</script>

<style>
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes rotate {
    from {
        transform: rotate(0deg);
    }
    to {
        transform: rotate(360deg);
    }
}

@keyframes pulse {
    0%, 100% {
        transform: scale(1);
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    50% {
        transform: scale(1.05);
        box-shadow: 0 6px 20px rgba(0,0,0,0.3);
    }
}

#checkAttendanceBtn {
    position: relative;
    overflow: hidden;
}

#checkAttendanceBtn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 6px rgba(0,0,0,0.1) !important;
}

#checkAttendanceBtn:active {
    transform: translateY(0);
}

.ripple-effect {
    position: absolute;
    width: 100px;
    height: 100px;
    background: rgba(255, 255, 255, 0.5);
    border-radius: 50%;
    transform: scale(0);
    animation: ripple 300ms ease-in-out;
    display: none;
    pointer-events: none;
}

@keyframes ripple {
    to {
        transform: scale(4);
        opacity: 0;
    }
}

#attendanceCard {
    transition: all 300ms ease-in-out;
}

#attendanceCard:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 6px rgba(0,0,0,0.1) !important;
}

@media (max-width: 768px) {
    #checkAttendanceBtn {
        min-width: 100% !important;
        margin-top: 16px;
    }
    
    #attendanceStatus {
        width: 100% !important;
    }
}
</style>
@endsection
