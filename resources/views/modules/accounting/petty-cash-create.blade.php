@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'إضافة سند نقدي' : 'Create Cash Voucher')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-plus-circle me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'إضافة سند نقدي جديد' : 'Create New Cash Voucher' }}
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('accounting.petty-cash.store') }}" method="POST">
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
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'النوع' : 'Type' }} <span class="text-danger">*</span></label>
                            <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                                <option value="disbursement" {{ old('type') == 'disbursement' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'صرف' : 'Disbursement' }}</option>
                                <option value="replenishment" {{ old('type') == 'replenishment' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'تعبئة' : 'Replenishment' }}</option>
                                <option value="adjustment" {{ old('type') == 'adjustment' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'تسوية' : 'Adjustment' }}</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'حساب الخزينة النقدية' : 'Cash Account' }} <span class="text-danger">*</span></label>
                            @if($cashAccounts->isEmpty())
                                <div class="alert alert-warning mb-2">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    {{ app()->getLocale() === 'ar' ? 'لا توجد حسابات نقدية متاحة. يرجى إضافة حسابات من' : 'No cash accounts available. Please add accounts from' }}
                                    <a href="{{ route('accounting.chart-of-accounts') }}" class="alert-link">
                                        {{ app()->getLocale() === 'ar' ? 'دليل الحسابات' : 'Chart of Accounts' }}
                                    </a>
                                </div>
                            @endif
                            <select name="cash_account_id" class="form-select select-searchable @error('cash_account_id') is-invalid @enderror" {{ $cashAccounts->isEmpty() ? 'disabled' : 'required' }}>
                                <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الحساب' : 'Select Account' }}</option>
                                @foreach($cashAccounts as $account)
                                    <option value="{{ $account->id }}" {{ old('cash_account_id') == $account->id ? 'selected' : '' }}>
                                        {{ $account->code }} - {{ app()->getLocale() === 'ar' ? $account->name_ar : $account->name_en }}
                                    </option>
                                @endforeach
                            </select>
                            @error('cash_account_id')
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
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الحساب المقابل (مصروف/مصدر)' : 'Counter Account (Expense/Source)' }} <span class="text-danger">*</span></label>
                            <select name="expense_account_id" class="form-select select-searchable @error('expense_account_id') is-invalid @enderror" required>
                                <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الحساب' : 'Select Account' }}</option>
                                @foreach($expenseAccounts as $account)
                                    <option value="{{ $account->id }}" {{ old('expense_account_id') == $account->id ? 'selected' : '' }}>
                                        {{ $account->code }} - {{ app()->getLocale() === 'ar' ? $account->name_ar : $account->name_en }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">
                                {{ app()->getLocale() === 'ar' ? 'للصرف: حساب المصروف | للتعبئة: حساب المصدر' : 'Disbursement: Expense | Replenishment: Source' }}
                            </small>
                            @error('expense_account_id')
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
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الوصف' : 'Description' }} <span class="text-danger">*</span></label>
                        <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror" required>{{ old('description') }}</textarea>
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
                        <a href="{{ route('accounting.petty-cash') }}" class="btn btn-secondary">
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

