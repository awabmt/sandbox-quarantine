@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'تعديل القسم' : 'Edit Department')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <a href="{{ route('modules.hr.departments.show', $department->id) }}" class="btn btn-merp-outline btn-sm mb-2">
            <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }} {{ app()->getLocale() === 'ar' ? 'ms-1' : 'me-1' }}"></i>
            {{ app()->getLocale() === 'ar' ? 'العودة للقسم' : 'Back to Department' }}
        </a>
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-pencil-square {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}" style="color: #17a2b8;"></i>
            {{ app()->getLocale() === 'ar' ? 'تعديل القسم' : 'Edit Department' }}: {{ $department->name }}
        </h2>
    </div>

    <form action="{{ route('modules.hr.departments.update', $department->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card-merp-modern mb-4">
            <h5 class="section-title-modern mb-4">
                <i class="bi bi-info-circle {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
                {{ app()->getLocale() === 'ar' ? 'معلومات القسم' : 'Department Information' }}
            </h5>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold required">{{ app()->getLocale() === 'ar' ? 'اسم القسم' : 'Department Name' }}</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $department->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'الكود' : 'Code' }}</label>
                    <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $department->code) }}">
                    @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'مدير القسم' : 'Department Manager' }}</label>
                    <select name="manager_id" class="form-select @error('manager_id') is-invalid @enderror">
                        <option value="">{{ app()->getLocale() === 'ar' ? 'اختر المدير' : 'Select Manager' }}</option>
                        @foreach($employees ?? [] as $employee)
                        <option value="{{ $employee->id }}" {{ old('manager_id', $department->manager_id) == $employee->id ? 'selected' : '' }}>
                            {{ $employee->full_name ?? ($employee->first_name . ' ' . $employee->last_name) }}
                        </option>
                        @endforeach
                    </select>
                    @error('manager_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold required">{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="active" {{ old('status', $department->is_active ? 'active' : 'inactive') == 'active' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'نشط' : 'Active' }}</option>
                        <option value="inactive" {{ old('status', $department->is_active ? 'active' : 'inactive') == 'inactive' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'غير نشط' : 'Inactive' }}</option>
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'الوصف' : 'Description' }}</label>
                    <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $department->description) }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <div class="d-flex gap-3 justify-content-end">
            <a href="{{ route('modules.hr.departments.show', $department->id) }}" class="btn btn-secondary px-4">{{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}</a>
            <button type="submit" class="btn btn-merp px-4">
                <i class="bi bi-check-circle {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
                {{ app()->getLocale() === 'ar' ? 'حفظ التعديلات' : 'Save Changes' }}
            </button>
        </div>
    </form>
</div>

<style>
.required::after { content: " *"; color: #ef4444; }
.section-title-modern { color: #1e3a5f; font-weight: 800; font-size: 1.25rem; padding-bottom: 15px; border-bottom: 2px solid #f0f0f0; }
</style>
@endsection
