@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'إضافة سند صرف' : 'Create Payment Voucher')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-plus-circle me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'إضافة سند صرف جديد' : 'Create New Payment Voucher' }}
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('accounting.payment-voucher.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="voucher_number" value="{{ $voucherNumber }}">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'رقم السند' : 'Voucher Number' }}</label>
                            <input type="text" class="form-control" value="{{ $voucherNumber }}" disabled>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'التاريخ' : 'Date' }} <span class="text-danger">*</span></label>
                            <input type="date" name="voucher_date" class="form-control @error('voucher_date') is-invalid @enderror" value="{{ old('voucher_date', date('Y-m-d')) }}" required>
                            @error('voucher_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الحساب المدين (الصندوق/البنك)' : 'Debit Account (Cash/Bank)' }} <span class="text-danger">*</span></label>
                            @if($cashAccounts->isEmpty())
                                <div class="alert alert-warning mb-2">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    {{ app()->getLocale() === 'ar' ? 'لا توجد حسابات صندوق أو بنك متاحة. يرجى إضافة حسابات من' : 'No cash or bank accounts available. Please add accounts from' }}
                                    <a href="{{ route('accounting.chart-of-accounts') }}" class="alert-link">
                                        {{ app()->getLocale() === 'ar' ? 'دليل الحسابات' : 'Chart of Accounts' }}
                                    </a>
                                </div>
                            @endif
                            <select name="debit_account_id" class="form-select select-searchable @error('debit_account_id') is-invalid @enderror" {{ $cashAccounts->isEmpty() ? 'disabled' : 'required' }}>
                                <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الحساب' : 'Select Account' }}</option>
                                @foreach($cashAccounts as $account)
                                    <option value="{{ $account->id }}" {{ old('debit_account_id') == $account->id ? 'selected' : '' }}>
                                        {{ $account->code }} - {{ app()->getLocale() === 'ar' ? $account->name_ar : $account->name_en }}
                                    </option>
                                @endforeach
                            </select>
                            @error('debit_account_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الحساب الدائن (المصروف)' : 'Credit Account (Expense)' }} <span class="text-danger">*</span></label>
                            @if($expenseAccounts->isEmpty())
                                <div class="alert alert-warning mb-2">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    {{ app()->getLocale() === 'ar' ? 'لا توجد حسابات مصروفات متاحة. يرجى إضافة حسابات من' : 'No expense accounts available. Please add accounts from' }}
                                    <a href="{{ route('accounting.chart-of-accounts') }}" class="alert-link">
                                        {{ app()->getLocale() === 'ar' ? 'دليل الحسابات' : 'Chart of Accounts' }}
                                    </a>
                                </div>
                            @endif
                            <select name="credit_account_id" class="form-select select-searchable @error('credit_account_id') is-invalid @enderror" {{ $expenseAccounts->isEmpty() ? 'disabled' : 'required' }}>
                                <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الحساب' : 'Select Account' }}</option>
                                @foreach($expenseAccounts as $account)
                                    <option value="{{ $account->id }}" {{ old('credit_account_id') == $account->id ? 'selected' : '' }}>
                                        {{ $account->code }} - {{ app()->getLocale() === 'ar' ? $account->name_ar : $account->name_en }}
                                    </option>
                                @endforeach
                            </select>
                            @error('credit_account_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'المبلغ' : 'Amount' }} <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="amount" class="form-control @error('amount') is-invalid @enderror" value="{{ old('amount') }}" required>
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'طريقة الدفع' : 'Payment Method' }} <span class="text-danger">*</span></label>
                            <select name="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                                <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'نقدي' : 'Cash' }}</option>
                                <option value="bank" {{ old('payment_method') == 'bank' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'بنكي' : 'Bank' }}</option>
                                <option value="cheque" {{ old('payment_method') == 'cheque' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'شيك' : 'Cheque' }}</option>
                                <option value="transfer" {{ old('payment_method') == 'transfer' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'تحويل' : 'Transfer' }}</option>
                            </select>
                            @error('payment_method')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'اسم المستفيد' : 'Beneficiary Name' }}</label>
                            <input type="text" name="beneficiary_name" class="form-control @error('beneficiary_name') is-invalid @enderror" value="{{ old('beneficiary_name') }}">
                            @error('beneficiary_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'رقم المرجع' : 'Reference Number' }}</label>
                            <input type="text" name="reference_number" class="form-control @error('reference_number') is-invalid @enderror" value="{{ old('reference_number') }}">
                            @error('reference_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الوصف' : 'Description' }}</label>
                        <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'ملاحظات' : 'Notes' }}</label>
                        <textarea name="notes" rows="2" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('accounting.payment-vouchers') }}" class="btn btn-secondary">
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

