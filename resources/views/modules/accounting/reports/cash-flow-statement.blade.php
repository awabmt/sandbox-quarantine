@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'قائمة التدفقات النقدية' : 'Cash Flow Statement')
@section('module-color', '#10b981')
@section('module-icon', 'bi-cash-coin')

@section('styles')
<style>
    @media print {
        body { margin: 0; padding: 10px; font-size: 11px; }
        .no-print { display: none !important; }
        @page { margin: 1.5cm; size: A4; }
        .report-container { box-shadow: none !important; border: none !important; }
    }
    .report-container { background: white; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); padding: 24px; }
    .report-title { font-size: 1.5rem; font-weight: 800; color: #1e3a5f; border-bottom: 3px solid #10b981; padding-bottom: 12px; margin-bottom: 20px; }
    .section-title { font-weight: 700; color: #0f5132; margin: 16px 0 8px; font-size: 1.1rem; }
    .flow-row { padding: 8px 12px; border-bottom: 1px solid #f1f5f9; }
    .flow-row:hover { background: #f8fafc; }
    .amount { font-family: 'Cairo', monospace; font-weight: 600; }
    .subtotal-row { font-weight: 700; background: #f0fdf4 !important; }
    .net-row { font-weight: 800; font-size: 1.1rem; background: #d1fae5 !important; border-top: 2px solid #10b981; }
</style>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="mb-0">
                    <i class="bi bi-cash-coin me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'قائمة التدفقات النقدية' : 'Cash Flow Statement' }}
                </h5>
                <div class="d-flex gap-2 no-print">
                    <form method="GET" class="d-flex gap-2 flex-wrap align-items-end">
                        <div>
                            <label class="form-label small mb-0">{{ app()->getLocale() === 'ar' ? 'من تاريخ' : 'From' }}</label>
                            <input type="date" name="from_date" class="form-control form-control-sm" value="{{ $from_date }}" style="width: 140px;">
                        </div>
                        <div>
                            <label class="form-label small mb-0">{{ app()->getLocale() === 'ar' ? 'إلى تاريخ' : 'To' }}</label>
                            <input type="date" name="to_date" class="form-control form-control-sm" value="{{ $to_date }}" style="width: 140px;">
                        </div>
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="bi bi-search"></i> {{ app()->getLocale() === 'ar' ? 'عرض' : 'Show' }}
                        </button>
                    </form>
                    <a href="{{ url('/accounting/financial-reports/cash-flow-statement?from_date=' . urlencode($from_date) . '&to_date=' . urlencode($to_date) . '&print=1') }}" target="_blank" class="btn btn-sm btn-success">
                        <i class="bi bi-printer"></i> {{ app()->getLocale() === 'ar' ? 'طباعة' : 'Print' }}
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="report-container">
                    <div class="report-title text-center">
                        {{ app()->getLocale() === 'ar' ? 'قائمة التدفقات النقدية' : 'Cash Flow Statement' }}<br>
                        <small class="text-muted fw-normal">{{ $tenant->company_name ?? $tenant->name ?? 'الشركة' }}</small><br>
                        <small class="text-muted fw-normal">{{ app()->getLocale() === 'ar' ? 'الفترة من' : 'Period' }} {{ \Carbon\Carbon::parse($from_date)->translatedFormat('Y-m-d') }} {{ app()->getLocale() === 'ar' ? 'إلى' : 'to' }} {{ \Carbon\Carbon::parse($to_date)->translatedFormat('Y-m-d') }}</small>
                    </div>

                    <div class="flow-row d-flex justify-content-between">
                        <span>{{ app()->getLocale() === 'ar' ? 'رصيد النقدية في بداية الفترة' : 'Opening Cash Balance' }}</span>
                        <span class="amount">{{ number_format($opening_cash ?? 0, 2) }} ر.س</span>
                    </div>

                    <div class="section-title">
                        <i class="bi bi-arrow-down-circle me-1"></i>
                        {{ app()->getLocale() === 'ar' ? 'التدفقات الداخلة' : 'Cash Inflows' }}
                    </div>
                    <div class="flow-row d-flex justify-content-between">
                        <span>{{ app()->getLocale() === 'ar' ? 'إجمالي التدفقات الداخلة' : 'Total Inflows' }}</span>
                        <span class="amount text-success">{{ number_format($total_inflows ?? 0, 2) }} ر.س</span>
                    </div>

                    <div class="section-title">
                        <i class="bi bi-arrow-up-circle me-1"></i>
                        {{ app()->getLocale() === 'ar' ? 'التدفقات الخارجة' : 'Cash Outflows' }}
                    </div>
                    <div class="flow-row d-flex justify-content-between">
                        <span>{{ app()->getLocale() === 'ar' ? 'إجمالي التدفقات الخارجة' : 'Total Outflows' }}</span>
                        <span class="amount text-danger">({{ number_format($total_outflows ?? 0, 2) }}) ر.س</span>
                    </div>

                    <div class="flow-row subtotal-row d-flex justify-content-between mt-2">
                        <span>{{ app()->getLocale() === 'ar' ? 'صافي التغير في النقدية' : 'Net Change in Cash' }}</span>
                        <span class="amount {{ ($net_change ?? 0) >= 0 ? 'text-success' : 'text-danger' }}">{{ number_format($net_change ?? 0, 2) }} ر.س</span>
                    </div>

                    <div class="flow-row net-row d-flex justify-content-between mt-2">
                        <span>{{ app()->getLocale() === 'ar' ? 'رصيد النقدية في نهاية الفترة' : 'Closing Cash Balance' }}</span>
                        <span class="amount">{{ number_format($closing_cash ?? 0, 2) }} ر.س</span>
                    </div>

                    @if(!empty($cash_accounts) && count($cash_accounts) > 1)
                        <div class="section-title mt-4">
                            <i class="bi bi-wallet2 me-1"></i>
                            {{ app()->getLocale() === 'ar' ? 'تفصيل حسابات النقدية' : 'Cash Accounts Detail' }}
                        </div>
                        @foreach($cash_accounts ?? [] as $acc)
                            <div class="flow-row d-flex justify-content-between">
                                <span><span class="text-muted">{{ $acc['code'] }}</span> {{ $acc['name'] }}</span>
                                <span>
                                    {{ number_format($acc['opening'] ?? 0, 2) }} →
                                    {{ number_format($acc['closing'] ?? 0, 2) }} ر.س
                                </span>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
@if($print ?? false)
<script>window.onload = function() { window.print(); }</script>
@endif
@endsection
