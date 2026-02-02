@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'إضافة تسوية بنكية' : 'Create Bank Reconciliation')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-plus-circle me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'إضافة تسوية بنكية جديدة' : 'Create New Bank Reconciliation' }}
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('accounting.bank-reconciliation.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'حساب البنك' : 'Bank Account' }} <span class="text-danger">*</span></label>
                            <select name="bank_account_id" class="form-select select-searchable @error('bank_account_id') is-invalid @enderror" required>
                                <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الحساب' : 'Select Account' }}</option>
                                @foreach($bankAccounts as $account)
                                    <option value="{{ $account->id }}" {{ old('bank_account_id') == $account->id ? 'selected' : '' }}>
                                        {{ $account->code }} - {{ app()->getLocale() === 'ar' ? $account->name_ar : $account->name_en }}
                                    </option>
                                @endforeach
                            </select>
                            @error('bank_account_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'تاريخ التسوية' : 'Reconciliation Date' }} <span class="text-danger">*</span></label>
                            <input type="date" name="reconciliation_date" class="form-control @error('reconciliation_date') is-invalid @enderror" value="{{ old('reconciliation_date', date('Y-m-d')) }}" required>
                            @error('reconciliation_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'رصيد البنك (حسب الكشف)' : 'Bank Balance (from statement)' }} <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="bank_balance" class="form-control @error('bank_balance') is-invalid @enderror" value="{{ old('bank_balance') }}" required>
                            @error('bank_balance')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'رصيد الدفاتر' : 'Book Balance' }} <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="book_balance" class="form-control @error('book_balance') is-invalid @enderror" value="{{ old('book_balance') }}" required>
                            @error('book_balance')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'إيداعات قيد التحويل' : 'Deposits in Transit' }}</label>
                            <input type="number" step="0.01" name="deposits_in_transit" class="form-control @error('deposits_in_transit') is-invalid @enderror" value="{{ old('deposits_in_transit', 0) }}">
                            @error('deposits_in_transit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'شيكات تحت التحصيل' : 'Outstanding Cheques' }}</label>
                            <input type="number" step="0.01" name="outstanding_cheques" class="form-control @error('outstanding_cheques') is-invalid @enderror" value="{{ old('outstanding_cheques', 0) }}">
                            @error('outstanding_cheques')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'رسوم البنك' : 'Bank Charges' }}</label>
                            <input type="number" step="0.01" name="bank_charges" class="form-control @error('bank_charges') is-invalid @enderror" value="{{ old('bank_charges', 0) }}">
                            @error('bank_charges')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'فوائد محققة' : 'Interest Earned' }}</label>
                            <input type="number" step="0.01" name="interest_earned" class="form-control @error('interest_earned') is-invalid @enderror" value="{{ old('interest_earned', 0) }}">
                            @error('interest_earned')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'ملاحظات' : 'Notes' }}</label>
                        <textarea name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('accounting.bank-reconciliation') }}" class="btn btn-secondary">
                            {{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i>
                            {{ app()->getLocale() === 'ar' ? 'حفظ' : 'Save' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

