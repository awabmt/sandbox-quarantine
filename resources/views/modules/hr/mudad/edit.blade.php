@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'تعديل سجل مدد' : 'Edit Mudad Record')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-pencil me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'تعديل سجل مدد' : 'Edit Mudad Record' }}
        </h2>
        <a href="{{ route('modules.hr.mudad') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'رجوع' : 'Back' }}
        </a>
    </div>

    <div class="card-merp-modern">
        <form action="{{ route('modules.hr.mudad.update', $mudad->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'الموظف' : 'Employee' }} <span class="text-danger">*</span></label>
                        <select name="employee_id" class="form-select @error('employee_id') is-invalid @enderror" required>
                            <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الموظف' : 'Select Employee' }}</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" {{ old('employee_id', $mudad->employee_id) == $emp->id ? 'selected' : '' }}>
                                    {{ $emp->full_name }} - {{ $emp->employee_number }}
                                </option>
                            @endforeach
                        </select>
                        @error('employee_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'الراتب (اختياري)' : 'Payroll (Optional)' }}</label>
                        <select name="payroll_id" class="form-select" id="payroll_id">
                            <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الراتب' : 'Select Payroll' }}</option>
                            @foreach($payrolls as $payroll)
                                <option value="{{ $payroll->id }}" data-amount="{{ $payroll->net_salary }}" {{ old('payroll_id', $mudad->payroll_id) == $payroll->id ? 'selected' : '' }}>
                                    {{ $payroll->employee->full_name }} - {{ $payroll->year }}/{{ $payroll->month }} - {{ number_format($payroll->net_salary, 2) }} {{ app()->getLocale() === 'ar' ? 'ريال' : 'SAR' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'تاريخ التحويل' : 'Transfer Date' }} <span class="text-danger">*</span></label>
                        <input type="date" name="transfer_date" class="form-control @error('transfer_date') is-invalid @enderror" value="{{ old('transfer_date', $mudad->transfer_date->format('Y-m-d')) }}" required>
                        @error('transfer_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'مبلغ الراتب' : 'Salary Amount' }} <span class="text-danger">*</span></label>
                        <input type="number" name="salary_amount" step="0.01" min="0" class="form-control @error('salary_amount') is-invalid @enderror" value="{{ old('salary_amount', $mudad->salary_amount) }}" required>
                        @error('salary_amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'اسم البنك' : 'Bank Name' }}</label>
                        <input type="text" name="bank_name" class="form-control @error('bank_name') is-invalid @enderror" value="{{ old('bank_name', $mudad->bank_name) }}">
                        @error('bank_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'رقم الحساب' : 'Account Number' }}</label>
                        <input type="text" name="bank_account" class="form-control @error('bank_account') is-invalid @enderror" value="{{ old('bank_account', $mudad->bank_account) }}">
                        @error('bank_account')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'IBAN' : 'IBAN' }}</label>
                        <input type="text" name="iban" class="form-control @error('iban') is-invalid @enderror" value="{{ old('iban', $mudad->iban) }}">
                        @error('iban')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'رقم ملف WPS' : 'WPS File Number' }}</label>
                        <input type="text" name="wps_file_number" class="form-control @error('wps_file_number') is-invalid @enderror" value="{{ old('wps_file_number', $mudad->wps_file_number) }}">
                        @error('wps_file_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'ملاحظات' : 'Notes' }}</label>
                        <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="3">{{ old('notes', $mudad->notes) }}</textarea>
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
                <a href="{{ route('modules.hr.mudad') }}" class="btn btn-outline-secondary">
                    {{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('payroll_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value && selectedOption.dataset.amount) {
            document.querySelector('input[name="salary_amount"]').value = selectedOption.dataset.amount;
        }
    });
</script>
@endpush
@endsection

