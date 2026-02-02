@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'تعديل سند قبض' : 'Edit Receipt Voucher')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-pencil me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'تعديل سند قبض' : 'Edit Receipt Voucher' }} - {{ $voucher->voucher_number }}
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('accounting.receipt-voucher.update', $voucher->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'رقم السند' : 'Voucher Number' }}</label>
                            <input type="text" class="form-control" value="{{ $voucher->voucher_number }}" disabled>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'التاريخ' : 'Date' }} <span class="text-danger">*</span></label>
                            <input type="date" name="voucher_date" class="form-control @error('voucher_date') is-invalid @enderror" value="{{ old('voucher_date', $voucher->voucher_date->format('Y-m-d')) }}" required>
                            @error('voucher_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الحساب المدين (الصندوق/البنك)' : 'Debit Account (Cash/Bank)' }} <span class="text-danger">*</span></label>
                            <select name="debit_account_id" class="form-select select-searchable @error('debit_account_id') is-invalid @enderror" required>
                                <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الحساب' : 'Select Account' }}</option>
                                @foreach($cashAccounts as $account)
                                    <option value="{{ $account->id }}" {{ old('debit_account_id', $voucher->debit_account_id) == $account->id ? 'selected' : '' }}>
                                        {{ $account->code }} - {{ app()->getLocale() === 'ar' ? $account->name_ar : $account->name_en }}
                                    </option>
                                @endforeach
                            </select>
                            @error('debit_account_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الحساب الدائن (العميل/الإيراد)' : 'Credit Account (Customer/Revenue)' }} <span class="text-danger">*</span></label>
                            <select name="credit_account_id" class="form-select select-searchable @error('credit_account_id') is-invalid @enderror" required>
                                <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الحساب' : 'Select Account' }}</option>
                                @foreach($creditAccounts as $account)
                                    <option value="{{ $account->id }}" {{ old('credit_account_id', $voucher->credit_account_id) == $account->id ? 'selected' : '' }}>
                                        {{ $account->code }} - {{ app()->getLocale() === 'ar' ? $account->name_ar : $account->name_en }}
                                        @if($account->account_type === 'asset')
                                            ({{ app()->getLocale() === 'ar' ? 'عملاء' : 'Customer' }})
                                        @else
                                            ({{ app()->getLocale() === 'ar' ? 'إيراد' : 'Revenue' }})
                                        @endif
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
                            <input type="number" step="0.01" name="amount" class="form-control @error('amount') is-invalid @enderror" value="{{ old('amount', $voucher->amount) }}" required>
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'طريقة الدفع' : 'Payment Method' }} <span class="text-danger">*</span></label>
                            <select name="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                                <option value="cash" {{ old('payment_method', $voucher->payment_method) == 'cash' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'نقدي' : 'Cash' }}</option>
                                <option value="bank" {{ old('payment_method', $voucher->payment_method) == 'bank' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'بنكي' : 'Bank' }}</option>
                                <option value="cheque" {{ old('payment_method', $voucher->payment_method) == 'cheque' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'شيك' : 'Cheque' }}</option>
                                <option value="transfer" {{ old('payment_method', $voucher->payment_method) == 'transfer' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'تحويل' : 'Transfer' }}</option>
                            </select>
                            @error('payment_method')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'اسم الدافع' : 'Payer Name' }}</label>
                            <input type="text" name="payer_name" class="form-control @error('payer_name') is-invalid @enderror" value="{{ old('payer_name', $voucher->payer_name) }}">
                            @error('payer_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'رقم المرجع' : 'Reference Number' }}</label>
                            <input type="text" name="reference_number" class="form-control @error('reference_number') is-invalid @enderror" value="{{ old('reference_number', $voucher->reference_number) }}">
                            @error('reference_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الوصف' : 'Description' }}</label>
                        <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $voucher->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'ملاحظات' : 'Notes' }}</label>
                        <textarea name="notes" rows="2" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $voucher->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('accounting.receipt-voucher.show', $voucher->id) }}" class="btn btn-secondary">
                            {{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i>
                            {{ app()->getLocale() === 'ar' ? 'حفظ التغييرات' : 'Save Changes' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
