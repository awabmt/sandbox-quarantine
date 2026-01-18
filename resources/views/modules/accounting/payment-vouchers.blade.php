@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'سندات الصرف' : 'Payment Vouchers')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="bi bi-cash-coin me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'سندات الصرف' : 'Payment Vouchers' }}
            </h4>
            <a href="{{ route('accounting.payment-voucher.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i>
                {{ app()->getLocale() === 'ar' ? 'إضافة سند صرف' : 'Add Payment Voucher' }}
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
                                <th>{{ app()->getLocale() === 'ar' ? 'المستفيد' : 'Beneficiary' }}</th>
                                <th>{{ app()->getLocale() === 'ar' ? 'المبلغ' : 'Amount' }}</th>
                                <th>{{ app()->getLocale() === 'ar' ? 'طريقة الدفع' : 'Payment Method' }}</th>
                                <th>{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</th>
                                <th>{{ app()->getLocale() === 'ar' ? 'إجراءات' : 'Actions' }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($vouchers as $voucher)
                            <tr>
                                <td><strong>{{ $voucher->voucher_number }}</strong></td>
                                <td>{{ $voucher->voucher_date->format('Y-m-d') }}</td>
                                <td>{{ $voucher->beneficiary_name ?? '-' }}</td>
                                <td>{{ number_format($voucher->amount, 2) }} ر.س</td>
                                <td>
                                    @if($voucher->payment_method === 'cash')
                                        <span class="badge bg-info">{{ app()->getLocale() === 'ar' ? 'نقدي' : 'Cash' }}</span>
                                    @elseif($voucher->payment_method === 'bank')
                                        <span class="badge bg-primary">{{ app()->getLocale() === 'ar' ? 'بنكي' : 'Bank' }}</span>
                                    @elseif($voucher->payment_method === 'cheque')
                                        <span class="badge bg-warning">{{ app()->getLocale() === 'ar' ? 'شيك' : 'Cheque' }}</span>
                                    @else
                                        <span class="badge bg-secondary">{{ app()->getLocale() === 'ar' ? 'تحويل' : 'Transfer' }}</span>
                                    @endif
                                </td>
                                <td>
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
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('accounting.payment-voucher.show', $voucher->id) }}" class="btn btn-sm btn-outline-primary" title="{{ app()->getLocale() === 'ar' ? 'عرض' : 'View' }}">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if(in_array($voucher->status, ['draft', 'مسودة']))
                                        <a href="{{ route('accounting.payment-voucher.edit', $voucher->id) }}" class="btn btn-sm btn-outline-warning" title="{{ app()->getLocale() === 'ar' ? 'تعديل' : 'Edit' }}">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('accounting.payment-voucher.delete', $voucher->id) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ app()->getLocale() === 'ar' ? 'هل أنت متأكد من حذف هذا السند؟' : 'Are you sure you want to delete this voucher?' }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="{{ app()->getLocale() === 'ar' ? 'حذف' : 'Delete' }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    <div class="alert alert-info mb-0">
                                        <i class="bi bi-info-circle"></i>
                                        {{ app()->getLocale() === 'ar' ? 'لا توجد سندات صرف' : 'No payment vouchers found' }}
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

