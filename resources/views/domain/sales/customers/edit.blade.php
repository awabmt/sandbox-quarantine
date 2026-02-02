@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'تعديل عميل' : 'Edit Customer')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4">{{ app()->getLocale() === 'ar' ? 'تعديل العميل' : 'Edit Customer' }}</h1>

    <div class="card shadow">
        <div class="card-body">
            <form method="POST" action="{{ route('accounting.customers.update', $customer->id) }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الاسم' : 'Name' }} *</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $customer->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الرقم الضريبي' : 'VAT Number' }}</label>
                        <input type="text" name="vat_number" class="form-control" value="{{ old('vat_number', $customer->vat_number) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'البريد' : 'Email' }}</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $customer->email) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الهاتف' : 'Phone' }}</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $customer->phone) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'العنوان' : 'Address' }}</label>
                        <textarea name="address" class="form-control" rows="2">{{ old('address', $customer->address) }}</textarea>
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $customer->is_active ? 'checked' : '' }}>
                            <label class="form-check-label">{{ app()->getLocale() === 'ar' ? 'نشط' : 'Active' }}</label>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">{{ app()->getLocale() === 'ar' ? 'حفظ' : 'Save' }}</button>
                    <a href="{{ url('/accounting/customers') }}" class="btn btn-secondary">{{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
