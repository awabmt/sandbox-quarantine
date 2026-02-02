@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'إعدادات الضريبة' : 'Tax Settings')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4">
        <i class="bi bi-percent text-primary"></i>
        {{ app()->getLocale() === 'ar' ? 'إعدادات الضريبة' : 'Tax Settings' }}
    </h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header">
            <strong>{{ app()->getLocale() === 'ar' ? 'إعدادات VAT' : 'VAT Settings' }}</strong>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('accounting.tax-settings.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_vat_enabled" id="is_vat_enabled" value="1"
                                {{ ($settings && $settings->is_vat_enabled) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_vat_enabled">{{ app()->getLocale() === 'ar' ? 'تفعيل ضريبة القيمة المضافة' : 'Enable VAT' }}</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'المعدل الافتراضي' : 'Default Rate' }}</label>
                        <select name="default_rate_id" class="form-select">
                            <option value="">{{ app()->getLocale() === 'ar' ? 'اختر' : 'Select' }}</option>
                            @foreach($rates as $r)
                                <option value="{{ $r->id }}" {{ ($settings && $settings->default_rate_id == $r->id) ? 'selected' : '' }}>
                                    {{ $r->name }} ({{ $r->rate * 100 }}%)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'حساب ضريبة مخرجات (VAT Payable)' : 'VAT Payable Account' }}</label>
                        <select name="vat_payable_account_id" class="form-select select-searchable">
                            <option value="">{{ app()->getLocale() === 'ar' ? 'اختر' : 'Select' }}</option>
                            @foreach($vatAccounts as $acc)
                                <option value="{{ $acc->id }}" {{ ($settings && $settings->vat_payable_account_id == $acc->id) ? 'selected' : '' }}>
                                    {{ $acc->code }} - {{ app()->getLocale() === 'ar' ? $acc->name_ar : $acc->name_en }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">{{ app()->getLocale() === 'ar' ? 'حفظ' : 'Save' }}</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header">
            <strong>{{ app()->getLocale() === 'ar' ? 'معدلات الضريبة' : 'Tax Rates' }}</strong>
        </div>
        <div class="card-body">
            <table class="table table-sm">
                <thead>
                    <tr><th>{{ app()->getLocale() === 'ar' ? 'الاسم' : 'Name' }}</th><th>{{ app()->getLocale() === 'ar' ? 'النسبة' : 'Rate' }}</th></tr>
                </thead>
                <tbody>
                    @foreach($rates as $r)
                        <tr><td>{{ $r->name }}</td><td>{{ $r->rate * 100 }}%</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
