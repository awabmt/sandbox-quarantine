@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'فواتير المبيعات' : 'Sales Invoices')

@section('content')
<div class="row g-4">
    <!-- Header -->
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1" style="font-weight: 800; color: #1e3a5f;">
                    <i class="bi bi-receipt {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}" style="color: #00A89C;"></i>
                    {{ app()->getLocale() === 'ar' ? 'فواتير المبيعات' : 'Sales Invoices' }}
                </h2>
                <p class="text-muted mb-0">{{ app()->getLocale() === 'ar' ? 'إدارة فواتير المبيعات وإنشاء القيود المحاسبية التلقائية' : 'Manage sales invoices and auto-generate journal entries' }}</p>
            </div>
            <a href="{{ route('accounting.sales-invoice.create') }}" class="btn btn-primary" style="background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%); border: none; border-radius: 12px; padding: 12px 24px; font-weight: 700; box-shadow: 0 4px 15px rgba(0, 168, 156, 0.3);">
                <i class="bi bi-plus-circle {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
                {{ app()->getLocale() === 'ar' ? 'فاتورة جديدة' : 'New Invoice' }}
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="col-12">
        <div class="card" style="border-radius: 16px; border: 1px solid rgba(30, 58, 95, 0.08);">
            <div class="card-body">
                <form action="{{ route('accounting.sales-invoices') }}" method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'البحث' : 'Search' }}</label>
                        <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="{{ app()->getLocale() === 'ar' ? 'رقم الفاتورة أو اسم العميل' : 'Invoice number or customer name' }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</label>
                        <select name="status" class="form-select">
                            <option value="">{{ app()->getLocale() === 'ar' ? 'الكل' : 'All' }}</option>
                            <option value="مسودة" {{ request('status') === 'مسودة' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'مسودة' : 'Draft' }}</option>
                            <option value="صادرة" {{ request('status') === 'صادرة' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'صادرة' : 'Issued' }}</option>
                            <option value="ملغاة" {{ request('status') === 'ملغاة' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'ملغاة' : 'Cancelled' }}</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'من تاريخ' : 'From Date' }}</label>
                        <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'إلى تاريخ' : 'To Date' }}</label>
                        <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                    </div>
                    <div class="col-md-3 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i>
                            {{ app()->getLocale() === 'ar' ? 'بحث' : 'Search' }}
                        </button>
                        <a href="{{ route('accounting.sales-invoices') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i>
                            {{ app()->getLocale() === 'ar' ? 'مسح' : 'Clear' }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Invoices Table -->
    <div class="col-12">
        <div class="accounting-table">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>{{ app()->getLocale() === 'ar' ? 'رقم الفاتورة' : 'Invoice #' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'التاريخ' : 'Date' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'العميل' : 'Customer' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'النوع' : 'Type' }}</th>
                            <th class="text-end">{{ app()->getLocale() === 'ar' ? 'الإجمالي' : 'Total' }}</th>
                            <th class="text-center">{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</th>
                            <th class="text-center">{{ app()->getLocale() === 'ar' ? 'القيد' : 'Entry' }}</th>
                            <th class="text-center">{{ app()->getLocale() === 'ar' ? 'إجراءات' : 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($invoices as $invoice)
                        <tr>
                            <td><strong style="color: #1e3a5f; font-weight: 800;">{{ $invoice->invoice_number }}</strong></td>
                            <td style="color: #64748b;">{{ $invoice->invoice_date->format('Y-m-d') }}</td>
                            <td>{{ $invoice->customer_name }}</td>
                            <td>
                                <span class="badge" style="background: rgba(99, 102, 241, 0.1); color: #6366f1;">
                                    {{ str_replace('_', ' ', $invoice->invoice_type) }}
                                </span>
                            </td>
                            <td class="text-end" style="font-weight: 700; color: #10b981;">{{ number_format($invoice->total, 2) }} <small class="text-muted">ر.س</small></td>
                            <td class="text-center">
                                @if(in_array($invoice->status, ['صادرة', 'issued']))
                                    <span class="accounting-badge" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">{{ app()->getLocale() === 'ar' ? 'صادرة' : 'Issued' }}</span>
                                @elseif(in_array($invoice->status, ['مسودة', 'draft']))
                                    <span class="accounting-badge" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">{{ app()->getLocale() === 'ar' ? 'مسودة' : 'Draft' }}</span>
                                @elseif(in_array($invoice->status, ['ملغاة', 'cancelled']))
                                    <span class="accounting-badge" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white;">{{ app()->getLocale() === 'ar' ? 'ملغاة' : 'Cancelled' }}</span>
                                @else
                                    <span class="accounting-badge" style="background: linear-gradient(135deg, #94a3b8 0%, #64748b 100%); color: white;">{{ $invoice->status }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($invoice->journal_entry_id)
                                    <a href="{{ route('accounting.journal-entry.show', $invoice->journal_entry_id) }}" class="btn btn-sm btn-outline-success" title="{{ app()->getLocale() === 'ar' ? 'عرض القيد' : 'View Entry' }}">
                                        <i class="bi bi-journal-check"></i>
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="{{ route('accounting.sales-invoice.show', $invoice->id) }}" class="btn btn-sm" style="background: linear-gradient(135deg, rgba(0, 168, 156, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%); color: #00A89C; border: none; border-radius: 8px; padding: 6px 12px;">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if(in_array($invoice->status, ['مسودة', 'draft']))
                                    <form action="{{ route('accounting.sales-invoice.delete', $invoice->id) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ app()->getLocale() === 'ar' ? 'هل أنت متأكد من حذف هذه الفاتورة؟' : 'Are you sure you want to delete this invoice?' }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius: 8px; padding: 6px 12px;">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div style="width: 80px; height: 80px; border-radius: 20px; background: linear-gradient(135deg, rgba(0, 168, 156, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%); display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: #00A89C; font-size: 2.5rem;">
                                    <i class="bi bi-receipt"></i>
                                </div>
                                <h5 style="color: #1e3a5f; font-weight: 800;">{{ app()->getLocale() === 'ar' ? 'لا توجد فواتير' : 'No Invoices' }}</h5>
                                <p class="text-muted mb-3">{{ app()->getLocale() === 'ar' ? 'ابدأ بإنشاء فاتورة جديدة' : 'Start by creating a new invoice' }}</p>
                                <a href="{{ route('accounting.sales-invoice.create') }}" class="btn btn-primary" style="background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%); border: none; border-radius: 12px;">
                                    <i class="bi bi-plus-circle {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
                                    {{ app()->getLocale() === 'ar' ? 'إنشاء فاتورة' : 'Create Invoice' }}
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($invoices->hasPages())
            <div class="card-footer bg-transparent border-0 py-3">
                {{ $invoices->withQueryString()->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

