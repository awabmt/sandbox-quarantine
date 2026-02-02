@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'قائمة الدخل' : 'Income Statement')
@section('module-color', '#10b981')
@section('module-icon', 'bi-pie-chart')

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
    .account-row { padding: 6px 12px; border-bottom: 1px solid #f1f5f9; }
    .account-row:hover { background: #f8fafc; }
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
                    <i class="bi bi-pie-chart me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'قائمة الدخل' : 'Income Statement' }}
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
                    <a href="{{ url('/accounting/financial-reports/income-statement?from_date=' . urlencode($from_date) . '&to_date=' . urlencode($to_date) . '&print=1') }}" target="_blank" class="btn btn-sm btn-success">
                        <i class="bi bi-printer"></i> {{ app()->getLocale() === 'ar' ? 'طباعة' : 'Print' }}
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="report-container">
                    <div class="report-title text-center">
                        {{ app()->getLocale() === 'ar' ? 'قائمة الدخل' : 'Income Statement' }}<br>
                        <small class="text-muted fw-normal">{{ $tenant->company_name ?? $tenant->name ?? 'الشركة' }}</small><br>
                        <small class="text-muted fw-normal">{{ app()->getLocale() === 'ar' ? 'الفترة من' : 'Period' }} {{ \Carbon\Carbon::parse($from_date)->translatedFormat('Y-m-d') }} {{ app()->getLocale() === 'ar' ? 'إلى' : 'to' }} {{ \Carbon\Carbon::parse($to_date)->translatedFormat('Y-m-d') }}</small>
                    </div>

                    <div class="section-title">
                        <i class="bi bi-cash-coin me-1"></i>
                        {{ app()->getLocale() === 'ar' ? 'الإيرادات' : 'Revenues' }}
                    </div>
                    @forelse($revenues as $item)
                        <div class="account-row d-flex justify-content-between">
                            <span><span class="text-muted">{{ $item['code'] }}</span> {{ $item['name'] }}</span>
                            <span class="amount {{ ($item['amount'] ?? 0) < 0 ? 'text-danger' : '' }}">{{ ($item['amount'] ?? 0) < 0 ? '(' . number_format(abs($item['amount']), 2) . ')' : number_format($item['amount'], 2) }} ر.س</span>
                        </div>
                    @empty
                        <div class="account-row text-muted">{{ app()->getLocale() === 'ar' ? 'لا توجد إيرادات' : 'No revenues' }}</div>
                    @endforelse
                    <div class="account-row subtotal-row d-flex justify-content-between">
                        <span>{{ app()->getLocale() === 'ar' ? 'إجمالي الإيرادات' : 'Total Revenues' }}</span>
                        <span class="amount">{{ number_format($total_revenue, 2) }} ر.س</span>
                    </div>

                    <div class="section-title mt-4">
                        <i class="bi bi-receipt me-1"></i>
                        {{ app()->getLocale() === 'ar' ? 'المصروفات' : 'Expenses' }}
                    </div>
                    @forelse($expenses as $item)
                        <div class="account-row d-flex justify-content-between">
                            <span><span class="text-muted">{{ $item['code'] }}</span> {{ $item['name'] }}</span>
                            <span class="amount">({{ number_format(abs($item['amount'] ?? 0), 2) }}) ر.س</span>
                        </div>
                    @empty
                        <div class="account-row text-muted">{{ app()->getLocale() === 'ar' ? 'لا توجد مصروفات' : 'No expenses' }}</div>
                    @endforelse
                    <div class="account-row subtotal-row d-flex justify-content-between">
                        <span>{{ app()->getLocale() === 'ar' ? 'إجمالي المصروفات' : 'Total Expenses' }}</span>
                        <span class="amount">({{ number_format($total_expense, 2) }}) ر.س</span>
                    </div>

                    <div class="account-row net-row d-flex justify-content-between mt-3">
                        <span>{{ app()->getLocale() === 'ar' ? (($net_income >= 0) ? 'صافي الربح' : 'صافي الخسارة') : (($net_income >= 0) ? 'Net Income' : 'Net Loss') }}</span>
                        <span class="amount {{ $net_income >= 0 ? 'text-success' : 'text-danger' }}">{{ number_format(abs($net_income), 2) }} ر.س</span>
                    </div>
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
