@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'الصندوق الصغير' : 'Petty Cash')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="bi bi-wallet2 me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'الصندوق الصغير' : 'Petty Cash' }}
            </h4>
            <a href="{{ route('accounting.petty-cash.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i>
                {{ app()->getLocale() === 'ar' ? 'إضافة إذن صرف' : 'Add Petty Cash Voucher' }}
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>{{ app()->getLocale() === 'ar' ? 'رقم السند' : 'Voucher #' }}</th>
                                <th>{{ app()->getLocale() === 'ar' ? 'التاريخ' : 'Date' }}</th>
                                <th>{{ app()->getLocale() === 'ar' ? 'النوع' : 'Type' }}</th>
                                <th>{{ app()->getLocale() === 'ar' ? 'المبلغ' : 'Amount' }}</th>
                                <th>{{ app()->getLocale() === 'ar' ? 'الوصف' : 'Description' }}</th>
                                <th>{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</th>
                                <th>{{ app()->getLocale() === 'ar' ? 'إجراءات' : 'Actions' }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($vouchers as $voucher)
                            <tr>
                                <td><strong>{{ $voucher->voucher_number }}</strong></td>
                                <td>{{ $voucher->voucher_date->format('Y-m-d') }}</td>
                                <td>
                                    @if($voucher->type === 'disbursement')
                                        <span class="badge bg-danger">{{ app()->getLocale() === 'ar' ? 'صرف' : 'Disbursement' }}</span>
                                    @elseif($voucher->type === 'replenishment')
                                        <span class="badge bg-success">{{ app()->getLocale() === 'ar' ? 'تعبئة' : 'Replenishment' }}</span>
                                    @else
                                        <span class="badge bg-warning">{{ app()->getLocale() === 'ar' ? 'تسوية' : 'Adjustment' }}</span>
                                    @endif
                                </td>
                                <td>{{ number_format($voucher->amount, 2) }} ر.س</td>
                                <td>{{ Str::limit($voucher->description, 50) }}</td>
                                <td>
                                    @if($voucher->status === 'posted')
                                        <span class="badge bg-success">{{ app()->getLocale() === 'ar' ? 'مراجع' : 'Posted' }}</span>
                                    @elseif($voucher->status === 'approved')
                                        <span class="badge bg-primary">{{ app()->getLocale() === 'ar' ? 'معتمد' : 'Approved' }}</span>
                                    @elseif($voucher->status === 'draft')
                                        <span class="badge bg-warning">{{ app()->getLocale() === 'ar' ? 'مسودة' : 'Draft' }}</span>
                                    @else
                                        <span class="badge bg-danger">{{ app()->getLocale() === 'ar' ? 'ملغى' : 'Cancelled' }}</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('accounting.petty-cash.show', $voucher->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    <div class="alert alert-info mb-0">
                                        <i class="bi bi-info-circle"></i>
                                        {{ app()->getLocale() === 'ar' ? 'لا توجد إيذنات صرف' : 'No petty cash vouchers found' }}
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($vouchers->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $vouchers->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

