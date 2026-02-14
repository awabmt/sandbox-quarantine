@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'عرض المنصب' : 'View Position')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <a href="{{ route('modules.hr.positions') }}" class="btn btn-merp-outline btn-sm">
            <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }} {{ app()->getLocale() === 'ar' ? 'ms-1' : 'me-1' }}"></i>
            {{ app()->getLocale() === 'ar' ? 'العودة للمناصب' : 'Back to Positions' }}
        </a>
        <a href="{{ route('modules.hr.positions.edit', $position->id) }}" class="btn btn-merp btn-sm">
            <i class="bi bi-pencil-square {{ app()->getLocale() === 'ar' ? 'ms-1' : 'me-1' }}"></i>
            {{ app()->getLocale() === 'ar' ? 'تعديل' : 'Edit' }}
        </a>
    </div>

    <div class="card-merp-modern mb-4">
        <div class="p-4">
            <div class="d-flex flex-wrap align-items-start gap-4 mb-4">
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 72px; height: 72px; background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%); color: white; font-size: 2rem;">
                    <i class="bi bi-briefcase-fill"></i>
                </div>
                <div class="flex-grow-1">
                    <h2 class="mb-2" style="color: #1e3a5f; font-weight: 800;">{{ $position->title ?? 'N/A' }}</h2>
                    @if($position->code)
                    <span class="badge bg-light text-dark border">{{ app()->getLocale() === 'ar' ? 'كود:' : 'Code:' }} {{ $position->code }}</span>
                    @endif
                    <span class="badge {{ $position->is_active ? 'bg-success' : 'bg-secondary' }} ms-1">
                        {{ $position->is_active ? (app()->getLocale() === 'ar' ? 'نشط' : 'Active') : (app()->getLocale() === 'ar' ? 'غير نشط' : 'Inactive') }}
                    </span>
                </div>
            </div>

            <div class="row g-3">
                @if($position->department && $position->department->name)
                <div class="col-md-6">
                    <p class="text-muted small mb-1">{{ app()->getLocale() === 'ar' ? 'القسم' : 'Department' }}</p>
                    <p class="mb-0 fw-bold" style="color: #1e3a5f;">
                        <i class="bi bi-building {{ app()->getLocale() === 'ar' ? 'ms-1' : 'me-1' }}" style="color: #17a2b8;"></i>
                        {{ $position->department->name }}
                    </p>
                </div>
                @endif
                @if(!empty($position->min_salary) || !empty($position->max_salary))
                <div class="col-md-6">
                    <p class="text-muted small mb-1">{{ app()->getLocale() === 'ar' ? 'نطاق الراتب' : 'Salary Range' }}</p>
                    <p class="mb-0 fw-bold" style="color: #1e3a5f;">
                        <i class="bi bi-currency-dollar {{ app()->getLocale() === 'ar' ? 'ms-1' : 'me-1' }}" style="color: #17a2b8;"></i>
                        @if(!empty($position->min_salary) && !empty($position->max_salary))
                            {{ number_format((float)$position->min_salary, 2) }} - {{ number_format((float)$position->max_salary, 2) }} {{ app()->getLocale() === 'ar' ? 'ريال' : 'SAR' }}
                        @elseif(!empty($position->min_salary))
                            {{ app()->getLocale() === 'ar' ? 'من' : 'From' }} {{ number_format((float)$position->min_salary, 2) }} {{ app()->getLocale() === 'ar' ? 'ريال' : 'SAR' }}
                        @else
                            {{ app()->getLocale() === 'ar' ? 'حتى' : 'Up to' }} {{ number_format((float)$position->max_salary, 2) }} {{ app()->getLocale() === 'ar' ? 'ريال' : 'SAR' }}
                        @endif
                    </p>
                </div>
                @endif
            </div>

            @if(!empty($position->description))
            <hr class="my-4">
            <p class="text-muted small mb-1">{{ app()->getLocale() === 'ar' ? 'الوصف' : 'Description' }}</p>
            <p class="mb-0">{!! nl2br(e($position->description)) !!}</p>
            @endif
        </div>
    </div>

    {{-- Employees in this position --}}
    <div class="card-merp-modern">
        <h5 class="p-4 pb-0 mb-3" style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-people-fill {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}" style="color: #17a2b8;"></i>
            {{ app()->getLocale() === 'ar' ? 'الموظفين في هذا المنصب' : 'Employees in this Position' }}
            <span class="badge bg-primary ms-1">{{ $position->employees_count ?? 0 }}</span>
        </h5>
        <div class="p-4 pt-0">
            @if(($position->employees ?? collect())->isEmpty())
            <p class="text-muted mb-0">{{ app()->getLocale() === 'ar' ? 'لا يوجد موظفين في هذا المنصب' : 'No employees in this position' }}</p>
            @else
            <div class="row g-3">
                @foreach($position->employees as $emp)
                <div class="col-md-6 col-lg-4">
                    <div class="card-merp-modern p-3 d-flex align-items-center gap-3">
                        <div class="rounded-circle flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: linear-gradient(135deg, #17a2b8 0%, #2563eb 100%); color: white; font-weight: 800; font-size: 1rem;">
                            {{ strtoupper(mb_substr($emp->full_name ?? $emp->first_name ?? 'N', 0, 1)) }}
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <h6 class="mb-0 fw-bold" style="color: #1e3a5f; font-size: 0.95rem;">{{ $emp->full_name ?? ($emp->first_name . ' ' . $emp->last_name) }}</h6>
                            <p class="mb-0 small text-muted">{{ $emp->department->name ?? 'N/A' }}</p>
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
</div>
@endsection
