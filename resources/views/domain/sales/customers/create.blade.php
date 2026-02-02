@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'إضافة عميل' : 'Add Customer')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4">
        <i class="bi bi-person-plus-fill text-primary"></i>
        {{ app()->getLocale() === 'ar' ? 'إضافة عميل جديد' : 'Add New Customer' }}
    </h1>

    <div class="card shadow">
        <div class="card-body">
            <form method="POST" action="{{ route('accounting.customers.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الاسم' : 'Name' }} *</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الرقم الضريبي' : 'VAT Number' }}</label>
                        <input type="text" name="vat_number" class="form-control" value="{{ old('vat_number') }}" maxlength="15">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'البريد' : 'Email' }}</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الهاتف' : 'Phone' }}</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'العنوان' : 'Address' }}</label>
                        <textarea name="address" class="form-control" rows="2">{{ old('address') }}</textarea>
                    </div>
                </div>
                <p class="text-muted small mt-2">{{ app()->getLocale() === 'ar' ? 'سيتم إنشاء حساب فرعي تلقائياً تحت الذمم المدينة.' : 'A sub-account will be created under Accounts Receivable.' }}</p>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">{{ app()->getLocale() === 'ar' ? 'إضافة' : 'Add' }}</button>
                    <a href="{{ url('/accounting/customers') }}" class="btn btn-secondary">{{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
