@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Dashboard')

@section('content')
<div class="container-fluid py-4">
    
    {{-- تسجيل الحضور السريع --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card-merp-gradient" id="attendanceCard" style="position: relative; overflow: hidden;">
                {{-- Background Pattern --}}
                <div style="position: absolute; top: -50%; right: -50%; width: 200%; height: 200%; background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%); animation: rotate 20s linear infinite;"></div>
                
                <div class="row align-items-center" style="position: relative; z-index: 2;">
                    <div class="col-md-8">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div style="width: 70px; height: 70px; background: rgba(255,255,255,0.25); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.2rem; color: white; box-shadow: 0 4px 15px rgba(0,0,0,0.2); animation: pulse 2s ease-in-out infinite;">
                                <i class="bi bi-clock-history"></i>
                            </div>
                            <div>
                                <h4 class="mb-1 text-white" style="font-weight: 900; font-size: 1.5rem; text-shadow: 0 2px 10px rgba(0,0,0,0.2);">
                                    {{ app()->getLocale() === 'ar' ? 'تسجيل حضوري' : 'My Attendance' }}
                                </h4>
                                <p class="mb-0" style="color: rgba(255,255,255,0.95); font-size: 1rem; font-weight: 600;">
                                    <i class="bi bi-person-circle me-2"></i>
                                    <strong>{{ app()->getLocale() === 'ar' ? 'الموظف:' : 'Employee:' }}</strong> 
                                    {{ $employee ? ($employee->full_name ?? ($employee->first_name . ' ' . $employee->last_name)) : (auth()->user()->name ?? 'N/A') }}
                                    @if($employee && $employee->employee_number)
                                        <span class="badge bg-light text-dark ms-2" style="font-size: 0.75rem;">{{ $employee->employee_number }}</span>
                                    @endif
                                </p>
                                <p class="mb-0 mt-1" style="color: rgba(255,255,255,0.85); font-size: 0.9rem;">
                                    <i class="bi bi-calendar3 me-2"></i>
                                    <strong>{{ app()->getLocale() === 'ar' ? 'التاريخ:' : 'Date:' }}</strong> 
                                    {{ now()->format(app()->getLocale() === 'ar' ? 'Y/m/d' : 'd/m/Y') }}
                                    <span class="ms-2" id="currentTime" style="font-weight: 600;"></span>
                                </p>
                            </div>
                        </div>
                        <div id="attendanceStatus" style="background: rgba(255,255,255,0.2); backdrop-filter: blur(10px); padding: 16px 24px; border-radius: 16px; display: inline-block; border: 1px solid rgba(255,255,255,0.3); box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                            @if($hasLeaveToday)
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-calendar-x me-2" style="font-size: 1.3rem;"></i>
                                    <div>
                                        <strong style="color: rgba(255,255,255,0.95); font-size: 1.05rem;">{{ app()->getLocale() === 'ar' ? 'إجازة معتمدة اليوم' : 'Approved Leave Today' }}</strong>
                                        <p class="mb-0 mt-1" style="color: rgba(255,255,255,0.8); font-size: 0.9rem;">
                                            {{ app()->getLocale() === 'ar' ? 'لا يمكنك تسجيل الحضور أثناء الإجازة' : 'Cannot check in during leave' }}
                                        </p>
                                    </div>
                                </div>
                            @elseif($todayAttendance && $todayAttendance->check_in)
                                <div class="d-flex flex-wrap align-items-center gap-3">
                                    <div>
                                        <i class="bi bi-{{ $todayAttendance->check_out ? 'check-circle-fill' : 'clock-fill' }} me-2" style="font-size: 1.2rem; color: rgba(255,255,255,0.95);"></i>
                                        <strong style="color: rgba(255,255,255,0.95);">{{ app()->getLocale() === 'ar' ? 'حضور:' : 'Check In:' }}</strong> 
                                        <span id="checkInTime" style="font-weight: 700; font-size: 1.1rem; color: white;">{{ $todayAttendance->check_in }}</span>
                                    </div>
                                    @if($todayAttendance->check_out)
                                        <div>
                                            <span class="mx-2" style="color: rgba(255,255,255,0.6);">|</span>
                                            <i class="bi bi-box-arrow-right me-2" style="font-size: 1.2rem; color: rgba(255,255,255,0.95);"></i>
                                            <strong style="color: rgba(255,255,255,0.95);">{{ app()->getLocale() === 'ar' ? 'انصراف:' : 'Check Out:' }}</strong> 
                                            <span id="checkOutTime" style="font-weight: 700; font-size: 1.1rem; color: white;">{{ $todayAttendance->check_out }}</span>
                                        </div>
                                    @endif
                                    @if($todayAttendance->late_minutes && $todayAttendance->late_minutes > 0)
                                        <div class="ms-auto">
                                            <span class="badge bg-warning text-dark" style="font-size: 0.85rem; padding: 6px 12px;">
                                                <i class="bi bi-exclamation-triangle me-1"></i>
                                                {{ app()->getLocale() === 'ar' ? 'تأخير' : 'Late' }}: {{ $todayAttendance->late_minutes }} {{ app()->getLocale() === 'ar' ? 'دقيقة' : 'min' }}
                                            </span>
                                        </div>
                                    @endif
                                    @if($todayAttendance->working_hours)
                                        <div>
                                            <span class="badge bg-info" style="font-size: 0.85rem; padding: 6px 12px;">
                                                <i class="bi bi-hourglass-split me-1"></i>
                                                {{ app()->getLocale() === 'ar' ? 'ساعات العمل' : 'Working Hours' }}: {{ $todayAttendance->working_hours }}
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-dash-circle me-2" style="font-size: 1.3rem;"></i>
                                    <div>
                                        <strong style="color: rgba(255,255,255,0.95); font-size: 1.05rem;">{{ app()->getLocale() === 'ar' ? 'لم يتم تسجيل الحضور بعد' : 'No attendance recorded yet' }}</strong>
                                        <p class="mb-0 mt-1" style="color: rgba(255,255,255,0.8); font-size: 0.9rem;">
                                            {{ app()->getLocale() === 'ar' ? 'اضغط على الزر أدناه لتسجيل الحضور' : 'Click the button below to check in' }}
                                        </p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4 text-end">
                        @if($hasLeaveToday)
                            <button class="btn btn-light btn-lg px-5 py-4" disabled style="font-weight: 700; border-radius: 20px; opacity: 0.6; cursor: not-allowed; font-size: 1.1rem; min-width: 200px;">
                                <i class="bi bi-calendar-x me-2"></i>
                                {{ app()->getLocale() === 'ar' ? 'إجازة اليوم' : 'On Leave' }}
                            </button>
                        @else
                            <button id="checkAttendanceBtn" class="btn btn-light btn-lg px-5 py-4" style="font-weight: 800; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); font-size: 1.1rem; min-width: 200px; transition: all 0.3s ease; position: relative; overflow: hidden;">
                                <span style="position: relative; z-index: 2;">
                                    <i class="bi bi-{{ $todayAttendance && $todayAttendance->check_in && !$todayAttendance->check_out ? 'box-arrow-right' : 'check-circle' }} me-2"></i>
                                    <span id="checkBtnText">
                                        {{ $todayAttendance && $todayAttendance->check_in && !$todayAttendance->check_out 
                                            ? (app()->getLocale() === 'ar' ? 'تسجيل انصراف الآن' : 'Check Out Now')
                                            : (app()->getLocale() === 'ar' ? 'تسجيل حضور الآن' : 'Check In Now') }}
                                    </span>
                                </span>
                                <span class="ripple-effect"></span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- الإحصائيات السريعة --}}
    <div class="row mb-4 g-3">
        <div class="col-md-3">
            <div class="card-merp-modern text-center">
                <div class="module-icon-modern mx-auto mb-3" style="background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%); color: white;">
                    <i class="bi bi-people-fill"></i>
                </div>
                <h3 class="mb-1" style="color: #1e3a5f; font-weight: 900;">{{ $stats['total_employees'] ?? 0 }}</h3>
                <p class="mb-0 text-muted fw-semibold">{{ app()->getLocale() === 'ar' ? 'إجمالي الموظفين' : 'Total Employees' }}</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-merp-modern text-center">
                <div class="module-icon-modern mx-auto mb-3" style="background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%); color: white;">
                    <i class="bi bi-briefcase-fill"></i>
                </div>
                <h3 class="mb-1" style="color: #1e3a5f; font-weight: 900;">{{ $stats['total_positions'] ?? 0 }}</h3>
                <p class="mb-0 text-muted fw-semibold">{{ app()->getLocale() === 'ar' ? 'المناصب النشطة' : 'Active Positions' }}</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-merp-modern text-center">
                <div class="module-icon-modern mx-auto mb-3" style="background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%); color: white;">
                    <i class="bi bi-building"></i>
                </div>
                <h3 class="mb-1" style="color: #1e3a5f; font-weight: 900;">{{ $stats['total_departments'] ?? 0 }}</h3>
                <p class="mb-0 text-muted fw-semibold">{{ app()->getLocale() === 'ar' ? 'الأقسام النشطة' : 'Active Departments' }}</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-merp-modern text-center">
                <div class="module-icon-modern mx-auto mb-3" style="background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%); color: white;">
                    <i class="bi bi-inbox-fill"></i>
                </div>
                <h3 class="mb-1" style="color: #1e3a5f; font-weight: 900;">{{ $stats['pending_leaves'] ?? 0 }}</h3>
                <p class="mb-0 text-muted fw-semibold">{{ app()->getLocale() === 'ar' ? 'طلبات معلقة' : 'Pending Requests' }}</p>
            </div>
        </div>
    </div>

    {{-- المناصب الحديثة --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card-merp-modern">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 style="color: #1e3a5f; font-weight: 800; display: flex; align-items: center; gap: 10px;">
                        <div style="width: 40px; height: 40px; background: linear-gradient(135deg, rgba(0, 168, 156, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #00A89C;">
                            <i class="bi bi-briefcase-fill"></i>
                        </div>
                        {{ app()->getLocale() === 'ar' ? 'المناصب النشطة' : 'Active Positions' }}
                    </h5>
                    <div class="d-flex gap-2">
                        <a href="{{ route('modules.hr.positions') }}" class="btn btn-merp-outline btn-sm">
                            <i class="bi bi-eye me-2"></i>
                            {{ app()->getLocale() === 'ar' ? 'عرض الكل' : 'View All' }}
                        </a>
                        <a href="{{ route('modules.hr.positions.create') }}" class="btn btn-merp btn-sm">
                            <i class="bi bi-plus-circle me-2"></i>
                            {{ app()->getLocale() === 'ar' ? 'إضافة منصب' : 'Add Position' }}
                        </a>
                    </div>
                </div>
                
                @if($recent_positions && $recent_positions->count() > 0)
                <div class="row g-3">
                    @foreach($recent_positions as $position)
                    <div class="col-md-6 col-lg-4">
                        <div class="position-card" style="padding: 16px; border-radius: 14px; background: linear-gradient(135deg, rgba(0, 168, 156, 0.04) 0%, rgba(59, 130, 246, 0.04) 100%); border: 1px solid rgba(0, 168, 156, 0.08); transition: all 0.3s ease;">
                            <div class="d-flex align-items-start gap-3">
                                <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem; flex-shrink: 0;">
                                    <i class="bi bi-briefcase"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 fw-bold" style="color: #1e3a5f;">{{ $position->title }}</h6>
                                    @if($position->department)
                                        <p class="mb-1 small text-muted">
                                            <i class="bi bi-building me-1"></i>
                                            {{ $position->department->name }}
                                        </p>
                                    @endif
                                    @if($position->code)
                                        <p class="mb-0 small text-muted">
                                            <i class="bi bi-hash me-1"></i>
                                            {{ $position->code }}
                                        </p>
                                    @endif
                                </div>
                                @if($position->is_active)
                                    <span class="badge bg-success">{{ app()->getLocale() === 'ar' ? 'نشط' : 'Active' }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-4">
                    <i class="bi bi-inbox" style="font-size: 3rem; color: #94a3b8;"></i>
                    <p class="mt-3 text-muted">
                        {{ app()->getLocale() === 'ar' ? 'لا توجد مناصب نشطة' : 'No active positions found' }}
                    </p>
                    <a href="{{ route('modules.hr.positions.create') }}" class="btn btn-merp btn-sm mt-2">
                        <i class="bi bi-plus-circle me-2"></i>
                        {{ app()->getLocale() === 'ar' ? 'إضافة منصب جديد' : 'Add New Position' }}
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ملخص العقود --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card-merp-modern">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 style="color: #1e3a5f; font-weight: 800; display: flex; align-items: center; gap: 10px;">
                        <div style="width: 40px; height: 40px; background: linear-gradient(135deg, rgba(0, 168, 156, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #00A89C;">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>
                        {{ app()->getLocale() === 'ar' ? 'ملخص حالة العقود' : 'Contracts Summary' }}
                    </h5>
                    <a href="#" class="btn btn-merp-outline btn-sm">
                        <i class="bi bi-eye me-2"></i>
                        {{ app()->getLocale() === 'ar' ? 'عرض التفاصيل' : 'View Details' }}
                    </a>
                </div>
                
                <div class="row g-3">
                    <div class="col-lg-2 col-md-4 col-6">
                        <div class="stat-badge" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(16, 185, 129, 0.05) 100%); border: 2px solid #10b981;">
                            <div class="mb-2"><i class="bi bi-check-circle-fill" style="font-size: 1.5rem; color: #10b981;"></i></div>
                            <h3 style="color: #10b981;">105</h3>
                            <p>{{ app()->getLocale() === 'ar' ? 'نشط' : 'Active' }}</p>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-6">
                        <div class="stat-badge" style="background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(239, 68, 68, 0.05) 100%); border: 2px solid #ef4444;">
                            <div class="mb-2"><i class="bi bi-x-circle-fill" style="font-size: 1.5rem; color: #ef4444;"></i></div>
                            <h3 style="color: #ef4444;">12</h3>
                            <p>{{ app()->getLocale() === 'ar' ? 'منتهي' : 'Expired' }}</p>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-6">
                        <div class="stat-badge" style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.1) 0%, rgba(245, 158, 11, 0.05) 100%); border: 2px solid #f59e0b;">
                            <div class="mb-2"><i class="bi bi-hourglass-split" style="font-size: 1.5rem; color: #f59e0b;"></i></div>
                            <h3 style="color: #f59e0b;">5</h3>
                            <p>{{ app()->getLocale() === 'ar' ? 'قيد المراجعة' : 'Pending' }}</p>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-6">
                        <div class="stat-badge" style="background: linear-gradient(135deg, rgba(0, 168, 156, 0.1) 0%, rgba(0, 168, 156, 0.05) 100%); border: 2px solid #00A89C;">
                            <div class="mb-2"><i class="bi bi-arrow-repeat" style="font-size: 1.5rem; color: #00A89C;"></i></div>
                            <h3 style="color: #00A89C;">3</h3>
                            <p>{{ app()->getLocale() === 'ar' ? 'مستبدل' : 'Replaced' }}</p>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-6">
                        <div class="stat-badge" style="background: linear-gradient(135deg, rgba(139, 92, 246, 0.1) 0%, rgba(139, 92, 246, 0.05) 100%); border: 2px solid #8b5cf6;">
                            <div class="mb-2"><i class="bi bi-pause-circle-fill" style="font-size: 1.5rem; color: #8b5cf6;"></i></div>
                            <h3 style="color: #8b5cf6;">2</h3>
                            <p>{{ app()->getLocale() === 'ar' ? 'موقوف' : 'Suspended' }}</p>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-6">
                        <div class="stat-badge" style="background: linear-gradient(135deg, rgba(148, 163, 184, 0.1) 0%, rgba(148, 163, 184, 0.05) 100%); border: 2px solid #94a3b8;">
                            <div class="mb-2"><i class="bi bi-file-earmark" style="font-size: 1.5rem; color: #94a3b8;"></i></div>
                            <h3 style="color: #94a3b8;">7</h3>
                            <p>{{ app()->getLocale() === 'ar' ? 'مسودة' : 'Draft' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- العقود التي ستنتهي --}}
        <div class="col-lg-6">
            <div class="card-merp-modern h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 style="color: #1e3a5f; font-weight: 800; display: flex; align-items: center; gap: 8px;">
                        <i class="bi bi-exclamation-triangle-fill text-warning"></i>
                        {{ app()->getLocale() === 'ar' ? 'عقود قرب الانتهاء' : 'Expiring Contracts' }}
                    </h6>
                    <a href="#" class="auth-link small">
                        {{ app()->getLocale() === 'ar' ? 'عرض الكل' : 'View All' }}
                    </a>
                </div>
                
                <div class="contract-item mb-2">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-circle" style="background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);">
                            ع
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold">عبدالله الزير <span class="text-muted small fw-normal">#000005</span></h6>
                            <p class="mb-0 small text-muted"><i class="bi bi-file-earmark-text me-1"></i>عقد #3</p>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-danger">15 {{ app()->getLocale() === 'ar' ? 'يوم' : 'days' }}</span>
                            <p class="mb-0 small text-muted mt-1">01/01/2026</p>
                        </div>
                    </div>
                </div>

                <div class="contract-item mb-2">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-circle" style="background: linear-gradient(135deg, #8b5cf6 0%, #a78bfa 100%);">
                            م
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold">محمد الأحمد <span class="text-muted small fw-normal">#000012</span></h6>
                            <p class="mb-0 small text-muted"><i class="bi bi-file-earmark-text me-1"></i>عقد #7</p>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-warning">28 {{ app()->getLocale() === 'ar' ? 'يوم' : 'days' }}</span>
                            <p class="mb-0 small text-muted mt-1">15/01/2026</p>
                        </div>
                    </div>
                </div>

                <div class="contract-item">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-circle" style="background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);">
                            س
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold">سارة المطيري <span class="text-muted small fw-normal">#000018</span></h6>
                            <p class="mb-0 small text-muted"><i class="bi bi-file-earmark-text me-1"></i>عقد #9</p>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-info">45 {{ app()->getLocale() === 'ar' ? 'يوم' : 'days' }}</span>
                            <p class="mb-0 small text-muted mt-1">01/02/2026</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- الطلبات المعلقة --}}
        <div class="col-lg-6">
            <div class="card-merp-modern h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 style="color: #1e3a5f; font-weight: 800; display: flex; align-items: center; gap: 8px;">
                        <i class="bi bi-inbox-fill text-primary"></i>
                        {{ app()->getLocale() === 'ar' ? 'الطلبات المعلقة' : 'Pending Requests' }}
                        <span class="badge bg-danger">3</span>
                    </h6>
                    <a href="#" class="auth-link small">
                        {{ app()->getLocale() === 'ar' ? 'عرض الكل' : 'View All' }}
                    </a>
                </div>
                
                <div class="request-item mb-2">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-circle" style="background: linear-gradient(135deg, #8b5cf6 0%, #a78bfa 100%);">
                            ع
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold">عبدالرحمن العنزي <span class="text-muted small fw-normal">#000007</span></h6>
                            <p class="mb-0 small text-muted"><i class="bi bi-calendar-event me-1"></i>طلب إجازة سنوية</p>
                        </div>
                        <div class="text-end">
                            <span class="badge" style="background: #f59e0b;">{{ app()->getLocale() === 'ar' ? 'معلق' : 'Pending' }}</span>
                            <p class="mb-0 small text-muted mt-1">14/05/2024</p>
                        </div>
                    </div>
                </div>

                <div class="request-item mb-2">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-circle" style="background: linear-gradient(135deg, #10b981 0%, #34d399 100%);">
                            ن
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold">نورة السبيعي <span class="text-muted small fw-normal">#000015</span></h6>
                            <p class="mb-0 small text-muted"><i class="bi bi-clock-history me-1"></i>طلب انصراف مبكر</p>
                        </div>
                        <div class="text-end">
                            <span class="badge" style="background: #f59e0b;">{{ app()->getLocale() === 'ar' ? 'معلق' : 'Pending' }}</span>
                            <p class="mb-0 small text-muted mt-1">15/12/2025</p>
                        </div>
                    </div>
                </div>

                <div class="request-item">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-circle" style="background: linear-gradient(135deg, #ef4444 0%, #f87171 100%);">
                            خ
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold">خالد المالكي <span class="text-muted small fw-normal">#000023</span></h6>
                            <p class="mb-0 small text-muted"><i class="bi bi-file-earmark-medical me-1"></i>طلب إجازة مرضية</p>
                        </div>
                        <div class="text-end">
                            <span class="badge" style="background: #f59e0b;">{{ app()->getLocale() === 'ar' ? 'معلق' : 'Pending' }}</span>
                            <p class="mb-0 small text-muted mt-1">16/12/2025</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ملخص الرواتب --}}
        <div class="col-lg-6">
            <div class="card-merp-modern h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 style="color: #1e3a5f; font-weight: 800; display: flex; align-items: center; gap: 8px;">
                        <i class="bi bi-cash-stack text-success"></i>
                        {{ app()->getLocale() === 'ar' ? 'ملخص الرواتب' : 'Payroll Summary' }}
                    </h6>
                    <a href="#" class="auth-link small">
                        {{ app()->getLocale() === 'ar' ? 'التقرير الكامل' : 'Full Report' }}
                    </a>
                </div>
                
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-calendar-range text-muted"></i>
                    <p class="small text-muted mb-0">
                        {{ app()->getLocale() === 'ar' ? 'آخر 30 يوم' : 'Last 30 Days' }} | <strong>17/11/2025 - 16/12/2025</strong>
                    </p>
                </div>
                
                <div class="row g-3">
                    <div class="col-6">
                        <div class="mini-stat" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(16, 185, 129, 0.05) 100%); border-left: 3px solid #10b981;">
                            <h4 class="mb-1" style="color: #10b981; font-weight: 900;">685,450</h4>
                            <p class="mb-0 small text-muted">{{ app()->getLocale() === 'ar' ? 'إجمالي المدفوع' : 'Total Paid' }} (SAR)</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="mini-stat" style="background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(239, 68, 68, 0.05) 100%); border-left: 3px solid #ef4444;">
                            <h4 class="mb-1" style="color: #ef4444; font-weight: 900;">42,180</h4>
                            <p class="mb-0 small text-muted">{{ app()->getLocale() === 'ar' ? 'الخصومات' : 'Deductions' }} (SAR)</p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="mini-stat" style="background: linear-gradient(135deg, rgba(0, 168, 156, 0.15) 0%, rgba(59, 130, 246, 0.15) 100%); border-left: 4px solid #00A89C;">
                            <h4 class="mb-1" style="color: #00A89C; font-weight: 900;">643,270</h4>
                            <p class="mb-0 small fw-bold">{{ app()->getLocale() === 'ar' ? 'صافي الأجر' : 'Net Salary' }} (SAR)</p>
                        </div>
                    </div>
                </div>
                
                <button class="btn btn-merp btn-sm w-100 mt-3">
                    <i class="bi bi-plus-circle me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'إنشاء مسير راتب جديد' : 'Create Payslip' }}
                </button>
            </div>
        </div>

        {{-- الإقامات التي ستنتهي --}}
        <div class="col-lg-6">
            <div class="card-merp-modern h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 style="color: #1e3a5f; font-weight: 800; display: flex; align-items: center; gap: 8px;">
                        <i class="bi bi-card-text text-warning"></i>
                        {{ app()->getLocale() === 'ar' ? 'الإقامات قرب الانتهاء' : 'Expiring Residencies' }}
                    </h6>
                    <a href="#" class="auth-link small">
                        {{ app()->getLocale() === 'ar' ? 'عرض الكل' : 'View All' }}
                    </a>
                </div>
                
                <div class="residency-item mb-2">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-circle" style="background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);">
                            أ
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold">أواب محمد <span class="text-muted small fw-normal">#13</span></h6>
                            <p class="mb-0 small text-muted"><i class="bi bi-calendar-x me-1"></i>{{ app()->getLocale() === 'ar' ? 'تنتهي:' : 'Expires:' }} 31/12/2025</p>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-danger">14 {{ app()->getLocale() === 'ar' ? 'يوم' : 'days' }}</span>
                        </div>
                    </div>
                </div>

                <div class="residency-item mb-2">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-circle" style="background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);">
                            ف
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold">فيصل القحطاني <span class="text-muted small fw-normal">#19</span></h6>
                            <p class="mb-0 small text-muted"><i class="bi bi-calendar-x me-1"></i>{{ app()->getLocale() === 'ar' ? 'تنتهي:' : 'Expires:' }} 10/01/2026</p>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-warning">24 {{ app()->getLocale() === 'ar' ? 'يوم' : 'days' }}</span>
                        </div>
                    </div>
                </div>

                <div class="residency-item">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-circle" style="background: linear-gradient(135deg, #8b5cf6 0%, #a78bfa 100%);">
                            ر
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold">ريم الدوسري <span class="text-muted small fw-normal">#27</span></h6>
                            <p class="mb-0 small text-muted"><i class="bi bi-calendar-x me-1"></i>{{ app()->getLocale() === 'ar' ? 'تنتهي:' : 'Expires:' }} 25/01/2026</p>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-info">39 {{ app()->getLocale() === 'ar' ? 'يوم' : 'days' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ملخص الحضور --}}
        <div class="col-lg-8">
            <div class="card-merp-modern h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 style="color: #1e3a5f; font-weight: 800; display: flex; align-items: center; gap: 8px;">
                        <i class="bi bi-clock-history text-primary"></i>
                        {{ app()->getLocale() === 'ar' ? 'ملخص الحضور والانصراف' : 'Attendance Summary' }}
                    </h6>
                    <a href="#" class="auth-link small">
                        {{ app()->getLocale() === 'ar' ? 'التقرير التفصيلي' : 'Detailed Report' }}
                    </a>
                </div>
                
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-calendar-range text-muted"></i>
                    <p class="small text-muted mb-0">
                        {{ app()->getLocale() === 'ar' ? 'آخر 30 يوم' : 'Last 30 Days' }} | <strong>17/11/2025 - 16/12/2025</strong>
                    </p>
                </div>
                
                <div class="row g-3 mb-4">
                    <div class="col-md-3 col-6">
                        <div class="attendance-stat">
                            <div class="stat-circle" style="background: linear-gradient(135deg, #10b981 0%, #34d399 100%);">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>
                            <h4>24</h4>
                            <p>{{ app()->getLocale() === 'ar' ? 'حاضر' : 'Present' }}</p>
                            <small>80%</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="attendance-stat">
                            <div class="stat-circle" style="background: linear-gradient(135deg, #ef4444 0%, #f87171 100%);">
                                <i class="bi bi-x-circle-fill"></i>
                            </div>
                            <h4>2</h4>
                            <p>{{ app()->getLocale() === 'ar' ? 'غائب' : 'Absent' }}</p>
                            <small>6.7%</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="attendance-stat">
                            <div class="stat-circle" style="background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);">
                                <i class="bi bi-calendar-event-fill"></i>
                            </div>
                            <h4>3</h4>
                            <p>{{ app()->getLocale() === 'ar' ? 'إجازة' : 'Leave' }}</p>
                            <small>10%</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="attendance-stat">
                            <div class="stat-circle" style="background: linear-gradient(135deg, #8b5cf6 0%, #a78bfa 100%);">
                                <i class="bi bi-calendar-x-fill"></i>
                            </div>
                            <h4>1</h4>
                            <p>{{ app()->getLocale() === 'ar' ? 'عطلة' : 'Holiday' }}</p>
                            <small>3.3%</small>
                        </div>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between align-items-center p-3 rounded" style="background: linear-gradient(135deg, rgba(0, 168, 156, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%); border: 2px solid rgba(0, 168, 156, 0.2);">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="bi bi-alarm" style="color: #00A89C; font-size: 1.3rem;"></i>
                            <h5 class="mb-0" style="color: #00A89C; font-weight: 900;">192 {{ app()->getLocale() === 'ar' ? 'ساعة' : 'hours' }}</h5>
                        </div>
                        <small class="text-muted fw-semibold">{{ app()->getLocale() === 'ar' ? '96% من إجمالي ساعات العمل (200 ساعة)' : '96% of total working hours (200h)' }}</small>
                    </div>
                    <button class="btn btn-merp btn-sm">
                        <i class="bi bi-calculator me-2"></i>
                        {{ app()->getLocale() === 'ar' ? 'احسب التفاصيل' : 'Calculate Details' }}
                    </button>
                </div>
            </div>
        </div>

        {{-- قواعد الحضور --}}
        <div class="col-lg-4">
            <div class="card-merp-modern h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 style="color: #1e3a5f; font-weight: 800; display: flex; align-items: center; gap: 8px;">
                        <i class="bi bi-graph-down text-danger"></i>
                        {{ app()->getLocale() === 'ar' ? 'المخالفات' : 'Violations' }}
                    </h6>
                </div>
                
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-calendar-range text-muted"></i>
                    <p class="small text-muted mb-0">
                        {{ app()->getLocale() === 'ar' ? 'آخر 30 يوم' : 'Last 30 Days' }}
                    </p>
                </div>
                
                <div class="rule-item mb-3">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div style="width: 45px; height: 45px; background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(239, 68, 68, 0.05) 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #ef4444; font-size: 1.3rem;">
                            <i class="bi bi-clock"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="mb-0" style="color: #ef4444; font-weight: 800;">125 {{ app()->getLocale() === 'ar' ? 'دقيقة' : 'minutes' }}</h5>
                            <p class="mb-0 small text-muted fw-semibold">{{ app()->getLocale() === 'ar' ? 'إجمالي التأخير' : 'Total Late' }}</p>
                        </div>
                    </div>
                    <p class="mb-0 small text-muted"><i class="bi bi-calendar-week me-1"></i>{{ app()->getLocale() === 'ar' ? 'عدد الأيام:' : 'Days:' }} <strong>5 {{ app()->getLocale() === 'ar' ? 'أيام' : 'days' }}</strong></p>
                </div>
                
                <hr style="border-color: rgba(30, 58, 95, 0.1);">
                
                <div class="rule-item">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div style="width: 45px; height: 45px; background: linear-gradient(135deg, rgba(245, 158, 11, 0.1) 0%, rgba(245, 158, 11, 0.05) 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #f59e0b; font-size: 1.3rem;">
                            <i class="bi bi-box-arrow-right"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="mb-0" style="color: #f59e0b; font-weight: 800;">45 {{ app()->getLocale() === 'ar' ? 'دقيقة' : 'minutes' }}</h5>
                            <p class="mb-0 small text-muted fw-semibold">{{ app()->getLocale() === 'ar' ? 'انصراف مبكر' : 'Early Leave' }}</p>
                        </div>
                    </div>
                    <p class="mb-0 small text-muted"><i class="bi bi-calendar-week me-1"></i>{{ app()->getLocale() === 'ar' ? 'عدد الأيام:' : 'Days:' }} <strong>2 {{ app()->getLocale() === 'ar' ? 'يوم' : 'days' }}</strong></p>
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
                
                <div class="row g-4">
                    <div class="col-md-3">
                        <div class="text-center">
                            <div class="position-relative d-inline-block mb-3">
                                <svg width="120" height="120" viewBox="0 0 120 120">
                                    <circle cx="60" cy="60" r="50" fill="none" stroke="#f1f5f9" stroke-width="10"/>
                                    <circle cx="60" cy="60" r="50" fill="none" stroke="url(#grad1)" stroke-width="10"
                                            stroke-dasharray="314" stroke-dashoffset="78.5"
                                            transform="rotate(-90 60 60)"/>
                                    <defs>
                                        <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="0%">
                                            <stop offset="0%" style="stop-color:#00A89C;stop-opacity:1" />
                                            <stop offset="100%" style="stop-color:#3B82F6;stop-opacity:1" />
                                        </linearGradient>
                                    </defs>
                                </svg>
                                <div class="position-absolute top-50 start-50 translate-middle">
                                    <h3 class="mb-0" style="color: #00A89C; font-weight: 900;">75%</h3>
                                </div>
                            </div>
                            <h6 class="fw-bold mb-1" style="color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'إجازة سنوية' : 'Annual Leave' }}</h6>
                            <p class="small text-muted mb-0">{{ app()->getLocale() === 'ar' ? 'مستخدم: 22.5 من 30 يوم' : 'Used: 22.5 of 30 days' }}</p>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="text-center">
                            <div class="position-relative d-inline-block mb-3">
                                <svg width="120" height="120" viewBox="0 0 120 120">
                                    <circle cx="60" cy="60" r="50" fill="none" stroke="#f1f5f9" stroke-width="10"/>
                                    <circle cx="60" cy="60" r="50" fill="none" stroke="#10b981" stroke-width="10"
                                            stroke-dasharray="314" stroke-dashoffset="251.2"
                                            transform="rotate(-90 60 60)"/>
                                </svg>
                                <div class="position-absolute top-50 start-50 translate-middle">
                                    <h3 class="mb-0" style="color: #10b981; font-weight: 900;">20%</h3>
                                </div>
                            </div>
                            <h6 class="fw-bold mb-1" style="color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'إجازة مرضية' : 'Sick Leave' }}</h6>
                            <p class="small text-muted mb-0">{{ app()->getLocale() === 'ar' ? 'مستخدم: 2 من 10 أيام' : 'Used: 2 of 10 days' }}</p>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="text-center">
                            <div class="position-relative d-inline-block mb-3">
                                <svg width="120" height="120" viewBox="0 0 120 120">
                                    <circle cx="60" cy="60" r="50" fill="none" stroke="#f1f5f9" stroke-width="10"/>
                                    <circle cx="60" cy="60" r="50" fill="none" stroke="#f59e0b" stroke-width="10"
                                            stroke-dasharray="314" stroke-dashoffset="219.8"
                                            transform="rotate(-90 60 60)"/>
                                </svg>
                                <div class="position-absolute top-50 start-50 translate-middle">
                                    <h3 class="mb-0" style="color: #f59e0b; font-weight: 900;">30%</h3>
                                </div>
                            </div>
                            <h6 class="fw-bold mb-1" style="color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'إجازة طارئة' : 'Emergency Leave' }}</h6>
                            <p class="small text-muted mb-0">{{ app()->getLocale() === 'ar' ? 'مستخدم: 1.5 من 5 أيام' : 'Used: 1.5 of 5 days' }}</p>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="text-center">
                            <div class="position-relative d-inline-block mb-3">
                                <svg width="120" height="120" viewBox="0 0 120 120">
                                    <circle cx="60" cy="60" r="50" fill="none" stroke="#f1f5f9" stroke-width="10"/>
                                    <circle cx="60" cy="60" r="50" fill="none" stroke="#8b5cf6" stroke-width="10"
                                            stroke-dasharray="314" stroke-dashoffset="282.6"
                                            transform="rotate(-90 60 60)"/>
                                </svg>
                                <div class="position-absolute top-50 start-50 translate-middle">
                                    <h3 class="mb-0" style="color: #8b5cf6; font-weight: 900;">10%</h3>
                                </div>
                            </div>
                            <h6 class="fw-bold mb-1" style="color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'إجازة بدون راتب' : 'Unpaid Leave' }}</h6>
                            <p class="small text-muted mb-0">{{ app()->getLocale() === 'ar' ? 'مستخدم: 0.5 من 5 أيام' : 'Used: 0.5 of 5 days' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.stat-badge {
    padding: 18px;
    border-radius: 14px;
    text-align: center;
    transition: all 0.3s ease;
    cursor: pointer;
}

.stat-badge:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.12);
}

.stat-badge h3 {
    font-size: 2.2rem;
    font-weight: 900;
    margin-bottom: 8px;
    line-height: 1;
}

.stat-badge p {
    margin: 0;
    font-size: 0.85rem;
    font-weight: 700;
    color: #475569;
}

.contract-item, .request-item, .residency-item {
    padding: 16px;
    border-radius: 14px;
    background: linear-gradient(135deg, rgba(0, 168, 156, 0.04) 0%, rgba(59, 130, 246, 0.04) 100%);
    border: 1px solid rgba(0, 168, 156, 0.08);
    transition: all 0.3s ease;
}

.contract-item:hover, .request-item:hover, .residency-item:hover {
    background: linear-gradient(135deg, rgba(0, 168, 156, 0.08) 0%, rgba(59, 130, 246, 0.08) 100%);
    border-color: rgba(0, 168, 156, 0.15);
    transform: translateX({{ app()->getLocale() === 'ar' ? '-' : '' }}3px);
}

.avatar-circle {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 900;
    font-size: 1.3rem;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.mini-stat {
    padding: 16px;
    border-radius: 12px;
    background: rgba(148, 163, 184, 0.04);
    transition: all 0.3s ease;
}

.mini-stat:hover {
    background: rgba(148, 163, 184, 0.08);
}

.mini-stat h4 {
    color: #1e3a5f;
    font-weight: 900;
    font-size: 1.6rem;
    line-height: 1;
}

.attendance-stat {
    text-align: center;
    padding: 16px 12px;
    border-radius: 14px;
    background: rgba(148, 163, 184, 0.03);
    transition: all 0.3s ease;
}

.attendance-stat:hover {
    background: rgba(148, 163, 184, 0.06);
    transform: translateY(-3px);
}

.stat-circle {
    width: 65px;
    height: 65px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 12px;
    color: white;
    font-size: 1.6rem;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
}

.attendance-stat h4 {
    color: #1e3a5f;
    font-weight: 900;
    font-size: 2rem;
    margin: 10px 0 5px;
    line-height: 1;
}

.attendance-stat p {
    font-size: 0.88rem;
    color: #475569;
    font-weight: 700;
    margin: 0 0 5px;
}

.attendance-stat small {
    color: #94a3b8;
    font-weight: 600;
    font-size: 0.8rem;
}

.rule-item {
    transition: all 0.3s ease;
}

.position-card {
    transition: all 0.3s ease;
    cursor: pointer;
}

.position-card:hover {
    background: linear-gradient(135deg, rgba(0, 168, 156, 0.08) 0%, rgba(59, 130, 246, 0.08) 100%) !important;
    border-color: rgba(0, 168, 156, 0.15) !important;
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0, 168, 156, 0.15);
}

.empty-state i {
    display: block;
}

@media (max-width: 768px) {
    .stat-badge h3 {
        font-size: 1.8rem;
    }
    
    .attendance-stat h4 {
        font-size: 1.6rem;
    }
    
    .mini-stat h4 {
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
            const originalHTML = btn.innerHTML;
            
            // Disable button and show loading
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>{{ app()->getLocale() === "ar" ? "جاري المعالجة..." : "Processing..." }}';
            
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
                    
                    // Update UI
                    if (data.action === 'check_in') {
                        let statusHTML = `
                            <div class="d-flex flex-wrap align-items-center gap-3">
                                <div>
                                    <i class="bi bi-clock-fill me-2" style="font-size: 1.2rem; color: rgba(255,255,255,0.95);"></i>
                                    <strong style="color: rgba(255,255,255,0.95);">{{ app()->getLocale() === 'ar' ? 'حضور:' : 'Check In:' }}</strong> 
                                    <span id="checkInTime" style="font-weight: 700; font-size: 1.1rem; color: white;">${data.attendance.check_in}</span>
                                </div>
                        `;
                        
                        if (data.attendance.late_minutes && data.attendance.late_minutes > 0) {
                            statusHTML += `
                                <div class="ms-auto">
                                    <span class="badge bg-warning text-dark" style="font-size: 0.85rem; padding: 6px 12px;">
                                        <i class="bi bi-exclamation-triangle me-1"></i>
                                        {{ app()->getLocale() === 'ar' ? 'تأخير' : 'Late' }}: ${data.attendance.late_minutes} {{ app()->getLocale() === 'ar' ? 'دقيقة' : 'min' }}
                                    </span>
                                </div>
                            `;
                        }
                        
                        statusHTML += `</div>`;
                        attendanceStatus.innerHTML = statusHTML;
                        checkBtnText.textContent = '{{ app()->getLocale() === "ar" ? "تسجيل انصراف الآن" : "Check Out Now" }}';
                        btn.querySelector('i').className = 'bi bi-box-arrow-right me-2';
                    } else if (data.action === 'check_out') {
                        let statusHTML = `
                            <div class="d-flex flex-wrap align-items-center gap-3">
                                <div>
                                    <i class="bi bi-check-circle-fill me-2" style="font-size: 1.2rem; color: rgba(255,255,255,0.95);"></i>
                                    <strong style="color: rgba(255,255,255,0.95);">{{ app()->getLocale() === 'ar' ? 'حضور:' : 'Check In:' }}</strong> 
                                    <span id="checkInTime" style="font-weight: 700; font-size: 1.1rem; color: white;">${data.attendance.check_in}</span>
                                </div>
                                <div>
                                    <span class="mx-2" style="color: rgba(255,255,255,0.6);">|</span>
                                    <i class="bi bi-box-arrow-right me-2" style="font-size: 1.2rem; color: rgba(255,255,255,0.95);"></i>
                                    <strong style="color: rgba(255,255,255,0.95);">{{ app()->getLocale() === 'ar' ? 'انصراف:' : 'Check Out:' }}</strong> 
                                    <span id="checkOutTime" style="font-weight: 700; font-size: 1.1rem; color: white;">${data.attendance.check_out}</span>
                                </div>
                        `;
                        
                        if (data.attendance.working_hours) {
                            statusHTML += `
                                <div>
                                    <span class="badge bg-info" style="font-size: 0.85rem; padding: 6px 12px;">
                                        <i class="bi bi-hourglass-split me-1"></i>
                                        {{ app()->getLocale() === 'ar' ? 'ساعات العمل' : 'Working Hours' }}: ${data.attendance.working_hours}
                                    </span>
                                </div>
                            `;
                        }
                        
                        statusHTML += `</div>`;
                        attendanceStatus.innerHTML = statusHTML;
                        checkBtnText.textContent = '{{ app()->getLocale() === "ar" ? "تم التسجيل" : "Already Recorded" }}';
                        btn.disabled = true;
                        btn.style.opacity = '0.6';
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
                btn.innerHTML = originalHTML;
            })
            .finally(() => {
                if (checkBtnText.textContent !== '{{ app()->getLocale() === "ar" ? "تم التسجيل" : "Already Recorded" }}') {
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
    transform: translateY(-2px);
    box-shadow: 0 12px 35px rgba(0,0,0,0.35) !important;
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
    animation: ripple 0.6s ease-out;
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
    transition: all 0.3s ease;
}

#attendanceCard:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.2) !important;
}

@media (max-width: 768px) {
    #checkAttendanceBtn {
        min-width: 100% !important;
        margin-top: 20px;
    }
    
    #attendanceStatus {
        width: 100% !important;
    }
}
</style>
@endsection
