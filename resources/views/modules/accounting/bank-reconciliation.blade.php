@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'التسوية البنكية' : 'Bank Reconciliation')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="bi bi-bank me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'التسوية البنكية' : 'Bank Reconciliation' }}
            </h4>
            <a href="{{ route('accounting.bank-reconciliation.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i>
                {{ app()->getLocale() === 'ar' ? 'إضافة تسوية جديدة' : 'Add New Reconciliation' }}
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
                                <th>{{ app()->getLocale() === 'ar' ? 'حساب البنك' : 'Bank Account' }}</th>
                                <th>{{ app()->getLocale() === 'ar' ? 'تاريخ التسوية' : 'Reconciliation Date' }}</th>
                                <th>{{ app()->getLocale() === 'ar' ? 'رصيد البنك' : 'Bank Balance' }}</th>
                                <th>{{ app()->getLocale() === 'ar' ? 'رصيد الدفاتر' : 'Book Balance' }}</th>
                                <th>{{ app()->getLocale() === 'ar' ? 'الرصيد المعدل' : 'Adjusted Balance' }}</th>
                                <th>{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</th>
                                <th>{{ app()->getLocale() === 'ar' ? 'إجراءات' : 'Actions' }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reconciliations as $reconciliation)
                            <tr>
                                <td>{{ $reconciliation->bankAccount->code }} - {{ app()->getLocale() === 'ar' ? $reconciliation->bankAccount->name_ar : $reconciliation->bankAccount->name_en }}</td>
                                <td>{{ $reconciliation->reconciliation_date->format('Y-m-d') }}</td>
                                <td>{{ number_format($reconciliation->bank_balance, 2) }} ر.س</td>
                                <td>{{ number_format($reconciliation->book_balance, 2) }} ر.س</td>
                                <td><strong>{{ number_format($reconciliation->adjusted_balance, 2) }} ر.س</strong></td>
                                <td>
                                    @if(in_array($reconciliation->status, ['completed', 'مكتمل']))
                                        <span class="badge bg-success">{{ app()->getLocale() === 'ar' ? 'مكتمل' : 'Completed' }}</span>
                                    @elseif(in_array($reconciliation->status, ['draft', 'مسودة']))
                                        <span class="badge bg-warning">{{ app()->getLocale() === 'ar' ? 'مسودة' : 'Draft' }}</span>
                                    @elseif(in_array($reconciliation->status, ['cancelled', 'ملغى']))
                                        <span class="badge bg-danger">{{ app()->getLocale() === 'ar' ? 'ملغى' : 'Cancelled' }}</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $reconciliation->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('accounting.bank-reconciliation.show', $reconciliation->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    <div class="alert alert-info mb-0">
                                        <i class="bi bi-info-circle"></i>
                                        {{ app()->getLocale() === 'ar' ? 'لا توجد تسويات بنكية' : 'No bank reconciliations found' }}
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($reconciliations->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $reconciliations->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

