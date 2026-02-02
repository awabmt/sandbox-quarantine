@extends('layouts.dashboard')

@section('title', app()->getLocale() === 'ar' ? 'ربط ZATCA' : 'ZATCA Onboarding')

@push('styles')
<style>
    .wizard-step { border-radius: 12px; margin-bottom: 1.5rem; }
    .wizard-step.done { border-left: 4px solid #10b981; }
    .wizard-step.active { border-left: 4px solid #2563eb; }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4">
        <i class="bi bi-shield-check text-primary"></i>
        {{ app()->getLocale() === 'ar' ? 'ربط ZATCA - الفوترة الإلكترونية' : 'ZATCA Onboarding - E-Invoicing' }}
    </h1>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($tenant->zatca_last_error_message)
        <div class="alert alert-warning">
            <i class="bi bi-info-circle me-2"></i>{{ app()->getLocale() === 'ar' ? 'آخر خطأ:' : 'Last error:' }} {{ $tenant->zatca_last_error_message }}
        </div>
    @endif

    <div class="card shadow wizard-step {{ $tenant->zatca_status !== 'not_connected' ? 'done' : 'active' }}">
        <div class="card-header bg-light">
            <strong>{{ app()->getLocale() === 'ar' ? 'الخطوة 1: بيانات الشركة' : 'Step 1: Company Data' }}</strong>
        </div>
        <div class="card-body">
            <p class="text-muted small">{{ app()->getLocale() === 'ar' ? 'تأكد من صحة الاسم القانوني والرقم الضريبي والعنوان.' : 'Ensure legal name, VAT number and address are correct.' }}</p>
            <dl class="row mb-0">
                <dt class="col-sm-3">{{ app()->getLocale() === 'ar' ? 'الاسم القانوني' : 'Legal Name' }}</dt>
                <dd class="col-sm-9">{{ $tenant->legal_name ?: $tenant->name }}</dd>
                <dt class="col-sm-3">{{ app()->getLocale() === 'ar' ? 'الرقم الضريبي' : 'VAT Number' }}</dt>
                <dd class="col-sm-9">{{ $tenant->vat_number ?: $tenant->tax_number ?: '—' }}</dd>
                <dt class="col-sm-3">{{ app()->getLocale() === 'ar' ? 'العنوان' : 'Address' }}</dt>
                <dd class="col-sm-9">{{ $tenant->address ?: '—' }} {{ $tenant->city ? ', ' . $tenant->city : '' }}</dd>
            </dl>
        </div>
    </div>

    <div class="card shadow wizard-step {{ in_array($tenant->zatca_status, ['csr_generated','compliance','production']) ? 'done' : ($tenant->zatca_status === 'not_connected' ? '' : 'active') }}">
        <div class="card-header bg-light">
            <strong>{{ app()->getLocale() === 'ar' ? 'الخطوة 2: توليد CSR' : 'Step 2: Generate CSR' }}</strong>
        </div>
        <div class="card-body">
            @if($tenant->zatca_status === 'not_connected' || $devices->isEmpty())
                <form method="POST" action="{{ route('settings.zatca.generate-csr') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الرقم الضريبي (15 رقم، يبدأ وينتهي بـ 3)' : 'VAT Number (15 digits, start and end with 3)' }} <span class="text-danger">*</span></label>
                            <input type="text" name="vat_number" class="form-control @error('vat_number') is-invalid @enderror" value="{{ old('vat_number', $tenant->vat_number ?? $tenant->tax_number) }}" maxlength="15" pattern="3\d{13}3" required>
                            @error('vat_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الاسم القانوني' : 'Legal Name' }} <span class="text-danger">*</span></label>
                            <input type="text" name="legal_name" class="form-control @error('legal_name') is-invalid @enderror" value="{{ old('legal_name', $tenant->legal_name ?? $tenant->name) }}" required>
                            @error('legal_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'المدينة' : 'City' }}</label>
                            <input type="text" name="city" class="form-control" value="{{ old('city', $tenant->city) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'نوع الفاتورة (4 أرقام)' : 'Invoice Type (4 digits)' }}</label>
                            <input type="text" name="invoice_type" class="form-control" value="{{ old('invoice_type', config('zatca.default_invoice_type', '1100')) }}" maxlength="4" pattern="\d{4}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'العنوان' : 'Address' }}</label>
                            <input type="text" name="address" class="form-control" value="{{ old('address', $tenant->address) }}">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-key me-1"></i> {{ app()->getLocale() === 'ar' ? 'توليد CSR' : 'Generate CSR' }}
                            </button>
                        </div>
                    </div>
                </form>
            @else
                <p class="text-success mb-0"><i class="bi bi-check-circle-fill me-1"></i> {{ app()->getLocale() === 'ar' ? 'تم توليد CSR.' : 'CSR generated.' }}</p>
                @if($defaultDevice)
                    <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'الجهاز:' : 'Device:' }} {{ $defaultDevice->common_name }} — {{ $defaultDevice->serial_number }}</small>
                @endif
            @endif
        </div>
    </div>

    <div class="card shadow wizard-step {{ in_array($tenant->zatca_status, ['compliance','production']) ? 'done' : (in_array($tenant->zatca_status, ['csr_generated']) ? 'active' : '') }}">
        <div class="card-header bg-light">
            <strong>{{ app()->getLocale() === 'ar' ? 'الخطوة 3: إدخال OTP وربط الامتثال' : 'Step 3: Enter OTP & Compliance' }}</strong>
        </div>
        <div class="card-body">
            @if($tenant->zatca_status === 'csr_generated' && $defaultDevice)
                <p class="text-muted small">{{ app()->getLocale() === 'ar' ? 'احصل على OTP من بوابة ZATCA ثم أدخله أدناه.' : 'Get OTP from ZATCA portal and enter below.' }}</p>
                <form method="POST" action="{{ route('settings.zatca.submit-otp') }}">
                    @csrf
                    <input type="hidden" name="device_id" value="{{ $defaultDevice->id }}">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'رمز OTP' : 'OTP Code' }}</label>
                            <input type="text" name="otp" class="form-control" placeholder="OTP" required>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary">{{ app()->getLocale() === 'ar' ? 'إرسال وربط الامتثال' : 'Submit & Compliance' }}</button>
                        </div>
                    </div>
                </form>
            @elseif(in_array($tenant->zatca_status, ['compliance','production']))
                <p class="text-success mb-0"><i class="bi bi-check-circle-fill me-1"></i> {{ app()->getLocale() === 'ar' ? 'تم إصدار شهادة الامتثال.' : 'Compliance CSID issued.' }}</p>
            @else
                <p class="text-muted mb-0">{{ app()->getLocale() === 'ar' ? 'أكمل الخطوة 2 أولاً.' : 'Complete Step 2 first.' }}</p>
            @endif
        </div>
    </div>

    <div class="card shadow wizard-step {{ $tenant->zatca_status === 'production' ? 'done' : (in_array($tenant->zatca_status, ['compliance']) ? 'active' : '') }}">
        <div class="card-header bg-light">
            <strong>{{ app()->getLocale() === 'ar' ? 'الخطوة 4: طلب شهادة الإنتاج' : 'Step 4: Request Production CSID' }}</strong>
        </div>
        <div class="card-body">
            @if($tenant->zatca_status === 'compliance' && $defaultDevice)
                <form method="POST" action="{{ route('settings.zatca.request-production') }}">
                    @csrf
                    <input type="hidden" name="device_id" value="{{ $defaultDevice->id }}">
                    <button type="submit" class="btn btn-primary">{{ app()->getLocale() === 'ar' ? 'طلب Production CSID' : 'Request Production CSID' }}</button>
                </form>
            @elseif($tenant->zatca_status === 'production')
                <p class="text-success mb-0"><i class="bi bi-check-circle-fill me-1"></i> {{ app()->getLocale() === 'ar' ? 'تم إصدار شهادة الإنتاج. يمكنك إصدار فواتير معتمدة.' : 'Production CSID issued. You can issue compliant invoices.' }}</p>
            @else
                <p class="text-muted mb-0">{{ app()->getLocale() === 'ar' ? 'أكمل الخطوة 3 أولاً.' : 'Complete Step 3 first.' }}</p>
            @endif
        </div>
    </div>

    <div class="card shadow wizard-step {{ $tenant->zatca_status === 'production' ? 'done' : '' }}">
        <div class="card-header bg-light">
            <strong>{{ app()->getLocale() === 'ar' ? 'الخطوة 5: تم' : 'Step 5: Done' }}</strong>
        </div>
        <div class="card-body">
            @if($tenant->isZatcaReadyForInvoicing())
                <p class="text-success mb-0">
                    <i class="bi bi-check-circle-fill me-1"></i>
                    {{ $sandbox
                        ? (app()->getLocale() === 'ar' ? 'الربط مفعّل (بيئة الامتثال). يمكنك إصدار فواتير تجريبية.' : 'ZATCA connected (Compliance). You can issue trial invoices.')
                        : (app()->getLocale() === 'ar' ? 'الربط مفعّل (الإنتاج). يمكنك إصدار فواتير معتمدة.' : 'ZATCA connected (Production). You can issue compliant invoices.')
                    }}
                </p>
                <a href="{{ url('/accounting/sales-invoices/create') }}" class="btn btn-outline-primary mt-2">{{ app()->getLocale() === 'ar' ? 'إنشاء فاتورة' : 'Create Invoice' }}</a>
            @else
                <p class="text-muted mb-0">{{ app()->getLocale() === 'ar' ? 'أكمل جميع الخطوات لتفعيل إصدار الفواتير المعتمدة.' : 'Complete all steps to enable compliant invoice issuance.' }}</p>
            @endif
        </div>
    </div>

    <p class="text-muted small">
        <a href="https://sandbox.zatca.gov.sa/IntegrationSandbox" target="_blank" rel="noopener">{{ app()->getLocale() === 'ar' ? 'بوابة ZATCA Sandbox' : 'ZATCA Sandbox Portal' }}</a>
    </p>
</div>
@endsection
