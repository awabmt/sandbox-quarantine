@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'الموظفين' : 'Employees')

@section('content')
<div class="container-fluid py-4">
    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-people-fill me-2" style="color: #17a2b8;"></i>
            {{ app()->getLocale() === 'ar' ? 'قائمة الموظفين' : 'Employees List' }}
        </h2>
        <a href="{{ route('modules.hr.employees.create') }}" class="btn btn-merp">
            <i class="bi bi-plus-circle me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'إضافة موظف' : 'Add Employee' }}
        </a>
    </div>

    {{-- Statistics --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card-merp-modern text-center">
                <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #17a2b8 0%, #2563eb 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.8rem; margin: 0 auto 1rem;">
                    <i class="bi bi-people-fill"></i>
                </div>
                <h3 class="mb-1" style="color: #1e3a5f; font-weight: 800;">{{ $employees->total() }}</h3>
                <p class="text-muted mb-0">{{ app()->getLocale() === 'ar' ? 'إجمالي الموظفين' : 'Total Employees' }}</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-merp-modern text-center">
                <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.8rem; margin: 0 auto 1rem;">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <h3 class="mb-1" style="color: #1e3a5f; font-weight: 800;">{{ $employees->where('is_active', true)->count() }}</h3>
                <p class="text-muted mb-0">{{ app()->getLocale() === 'ar' ? 'موظف نشط' : 'Active' }}</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-merp-modern text-center">
                <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.8rem; margin: 0 auto 1rem;">
                    <i class="bi bi-person-check-fill"></i>
                </div>
                <h3 class="mb-1" style="color: #1e3a5f; font-weight: 800;">{{ $employees->where('user_id', '!=', null)->count() }}</h3>
                <p class="text-muted mb-0">{{ app()->getLocale() === 'ar' ? 'حسابات مرتبطة' : 'Linked Accounts' }}</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-merp-modern text-center">
                <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.8rem; margin: 0 auto 1rem;">
                    <i class="bi bi-building-fill"></i>
                </div>
                <h3 class="mb-1" style="color: #1e3a5f; font-weight: 800;">{{ ($departments ?? collect())->count() }}</h3>
                <p class="text-muted mb-0">{{ app()->getLocale() === 'ar' ? 'الأقسام' : 'Departments' }}</p>
            </div>
        </div>
    </div>

    {{-- Search & Filters --}}
    <div class="card-merp-modern mb-4">
        <form method="GET" action="{{ route('modules.hr.employees') }}" id="searchForm">
            <div class="row g-3">
                <div class="col-md-5">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-search me-1" style="color: #17a2b8;"></i>
                        {{ app()->getLocale() === 'ar' ? 'البحث' : 'Search' }}
                    </label>
                    <input type="text" name="search" class="form-control" 
                           value="{{ request('search') }}"
                           placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث عن موظف...' : 'Search for employee...' }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-building me-1" style="color: #17a2b8;"></i>
                        {{ app()->getLocale() === 'ar' ? 'القسم' : 'Department' }}
                    </label>
                    <select name="department_id" class="form-select">
                        <option value="">{{ app()->getLocale() === 'ar' ? 'جميع الأقسام' : 'All Departments' }}</option>
                        @foreach($departments ?? [] as $dept)
                        <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-toggle-on me-1" style="color: #17a2b8;"></i>
                        {{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}
                    </label>
                    <select name="status" class="form-select">
                        <option value="">{{ app()->getLocale() === 'ar' ? 'الكل' : 'All' }}</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'ar' ? 'نشط' : 'Active' }}
                        </option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'ar' ? 'غير نشط' : 'Inactive' }}
                        </option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-merp w-100">
                        <i class="bi bi-funnel-fill me-2"></i>
                        {{ app()->getLocale() === 'ar' ? 'بحث' : 'Search' }}
                    </button>
                </div>
            </div>
            @if(request()->hasAny(['search', 'department_id', 'status']))
            <div class="mt-3">
                <a href="{{ route('modules.hr.employees') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-x-circle me-1"></i>
                    {{ app()->getLocale() === 'ar' ? 'إعادة تعيين' : 'Reset' }}
                </a>
            </div>
            @endif
        </form>
    </div>

    {{-- Employees Grid --}}
    <div class="row g-4">
        @forelse($employees as $employee)
        <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="card-merp-modern h-100">
                {{-- Card Header --}}
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #17a2b8 0%, #2563eb 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.8rem; font-weight: 900;">
                        {{ strtoupper(substr($employee->full_name ?? $employee->first_name ?? 'N', 0, 1)) }}
                    </div>
                    <div>
                        @if($employee->user_id)
                        <span class="badge bg-success mb-1">
                            <i class="bi bi-link-45deg"></i> {{ app()->getLocale() === 'ar' ? 'مرتبط' : 'Linked' }}
                        </span>
                        @endif
                        <span class="badge {{ ($employee->is_active ?? false) ? 'bg-success' : 'bg-secondary' }}">
                            {{ app()->getLocale() === 'ar' ? (($employee->is_active ?? false) ? 'نشط' : 'غير نشط') : (($employee->is_active ?? false) ? 'Active' : 'Inactive') }}
                        </span>
                    </div>
                </div>
                
                <h5 class="mb-2" style="color: #1e3a5f; font-weight: 800;">{{ $employee->full_name ?? ($employee->first_name . ' ' . $employee->last_name) ?? 'N/A' }}</h5>
                <p class="text-muted small mb-3">
                    <i class="bi bi-hash"></i> {{ $employee->employee_number ?? 'N/A' }}
                </p>
                
                <div class="mb-3">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-briefcase-fill" style="color: #17a2b8;"></i>
                        <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'الوظيفة' : 'Position' }}:</small>
                        <strong style="color: #1e3a5f; font-size: 0.9rem;">{{ $employee->position->title ?? 'N/A' }}</strong>
                    </div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-building-fill" style="color: #2563eb;"></i>
                        <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'القسم' : 'Department' }}:</small>
                        <strong style="color: #1e3a5f; font-size: 0.9rem;">{{ $employee->department->name ?? 'N/A' }}</strong>
                    </div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-envelope-fill" style="color: #6366f1;"></i>
                        <a href="mailto:{{ $employee->email }}" class="text-decoration-none" style="color: #17a2b8; font-size: 0.85rem;">{{ Str::limit($employee->email ?? 'N/A', 20) }}</a>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-telephone-fill" style="color: #10b981;"></i>
                        <a href="tel:{{ $employee->phone }}" class="text-decoration-none" style="color: #17a2b8; font-size: 0.85rem;">{{ $employee->phone ?? 'N/A' }}</a>
                    </div>
                </div>
                
                <div class="d-flex gap-2">
                    <a href="{{ route('modules.hr.employees.edit', $employee->id) }}" class="btn btn-merp-outline btn-sm flex-grow-1">
                        <i class="bi bi-pencil-square me-1"></i>
                        {{ app()->getLocale() === 'ar' ? 'تعديل' : 'Edit' }}
                    </a>
                    @if(!$employee->user_id)
                    <a href="{{ route('modules.hr.employees.create-password', $employee->id) }}" class="btn btn-merp-outline btn-sm" title="{{ app()->getLocale() === 'ar' ? 'إنشاء كلمة مرور' : 'Create Password' }}">
                        <i class="bi bi-key-fill"></i>
                    </a>
                    @else
                    <a href="{{ route('modules.hr.employees.create-password', $employee->id) }}" class="btn btn-merp-outline btn-sm" title="{{ app()->getLocale() === 'ar' ? 'إعادة تعيين' : 'Reset Password' }}">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card-merp-modern text-center py-5">
                <i class="bi bi-inbox" style="font-size: 4rem; color: #94a3b8;"></i>
                <h5 class="mt-3" style="color: #1e3a5f; font-weight: 800;">
                    {{ app()->getLocale() === 'ar' ? 'لا توجد نتائج' : 'No Results Found' }}
                </h5>
                <p class="text-muted">
                    {{ app()->getLocale() === 'ar' ? 'لم يتم العثور على أي موظفين' : 'No employees found' }}
                </p>
                @if(request()->hasAny(['search', 'department_id', 'status']))
                <a href="{{ route('modules.hr.employees') }}" class="btn btn-merp mt-3">
                    <i class="bi bi-arrow-counterclockwise me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'إعادة تعيين البحث' : 'Reset Search' }}
                </a>
                @endif
            </div>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($employees->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $employees->links() }}
    </div>
    @endif
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('searchForm');
        const selects = form.querySelectorAll('select');
        
        selects.forEach(select => {
            select.addEventListener('change', () => form.submit());
        });
    });
</script>
@endpush
@endsection
