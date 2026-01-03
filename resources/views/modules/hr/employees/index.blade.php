@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'الموظفين' : 'Employees')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-people-fill me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'قائمة الموظفين' : 'Employees List' }}
        </h2>
        <a href="{{ route('modules.hr.employees.create') }}" class="btn btn-merp">
            <i class="bi bi-plus-circle me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'إضافة موظف جديد' : 'Add New Employee' }}
        </a>
    </div>

    {{-- Filters --}}
    <div class="card-merp-modern mb-4">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'البحث' : 'Search' }}</label>
                <input type="text" class="form-control" placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث بالاسم أو الرقم' : 'Search by name or ID' }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'القسم' : 'Department' }}</label>
                <select class="form-select">
                    <option>{{ app()->getLocale() === 'ar' ? 'جميع الأقسام' : 'All Departments' }}</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</label>
                <select class="form-select">
                    <option>{{ app()->getLocale() === 'ar' ? 'الكل' : 'All' }}</option>
                    <option>{{ app()->getLocale() === 'ar' ? 'نشط' : 'Active' }}</option>
                    <option>{{ app()->getLocale() === 'ar' ? 'غير نشط' : 'Inactive' }}</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button class="btn btn-merp w-100">
                    <i class="bi bi-search me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'بحث' : 'Search' }}
                </button>
            </div>
        </div>
    </div>

    {{-- Employees Table --}}
    <div class="card-merp-modern">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead style="background: linear-gradient(135deg, rgba(23, 162, 184, 0.1) 0%, rgba(37, 99, 235, 0.1) 100%);">
                    <tr>
                        <th style="font-weight: 800; color: #1e3a5f;">#</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الاسم' : 'Name' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'رقم الموظف' : 'Employee ID' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'القسم' : 'Department' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'المنصب' : 'Position' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني' : 'Email' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الهاتف' : 'Phone' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الإجراءات' : 'Actions' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $employee)
                    <tr>
                        <td>{{ $employee->id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle" style="width: 35px; height: 35px; font-size: 0.9rem;">
                                    {{ substr($employee->full_name ?? $employee->first_name ?? 'N', 0, 1) }}
                                </div>
                                <strong>{{ $employee->full_name ?? ($employee->first_name . ' ' . $employee->last_name) ?? 'N/A' }}</strong>
                            </div>
                        </td>
                        <td><code>{{ $employee->employee_number ?? 'N/A' }}</code></td>
                        <td>{{ $employee->department->name ?? 'N/A' }}</td>
                        <td>{{ $employee->position->name ?? 'N/A' }}</td>
                        <td>{{ $employee->email ?? 'N/A' }}</td>
                        <td>{{ $employee->phone ?? 'N/A' }}</td>
                        <td>
                            <span class="badge {{ ($employee->is_active ?? false) ? 'bg-success' : 'bg-secondary' }}">
                                {{ app()->getLocale() === 'ar' ? (($employee->is_active ?? false) ? 'نشط' : 'غير نشط') : (($employee->is_active ?? false) ? 'Active' : 'Inactive') }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('modules.hr.employees.edit', $employee->id) }}" class="btn btn-outline-primary" title="{{ app()->getLocale() === 'ar' ? 'تعديل' : 'Edit' }}">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if(!$employee->user_id)
                                    <a href="{{ route('modules.hr.employees.create-password', $employee->id) }}" class="btn btn-outline-success" title="{{ app()->getLocale() === 'ar' ? 'إنشاء كلمة مرور' : 'Create Password' }}">
                                        <i class="bi bi-key"></i>
                                    </a>
                                @else
                                    <a href="{{ route('modules.hr.employees.create-password', $employee->id) }}" class="btn btn-outline-warning" title="{{ app()->getLocale() === 'ar' ? 'إعادة تعيين كلمة المرور' : 'Reset Password' }}">
                                        <i class="bi bi-arrow-clockwise"></i>
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: #94a3b8;"></i>
                            <p class="mt-3 text-muted">
                                {{ app()->getLocale() === 'ar' ? 'لا يوجد موظفين مسجلين' : 'No employees found' }}
                            </p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($employees->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $employees->links() }}
        </div>
        @endif
    </div>
</div>
@endsection




