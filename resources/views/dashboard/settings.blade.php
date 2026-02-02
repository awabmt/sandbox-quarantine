@extends('layouts.dashboard')

@section('title', app()->getLocale() === 'ar' ? 'الإعدادات' : 'Settings')

@push('styles')
<style>
    .card-body {
        max-height: 600px;
        overflow-y: auto;
    }
    
    .card-body::-webkit-scrollbar {
        width: 6px;
    }
    
    .card-body::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    .card-body::-webkit-scrollbar-thumb {
        background: #17a2b8;
        border-radius: 10px;
    }
    
    .table-responsive {
        max-height: 400px;
        overflow-y: auto;
    }
    
    .table-responsive::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }
    
    .table-responsive::-webkit-scrollbar-thumb {
        background: #17a2b8;
        border-radius: 10px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">
        <i class="bi bi-gear"></i>
        {{ app()->getLocale() === 'ar' ? 'الإعدادات' : 'Settings' }}
    </h1>

    @if(auth()->user()->isOwner() || in_array(auth()->user()->role, ['admin', 'accountant']))
    <!-- ZATCA - الفوترة الإلكترونية -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #f8fafc 0%, #fff 100%);">
            <h6 class="m-0 font-weight-bold" style="color: #17a2b8;">
                <i class="bi bi-shield-check me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'ربط ZATCA - الفوترة الإلكترونية' : 'ZATCA E-Invoicing' }}
            </h6>
            <a href="{{ url('/settings/zatca') }}" class="btn btn-outline-primary btn-sm">
                {{ app()->getLocale() === 'ar' ? 'إعداد ZATCA' : 'ZATCA Setup' }}
            </a>
        </div>
        <div class="card-body">
            <p class="text-muted small mb-0">
                {{ app()->getLocale() === 'ar' ? 'ربط شركتك مع هيئة الزكاة والضريبة والجمارك لإصدار فواتير إلكترونية معتمدة.' : 'Connect your company with ZATCA to issue compliant e-invoices.' }}
            </p>
        </div>
    </div>
    @endif

    <!-- Company Settings -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold" style="color: #17a2b8;">
                {{ app()->getLocale() === 'ar' ? 'إعدادات الشركة' : 'Company Settings' }}
            </h6>
        </div>
        <div class="card-body">
            @if(auth()->user()->isOwner())
                <form method="POST" action="{{ route('settings.update') }}">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'اسم الشركة' : 'Company Name' }}</label>
                            <input type="text" class="form-control" name="name" value="{{ $tenant->name }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'كود الشركة' : 'Company Code' }}</label>
                            <input type="text" class="form-control" value="{{ $tenant->company_code }}" readonly>
                            <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'كود الشركة ثابت ولا يمكن تعديله' : 'Company code is fixed and cannot be changed' }}</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الهاتف' : 'Phone' }}</label>
                            <input type="text" class="form-control" name="phone" value="{{ $tenant->phone }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'المدينة' : 'City' }}</label>
                            <input type="text" class="form-control" name="city" value="{{ $tenant->city }}">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'العنوان' : 'Address' }}</label>
                            <textarea class="form-control" name="address" rows="3">{{ $tenant->address }}</textarea>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الرقم الضريبي' : 'Tax Number' }}</label>
                            <input type="text" class="form-control" name="tax_number" value="{{ $tenant->tax_number }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'رقم السجل التجاري' : 'CR Number' }}</label>
                            <input type="text" class="form-control" name="cr_number" value="{{ $tenant->cr_number }}">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i>
                        {{ app()->getLocale() === 'ar' ? 'حفظ التغييرات' : 'Save Changes' }}
                    </button>
                </form>
            @else
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i>
                    {{ app()->getLocale() === 'ar' ? 'فقط مالك الشركة يمكنه تعديل إعدادات الشركة' : 'Only the company owner can modify company settings' }}
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>{{ app()->getLocale() === 'ar' ? 'اسم الشركة:' : 'Company Name:' }}</strong>
                        <p>{{ $tenant->name }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>{{ app()->getLocale() === 'ar' ? 'كود الشركة:' : 'Company Code:' }}</strong>
                        <p><code>{{ $tenant->company_code }}</code></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني:' : 'Email:' }}</strong>
                        <p>{{ $tenant->email ?? '-' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>{{ app()->getLocale() === 'ar' ? 'الهاتف:' : 'Phone:' }}</strong>
                        <p>{{ $tenant->phone ?? '-' }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Subscription Information -->
    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold" style="color: #17a2b8;">
                {{ app()->getLocale() === 'ar' ? 'الاشتراكات' : 'Subscriptions' }}
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>{{ app()->getLocale() === 'ar' ? 'البرنامج' : 'Program' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'تاريخ الانتهاء' : 'Expires At' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tenant->activeSubscriptions as $subscription)
                            <tr>
                                <td>{{ $subscription->package->{'name_' . app()->getLocale()} }}</td>
                                <td>
                                    <span class="badge bg-success">
                                        {{ app()->getLocale() === 'ar' ? 'نشط' : 'Active' }}
                                    </span>
                                </td>
                                <td>{{ $subscription->ends_at ? $subscription->ends_at->format('Y-m-d') : '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">
                                    {{ app()->getLocale() === 'ar' ? 'لا توجد اشتراكات نشطة' : 'No active subscriptions' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
