@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'عرض القسم' : 'View Department')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <a href="{{ route('modules.hr.departments') }}" class="btn btn-merp-outline btn-sm">
            <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }} {{ app()->getLocale() === 'ar' ? 'ms-1' : 'me-1' }}"></i>
            {{ app()->getLocale() === 'ar' ? 'العودة للإدارات' : 'Back to Departments' }}
        </a>
        <a href="{{ route('modules.hr.departments.edit', $department->id) }}" class="btn btn-merp btn-sm">
            <i class="bi bi-pencil-square {{ app()->getLocale() === 'ar' ? 'ms-1' : 'me-1' }}"></i>
            {{ app()->getLocale() === 'ar' ? 'تعديل' : 'Edit' }}
        </a>
    </div>

    <div class="card-merp-modern mb-4">
        <div class="p-4">
            <div class="d-flex flex-wrap align-items-start gap-4 mb-4">
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 72px; height: 72px; background: linear-gradient(135deg, #17a2b8 0%, #2563eb 100%); color: white; font-size: 2rem;">
                    <i class="bi bi-building"></i>
                </div>
                <div class="flex-grow-1">
                    <h2 class="mb-2" style="color: #1e3a5f; font-weight: 800;">{{ $department->name }}</h2>
                    @if($department->code)
                    <span class="badge bg-light text-dark border">{{ app()->getLocale() === 'ar' ? 'كود:' : 'Code:' }} {{ $department->code }}</span>
                    @endif
                    <span class="badge {{ $department->is_active ? 'bg-success' : 'bg-secondary' }} ms-1">
                        {{ $department->is_active ? (app()->getLocale() === 'ar' ? 'نشط' : 'Active') : (app()->getLocale() === 'ar' ? 'غير نشط' : 'Inactive') }}
                    </span>
                </div>
            </div>
            @if(!empty($department->description))
            <p class="text-muted mb-0">{{ $department->description }}</p>
            @endif
        </div>
    </div>

    {{-- Manager --}}
    @if($department->manager_id && $department->manager)
    <div class="card-merp-modern mb-4">
        <h5 class="p-4 pb-0 mb-3" style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-person-badge-fill {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}" style="color: #17a2b8;"></i>
            {{ app()->getLocale() === 'ar' ? 'مدير القسم' : 'Department Manager' }}
        </h5>
        <div class="p-4 pt-0">
            <div class="d-flex flex-wrap align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: linear-gradient(135deg, #17a2b8 0%, #2563eb 100%); color: white; font-weight: 800;">
                    {{ strtoupper(mb_substr($department->manager->full_name ?? $department->manager->first_name ?? 'M', 0, 1)) }}
                </div>
                <div>
                    <h6 class="mb-1 fw-bold" style="color: #1e3a5f;">{{ $department->manager->full_name ?? ($department->manager->first_name . ' ' . $department->manager->last_name) }}</h6>
                    <p class="mb-0 small text-muted">{{ $department->manager->position->title ?? 'N/A' }}</p>
                </div>
                <a href="{{ route('modules.hr.employees.edit', $department->manager->id) }}" class="btn btn-merp-outline btn-sm">
                    <i class="bi bi-eye {{ app()->getLocale() === 'ar' ? 'ms-1' : 'me-1' }}"></i>
                    {{ app()->getLocale() === 'ar' ? 'عرض الملف' : 'View Profile' }}
                </a>
            </div>
        </div>
    </div>
    @endif

    {{-- Employees --}}
    <div class="card-merp-modern mb-4">
        <h5 class="p-4 pb-0 mb-3" style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-people-fill {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}" style="color: #17a2b8;"></i>
            {{ app()->getLocale() === 'ar' ? 'الموظفين' : 'Employees' }}
            <span class="badge bg-primary ms-1">{{ $department->employees_count ?? 0 }}</span>
        </h5>
        <div class="p-4 pt-0">
            @if(($department->employees ?? collect())->isEmpty())
            <p class="text-muted mb-0">{{ app()->getLocale() === 'ar' ? 'لا يوجد موظفين في هذا القسم' : 'No employees in this department' }}</p>
            @else
            <div class="row g-3">
                @foreach($department->employees as $emp)
                <div class="col-md-6 col-lg-4">
                    <div class="card-merp-modern p-3 d-flex align-items-center gap-3">
                        <div class="rounded-circle flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: linear-gradient(135deg, #17a2b8 0%, #2563eb 100%); color: white; font-weight: 800; font-size: 1rem;">
                            {{ strtoupper(mb_substr($emp->full_name ?? $emp->first_name ?? 'N', 0, 1)) }}
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <h6 class="mb-0 fw-bold" style="color: #1e3a5f; font-size: 0.95rem;">{{ $emp->full_name ?? ($emp->first_name . ' ' . $emp->last_name) }}</h6>
                            <p class="mb-0 small text-muted">{{ $emp->position->title ?? 'N/A' }}</p>
                        </div>
                        <a href="{{ route('modules.hr.employees.edit', $emp->id) }}" class="btn btn-merp-outline btn-sm flex-shrink-0">
                            <i class="bi bi-eye"></i>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    {{-- Positions --}}
    @if(($department->positions ?? collect())->isNotEmpty())
    <div class="card-merp-modern">
        <h5 class="p-4 pb-0 mb-3" style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-briefcase-fill {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}" style="color: #17a2b8;"></i>
            {{ app()->getLocale() === 'ar' ? 'المناصب' : 'Positions' }}
        </h5>
        <div class="p-4 pt-0">
            <div class="d-flex flex-wrap gap-2">
                @foreach($department->positions as $pos)
                <span class="badge bg-light text-dark border px-3 py-2">{{ $pos->title ?? $pos->name ?? $pos->code }}</span>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
