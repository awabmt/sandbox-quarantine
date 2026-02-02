@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'عرض الفاتورة' : 'View Invoice')

@section('content')
@php $tenant = app('tenant'); @endphp
@if(!$tenant->isZatcaReadyForInvoicing())
    <div class="alert alert-warning d-flex align-items-center flex-wrap gap-3 mb-4" style="border-radius: 12px;">
        <i class="bi bi-exclamation-triangle-fill flex-shrink-0" style="font-size: 1.5rem;"></i>
        <div class="flex-grow-1" style="min-width: 200px;">
            <strong>{{ app()->getLocale() === 'ar' ? 'لا يمكن اعتماد الفاتورة قبل تفعيل ربط ZATCA' : 'Cannot approve invoice before ZATCA is connected' }}</strong>
            <p class="mb-0 mt-1">{{ app()->getLocale() === 'ar' ? 'يرجى إكمال إعداد الفوترة الإلكترونية من صفحة إعدادات ZATCA.' : 'Please complete e-invoicing setup from ZATCA settings page.' }}</p>
        </div>
        @if(auth()->user() && auth()->user()->role === 'owner')
            <a href="{{ url('/settings/zatca') }}" class="btn btn-warning flex-shrink-0" style="text-decoration: none; white-space: nowrap;">{{ app()->getLocale() === 'ar' ? 'إعداد ZATCA' : 'ZATCA Setup' }}</a>
        @else
            <span class="badge bg-secondary flex-shrink-0" style="font-size: 0.9rem;">{{ app()->getLocale() === 'ar' ? 'يتطلب صلاحية المالك' : 'Owner access required' }}</span>
        @endif
    </div>
