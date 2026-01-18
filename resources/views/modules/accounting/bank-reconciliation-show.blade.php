@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'عرض التسوية البنكية' : 'Bank Reconciliation Details')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="bi bi-bank me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'التسوية البنكية' : 'Bank Reconciliation' }}
            </h4>
            <a href="{{ route('accounting.bank-reconciliation') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i>
                {{ app()->getLocale() === 'ar' ? 'رجوع' : 'Back' }}
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">{{ app()->getLocale() === 'ar' ? 'تفاصيل التسوية' : 'Reconciliation Details' }}</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>{{ app()->getLocale() === 'ar' ? 'حساب البنك:' : 'Bank Account:' }}</strong>
                        <p>{{ $reconciliation->bankAccount->code }} - {{ app()->getLocale() === 'ar' ? $reconciliation->bankAccount->name_ar : $reconciliation->bankAccount->name_en }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>{{ app()->getLocale() === 'ar' ? 'تاريخ التسوية:' : 'Reconciliation Date:' }}</strong>
                        <p>{{ $reconciliation->reconciliation_date->format('Y-m-d') }}</p>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>{{ app()->getLocale() === 'ar' ? 'رصيد البنك (حسب الكشف):' : 'Bank Balance (from statement):' }}</strong>
                        <p class="h5">{{ number_format($reconciliation->bank_balance, 2) }} ر.س</p>
                    </div>
                    <div class="col-md-6">
                        <strong>{{ app()->getLocale() === 'ar' ? 'رصيد الدفاتر:' : 'Book Balance:' }}</strong>
                        <p class="h5">{{ number_format($reconciliation->book_balance, 2) }} ر.س</p>
                    </div>
                </div>
                
                <hr>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>{{ app()->getLocale() === 'ar' ? 'إيداعات قيد التحويل:' : 'Deposits in Transit:' }}</strong>
                        <p class="text-success">+ {{ number_format($reconciliation->deposits_in_transit, 2) }} ر.س</p>
                    </div>
                    <div class="col-md-6">
                        <strong>{{ app()->getLocale() === 'ar' ? 'شيكات تحت التحصيل:' : 'Outstanding Cheques:' }}</strong>
                        <p class="text-danger">- {{ number_format($reconciliation->outstanding_cheques, 2) }} ر.س</p>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>{{ app()->getLocale() === 'ar' ? 'رسوم البنك:' : 'Bank Charges:' }}</strong>
                        <p class="text-danger">- {{ number_format($reconciliation->bank_charges, 2) }} ر.س</p>
                    </div>
                    <div class="col-md-6">
                        <strong>{{ app()->getLocale() === 'ar' ? 'فوائد محققة:' : 'Interest Earned:' }}</strong>
                        <p class="text-success">+ {{ number_format($reconciliation->interest_earned, 2) }} ر.س</p>
                    </div>
                </div>
                
                <hr>
                
                <div class="row mb-3">
                    <div class="col-12">
                        <strong class="h4">{{ app()->getLocale() === 'ar' ? 'الرصيد المعدل:' : 'Adjusted Balance:' }}</strong>
                        <p class="h3 text-primary">{{ number_format($reconciliation->adjusted_balance, 2) }} ر.س</p>
                        <small class="text-muted">
                            {{ app()->getLocale() === 'ar' ? 'رصيد الدفاتر + إيداعات قيد التحويل - شيكات تحت التحصيل - رسوم البنك + فوائد محققة' : 'Book Balance + Deposits in Transit - Outstanding Cheques - Bank Charges + Interest Earned' }}
                        </small>
                    </div>
                </div>
                
                @if($reconciliation->notes)
                <div class="row mb-3">
                    <div class="col-12">
                        <strong>{{ app()->getLocale() === 'ar' ? 'ملاحظات:' : 'Notes:' }}</strong>
                        <p>{{ $reconciliation->notes }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">{{ app()->getLocale() === 'ar' ? 'الحالة والمعلومات' : 'Status & Information' }}</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>{{ app()->getLocale() === 'ar' ? 'الحالة:' : 'Status:' }}</strong>
                    <div class="mt-2">
                        @if(in_array($reconciliation->status, ['completed', 'مكتمل']))
                            <span class="badge bg-success">{{ app()->getLocale() === 'ar' ? 'مكتمل' : 'Completed' }}</span>
                        @elseif(in_array($reconciliation->status, ['draft', 'مسودة']))
                            <span class="badge bg-warning">{{ app()->getLocale() === 'ar' ? 'مسودة' : 'Draft' }}</span>
                        @elseif(in_array($reconciliation->status, ['cancelled', 'ملغى']))
                            <span class="badge bg-danger">{{ app()->getLocale() === 'ar' ? 'ملغى' : 'Cancelled' }}</span>
                        @else
                            <span class="badge bg-secondary">{{ $reconciliation->status }}</span>
                        @endif
                    </div>
                </div>
                
                <div class="mb-3">
                    <strong>{{ app()->getLocale() === 'ar' ? 'أعد بواسطة:' : 'Prepared By:' }}</strong>
                    <p>{{ $reconciliation->preparedBy->name ?? '-' }}</p>
                </div>
                
                @if($reconciliation->approved_by)
                <div class="mb-3">
                    <strong>{{ app()->getLocale() === 'ar' ? 'اعتمد بواسطة:' : 'Approved By:' }}</strong>
                    <p>{{ $reconciliation->approvedBy->name ?? '-' }}</p>
                    @if($reconciliation->approved_at)
                        <small class="text-muted">{{ $reconciliation->approved_at->format('Y-m-d H:i') }}</small>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

