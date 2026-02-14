@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'إضافة عقد جديد' : 'Add New Contract')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-file-earmark-text-fill me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'إضافة عقد جديد' : 'Add New Contract' }}
        </h2>
        <p class="text-muted">{{ app()->getLocale() === 'ar' ? 'أدخل بيانات العقد الجديد' : 'Enter new contract information' }}</p>
    </div>

    <form action="{{ route('modules.hr.contracts.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        {{-- Contract Information --}}
        <div class="card-merp-modern mb-4">
            <h5 class="section-title-modern mb-4">
                <i class="bi bi-info-circle me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'معلومات العقد' : 'Contract Information' }}
            </h5>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold required">
                        {{ app()->getLocale() === 'ar' ? 'الموظف' : 'Employee' }}
                    </label>
                    <select name="employee_id" class="form-select @error('employee_id') is-invalid @enderror" required>
                        <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الموظف' : 'Select Employee' }}</option>
                        @foreach($employees ?? [] as $employee)
                        <option value="{{ $employee->id }}" {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                            {{ $employee->full_name ?? ($employee->first_name . ' ' . $employee->last_name) }} - {{ $employee->employee_number }}
                        </option>
                        @endforeach
                    </select>
                    @error('employee_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        {{ app()->getLocale() === 'ar' ? 'رقم العقد' : 'Contract Number' }}
                    </label>
                    <input type="text" name="contract_number" class="form-control @error('contract_number') is-invalid @enderror" 
                           value="{{ old('contract_number') }}" placeholder="{{ app()->getLocale() === 'ar' ? 'اتركه فارغاً للإنشاء التلقائي' : 'Leave empty for auto-generation' }}">
                    @error('contract_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        {{ app()->getLocale() === 'ar' ? 'سيتم إنشاء رقم العقد تلقائياً إذا ترك فارغاً' : 'Contract number will be auto-generated if left empty' }}
                    </small>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold required">
                        {{ app()->getLocale() === 'ar' ? 'نوع العقد' : 'Contract Type' }}
                    </label>
                    <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                        <option value="">{{ app()->getLocale() === 'ar' ? 'اختر النوع' : 'Select Type' }}</option>
                        <option value="permanent" {{ old('type') == 'permanent' ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'ar' ? 'دائم' : 'Permanent' }}
                        </option>
                        <option value="fixed_term" {{ old('type') == 'fixed_term' ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'ar' ? 'محدد المدة' : 'Fixed Term' }}
                        </option>
                        <option value="temporary" {{ old('type') == 'temporary' ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'ar' ? 'مؤقت' : 'Temporary' }}
                        </option>
                        <option value="part_time" {{ old('type') == 'part_time' ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'ar' ? 'دوام جزئي' : 'Part Time' }}
                        </option>
                    </select>
                    @error('type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold required">
                        {{ app()->getLocale() === 'ar' ? 'المنصب' : 'Position' }}
                    </label>
                    <select name="position_id" class="form-select @error('position_id') is-invalid @enderror" required>
                        <option value="">{{ app()->getLocale() === 'ar' ? 'اختر المنصب' : 'Select Position' }}</option>
                        @foreach($positions ?? [] as $position)
                        <option value="{{ $position->id }}" {{ old('position_id') == $position->id ? 'selected' : '' }}>
                            {{ $position->title ?? $position->name ?? $position->code ?? $position->id }}
                            @if($position->department && $position->department->name)
                                — {{ $position->department->name }}
                            @endif
                        </option>
                        @endforeach
                    </select>
                    @error('position_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold required">
                        {{ app()->getLocale() === 'ar' ? 'تاريخ البداية' : 'Start Date' }}
                    </label>
                    <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror" 
                           value="{{ old('start_date') }}" required>
                    @error('start_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        {{ app()->getLocale() === 'ar' ? 'تاريخ النهاية' : 'End Date' }}
                    </label>
                    <input type="date" name="end_date" class="form-control @error('end_date') is-invalid @enderror" 
                           value="{{ old('end_date') }}">
                    @error('end_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'اتركه فارغاً للعقود الدائمة' : 'Leave empty for permanent contracts' }}</small>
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
                        {{ app()->getLocale() === 'ar' ? 'البدلات' : 'Allowances' }}
                    </label>
                    <input type="number" step="0.01" name="allowances" class="form-control @error('allowances') is-invalid @enderror" 
                           value="{{ old('allowances', 0) }}">
                    @error('allowances')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold required">
                        {{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}
                    </label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'ar' ? 'مسودة' : 'Draft' }}
                        </option>
                        <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'ar' ? 'نشط' : 'Active' }}
                        </option>
                        <option value="expired" {{ old('status') == 'expired' ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'ar' ? 'منتهي' : 'Expired' }}
                        </option>
                        <option value="terminated" {{ old('status') == 'terminated' ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'ar' ? 'ملغي' : 'Terminated' }}
                        </option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">
                        {{ app()->getLocale() === 'ar' ? 'الشروط والأحكام' : 'Terms & Conditions' }}
                    </label>
                    <textarea name="terms" rows="4" class="form-control @error('terms') is-invalid @enderror">{{ old('terms') }}</textarea>
                    @error('terms')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">
                        {{ app()->getLocale() === 'ar' ? 'ملاحظات' : 'Notes' }}
                    </label>
                    <textarea name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        {{ app()->getLocale() === 'ar' ? 'رفع ملف العقد' : 'Upload Contract File' }}
                    </label>
                    <input type="file" name="contract_file" class="form-control @error('contract_file') is-invalid @enderror" accept=".pdf,.doc,.docx">
                    @error('contract_file')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'PDF, DOC, DOCX (حد أقصى 5MB)' : 'PDF, DOC, DOCX (Max 5MB)' }}</small>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="d-flex gap-3 justify-content-end">
            <a href="{{ route('modules.hr.contracts') }}" class="btn btn-secondary px-4">
                <i class="bi bi-x-circle me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}
            </a>
            <button type="submit" class="btn btn-merp px-4">
                <i class="bi bi-check-circle me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'حفظ العقد' : 'Save Contract' }}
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