@endif
<div class="row g-4">
    <!-- Header -->
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1" style="font-weight: 800; color: #1e3a5f;">
                    <i class="bi bi-receipt {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}" style="color: #00A89C;"></i>
                    {{ app()->getLocale() === 'ar' ? 'فاتورة رقم' : 'Invoice #' }}: {{ $invoice->invoice_number }}
                </h2>
                <p class="text-muted mb-0">{{ $invoice->invoice_date->format('Y-m-d') }}</p>
            </div>
            <div class="d-flex gap-2">
                @if(in_array($invoice->status, ['مسودة', 'draft']))
                    @if($tenant->isZatcaReadyForInvoicing() && ($isMappingConfigured ?? false))
                        <form action="{{ route('accounting.sales-invoice.issue', $invoice->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success" onclick="return confirm('{{ app()->getLocale() === 'ar' ? 'هل أنت متأكد من إصدار هذه الفاتورة؟ سيتم إنشاء القيد المحاسبي تلقائياً.' : 'Are you sure you want to issue this invoice? A journal entry will be created automatically.' }}')">
                                <i class="bi bi-check-circle {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
                                {{ app()->getLocale() === 'ar' ? 'إصدار الفاتورة' : 'Issue Invoice' }}
                            </button>
                        </form>
                    @else
                        @if(!($isMappingConfigured ?? false))
                            <a href="{{ url('/accounting/settings/account-mapping') }}" class="btn btn-danger" style="text-decoration: none;">{{ app()->getLocale() === 'ar' ? 'تكوين ربط الحسابات أولاً' : 'Configure Account Mapping First' }}</a>
                        @elseif(!$tenant->isZatcaReadyForInvoicing())
                            @if(auth()->user() && in_array(auth()->user()->role, ['owner', 'admin']))
                                <a href="{{ url('/settings/zatca') }}" class="btn btn-warning" style="text-decoration: none;">{{ app()->getLocale() === 'ar' ? 'تفعيل ZATCA أولاً' : 'Enable ZATCA First' }}</a>
                            @else
                                <span class="btn btn-secondary disabled">{{ app()->getLocale() === 'ar' ? 'يتطلب صلاحية المالك' : 'Owner access required' }}</span>
                            @endif
                        @endif
                    @endif
                @endif
                <a href="{{ url('/accounting/sales-invoices/' . $invoice->id . '/print') }}" target="_blank" class="btn btn-outline-primary">
                    <i class="bi bi-printer {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
                    {{ app()->getLocale() === 'ar' ? 'طباعة' : 'Print' }}
                </a>
                <a href="{{ route('accounting.sales-invoices') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }} {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
                    {{ app()->getLocale() === 'ar' ? 'العودة' : 'Back' }}
                </a>
            </div>
        </div>
    </div>

    <!-- Status Badge -->
    <div class="col-12">
        @php
            $isIssued = in_array($invoice->status, ['صادرة', 'issued']);
            $isDraft = in_array($invoice->status, ['مسودة', 'draft']);
            $isCancelled = in_array($invoice->status, ['ملغاة', 'cancelled']);
        @endphp
        <div class="alert {{ $isIssued ? 'alert-success' : ($isDraft ? 'alert-warning' : 'alert-danger') }}" style="border-radius: 12px;">
            <div class="d-flex align-items-center">
                <i class="bi {{ $isIssued ? 'bi-check-circle-fill' : ($isDraft ? 'bi-pencil-fill' : 'bi-x-circle-fill') }} {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}" style="font-size: 1.5rem;"></i>
                <div>
                    <strong>
                        {{ app()->getLocale() === 'ar' ? 'حالة الفاتورة' : 'Invoice Status' }}:
                        @if($isIssued)
                            {{ app()->getLocale() === 'ar' ? 'صادرة' : 'Issued' }}
                        @elseif($isDraft)
                            {{ app()->getLocale() === 'ar' ? 'مسودة' : 'Draft' }}
                        @elseif($isCancelled)
                            {{ app()->getLocale() === 'ar' ? 'ملغاة' : 'Cancelled' }}
                        @else
                            {{ $invoice->status }}
                        @endif
                    </strong>
                    @if($invoice->journal_entry_id)
                        <br><small>{{ app()->getLocale() === 'ar' ? 'القيد المحاسبي' : 'Journal Entry' }}: 
                            <a href="{{ route('accounting.journal-entry.show', $invoice->journal_entry_id) }}">{{ $invoice->journalEntry->entry_number ?? '' }}</a>
                        </small>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Invoice Details -->
    <div class="col-md-6">
        <div class="card" style="border-radius: 16px; border: 1px solid rgba(30, 58, 95, 0.08); height: 100%;">
            <div class="card-header" style="background: #f8fafc; border-radius: 16px 16px 0 0;">
                <h6 class="mb-0" style="font-weight: 700;">
                    <i class="bi bi-info-circle {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}" style="color: #00A89C;"></i>
                    {{ app()->getLocale() === 'ar' ? 'بيانات الفاتورة' : 'Invoice Details' }}
                </h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <td class="text-muted">{{ app()->getLocale() === 'ar' ? 'رقم الفاتورة' : 'Invoice Number' }}:</td>
                        <td><strong>{{ $invoice->invoice_number }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">{{ app()->getLocale() === 'ar' ? 'تاريخ الفاتورة' : 'Invoice Date' }}:</td>
                        <td>{{ $invoice->invoice_date->format('Y-m-d') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">{{ app()->getLocale() === 'ar' ? 'تاريخ الاستحقاق' : 'Due Date' }}:</td>
                        <td>{{ $invoice->due_date ? $invoice->due_date->format('Y-m-d') : '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">{{ app()->getLocale() === 'ar' ? 'نوع الفاتورة' : 'Invoice Type' }}:</td>
                        <td>{{ str_replace('_', ' ', $invoice->invoice_type) }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">{{ app()->getLocale() === 'ar' ? 'منشئ الفاتورة' : 'Created By' }}:</td>
                        <td>{{ $invoice->creator->name ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card" style="border-radius: 16px; border: 1px solid rgba(30, 58, 95, 0.08); height: 100%;">
            <div class="card-header" style="background: #f8fafc; border-radius: 16px 16px 0 0;">
                <h6 class="mb-0" style="font-weight: 700;">
                    <i class="bi bi-person {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}" style="color: #00A89C;"></i>
                    {{ app()->getLocale() === 'ar' ? 'بيانات العميل' : 'Customer Details' }}
                </h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <td class="text-muted">{{ app()->getLocale() === 'ar' ? 'اسم العميل' : 'Customer Name' }}:</td>
                        <td><strong>{{ $invoice->customer_name }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">{{ app()->getLocale() === 'ar' ? 'الرقم الضريبي' : 'Tax Number' }}:</td>
                        <td>{{ $invoice->customer_tax_number ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">{{ app()->getLocale() === 'ar' ? 'الهاتف' : 'Phone' }}:</td>
                        <td>{{ $invoice->customer_phone ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني' : 'Email' }}:</td>
                        <td>{{ $invoice->customer_email ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">{{ app()->getLocale() === 'ar' ? 'العنوان' : 'Address' }}:</td>
                        <td>{{ $invoice->customer_address ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Items Table -->
    <div class="col-12">
        <div class="card" style="border-radius: 16px; border: 1px solid rgba(30, 58, 95, 0.08);">
            <div class="card-header" style="background: #f8fafc; border-radius: 16px 16px 0 0;">
                <h6 class="mb-0" style="font-weight: 700;">
                    <i class="bi bi-list-ul {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}" style="color: #00A89C;"></i>
                    {{ app()->getLocale() === 'ar' ? 'بنود الفاتورة' : 'Invoice Items' }}
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead style="background: #f8fafc;">
                            <tr>
                                <th>#</th>
                                <th>{{ app()->getLocale() === 'ar' ? 'الوصف' : 'Description' }}</th>
                                <th class="text-center">{{ app()->getLocale() === 'ar' ? 'الكمية' : 'Quantity' }}</th>
                                <th class="text-center">{{ app()->getLocale() === 'ar' ? 'الوحدة' : 'Unit' }}</th>
                                <th class="text-end">{{ app()->getLocale() === 'ar' ? 'السعر' : 'Price' }}</th>
                                <th class="text-end">{{ app()->getLocale() === 'ar' ? 'الإجمالي' : 'Total' }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($invoice->items as $item)
                            <tr>
                                <td>{{ $item->line_number }}</td>
                                <td>{{ $item->description }}</td>
                                <td class="text-center">{{ number_format($item->quantity, 2) }}</td>
                                <td class="text-center">{{ $item->unit ?? '-' }}</td>
                                <td class="text-end">{{ number_format($item->unit_price, 2) }}</td>
                                <td class="text-end" style="font-weight: 700;">{{ number_format($item->total, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot style="background: #f8fafc;">
                            <tr>
                                <td colspan="5" class="text-end"><strong>{{ app()->getLocale() === 'ar' ? 'المجموع الفرعي' : 'Subtotal' }}:</strong></td>
                                <td class="text-end"><strong>{{ number_format($invoice->subtotal, 2) }}</strong></td>
                            </tr>
                            @if($invoice->discount_amount > 0)
                            <tr>
                                <td colspan="5" class="text-end text-danger"><strong>{{ app()->getLocale() === 'ar' ? 'الخصم' : 'Discount' }}:</strong></td>
                                <td class="text-end text-danger"><strong>-{{ number_format($invoice->discount_amount, 2) }}</strong></td>
                            </tr>
                            @endif
                            <tr>
                                <td colspan="5" class="text-end"><strong>{{ app()->getLocale() === 'ar' ? 'ضريبة القيمة المضافة' : 'VAT' }} ({{ $invoice->vat_rate }}%):</strong></td>
                                <td class="text-end"><strong>{{ number_format($invoice->vat_amount, 2) }}</strong></td>
                            </tr>
                            <tr style="background: linear-gradient(135deg, rgba(0, 168, 156, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%);">
                                <td colspan="5" class="text-end"><strong class="h5 mb-0">{{ app()->getLocale() === 'ar' ? 'الإجمالي' : 'Total' }}:</strong></td>
                                <td class="text-end"><strong class="h5 mb-0 text-primary">{{ number_format($invoice->total, 2) }} ر.س</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Linked Accounts -->
    <div class="col-12">
        <div class="card" style="border-radius: 16px; border: 1px solid rgba(30, 58, 95, 0.08);">
            <div class="card-header" style="background: #f8fafc; border-radius: 16px 16px 0 0;">
                <h6 class="mb-0" style="font-weight: 700;">
                    <i class="bi bi-diagram-3 {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}" style="color: #00A89C;"></i>
                    {{ app()->getLocale() === 'ar' ? 'الحسابات المرتبطة' : 'Linked Accounts' }}
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <p class="text-muted mb-1">{{ app()->getLocale() === 'ar' ? 'حساب العملاء' : 'Receivable Account' }}:</p>
                        <p class="mb-0"><strong>{{ $invoice->receivableAccount->code ?? '' }} - {{ $invoice->receivableAccount->name ?? '-' }}</strong></p>
                    </div>
                    <div class="col-md-4">
                        <p class="text-muted mb-1">{{ app()->getLocale() === 'ar' ? 'حساب الإيرادات' : 'Revenue Account' }}:</p>
                        <p class="mb-0"><strong>{{ $invoice->revenueAccount->code ?? '' }} - {{ $invoice->revenueAccount->name ?? '-' }}</strong></p>
                    </div>
                    <div class="col-md-4">
                        <p class="text-muted mb-1">{{ app()->getLocale() === 'ar' ? 'حساب الضريبة' : 'VAT Account' }}:</p>
                        <p class="mb-0"><strong>{{ $invoice->vatAccount ? ($invoice->vatAccount->code . ' - ' . $invoice->vatAccount->name) : '-' }}</strong></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Notes -->
    @if($invoice->notes)
    <div class="col-12">
        <div class="card" style="border-radius: 16px; border: 1px solid rgba(30, 58, 95, 0.08);">
            <div class="card-header" style="background: #f8fafc; border-radius: 16px 16px 0 0;">
                <h6 class="mb-0" style="font-weight: 700;">
                    <i class="bi bi-sticky {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}" style="color: #00A89C;"></i>
                    {{ app()->getLocale() === 'ar' ? 'ملاحظات' : 'Notes' }}
                </h6>
            </div>
            <div class="card-body">
                <p class="mb-0">{{ $invoice->notes }}</p>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

