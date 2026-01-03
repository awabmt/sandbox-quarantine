@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'إضافة منصب جديد' : 'Add New Position')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-briefcase-fill me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'إضافة منصب جديد' : 'Add New Position' }}
        </h2>
        <p class="text-muted">{{ app()->getLocale() === 'ar' ? 'أدخل معلومات المنصب الجديد' : 'Enter new position information' }}</p>
    </div>

    <form action="{{ route('modules.hr.positions.store') }}" method="POST">
        @csrf
        
        <div class="card-merp-modern mb-4">
            <h5 class="section-title-modern mb-4">
                <i class="bi bi-info-circle me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'معلومات المنصب' : 'Position Information' }}
            </h5>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold required">
                        {{ app()->getLocale() === 'ar' ? 'اسم المنصب' : 'Position Title' }}
                    </label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" 
                           value="{{ old('title') }}" required>
                    @error('title')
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
                        {{ app()->getLocale() === 'ar' ? 'القسم' : 'Department' }}
                    </label>
                    <select name="department_id" class="form-select @error('department_id') is-invalid @enderror">
                        <option value="">{{ app()->getLocale() === 'ar' ? 'اختر القسم (اختياري)' : 'Select Department (Optional)' }}</option>
                        @foreach($departments ?? [] as $dept)
                        <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('department_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        {{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}
                    </label>
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" 
                               {{ old('is_active', true) ? 'checked' : '' }} value="1">
                        <label class="form-check-label" for="is_active">
                            {{ app()->getLocale() === 'ar' ? 'نشط' : 'Active' }}
                        </label>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        {{ app()->getLocale() === 'ar' ? 'الحد الأدنى للراتب' : 'Minimum Salary' }}
                    </label>
                    <input type="number" step="0.01" name="min_salary" class="form-control @error('min_salary') is-invalid @enderror" 
                           value="{{ old('min_salary') }}" placeholder="0.00">
                    @error('min_salary')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        {{ app()->getLocale() === 'ar' ? 'الحد الأقصى للراتب' : 'Maximum Salary' }}
                    </label>
                    <input type="number" step="0.01" name="max_salary" class="form-control @error('max_salary') is-invalid @enderror" 
                           value="{{ old('max_salary') }}" placeholder="0.00">
                    @error('max_salary')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">
                        {{ app()->getLocale() === 'ar' ? 'الوصف' : 'Description' }}
                    </label>
                    <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror" 
                              placeholder="{{ app()->getLocale() === 'ar' ? 'أدخل وصفاً للمنصب...' : 'Enter position description...' }}">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="d-flex gap-3 justify-content-end">
            <a href="{{ route('modules.hr.positions') }}" class="btn btn-secondary px-4">
                <i class="bi bi-x-circle me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}
            </a>
            <button type="submit" class="btn btn-merp px-4">
                <i class="bi bi-check-circle me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'حفظ المنصب' : 'Save Position' }}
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



