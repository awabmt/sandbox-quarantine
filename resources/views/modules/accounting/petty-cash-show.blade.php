@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'عرض السند النقدي' : 'Cash Voucher Details')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="bi bi-cash-coin me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'السند النقدي رقم' : 'Cash Voucher #' }} {{ $voucher->voucher_number }}
            </h4>
            <div>
                @if(in_array($voucher->status, ['draft', 'مسودة']))
                    <form action="{{ route('accounting.petty-cash.approve', $voucher->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i>
                            {{ app()->getLocale() === 'ar' ? 'اعتماد' : 'Approve' }}
                        </button>
                    </form>
                @endif
                @if(in_array($voucher->status, ['approved', 'معتمد']))
                    <form action="{{ route('accounting.petty-cash.post', $voucher->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check2-all"></i>
                            {{ app()->getLocale() === 'ar' ? 'ترحيل' : 'Post' }}
                        </button>
                    </form>
                @endif
                <a href="{{ route('accounting.petty-cash') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i>
                    {{ app()->getLocale() === 'ar' ? 'رجوع' : 'Back' }}
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">{{ app()->getLocale() === 'ar' ? 'تفاصيل السند' : 'Voucher Details' }}</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>{{ app()->getLocale() === 'ar' ? 'رقم السند:' : 'Voucher Number:' }}</strong>
                        <p>{{ $voucher->voucher_number }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>{{ app()->getLocale() === 'ar' ? 'التاريخ:' : 'Date:' }}</strong>
                        <p>{{ $voucher->voucher_date->format('Y-m-d') }}</p>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>{{ app()->getLocale() === 'ar' ? 'النوع:' : 'Type:' }}</strong>
                        <p>
                            @if($voucher->type === 'disbursement')
                                <span class="badge bg-danger">{{ app()->getLocale() === 'ar' ? 'صرف' : 'Disbursement' }}</span>
                            @elseif($voucher->type === 'replenishment')
                                <span class="badge bg-success">{{ app()->getLocale() === 'ar' ? 'تعبئة' : 'Replenishment' }}</span>
                            @else
                                <span class="badge bg-warning">{{ app()->getLocale() === 'ar' ? 'تسوية' : 'Adjustment' }}</span>
                            @endif
                        </p>
                    </div>
                    <div class="col-md-6">
                        <strong>{{ app()->getLocale() === 'ar' ? 'المبلغ:' : 'Amount:' }}</strong>
                        <p class="h4 text-primary">{{ number_format($voucher->amount, 2) }} ر.س</p>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>{{ app()->getLocale() === 'ar' ? 'حساب الخزينة النقدية:' : 'Cash Account:' }}</strong>
                        <p>{{ $voucher->cashAccount->code }} - {{ app()->getLocale() === 'ar' ? $voucher->cashAccount->name_ar : $voucher->cashAccount->name_en }}</p>
                    </div>
                    @if($voucher->expenseAccount)
                    <div class="col-md-6">
                        <strong>{{ app()->getLocale() === 'ar' ? 'حساب المصروف:' : 'Expense Account:' }}</strong>
                        <p>{{ $voucher->expenseAccount->code }} - {{ app()->getLocale() === 'ar' ? $voucher->expenseAccount->name_ar : $voucher->expenseAccount->name_en }}</p>
                    </div>
                    @endif
                </div>
                
                @if($voucher->beneficiary_name)
                <div class="row mb-3">
                    <div class="col-12">
                        <strong>{{ app()->getLocale() === 'ar' ? 'اسم المستفيد:' : 'Beneficiary Name:' }}</strong>
                        <p>{{ $voucher->beneficiary_name }}</p>
                    </div>
                </div>
                @endif
                
                <div class="row mb-3">
                    <div class="col-12">
                        <strong>{{ app()->getLocale() === 'ar' ? 'الوصف:' : 'Description:' }}</strong>
                        <p>{{ $voucher->description }}</p>
                    </div>
                </div>
                
                @if($voucher->notes)
                <div class="row mb-3">
                    <div class="col-12">
                        <strong>{{ app()->getLocale() === 'ar' ? 'ملاحظات:' : 'Notes:' }}</strong>
                        <p>{{ $voucher->notes }}</p>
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
                        @if(in_array($voucher->status, ['posted', 'مراجع']))
                            <span class="badge bg-success">{{ app()->getLocale() === 'ar' ? 'مراجع' : 'Posted' }}</span>
                        @elseif(in_array($voucher->status, ['approved', 'معتمد']))
                            <span class="badge bg-primary">{{ app()->getLocale() === 'ar' ? 'معتمد' : 'Approved' }}</span>
                        @elseif(in_array($voucher->status, ['draft', 'مسودة']))
                            <span class="badge bg-warning">{{ app()->getLocale() === 'ar' ? 'مسودة' : 'Draft' }}</span>
                        @elseif(in_array($voucher->status, ['cancelled', 'ملغى']))
                            <span class="badge bg-danger">{{ app()->getLocale() === 'ar' ? 'ملغى' : 'Cancelled' }}</span>
                        @else
                            <span class="badge bg-secondary">{{ $voucher->status }}</span>
                        @endif
                    </div>
                </div>
                
                <div class="mb-3">
                    <strong>{{ app()->getLocale() === 'ar' ? 'أعد بواسطة:' : 'Prepared By:' }}</strong>
                    <p>{{ $voucher->preparedBy->name ?? '-' }}</p>
                </div>
                
                @if($voucher->approved_by)
                <div class="mb-3">
                    <strong>{{ app()->getLocale() === 'ar' ? 'اعتمد بواسطة:' : 'Approved By:' }}</strong>
                    <p>{{ $voucher->approvedBy->name ?? '-' }}</p>
                    @if($voucher->approved_at)
                        <small class="text-muted">{{ $voucher->approved_at->format('Y-m-d H:i') }}</small>
                    @endif
                </div>
                @endif
                
                @if($voucher->posted_by)
                <div class="mb-3">
                    <strong>{{ app()->getLocale() === 'ar' ? 'رحل بواسطة:' : 'Posted By:' }}</strong>
                    <p>{{ $voucher->postedBy->name ?? '-' }}</p>
                    @if($voucher->posted_at)
                        <small class="text-muted">{{ $voucher->posted_at->format('Y-m-d H:i') }}</small>
                    @endif
                </div>
                @endif
                
                @if($voucher->journalEntry)
                <div class="mb-3">
                    <strong>{{ app()->getLocale() === 'ar' ? 'القيد المحاسبي:' : 'Journal Entry:' }}</strong>
                    <p>
                        <a href="{{ route('accounting.journal-entry.show', $voucher->journalEntry->id) }}" class="text-decoration-none">
                            {{ $voucher->journalEntry->entry_number }}
                        </a>
                    </p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

