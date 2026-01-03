@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'تعديل طلب مقيم' : 'Edit Muqeem Request')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-pencil me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'تعديل طلب مقيم' : 'Edit Muqeem Request' }}
        </h2>
        <a href="{{ route('modules.hr.muqeem') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'رجوع' : 'Back' }}
        </a>
    </div>

    <div class="card-merp-modern">
        <form action="{{ route('modules.hr.muqeem.update', $muqeem->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'الموظف' : 'Employee' }} <span class="text-danger">*</span></label>
                        <select name="employee_id" class="form-select @error('employee_id') is-invalid @enderror" required>
                            <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الموظف' : 'Select Employee' }}</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" {{ old('employee_id', $muqeem->employee_id) == $emp->id ? 'selected' : '' }}>
                                    {{ $emp->full_name }} - {{ $emp->employee_number }}
                                </option>
                            @endforeach
                        </select>
                        @error('employee_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'نوع الطلب' : 'Request Type' }} <span class="text-danger">*</span></label>
                        <select name="type" class="form-select @error('type') is-invalid @enderror" required id="request_type">
                            <option value="">{{ app()->getLocale() === 'ar' ? 'اختر نوع الطلب' : 'Select Request Type' }}</option>
                            <option value="iqama_renewal" {{ old('type', $muqeem->type) == 'iqama_renewal' ? 'selected' : '' }}>
                                {{ app()->getLocale() === 'ar' ? 'تجديد الإقامة' : 'Iqama Renewal' }}
                            </option>
                            <option value="exit_reentry" {{ old('type', $muqeem->type) == 'exit_reentry' ? 'selected' : '' }}>
                                {{ app()->getLocale() === 'ar' ? 'إصدار/تجديد تأشيرة خروج وعودة' : 'Exit & Re-entry Visa' }}
                            </option>
                            <option value="final_exit" {{ old('type', $muqeem->type) == 'final_exit' ? 'selected' : '' }}>
                                {{ app()->getLocale() === 'ar' ? 'إصدار تأشيرة خروج نهائي' : 'Final Exit Visa' }}
                            </option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'رقم الإقامة' : 'Iqama Number' }} <span class="text-danger">*</span></label>
                        <input type="text" name="iqama_number" class="form-control @error('iqama_number') is-invalid @enderror" value="{{ old('iqama_number', $muqeem->iqama_number) }}" required>
                        @error('iqama_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'تاريخ انتهاء الإقامة الحالية' : 'Current Iqama Expiry Date' }}</label>
                        <input type="date" name="iqama_expiry_date" class="form-control @error('iqama_expiry_date') is-invalid @enderror" value="{{ old('iqama_expiry_date', $muqeem->iqama_expiry_date ? $muqeem->iqama_expiry_date->format('Y-m-d') : '') }}">
                        @error('iqama_expiry_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6" id="new_expiry_field" style="display: {{ old('type', $muqeem->type) == 'iqama_renewal' ? 'block' : 'none' }};">
                        <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'تاريخ انتهاء الإقامة الجديدة' : 'New Iqama Expiry Date' }}</label>
                        <input type="date" name="new_expiry_date" class="form-control @error('new_expiry_date') is-invalid @enderror" value="{{ old('new_expiry_date', $muqeem->new_expiry_date ? $muqeem->new_expiry_date->format('Y-m-d') : '') }}">
                        @error('new_expiry_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'لطلبات تجديد الإقامة فقط' : 'For iqama renewal requests only' }}</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'تاريخ الطلب' : 'Request Date' }} <span class="text-danger">*</span></label>
                        <input type="date" name="request_date" class="form-control @error('request_date') is-invalid @enderror" value="{{ old('request_date', $muqeem->request_date->format('Y-m-d')) }}" required>
                        @error('request_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'المستندات' : 'Documents' }}</label>
                        @if($muqeem->document_path)
                            <div class="mb-2">
                                <a href="{{ asset('storage/' . $muqeem->document_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-file-earmark-pdf me-1"></i>
                                    {{ app()->getLocale() === 'ar' ? 'عرض المستند الحالي' : 'View Current Document' }}
                                </a>
                            </div>
                        @endif
                        <input type="file" name="document" class="form-control @error('document') is-invalid @enderror" accept=".pdf,.jpg,.jpeg,.png">
                        <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'يمكن رفع ملف PDF أو صورة (حجم أقصى 5MB)' : 'PDF or image file (max 5MB)' }}</small>
                        @error('document')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'ملاحظات' : 'Notes' }}</label>
                        <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="3">{{ old('notes', $muqeem->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <button type="submit" class="btn btn-merp">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'حفظ التغييرات' : 'Save Changes' }}
                </button>
                <a href="{{ route('modules.hr.muqeem') }}" class="btn btn-outline-secondary">
                    {{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('request_type').addEventListener('change', function() {
        const newExpiryField = document.getElementById('new_expiry_field');
        if (this.value === 'iqama_renewal') {
            newExpiryField.style.display = 'block';
        } else {
            newExpiryField.style.display = 'none';
        }
    });
</script>
@endpush
@endsection

