@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'إضافة موظف جديد' : 'Add New Employee')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-person-plus-fill me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'إضافة موظف جديد' : 'Add New Employee' }}
        </h2>
        <p class="text-muted">{{ app()->getLocale() === 'ar' ? 'أدخل بيانات الموظف الجديد' : 'Enter new employee information' }}</p>
    </div>

    <form action="{{ route('modules.hr.employees.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        {{-- Basic Information --}}
        <div class="card-merp-modern mb-4">
            <h5 class="section-title-modern mb-4">
                <i class="bi bi-person-badge me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'المعلومات الأساسية' : 'Basic Information' }}
            </h5>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold required">
                        {{ app()->getLocale() === 'ar' ? 'الاسم الكامل' : 'Full Name' }}
                    </label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name') }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        {{ app()->getLocale() === 'ar' ? 'رقم الموظف' : 'Employee Number' }}
                    </label>
                    <input type="text" name="employee_number" class="form-control @error('employee_number') is-invalid @enderror" 
                           value="{{ old('employee_number') }}" 
                           placeholder="{{ app()->getLocale() === 'ar' ? 'اتركه فارغاً للتوليد التلقائي' : 'Leave empty for auto-generation' }}">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        {{ app()->getLocale() === 'ar' ? 'اتركه فارغاً وسيتم إنشاء رقم الموظف تلقائياً' : 'Leave empty and employee number will be auto-generated' }}
                    </small>
                    @error('employee_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold required">
                        {{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني' : 'Email' }}
                    </label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                           value="{{ old('email') }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold required">
                        {{ app()->getLocale() === 'ar' ? 'رقم الهاتف' : 'Phone Number' }}
                    </label>
                    <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                           value="{{ old('phone') }}" required>
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold required">
                        {{ app()->getLocale() === 'ar' ? 'تاريخ الميلاد' : 'Date of Birth' }}
                    </label>
                    <input type="date" name="date_of_birth" class="form-control @error('date_of_birth') is-invalid @enderror" 
                           value="{{ old('date_of_birth') }}" required>
                    @error('date_of_birth')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold required">
                        {{ app()->getLocale() === 'ar' ? 'الجنس' : 'Gender' }}
                    </label>
                    <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                        <option value="">{{ app()->getLocale() === 'ar' ? 'اختر' : 'Select' }}</option>
                        <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'ar' ? 'ذكر' : 'Male' }}
                        </option>
                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'ar' ? 'أنثى' : 'Female' }}
                        </option>
                    </select>
                    @error('gender')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        {{ app()->getLocale() === 'ar' ? 'رقم الهوية/الإقامة' : 'National ID/Iqama' }}
                    </label>
                    <input type="text" name="national_id" class="form-control @error('national_id') is-invalid @enderror" 
                           value="{{ old('national_id') }}">
                    @error('national_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        {{ app()->getLocale() === 'ar' ? 'الجنسية' : 'Nationality' }}
                    </label>
                    <input type="text" name="nationality" class="form-control @error('nationality') is-invalid @enderror" 
                           value="{{ old('nationality') }}">
                    @error('nationality')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">
                        {{ app()->getLocale() === 'ar' ? 'العنوان' : 'Address' }}
                    </label>
                    <textarea name="address" rows="2" class="form-control @error('address') is-invalid @enderror">{{ old('address') }}</textarea>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Job Information --}}
        <div class="card-merp-modern mb-4">
            <h5 class="section-title-modern mb-4">
                <i class="bi bi-briefcase me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'معلومات الوظيفة' : 'Job Information' }}
            </h5>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold required">
                        {{ app()->getLocale() === 'ar' ? 'القسم' : 'Department' }}
                    </label>
                    <select name="department_id" class="form-select @error('department_id') is-invalid @enderror" required>
                        <option value="">{{ app()->getLocale() === 'ar' ? 'اختر القسم' : 'Select Department' }}</option>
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
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label fw-semibold required mb-0">
                            {{ app()->getLocale() === 'ar' ? 'المنصب' : 'Position' }}
                        </label>
                        <a href="{{ route('modules.hr.positions.create') }}" 
                           class="btn btn-sm btn-merp-outline" 
                           style="font-size: 0.75rem; padding: 4px 12px;"
                           title="{{ app()->getLocale() === 'ar' ? 'إضافة منصب جديد' : 'Add New Position' }}">
                            <i class="bi bi-plus-circle me-1"></i>
                            {{ app()->getLocale() === 'ar' ? 'إضافة' : 'Add' }}
                        </a>
                    </div>
                    <select name="position_id" class="form-select @error('position_id') is-invalid @enderror" required>
                        <option value="">{{ app()->getLocale() === 'ar' ? 'اختر المنصب' : 'Select Position' }}</option>
                        @forelse($positions ?? [] as $position)
                        <option value="{{ $position->id }}" {{ old('position_id') == $position->id ? 'selected' : '' }}>
                            {{ $position->title ?? $position->name }}
                        </option>
                        @empty
                        <option value="" disabled>
                            {{ app()->getLocale() === 'ar' ? 'لا توجد مناصب متاحة - اضغط إضافة لإنشاء منصب جديد' : 'No positions available - Click Add to create new position' }}
                        </option>
                        @endforelse
                    </select>
                    @error('position_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @if(($positions ?? [])->isEmpty())
                    <small class="text-muted d-block mt-1">
                        <i class="bi bi-info-circle me-1"></i>
                        {{ app()->getLocale() === 'ar' ? 'يجب إنشاء منصب واحد على الأقل قبل إضافة موظف' : 'You must create at least one position before adding an employee' }}
                    </small>
                    @endif
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold required">
                        {{ app()->getLocale() === 'ar' ? 'تاريخ التوظيف' : 'Hire Date' }}
                    </label>
                    <input type="date" name="hire_date" class="form-control @error('hire_date') is-invalid @enderror" 
                           value="{{ old('hire_date') }}" required>
                    @error('hire_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold required">
                        {{ app()->getLocale() === 'ar' ? 'الراتب الأساسي' : 'Basic Salary' }}
                    </label>
                    <input type="number" step="0.01" name="basic_salary" class="form-control @error('basic_salary') is-invalid @enderror" 
                           value="{{ old('basic_salary') }}" required>
                    @error('basic_salary')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        {{ app()->getLocale() === 'ar' ? 'بدل السكن' : 'Housing Allowance' }}
                    </label>
                    <input type="number" step="0.01" name="housing_allowance" class="form-control @error('housing_allowance') is-invalid @enderror" 
                           value="{{ old('housing_allowance', 0) }}">
                    @error('housing_allowance')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        {{ app()->getLocale() === 'ar' ? 'بدل المواصلات' : 'Transportation Allowance' }}
                    </label>
                    <input type="number" step="0.01" name="transportation_allowance" class="form-control @error('transportation_allowance') is-invalid @enderror" 
                           value="{{ old('transportation_allowance', 0) }}">
                    @error('transportation_allowance')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Bank Information --}}
        <div class="card-merp-modern mb-4">
            <h5 class="section-title-modern mb-4">
                <i class="bi bi-bank me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'المعلومات المصرفية' : 'Bank Information' }}
            </h5>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        {{ app()->getLocale() === 'ar' ? 'اسم البنك' : 'Bank Name' }}
                    </label>
                    <input type="text" name="bank_name" class="form-control @error('bank_name') is-invalid @enderror" 
                           value="{{ old('bank_name') }}" placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: الراجحي، الأهلي، ساب' : 'e.g. Al Rajhi, Al Ahli, SABB' }}">
                    @error('bank_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        {{ app()->getLocale() === 'ar' ? 'رقم الحساب البنكي' : 'Bank Account Number' }}
                    </label>
                    <input type="text" name="bank_account_number" class="form-control @error('bank_account_number') is-invalid @enderror" 
                           value="{{ old('bank_account_number') }}">
                    @error('bank_account_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        {{ app()->getLocale() === 'ar' ? 'رقم الآيبان (IBAN)' : 'IBAN Number' }}
                    </label>
                    <input type="text" name="iban" class="form-control @error('iban') is-invalid @enderror" 
                           value="{{ old('iban') }}" placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: SA1234567890123456789012' : 'e.g. SA1234567890123456789012' }}" 
                           maxlength="34" style="text-transform: uppercase;">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        {{ app()->getLocale() === 'ar' ? 'رقم الآيبان يتكون من 24 رقم يبدأ بـ SA' : 'IBAN consists of 24 digits starting with SA' }}
                    </small>
                    @error('iban')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Job Information (Status) --}}
        <div class="card-merp-modern mb-4">
            <h5 class="section-title-modern mb-4">
                <i class="bi bi-info-circle me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'حالة الموظف' : 'Employee Status' }}
            </h5>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold required">
                        {{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}
                    </label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>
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
            </div>
        </div>

        {{-- Actions --}}
        <div class="d-flex gap-3 justify-content-end">
            <a href="{{ route('modules.hr.employees') }}" class="btn btn-secondary px-4">
                <i class="bi bi-x-circle me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}
            </a>
            <button type="submit" class="btn btn-merp px-4">
                <i class="bi bi-check-circle me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'حفظ الموظف' : 'Save Employee' }}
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




