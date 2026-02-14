@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'سندات الصرف' : 'Payment Vouchers')

@section('content')
<div class="container-fluid py-4">
    {{-- Page Header --}}
    <div class="page-header-merp">
        <h2 class="page-title-merp">
            <i class="bi bi-cash-coin {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
            {{ app()->getLocale() === 'ar' ? 'سندات الصرف' : 'Payment Vouchers' }}
        </h2>
        <a href="{{ route('accounting.payment-voucher.create') }}" class="btn btn-merp">
            <i class="bi bi-plus-circle {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
            {{ app()->getLocale() === 'ar' ? 'إضافة سند صرف' : 'Add Payment Voucher' }}
        </a>
    </div>

    {{-- Table --}}
    <div class="card-merp-modern">
        <div class="table-responsive">
            <table class="table table-merp-modern table-hover">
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
                            <div class="d-flex gap-2">
                                <a href="{{ route('accounting.payment-voucher.show', $voucher->id) }}" class="btn btn-merp-outline btn-sm" title="{{ app()->getLocale() === 'ar' ? 'عرض' : 'View' }}">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if(in_array($voucher->status, ['draft', 'مسودة']))
                                <a href="{{ route('accounting.payment-voucher.edit', $voucher->id) }}" class="btn btn-merp-outline btn-sm" title="{{ app()->getLocale() === 'ar' ? 'تعديل' : 'Edit' }}">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('accounting.payment-voucher.delete', $voucher->id) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ app()->getLocale() === 'ar' ? 'هل أنت متأكد من حذف هذا السند؟' : 'Are you sure you want to delete this voucher?' }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-merp-outline btn-sm text-danger" title="{{ app()->getLocale() === 'ar' ? 'حذف' : 'Delete' }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 4rem; color: #94a3b8;"></i>
                            <h5 class="mt-3" style="color: #1e3a5f; font-weight: 800;">
                                {{ app()->getLocale() === 'ar' ? 'لا توجد سندات صرف' : 'No Payment Vouchers' }}
                            </h5>
                            <p class="text-muted">{{ app()->getLocale() === 'ar' ? 'لم يتم العثور على أي سندات.' : 'No payment vouchers found.' }}</p>
                            <a href="{{ route('accounting.payment-voucher.create') }}" class="btn btn-merp mt-3">
                                <i class="bi bi-plus-circle {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
                                {{ app()->getLocale() === 'ar' ? 'إضافة سند صرف' : 'Add Payment Voucher' }}
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($vouchers->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $vouchers->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
