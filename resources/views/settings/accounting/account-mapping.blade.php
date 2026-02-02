@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'ربط الحسابات المحاسبية' : 'Account Mapping')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">
            <i class="bi bi-diagram-3 text-primary"></i>
            {{ app()->getLocale() === 'ar' ? 'ربط الحسابات المحاسبية' : 'Account Mapping Configuration' }}
        </h1>
        @if($isConfigured)
            <span class="badge bg-success">
                <i class="bi bi-check-circle"></i>
                {{ app()->getLocale() === 'ar' ? 'مكتمل' : 'Configured' }}
            </span>
        @else
            <span class="badge bg-warning">
                <i class="bi bi-exclamation-triangle"></i>
                {{ app()->getLocale() === 'ar' ? 'غير مكتمل' : 'Incomplete' }}
            </span>
        @endif
    </div>

    @if(!$isConfigured)
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <strong>{{ app()->getLocale() === 'ar' ? 'تنبيه:' : 'Warning:' }}</strong>
            {{ app()->getLocale() === 'ar' 
                ? 'يجب تكوين ربط الحسابات قبل البدء بترحيل الفواتير. اختر الحسابات المناسبة من شجرة حساباتك.'
                : 'Account mapping must be configured before posting invoices. Select appropriate accounts from your chart of accounts.' }}
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle-fill"></i>
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="bi bi-gear-fill"></i>
                {{ app()->getLocale() === 'ar' ? 'تكوين الحسابات الأساسية' : 'Configure Core Accounts' }}
            </h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ url('/accounting/settings/account-mapping') }}">
                @csrf

                <!-- AR Control Account -->
                <div class="mb-4 p-3 border rounded">
                    <h6 class="text-primary mb-2">
                        <i class="bi bi-people-fill"></i>
                        {{ $mappings[App\Models\AccountRoleMapping::ROLE_AR_CONTROL]['info']['name_ar'] ?? 'حساب الذمم المدينة' }}
                    </h6>
                    <p class="text-muted small mb-3">
                        {{ $mappings[App\Models\AccountRoleMapping::ROLE_AR_CONTROL]['info']['description_ar'] ?? '' }}
                    </p>
                    <select name="ar_control" class="form-select select-searchable @error('ar_control') is-invalid @enderror" required>
                        <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الحساب' : 'Select Account' }}</option>
                        @foreach($assetAccounts as $acc)
                            <option value="{{ $acc->id }}" 
                                {{ (old('ar_control', $mappings[App\Models\AccountRoleMapping::ROLE_AR_CONTROL]['mapping']?->account_id) == $acc->id) ? 'selected' : '' }}>
                                {{ $acc->code }} - {{ app()->getLocale() === 'ar' ? $acc->name_ar : $acc->name_en }}
                            </option>
                        @endforeach
                    </select>
                    @error('ar_control')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    @if($mappings[App\Models\AccountRoleMapping::ROLE_AR_CONTROL]['mapping'])
                        <div class="mt-2 text-success small">
                            <i class="bi bi-check-circle-fill"></i>
                            {{ app()->getLocale() === 'ar' ? 'محدد حالياً:' : 'Currently set:' }}
                            <strong>{{ $mappings[App\Models\AccountRoleMapping::ROLE_AR_CONTROL]['mapping']->account->code }}</strong>
                        </div>
                    @endif
                </div>

                <!-- Sales Revenue Account -->
                <div class="mb-4 p-3 border rounded">
                    <h6 class="text-success mb-2">
                        <i class="bi bi-cash-coin"></i>
                        {{ $mappings[App\Models\AccountRoleMapping::ROLE_SALES_REVENUE]['info']['name_ar'] ?? 'حساب الإيرادات' }}
                    </h6>
                    <p class="text-muted small mb-3">
                        {{ $mappings[App\Models\AccountRoleMapping::ROLE_SALES_REVENUE]['info']['description_ar'] ?? '' }}
                    </p>
                    <select name="sales_revenue" class="form-select select-searchable @error('sales_revenue') is-invalid @enderror" required>
                        <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الحساب' : 'Select Account' }}</option>
                        @foreach($revenueAccounts as $acc)
                            <option value="{{ $acc->id }}" 
                                {{ (old('sales_revenue', $mappings[App\Models\AccountRoleMapping::ROLE_SALES_REVENUE]['mapping']?->account_id) == $acc->id) ? 'selected' : '' }}>
                                {{ $acc->code }} - {{ app()->getLocale() === 'ar' ? $acc->name_ar : $acc->name_en }}
                            </option>
                        @endforeach
                    </select>
                    @error('sales_revenue')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    @if($mappings[App\Models\AccountRoleMapping::ROLE_SALES_REVENUE]['mapping'])
                        <div class="mt-2 text-success small">
                            <i class="bi bi-check-circle-fill"></i>
                            {{ app()->getLocale() === 'ar' ? 'محدد حالياً:' : 'Currently set:' }}
                            <strong>{{ $mappings[App\Models\AccountRoleMapping::ROLE_SALES_REVENUE]['mapping']->account->code }}</strong>
                        </div>
                    @endif
                </div>

                <!-- VAT Payable Account -->
                <div class="mb-4 p-3 border rounded">
                    <h6 class="text-danger mb-2">
                        <i class="bi bi-percent"></i>
                        {{ $mappings[App\Models\AccountRoleMapping::ROLE_VAT_PAYABLE]['info']['name_ar'] ?? 'حساب ضريبة المخرجات' }}
                    </h6>
                    <p class="text-muted small mb-3">
                        {{ $mappings[App\Models\AccountRoleMapping::ROLE_VAT_PAYABLE]['info']['description_ar'] ?? '' }}
                    </p>
                    <select name="vat_payable" class="form-select select-searchable @error('vat_payable') is-invalid @enderror" required>
                        <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الحساب' : 'Select Account' }}</option>
                        @foreach($liabilityAccounts as $acc)
                            <option value="{{ $acc->id }}" 
                                {{ (old('vat_payable', $mappings[App\Models\AccountRoleMapping::ROLE_VAT_PAYABLE]['mapping']?->account_id) == $acc->id) ? 'selected' : '' }}>
                                {{ $acc->code }} - {{ app()->getLocale() === 'ar' ? $acc->name_ar : $acc->name_en }}
                            </option>
                        @endforeach
                    </select>
                    @error('vat_payable')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    @if($mappings[App\Models\AccountRoleMapping::ROLE_VAT_PAYABLE]['mapping'])
                        <div class="mt-2 text-success small">
                            <i class="bi bi-check-circle-fill"></i>
                            {{ app()->getLocale() === 'ar' ? 'محدد حالياً:' : 'Currently set:' }}
                            <strong>{{ $mappings[App\Models\AccountRoleMapping::ROLE_VAT_PAYABLE]['mapping']->account->code }}</strong>
                        </div>
                    @endif
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i>
                        {{ app()->getLocale() === 'ar' ? 'حفظ الإعدادات' : 'Save Settings' }}
                    </button>
                    <a href="{{ url('/accounting/chart-of-accounts') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i>
                        {{ app()->getLocale() === 'ar' ? 'رجوع إلى شجرة الحسابات' : 'Back to Chart of Accounts' }}
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow mt-4">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="bi bi-info-circle"></i>
                {{ app()->getLocale() === 'ar' ? 'ملاحظات هامة' : 'Important Notes' }}
            </h6>
        </div>
        <div class="card-body">
            <ul class="mb-0">
                <li>{{ app()->getLocale() === 'ar' 
                    ? 'سيتم إنشاء حسابات فرعية للعملاء تلقائياً تحت حساب الذمم المدينة المختار'
                    : 'Customer sub-accounts will be created automatically under the selected AR Control account' }}</li>
                <li>{{ app()->getLocale() === 'ar' 
                    ? 'عند ترحيل فواتير المبيعات، سيتم استخدام الحسابات المحددة هنا'
                    : 'When posting sales invoices, the accounts configured here will be used' }}</li>
                <li>{{ app()->getLocale() === 'ar' 
                    ? 'يمكنك تغيير الحسابات في أي وقت، لكن لن يؤثر على الفواتير المرحّلة سابقاً'
                    : 'You can change accounts anytime, but it won\'t affect previously posted invoices' }}</li>
            </ul>
        </div>
    </div>
</div>
@endsection
