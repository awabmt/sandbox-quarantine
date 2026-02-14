@extends('layouts.dashboard')

@section('title', app()->getLocale() === 'ar' ? 'ربط ZATCA - الفوترة الإلكترونية' : 'ZATCA E-Invoicing')

@php
    $ar = app()->getLocale() === 'ar';
    $statusOrder = ['not_connected' => 0, 'csr_generated' => 1, 'compliance' => 2, 'production' => 3];
    $currentStep = $statusOrder[$tenant->zatca_status] ?? 0;
@endphp

@push('styles')
<style>
    /* ZATCA Page - تصميم احترافي */
    .zatca-page { max-width: 900px; margin: 0 auto; }
    .zatca-hero {
        background: linear-gradient(135deg, #1e3a5f 0%, #0f1f2e 100%);
        border-radius: 16px;
        padding: 28px 32px;
        margin-bottom: 28px;
        color: #fff;
        box-shadow: 0 10px 40px rgba(30, 58, 95, 0.25);
    }
    .zatca-hero h1 { font-size: 1.6rem; font-weight: 800; margin: 0 0 6px 0; color: #fff; }
    .zatca-hero .subtitle { opacity: 0.9; font-size: 0.95rem; margin-bottom: 16px; }
    .zatca-badges { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }
    .zatca-badge {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 6px 14px; border-radius: 20px; font-size: 0.8rem; font-weight: 700;
    }
    .zatca-badge-env {
        background: rgba(255,255,255,0.2); color: #fff;
    }
    .zatca-badge-status {
        background: rgba(16, 185, 129, 0.25); color: #d1fae5;
    }
    .zatca-badge-status.pending { background: rgba(245, 158, 11, 0.3); color: #fef3c7; }
    .zatca-badge-status.not-started { background: rgba(148, 163, 184, 0.3); color: #e2e8f0; }

    /* Progress Stepper */
    .zatca-stepper {
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: 32px; padding: 0 8px;
    }
    .zatca-stepper .step {
        display: flex; flex-direction: column; align-items: center; flex: 1;
        position: relative;
    }
    .zatca-stepper .step::before {
        content: ''; position: absolute;
        top: 14px; width: 100%; height: 3px; background: #e2e8f0;
        {{ $ar ? 'right: 50%; left: -50%;' : 'left: 50%; right: -50%;' }}
        z-index: 0;
    }
    .zatca-stepper .step:first-child::before { display: none; }
    .zatca-stepper .step.done .circle { background: #10b981; color: #fff; border-color: #10b981; }
    .zatca-stepper .step.done::before { background: #10b981; }
    .zatca-stepper .step.active .circle { background: linear-gradient(135deg, #17a2b8 0%, #2563eb 100%); color: #fff; border-color: #2563eb; box-shadow: 0 4px 14px rgba(23, 162, 184, 0.4); }
    .zatca-stepper .step.active::before { background: linear-gradient(90deg, #10b981, #17a2b8); }
    .zatca-stepper .circle {
        width: 32px; height: 32px; border-radius: 50%;
        background: #fff; border: 2px solid #e2e8f0;
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: 0.85rem; color: #94a3b8;
        position: relative; z-index: 1; transition: all 0.3s ease;
    }
    .zatca-stepper .step-label { margin-top: 8px; font-size: 0.75rem; font-weight: 600; color: #64748b; }
    .zatca-stepper .step.active .step-label { color: #1e3a5f; }
    .zatca-stepper .step.done .step-label { color: #10b981; }

    /* Step Cards */
    .zatca-card {
        background: #fff; border-radius: 14px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        border: 1px solid rgba(23, 162, 184, 0.12);
        margin-bottom: 20px;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    .zatca-card:hover { box-shadow: 0 8px 28px rgba(0,0,0,0.08); }
    .zatca-card.done { border-left: 4px solid #10b981; }
    .zatca-card.active { border-left: 4px solid #2563eb; }
    [dir="ltr"] .zatca-card.done { border-left: none; border-right: 4px solid #10b981; }
    [dir="ltr"] .zatca-card.active { border-left: none; border-right: 4px solid #2563eb; }
    .zatca-card-header {
        padding: 18px 24px;
        background: linear-gradient(135deg, rgba(23, 162, 184, 0.06) 0%, rgba(37, 99, 235, 0.06) 100%);
        border-bottom: 1px solid #f1f5f9;
        display: flex; align-items: center; gap: 12px;
    }
    .zatca-card-header .step-num {
        width: 36px; height: 36px; border-radius: 10px;
        background: linear-gradient(135deg, #17a2b8 0%, #2563eb 100%);
        color: #fff; display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: 1rem;
    }
    .zatca-card.done .zatca-card-header .step-num { background: #10b981; }
    .zatca-card-header h3 { margin: 0; font-size: 1.05rem; font-weight: 700; color: #1e3a5f; }
    .zatca-card-body { padding: 24px; }
    .zatca-card-body .lead { color: #475569; font-size: 0.9rem; margin-bottom: 18px; }
    .zatca-info-grid { display: grid; gap: 12px 24px; }
    .zatca-info-row { display: flex; gap: 12px; padding: 10px 0; border-bottom: 1px solid #f1f5f9; }
    .zatca-info-row:last-child { border-bottom: none; }
    .zatca-info-row dt { margin: 0; font-weight: 600; color: #64748b; min-width: 120px; font-size: 0.9rem; }
    .zatca-info-row dd { margin: 0; color: #1e3a5f; font-weight: 500; }

    .zatca-form .form-label { font-weight: 600; color: #334155; }
    .zatca-form .form-control { border-radius: 10px; border-color: #e2e8f0; padding: 10px 14px; }
    .zatca-form .form-control:focus { border-color: #17a2b8; box-shadow: 0 0 0 3px rgba(23, 162, 184, 0.15); }
    .zatca-btn {
        background: linear-gradient(135deg, #17a2b8 0%, #2563eb 100%);
        border: none; color: #fff; font-weight: 700; padding: 12px 24px;
        border-radius: 10px; box-shadow: 0 4px 14px rgba(23, 162, 184, 0.35);
        transition: all 0.3s ease;
    }
    .zatca-btn:hover { color: #fff; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(23, 162, 184, 0.4); }
    .zatca-btn-outline { background: #fff; color: #2563eb; border: 2px solid #2563eb; }
    .zatca-btn-outline:hover { background: rgba(37, 99, 235, 0.08); color: #2563eb; }

    .zatca-success-msg { display: flex; align-items: center; gap: 10px; color: #059669; font-weight: 600; }
    .zatca-success-msg i { font-size: 1.25rem; }
    .zatca-hint { font-size: 0.8rem; color: #64748b; margin-top: 8px; }
    .zatca-portal-link {
        display: inline-flex; align-items: center; gap: 8px;
        color: #2563eb; font-weight: 600; text-decoration: none;
        padding: 10px 16px; border-radius: 10px;
        background: rgba(37, 99, 235, 0.08);
        transition: all 0.2s ease;
    }
    .zatca-portal-link:hover { background: rgba(37, 99, 235, 0.15); color: #1d4ed8; }
    .zatca-footer { margin-top: 32px; padding-top: 20px; border-top: 1px solid #e2e8f0; text-align: center; }
</style>
@endpush

@section('content')
<div class="container-fluid zatca-page">
    {{-- Hero Header --}}
    <div class="zatca-hero">
        <h1><i class="bi bi-shield-check me-2"></i>{{ $ar ? 'ربط ZATCA - الفوترة الإلكترونية' : 'ZATCA E-Invoicing' }}</h1>
        <p class="subtitle">{{ $ar ? 'إكمال خطوات الربط مع هيئة الزكاة والضريبة لإصدار فواتير إلكترونية معتمدة' : 'Complete onboarding with ZATCA to issue compliant e-invoices' }}</p>
        <div class="zatca-badges">
            <span class="zatca-badge zatca-badge-env">
                <i class="bi bi-cloud-arrow-up"></i>
                {{ $sandbox ? ($ar ? 'بيئة تجريبية (Sandbox)' : 'Sandbox') : ($ar ? 'إنتاج (Production)' : 'Production') }}
            </span>
            <span class="zatca-badge zatca-badge-status {{ in_array($tenant->zatca_status, ['compliance','production']) ? '' : ($currentStep > 0 ? 'pending' : 'not-started') }}">
                @if($tenant->zatca_status === 'production')
                    <i class="bi bi-patch-check-fill"></i> {{ $ar ? 'مربوط - إنتاج' : 'Connected (Production)' }}
                @elseif($tenant->zatca_status === 'compliance')
                    <i class="bi bi-patch-check-fill"></i> {{ $ar ? 'مربوط - امتثال' : 'Connected (Compliance)' }}
                @elseif($tenant->zatca_status === 'csr_generated')
                    <i class="bi bi-hourglass-split"></i> {{ $ar ? 'بانتظار OTP' : 'Awaiting OTP' }}
                @else
                    <i class="bi bi-circle"></i> {{ $ar ? 'غير مربوط' : 'Not connected' }}
                @endif
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill me-2 fs-5"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-start">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-5 mt-1"></i>
                <div class="flex-grow-1">
                    <span>{{ session('error') }}</span>
                    @if(stripos(session('error'), 'Invalid Request') !== false || stripos(session('error'), 'طلب غير صالح') !== false || stripos(session('error'), 'حدّث الصفحة') !== false)
                        <div class="mt-3 p-2 rounded bg-danger bg-opacity-10 small">
                            <strong>{{ $ar ? 'خطوات مقترحة:' : 'Suggested steps:' }}</strong>
                            <ol class="mb-0 mt-1 ps-3">
                                <li>{{ $ar ? 'حدّث الصفحة (F5) ثم أدخل رمز OTP مرة أخرى.' : 'Refresh the page (F5) then enter the OTP code again.' }}</li>
                                <li>{{ $ar ? 'تأكد أن رمز OTP صادر للجهاز 1-SME|2-SME|3-معرّفك ولم ينتهِ.' : 'Ensure the OTP was issued for device 1-SME|2-SME|3-your-uuid and has not expired.' }}</li>
                                <li>{{ $ar ? 'في الخطوة 2: أدخل معرّف جهاز المنصة (UUID) واضغط «إعادة توليد CSR»، ثم اطلب OTP جديداً من منصة ZATCA.' : 'In Step 2: enter the portal device UUID and click «Regenerate CSR», then request a new OTP from the ZATCA portal.' }}</li>
                            </ol>
                        </div>
                    @endif
                </div>
            </div>
            <button type="button" class="btn-close position-absolute top-0 end-0 m-2" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if($tenant->zatca_last_error_message)
        <div class="alert alert-warning d-flex align-items-start" role="alert">
            <i class="bi bi-info-circle me-2 mt-1"></i>
            <div>
                <strong>{{ $ar ? 'آخر خطأ من ZATCA:' : 'Last ZATCA error:' }}</strong>
                <span class="d-block mt-1">{{ $tenant->zatca_last_error_message }}</span>
            </div>
        </div>
    @endif

    {{-- Progress Stepper --}}
    <div class="zatca-stepper">
        <div class="step {{ $currentStep >= 1 ? 'done' : ($currentStep === 0 ? 'active' : '') }}"><div class="circle">1</div><span class="step-label">{{ $ar ? 'البيانات' : 'Data' }}</span></div>
        <div class="step {{ $currentStep >= 2 ? 'done' : ($currentStep === 1 ? 'active' : '') }}"><div class="circle">2</div><span class="step-label">{{ $ar ? 'CSR' : 'CSR' }}</span></div>
        <div class="step {{ $currentStep >= 2 ? 'done' : ($currentStep === 1 ? 'active' : '') }}"><div class="circle">3</div><span class="step-label">{{ $ar ? 'OTP' : 'OTP' }}</span></div>
        <div class="step {{ $currentStep >= 3 ? 'done' : ($currentStep === 2 ? 'active' : '') }}"><div class="circle">4</div><span class="step-label">{{ $ar ? 'الإنتاج' : 'Production' }}</span></div>
        <div class="step {{ $currentStep >= 3 ? 'done' : '' }}"><div class="circle"><i class="bi bi-check-lg"></i></div><span class="step-label">{{ $ar ? 'تم' : 'Done' }}</span></div>
    </div>

    {{-- Step 1: Company Data --}}
    <div class="zatca-card {{ $currentStep > 0 ? 'done' : 'active' }}">
        <div class="zatca-card-header">
            <span class="step-num">1</span>
            <h3>{{ $ar ? 'الخطوة 1: بيانات الشركة' : 'Step 1: Company Data' }}</h3>
        </div>
        <div class="zatca-card-body">
            <p class="lead">{{ $ar ? 'تأكد من صحة الاسم القانوني والرقم الضريبي والعنوان في إعدادات الشركة. هذه البيانات تُستخدم في شهادة CSR.' : 'Ensure legal name, VAT number and address are correct in company settings. This data is used in the CSR certificate.' }}</p>
            <div class="zatca-info-grid">
                <div class="zatca-info-row">
                    <dt>{{ $ar ? 'الاسم القانوني' : 'Legal Name' }}</dt>
                    <dd>{{ $tenant->legal_name ?: $tenant->name ?: '—' }}</dd>
                </div>
                <div class="zatca-info-row">
                    <dt>{{ $ar ? 'الرقم الضريبي' : 'VAT Number' }}</dt>
                    <dd>{{ $tenant->vat_number ?: $tenant->tax_number ?: '—' }}</dd>
                </div>
                <div class="zatca-info-row">
                    <dt>{{ $ar ? 'العنوان' : 'Address' }}</dt>
                    <dd>{{ $tenant->address ?: '—' }}{{ $tenant->city ? ', ' . $tenant->city : '' }}</dd>
                </div>
            </div>
            <p class="zatca-hint mb-0">{{ $ar ? 'لتعديل البيانات: الإعدادات ← بيانات الحساب.' : 'To edit: Settings → Account data.' }}</p>
        </div>
    </div>

    {{-- Step 2: Generate CSR --}}
    <div class="zatca-card {{ in_array($tenant->zatca_status, ['csr_generated','compliance','production']) ? 'done' : ($tenant->zatca_status === 'not_connected' ? 'active' : '') }}">
        <div class="zatca-card-header">
            <span class="step-num">2</span>
            <h3>{{ $ar ? 'الخطوة 2: توليد طلب التوقيع (CSR)' : 'Step 2: Generate Certificate Signing Request (CSR)' }}</h3>
        </div>
        <div class="zatca-card-body">
            @if(!in_array($tenant->zatca_status, ['compliance', 'production']))
                <p class="lead">{{ $ar ? 'أدخل بيانات الشركة كما في السجل الضريبي. الرقم الضريبي 15 رقماً ويبدأ وينتهي بالرقم 3.' : 'Enter company data as in the tax registry. VAT number is 15 digits and must start and end with 3.' }}</p>
                @if($tenant->zatca_status === 'csr_generated' && $devices->isNotEmpty())
                    <div class="alert alert-warning mb-3">
                        <strong>{{ $ar ? 'ربط جهاز أنشأته في المنصة مسبقاً؟' : 'Linking to a device you already created on the portal?' }}</strong>
                        <p class="mb-0 mt-1 small">{{ $ar ? 'أدخل معرّف الجهاز (UUID) في الحقل الأول أدناه ثم اضغط «إعادة توليد CSR». بعدها اطلب OTP للجهاز في المنصة وأدخل الرمز في الخطوة 3.' : 'Enter the device UUID in the first field below then click «Regenerate CSR». Then request OTP for that device on the portal and enter the code in Step 3.' }}</p>
                    </div>
                @endif
                <form method="POST" action="{{ route('settings.zatca.generate-csr') }}" class="zatca-form">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold">
                                <i class="bi bi-upc-scan me-1"></i>
                                {{ $ar ? 'معرّف جهاز المنصة (UUID) — الصق هنا' : 'Portal device UUID — paste here' }}
                            </label>
                            <input type="text" name="portal_device_uuid" id="portal_device_uuid" class="form-control form-control-lg font-monospace @error('portal_device_uuid') is-invalid @enderror" value="{{ old('portal_device_uuid') }}" placeholder="fcc998f6-0094-4b0b-af75-7cb74ab80112" style="max-width: 420px;">
                            @error('portal_device_uuid')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <p class="zatca-hint mt-1">
                                {{ $ar ? 'من اسم الجهاز في المنصة مثل ' : 'From portal device name e.g. ' }}
                                <code>1-SME|2-SME|3-<strong>fcc998f6-0094-4b0b-af75-7cb74ab80112</strong></code>
                                {{ $ar ? ' ← انسخ الجزء الملون فقط (بدون 1-SME|2-SME|3-) والصقه في الحقل أعلاه.' : ' — copy only the UUID part (without 1-SME|2-SME|3-) and paste in the field above.' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ $ar ? 'الرقم الضريبي (15 رقم)' : 'VAT Number (15 digits)' }} <span class="text-danger">*</span></label>
                            <input type="text" name="vat_number" class="form-control @error('vat_number') is-invalid @enderror" value="{{ old('vat_number', $tenant->vat_number ?? $tenant->tax_number) }}" maxlength="15" pattern="3\d{13}3" placeholder="3xxxxxxxxxxxxx3" required>
                            @error('vat_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <p class="zatca-hint">{{ $ar ? 'يبدأ وينتهي بـ 3 (مثال: 300000000000003)' : 'Must start and end with 3' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ $ar ? 'الاسم القانوني' : 'Legal Name' }} <span class="text-danger">*</span></label>
                            <input type="text" name="legal_name" class="form-control @error('legal_name') is-invalid @enderror" value="{{ old('legal_name', $tenant->legal_name ?? $tenant->name) }}" required>
                            @error('legal_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ $ar ? 'المدينة' : 'City' }}</label>
                            <input type="text" name="city" class="form-control" value="{{ old('city', $tenant->city) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ $ar ? 'نوع الفاتورة (B2B/B2C)' : 'Invoice Type (4 digits)' }}</label>
                            <input type="text" name="invoice_type" class="form-control" value="{{ old('invoice_type', config('zatca.default_invoice_type', '1100')) }}" maxlength="4" pattern="\d{4}" placeholder="1100">
                            <p class="zatca-hint">1100 = {{ $ar ? 'فاتورة ضريبية' : 'Tax Invoice' }}</p>
                        </div>
                        <div class="col-12">
                            <label class="form-label">{{ $ar ? 'العنوان' : 'Address' }}</label>
                            <input type="text" name="address" class="form-control" value="{{ old('address', $tenant->address) }}">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="zatca-btn">
                                <i class="bi bi-key me-2"></i>{{ ($tenant->zatca_status === 'csr_generated' && $ar) ? 'إعادة توليد CSR' : (($tenant->zatca_status === 'csr_generated' && !$ar) ? 'Regenerate CSR' : ($ar ? 'توليد CSR' : 'Generate CSR')) }}
                            </button>
                        </div>
                    </div>
                </form>
            @else
                <div class="zatca-success-msg">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>{{ $ar ? 'تم توليد CSR بنجاح.' : 'CSR generated successfully.' }}</span>
                </div>
                @if($defaultDevice)
                    <div class="alert alert-info mt-3 mb-0 d-flex align-items-start" role="alert">
                        <i class="bi bi-info-circle me-2 mt-1"></i>
                        <div>
                            <strong>{{ $ar ? 'اسم الجهاز في منصة ZATCA (استخدمه عند طلب OTP، بصيغة 1-SME-2-SME-3-UUID):' : 'Device name on ZATCA portal (use when requesting OTP, format 1-SME-2-SME-3-UUID):' }}</strong>
                            <code class="d-block mt-2 p-2 bg-white rounded border">{{ $defaultDevice->common_name }}</code>
                            <p class="mb-0 mt-2 small">{{ $ar ? 'سجّل هذا الاسم في بوابة ZATCA ثم اطلب رمز OTP للجهاز نفسه وأدخل الرمز في الخطوة 3.' : 'Register this exact name on the ZATCA portal, then request OTP for that device and enter the code in Step 3.' }}</p>
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </div>

    {{-- Step 3: OTP & Compliance --}}
    <div class="zatca-card {{ in_array($tenant->zatca_status, ['compliance','production']) ? 'done' : ($tenant->zatca_status === 'csr_generated' ? 'active' : '') }}">
        <div class="zatca-card-header">
            <span class="step-num">3</span>
            <h3>{{ $ar ? 'الخطوة 3: إدخال OTP وربط الامتثال' : 'Step 3: Enter OTP & Compliance' }}</h3>
        </div>
        <div class="zatca-card-body">
            @if($tenant->zatca_status === 'csr_generated' && $defaultDevice)
                <p class="lead">{{ $ar ? 'احصل على رمز OTP من بوابة ZATCA (رابط أدناه)، ثم أدخله هنا لربط شهادة الامتثال.' : 'Get an OTP code from the ZATCA portal (link below), then enter it here to link the compliance certificate.' }}</p>
                <ol class="mb-4 pe-3" style="color: #475569;">
                    <li>{{ $ar ? 'افتح بوابة ZATCA وادخل على قسم الفوترة الإلكترونية.' : 'Open ZATCA portal and go to e-invoicing section.' }}</li>
                    <li>{{ $ar ? 'اطلب OTP للجهاز (EGS) وادخل الرمز هنا خلال صلاحيته.' : 'Request OTP for your device (EGS) and enter the code here before it expires.' }}</li>
                </ol>
                <p class="zatca-hint mb-3">{{ $ar ? 'إذا ظهر «انتهت صلاحية الصفحة»: حدّث الصفحة (F5) ثم أدخل OTP مرة أخرى.' : 'If you see "Page expired": refresh (F5) then enter OTP again.' }}</p>
                <form method="POST" action="{{ route('settings.zatca.submit-otp') }}" id="zatca-otp-form" class="zatca-form">
                    @csrf
                    <input type="hidden" name="device_id" value="{{ $defaultDevice->id }}">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label">{{ $ar ? 'رمز OTP' : 'OTP Code' }}</label>
                            <input type="text" name="otp" class="form-control form-control-lg" placeholder="OTP" autocomplete="one-time-code" required>
                        </div>
                        <div class="col-md-5">
                            <button type="submit" class="zatca-btn w-100">
                                <i class="bi bi-send me-2"></i>{{ $ar ? 'إرسال وربط الامتثال' : 'Submit & Link Compliance' }}
                            </button>
                        </div>
                    </div>
                </form>
                <div class="mt-4">
                    <a href="https://sandbox.zatca.gov.sa/IntegrationSandbox" target="_blank" rel="noopener" class="zatca-portal-link">
                        <i class="bi bi-box-arrow-up-right"></i>
                        {{ $ar ? 'بوابة ZATCA Sandbox' : 'ZATCA Sandbox Portal' }}
                    </a>
                </div>
            @elseif(in_array($tenant->zatca_status, ['compliance','production']))
                <div class="zatca-success-msg">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>{{ $ar ? 'تم إصدار شهادة الامتثال وربطها بنجاح.' : 'Compliance certificate issued and linked successfully.' }}</span>
                </div>
            @else
                <p class="text-muted mb-0">{{ $ar ? 'أكمل الخطوة 2 (توليد CSR) أولاً.' : 'Complete Step 2 (Generate CSR) first.' }}</p>
            @endif
        </div>
    </div>

    {{-- Step 4: Production CSID --}}
    <div class="zatca-card {{ $tenant->zatca_status === 'production' ? 'done' : ($tenant->zatca_status === 'compliance' ? 'active' : '') }}">
        <div class="zatca-card-header">
            <span class="step-num">4</span>
            <h3>{{ $ar ? 'الخطوة 4: طلب شهادة الإنتاج (Production)' : 'Step 4: Request Production CSID' }}</h3>
        </div>
        <div class="zatca-card-body">
            @if($tenant->zatca_status === 'compliance' && $defaultDevice)
                <p class="lead">{{ $ar ? 'بعد نجاح الامتثال، يمكنك طلب شهادة الإنتاج لإصدار فواتير حقيقية معتمدة من ZATCA.' : 'After successful compliance, request the production certificate to issue real ZATCA-compliant invoices.' }}</p>
                <form method="POST" action="{{ route('settings.zatca.request-production') }}">
                    @csrf
                    <input type="hidden" name="device_id" value="{{ $defaultDevice->id }}">
                    <button type="submit" class="zatca-btn">
                        <i class="bi bi-cloud-arrow-up me-2"></i>{{ $ar ? 'طلب شهادة الإنتاج' : 'Request Production CSID' }}
                    </button>
                </form>
            @elseif($tenant->zatca_status === 'production')
                <div class="zatca-success-msg">
                    <i class="bi bi-patch-check-fill"></i>
                    <span>{{ $ar ? 'تم إصدار شهادة الإنتاج. يمكنك إصدار فواتير معتمدة.' : 'Production certificate issued. You can issue compliant invoices.' }}</span>
                </div>
            @else
                <p class="text-muted mb-0">{{ $ar ? 'أكمل الخطوة 3 (إدخال OTP وربط الامتثال) أولاً.' : 'Complete Step 3 (Enter OTP & Compliance) first.' }}</p>
            @endif
        </div>
    </div>

    {{-- Step 5: Done --}}
    <div class="zatca-card {{ $tenant->zatca_status === 'production' ? 'done' : '' }}">
        <div class="zatca-card-header">
            <span class="step-num"><i class="bi bi-check-lg"></i></span>
            <h3>{{ $ar ? 'الخطوة 5: تم الإعداد' : 'Step 5: Setup Complete' }}</h3>
        </div>
        <div class="zatca-card-body">
            @if($tenant->isZatcaReadyForInvoicing())
                <div class="zatca-success-msg mb-3">
                    <i class="bi bi-patch-check-fill"></i>
                    <span>
                        @if($sandbox)
                            {{ $ar ? 'الربط مفعّل (بيئة الامتثال). يمكنك إصدار فواتير تجريبية.' : 'ZATCA connected (Compliance). You can issue trial invoices.' }}
                        @else
                            {{ $ar ? 'الربط مفعّل (الإنتاج). يمكنك إصدار فواتير معتمدة.' : 'ZATCA connected (Production). You can issue compliant invoices.' }}
                        @endif
                    </span>
                </div>
                <a href="{{ url('/accounting/sales-invoices/create') }}" class="zatca-btn zatca-btn-outline">
                    <i class="bi bi-receipt me-2"></i>{{ $ar ? 'إنشاء فاتورة' : 'Create Invoice' }}
                </a>
            @else
                <p class="text-muted mb-0">{{ $ar ? 'أكمل جميع الخطوات أعلاه لتفعيل إصدار الفواتير الإلكترونية المعتمدة.' : 'Complete all steps above to enable compliant e-invoice issuance.' }}</p>
            @endif
        </div>
    </div>

    <div class="zatca-footer">
        <a href="https://sandbox.zatca.gov.sa/IntegrationSandbox" target="_blank" rel="noopener" class="zatca-portal-link">
            <i class="bi bi-link-45deg"></i>
            {{ $ar ? 'بوابة ZATCA للتكامل (Sandbox)' : 'ZATCA Integration Portal (Sandbox)' }}
        </a>
    </div>
</div>
@endsection
