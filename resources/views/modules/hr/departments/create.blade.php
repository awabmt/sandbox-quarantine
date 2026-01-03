@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'إضافة قسم جديد' : 'Add New Department')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-building-fill-add me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'إضافة قسم جديد' : 'Add New Department' }}
        </h2>
        <p class="text-muted">{{ app()->getLocale() === 'ar' ? 'أدخل معلومات القسم الجديد' : 'Enter new department information' }}</p>
    </div>

    <form action="{{ route('modules.hr.departments.store') }}" method="POST">
        @csrf
        
        <div class="card-merp-modern mb-4">
            <h5 class="section-title-modern mb-4">
                <i class="bi bi-info-circle me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'معلومات القسم' : 'Department Information' }}
            </h5>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold required">
                        {{ app()->getLocale() === 'ar' ? 'اسم القسم' : 'Department Name' }}
                    </label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name') }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        {{ app()->getLocale() === 'ar' ? 'الكود' : 'Code' }}
                    </label>
                    <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" 
                           value="{{ old('code') }}" placeholder="{{ app()->getLocale() === 'ar' ? 'اتركه فارغاً للإنشاء التلقائي' : 'Leave empty for auto-generation' }}">
                    @error('code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        {{ app()->getLocale() === 'ar' ? 'سيتم إنشاء الكود تلقائياً من أول 3 أحرف من الاسم إذا ترك فارغاً' : 'Code will be auto-generated from first 3 letters if left empty' }}
                    </small>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        {{ app()->getLocale() === 'ar' ? 'القسم الأب' : 'Parent Department' }}
                    </label>
                    <select name="parent_id" class="form-select @error('parent_id') is-invalid @enderror">
                        <option value="">{{ app()->getLocale() === 'ar' ? 'لا يوجد (قسم رئيسي)' : 'None (Main Department)' }}</option>
                        @foreach($departments ?? [] as $dept)
                        <option value="{{ $dept->id }}" {{ old('parent_id') == $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('parent_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        {{ app()->getLocale() === 'ar' ? 'مدير القسم' : 'Department Manager' }}
                    </label>
                    <select name="manager_id" class="form-select @error('manager_id') is-invalid @enderror">
                        <option value="">{{ app()->getLocale() === 'ar' ? 'اختر المدير' : 'Select Manager' }}</option>
                        @foreach($employees ?? [] as $employee)
                        <option value="{{ $employee->id }}" {{ old('manager_id') == $employee->id ? 'selected' : '' }}>
                            {{ $employee->full_name ?? ($employee->first_name . ' ' . $employee->last_name) }}
                        </option>
                        @endforeach
                    </select>
                    @error('manager_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        {{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني' : 'Email' }}
                    </label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                           value="{{ old('email') }}">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        {{ app()->getLocale() === 'ar' ? 'الهاتف' : 'Phone' }}
                    </label>
                    <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                           value="{{ old('phone') }}">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold required">
                        {{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}
                    </label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'ar' ? 'نشط' : 'Active' }}
                        </option>
                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'ar' ? 'غير نشط' : 'Inactive' }}
                        </option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">
                        {{ app()->getLocale() === 'ar' ? 'الوصف' : 'Description' }}
                    </label>
                    <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="d-flex gap-3 justify-content-end">
            <a href="{{ route('modules.hr.departments') }}" class="btn btn-secondary px-4">
                <i class="bi bi-x-circle me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}
            </a>
            <button type="submit" class="btn btn-merp px-4">
                <i class="bi bi-check-circle me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'حفظ القسم' : 'Save Department' }}
            </button>
        </div>
    </form>
</div>

<style>
.required::after {
    content: " *";
    color: #ef4444;
}

.section-title-modern {
    color: #1e3a5f;
    font-weight: 800;
    font-size: 1.25rem;
    padding-bottom: 15px;
    border-bottom: 2px solid #f0f0f0;
}
</style>
@endsection




