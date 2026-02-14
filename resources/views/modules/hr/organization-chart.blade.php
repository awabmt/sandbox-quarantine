@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'الهيكل التنظيمي' : 'Organization Chart')

@section('content')
<div class="container-fluid py-4 org-chart-page">
    {{-- Page Header --}}
    <div class="page-header-merp mb-4">
        <h2 class="page-title-merp">
            <i class="bi bi-diagram-3-fill {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
            {{ app()->getLocale() === 'ar' ? 'الهيكل التنظيمي' : 'Organization Chart' }}
        </h2>
        <button type="button" class="btn btn-merp-outline" disabled title="{{ app()->getLocale() === 'ar' ? 'قريباً' : 'Coming soon' }}">
            <i class="bi bi-file-earmark-pdf {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
            {{ app()->getLocale() === 'ar' ? 'تصدير PDF' : 'Export PDF' }}
        </button>
    </div>

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card-merp-modern text-center org-stat-card">
                <div class="stat-box-merp mx-auto" style="background: linear-gradient(135deg, #17a2b8 0%, #2563eb 100%);">
                    <i class="bi bi-building"></i>
                </div>
                <h3 class="mb-1" style="color: #1e3a5f; font-weight: 800;">{{ $departments->count() }}</h3>
                <p class="text-muted mb-0">{{ app()->getLocale() === 'ar' ? 'الأقسام' : 'Departments' }}</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-merp-modern text-center org-stat-card">
                <div class="stat-box-merp mx-auto" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                    <i class="bi bi-people-fill"></i>
                </div>
                <h3 class="mb-1" style="color: #1e3a5f; font-weight: 800;">{{ $totalEmployees ?? 0 }}</h3>
                <p class="text-muted mb-0">{{ app()->getLocale() === 'ar' ? 'الموظفين' : 'Employees' }}</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-merp-modern text-center org-stat-card">
                <div class="stat-box-merp mx-auto" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);">
                    <i class="bi bi-briefcase-fill"></i>
                </div>
                <h3 class="mb-1" style="color: #1e3a5f; font-weight: 800;">{{ $totalPositions ?? 0 }}</h3>
                <p class="text-muted mb-0">{{ app()->getLocale() === 'ar' ? 'المناصب' : 'Positions' }}</p>
            </div>
        </div>
    </div>

    {{-- Organization Chart --}}
    @forelse($departments as $dept)
    <div class="dept-block card-merp-modern mb-4 overflow-hidden">
        {{-- Department Header --}}
        <div class="dept-header p-4" style="background: linear-gradient(135deg, rgba(23, 162, 184, 0.08) 0%, rgba(37, 99, 235, 0.08) 100%); border-bottom: 2px solid rgba(23, 162, 184, 0.2);">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="dept-icon rounded-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; background: linear-gradient(135deg, #17a2b8 0%, #2563eb 100%); color: white; font-size: 1.5rem;">
                        <i class="bi bi-building"></i>
                    </div>
                    <div>
                        <h4 class="mb-1" style="color: #1e3a5f; font-weight: 800;">{{ $dept->name }}</h4>
                        @if($dept->code)
                        <span class="badge bg-light text-dark border">{{ app()->getLocale() === 'ar' ? 'كود:' : 'Code:' }} {{ $dept->code }}</span>
                        @endif
                        <span class="badge bg-primary ms-1">{{ $dept->employees_count ?? 0 }} {{ app()->getLocale() === 'ar' ? 'موظف' : 'employees' }}</span>
                    </div>
                </div>
            </div>
            @if(!empty($dept->description))
            <p class="text-muted small mb-0 mt-2">{{ $dept->description }}</p>
            @endif
        </div>

        <div class="p-4">
            {{-- Department Manager --}}
            @if($dept->manager_id && $dept->manager)
            <div class="mb-4">
                <h6 class="fw-bold mb-2 d-flex align-items-center gap-2" style="color: #17a2b8;">
                    <i class="bi bi-person-badge-fill"></i>
                    {{ app()->getLocale() === 'ar' ? 'مدير القسم' : 'Department Manager' }}
                </h6>
                <div class="manager-card card-merp-modern p-3 d-flex flex-wrap align-items-center gap-3" style="border: 2px solid rgba(23, 162, 184, 0.3); background: linear-gradient(135deg, rgba(23, 162, 184, 0.05) 0%, rgba(37, 99, 235, 0.05) 100%);">
                    <div class="avatar-circle flex-shrink-0" style="width: 56px; height: 56px; background: linear-gradient(135deg, #17a2b8 0%, #2563eb 100%); color: white; font-weight: 800; font-size: 1.25rem; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                        {{ strtoupper(mb_substr($dept->manager->full_name ?? $dept->manager->first_name ?? 'M', 0, 1)) }}
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <h6 class="mb-1 fw-bold" style="color: #1e3a5f;">{{ $dept->manager->full_name ?? ($dept->manager->first_name . ' ' . $dept->manager->last_name) }}</h6>
                        <p class="mb-0 small text-muted">
                            <i class="bi bi-briefcase {{ app()->getLocale() === 'ar' ? 'ms-1' : 'me-1' }}"></i>
                            {{ $dept->manager->position->title ?? 'N/A' }}
                        </p>
                        @if($dept->manager->employee_number)
                        <p class="mb-0 small text-muted">
                            <i class="bi bi-hash {{ app()->getLocale() === 'ar' ? 'ms-1' : 'me-1' }}"></i>
                            {{ $dept->manager->employee_number }}
                        </p>
                        @endif
                    </div>
                    <div class="d-flex flex-wrap gap-2 small">
                        @if($dept->manager->email)
                        <a href="mailto:{{ $dept->manager->email }}" class="text-decoration-none d-inline-flex align-items-center gap-1" style="color: #17a2b8;">
                            <i class="bi bi-envelope"></i> {{ Str::limit($dept->manager->email, 25) }}
                        </a>
                        @endif
                        @if($dept->manager->phone)
                        <a href="tel:{{ $dept->manager->phone }}" class="text-decoration-none d-inline-flex align-items-center gap-1" style="color: #17a2b8;">
                            <i class="bi bi-telephone"></i> {{ $dept->manager->phone }}
                        </a>
                        @endif
                    </div>
                    <a href="{{ route('modules.hr.employees.edit', $dept->manager->id) }}" class="btn btn-merp-outline btn-sm">
                        <i class="bi bi-eye {{ app()->getLocale() === 'ar' ? 'ms-1' : 'me-1' }}"></i>
                        {{ app()->getLocale() === 'ar' ? 'عرض' : 'View' }}
                    </a>
                </div>
            </div>
            @endif

            {{-- Positions & Employees --}}
            <h6 class="fw-bold mb-3 d-flex align-items-center gap-2" style="color: #1e3a5f;">
                <i class="bi bi-people-fill"></i>
                {{ app()->getLocale() === 'ar' ? 'المناصب والموظفين' : 'Positions & Employees' }}
            </h6>

            @php
                $employees = $dept->employees ?? collect();
                $byPosition = $employees->groupBy('position_id');
            @endphp

            @if($employees->isEmpty())
            <div class="text-center py-4 text-muted">
                <i class="bi bi-inbox" style="font-size: 2.5rem;"></i>
                <p class="mb-0 mt-2">{{ app()->getLocale() === 'ar' ? 'لا يوجد موظفين في هذا القسم' : 'No employees in this department' }}</p>
            </div>
            @else
            <div class="row g-3">
                @foreach($byPosition as $positionId => $positionEmployees)
                @php
                    $position = $positionEmployees->first()->position ?? null;
                    $positionTitle = $position ? $position->title : (app()->getLocale() === 'ar' ? 'بدون منصب' : 'No Position');
                    $positionEmployeeList = $positionEmployees->filter(fn($e) => $e->id !== ($dept->manager_id ?? null));
                @endphp
                @if($positionEmployeeList->isNotEmpty())
                <div class="col-12">
                    <div class="position-group">
                        <div class="position-title px-3 py-2 rounded-2 mb-2 d-inline-flex align-items-center gap-2" style="background: rgba(99, 102, 241, 0.1); color: #4f46e5; font-weight: 700;">
                            <i class="bi bi-briefcase-fill"></i>
                            {{ $positionTitle }}
                            <span class="badge bg-secondary">{{ $positionEmployeeList->count() }}</span>
                        </div>
                        <div class="row g-3">
                            @foreach($positionEmployeeList as $emp)
                            <div class="col-md-6 col-lg-4 col-xl-3">
                                <div class="employee-node card-merp-modern h-100 p-3">
                                    <div class="d-flex align-items-start gap-3">
                                        <div class="avatar-circle flex-shrink-0" style="width: 48px; height: 48px; background: linear-gradient(135deg, #17a2b8 0%, #2563eb 100%); color: white; font-weight: 800; font-size: 1.1rem; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                                            {{ strtoupper(mb_substr($emp->full_name ?? $emp->first_name ?? 'N', 0, 1)) }}
                                        </div>
                                        <div class="flex-grow-1 min-w-0">
                                            <h6 class="mb-1 fw-bold" style="color: #1e3a5f; font-size: 0.95rem;">{{ $emp->full_name ?? ($emp->first_name . ' ' . $emp->last_name) }}</h6>
                                            @if($emp->employee_number)
                                            <p class="mb-0 small text-muted"><i class="bi bi-hash {{ app()->getLocale() === 'ar' ? 'ms-1' : 'me-1' }}"></i>{{ $emp->employee_number }}</p>
                                            @endif
                                            <p class="mb-1 small text-muted"><i class="bi bi-briefcase {{ app()->getLocale() === 'ar' ? 'ms-1' : 'me-1' }}"></i>{{ $emp->position->title ?? 'N/A' }}</p>
                                            @if($emp->email)
                                            <a href="mailto:{{ $emp->email }}" class="small d-block text-truncate" style="color: #17a2b8; max-width: 180px;" title="{{ $emp->email }}"><i class="bi bi-envelope {{ app()->getLocale() === 'ar' ? 'ms-1' : 'me-1' }}"></i>{{ Str::limit($emp->email, 22) }}</a>
                                            @endif
                                            @if($emp->phone)
                                            <a href="tel:{{ $emp->phone }}" class="small d-block" style="color: #17a2b8;"><i class="bi bi-telephone {{ app()->getLocale() === 'ar' ? 'ms-1' : 'me-1' }}"></i>{{ $emp->phone }}</a>
                                            @endif
                                            @if($emp->hire_date)
                                            <p class="mb-0 small text-muted mt-1"><i class="bi bi-calendar3 {{ app()->getLocale() === 'ar' ? 'ms-1' : 'me-1' }}"></i>{{ app()->getLocale() === 'ar' ? 'تاريخ التعيين:' : 'Hire:' }} {{ \Carbon\Carbon::parse($emp->hire_date)->format('Y-m-d') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="mt-2 pt-2 border-top">
                                        <a href="{{ route('modules.hr.employees.edit', $emp->id) }}" class="btn btn-merp-outline btn-sm w-100">
                                            <i class="bi bi-pencil-square {{ app()->getLocale() === 'ar' ? 'ms-1' : 'me-1' }}"></i>
                                            {{ app()->getLocale() === 'ar' ? 'عرض الملف' : 'View Profile' }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
                @endforeach
            </div>
            @endif
        </div>
    </div>
    @empty
    <div class="card-merp-modern text-center py-5">
        <i class="bi bi-diagram-3" style="font-size: 4rem; color: #94a3b8;"></i>
        <h5 class="mt-3" style="color: #1e3a5f; font-weight: 800;">{{ app()->getLocale() === 'ar' ? 'لا توجد أقسام مسجلة' : 'No departments found' }}</h5>
        <p class="text-muted mb-0">{{ app()->getLocale() === 'ar' ? 'أضف أقساماً وموظفين لعرض الهيكل التنظيمي' : 'Add departments and employees to display the organization chart' }}</p>
    </div>
    @endforelse
</div>

<style>
.org-chart-page .org-stat-card { transition: transform 0.2s ease, box-shadow 0.2s ease; }
.org-chart-page .org-stat-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(23, 162, 184, 0.15); }
.org-chart-page .dept-block { border-radius: 8px; }
.org-chart-page .dept-header { border-radius: 8px 8px 0 0; }
.org-chart-page .employee-node { transition: all 0.2s ease; }
.org-chart-page .employee-node:hover { box-shadow: 0 6px 20px rgba(23, 162, 184, 0.12); border-color: rgba(23, 162, 184, 0.3) !important; }
.org-chart-page .manager-card { transition: all 0.2s ease; }
.org-chart-page .manager-card:hover { box-shadow: 0 6px 20px rgba(23, 162, 184, 0.15); }
.org-chart-page .position-group { margin-bottom: 0.5rem; }
.org-chart-page .position-title { font-size: 0.9rem; }
</style>
@endsection
