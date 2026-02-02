@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'الميزانية العمومية' : 'Balance Sheet')
@section('module-color', '#10b981')
@section('module-icon', 'bi-graph-up')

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
    .indent-0 { padding-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 0; }
    .indent-1 { padding-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 24px; }
    .indent-2 { padding-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 48px; }
    .indent-3 { padding-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 72px; }
    .amount { font-family: 'Cairo', monospace; font-weight: 600; }
    .total-row { font-weight: 800; background: #f0fdf4 !important; border-top: 2px solid #10b981; }
</style>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="mb-0">
                    <i class="bi bi-graph-up me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'الميزانية العمومية' : 'Balance Sheet' }}
                </h5>
                <div class="d-flex gap-2 no-print">
                    <form method="GET" class="d-flex gap-2 flex-wrap align-items-end">
                        <div>
                            <label class="form-label small mb-0">{{ app()->getLocale() === 'ar' ? 'اعتباراً من تاريخ' : 'As of Date' }}</label>
                            <input type="date" name="as_of_date" class="form-control form-control-sm" value="{{ $as_of_date }}" style="width: 160px;">
                        </div>
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="bi bi-search"></i> {{ app()->getLocale() === 'ar' ? 'عرض' : 'Show' }}
                        </button>
                    </form>
                    <a href="{{ url('/accounting/financial-reports/balance-sheet?as_of_date=' . urlencode($as_of_date) . '&print=1') }}" target="_blank" class="btn btn-sm btn-success">
                        <i class="bi bi-printer"></i> {{ app()->getLocale() === 'ar' ? 'طباعة' : 'Print' }}
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="report-container">
                    <div class="report-title text-center">
                        {{ app()->getLocale() === 'ar' ? 'الميزانية العمومية' : 'Balance Sheet' }}<br>
                        <small class="text-muted fw-normal">{{ $tenant->company_name ?? $tenant->name ?? 'الشركة' }}</small><br>
                        <small class="text-muted fw-normal">{{ app()->getLocale() === 'ar' ? 'اعتباراً من' : 'As of' }}: {{ \Carbon\Carbon::parse($as_of_date)->translatedFormat('Y-m-d') }}</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="section-title">
                                <i class="bi bi-briefcase-fill me-1"></i>
                                {{ app()->getLocale() === 'ar' ? 'الأصول' : 'Assets' }}
                            </div>
                            @forelse($assets as $item)
                                <div class="account-row indent-{{ min($item['level'], 3) }}">
                                    <span class="text-muted">{{ $item['code'] }}</span> {{ $item['name'] }}
                                    <span class="amount float-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}">{{ number_format($item['balance'], 2) }} ر.س</span>
                                </div>
                            @empty
                                <div class="account-row text-muted">{{ app()->getLocale() === 'ar' ? 'لا توجد أصول' : 'No assets' }}</div>
                            @endforelse
                            <div class="account-row total-row indent-0">
                                {{ app()->getLocale() === 'ar' ? 'إجمالي الأصول' : 'Total Assets' }}
                                <span class="amount float-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}">{{ number_format($total_assets, 2) }} ر.س</span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="section-title">
                                <i class="bi bi-bank me-1"></i>
                                {{ app()->getLocale() === 'ar' ? 'الخصوم' : 'Liabilities' }}
                            </div>
                            @forelse($liabilities as $item)
                                <div class="account-row indent-{{ min($item['level'], 3) }}">
                                    <span class="text-muted">{{ $item['code'] }}</span> {{ $item['name'] }}
                                    <span class="amount float-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}">{{ number_format($item['balance'], 2) }} ر.س</span>
                                </div>
                            @empty
                                <div class="account-row text-muted">{{ app()->getLocale() === 'ar' ? 'لا توجد خصوم' : 'No liabilities' }}</div>
                            @endforelse

                            <div class="section-title">
                                <i class="bi bi-person-badge me-1"></i>
                                {{ app()->getLocale() === 'ar' ? 'حقوق الملكية' : 'Equity' }}
                            </div>
                            @forelse($equity as $item)
                                <div class="account-row indent-{{ min($item['level'], 3) }}">
                                    <span class="text-muted">{{ $item['code'] }}</span> {{ $item['name'] }}
                                    <span class="amount float-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}">{{ number_format($item['balance'], 2) }} ر.س</span>
                                </div>
                            @empty
                                <div class="account-row text-muted">{{ app()->getLocale() === 'ar' ? 'لا توجد حقوق ملكية' : 'No equity' }}</div>
                            @endforelse
                            <div class="account-row total-row indent-0">
                                {{ app()->getLocale() === 'ar' ? 'إجمالي الخصوم وحقوق الملكية' : 'Total Liabilities & Equity' }}
                                <span class="amount float-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}">{{ number_format($total_liabilities_equity, 2) }} ر.س</span>
                            </div>
                        </div>
                    </div>

                    @if(!$balanced)
                        <div class="alert alert-warning mt-3 no-print">
                            <i class="bi bi-exclamation-triangle"></i>
                            {{ app()->getLocale() === 'ar' ? 'الميزانية غير متوازنة. الفرق:' : 'Balance sheet is not balanced. Difference:' }} {{ number_format(abs($total_assets - $total_liabilities_equity), 2) }} ر.س
                        </div>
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
