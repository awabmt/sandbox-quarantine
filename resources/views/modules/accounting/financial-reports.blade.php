@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'التقارير المالية' : 'Financial Reports')
@section('module-color', '#10b981')
@section('module-icon', 'bi-file-earmark-bar-graph')

@section('content')
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
<div class="row g-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-file-earmark-bar-graph me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'التقارير المالية' : 'Financial Reports' }}
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card border-primary">
                            <div class="card-body text-center">
                                <i class="bi bi-receipt-cutoff" style="font-size: 3rem; color: #10b981;"></i>
                                <h5 class="mt-3">{{ app()->getLocale() === 'ar' ? 'ميزان المراجعة' : 'Trial Balance' }}</h5>
                                <p class="text-muted">{{ app()->getLocale() === 'ar' ? 'عرض جميع الحسابات وأرصدتها' : 'View all accounts and their balances' }}</p>
                                <a href="{{ route('accounting.trial-balance') }}" class="btn btn-primary">
                                    {{ app()->getLocale() === 'ar' ? 'عرض التقرير' : 'View Report' }}
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card border-success">
                            <div class="card-body text-center">
                                <i class="bi bi-book" style="font-size: 3rem; color: #6366f1;"></i>
                                <h5 class="mt-3">{{ app()->getLocale() === 'ar' ? 'دفتر الأستاذ' : 'General Ledger' }}</h5>
                                <p class="text-muted">{{ app()->getLocale() === 'ar' ? 'جميع المعاملات للحسابات' : 'All transactions for accounts' }}</p>
                                <a href="{{ route('accounting.general-ledger') }}" class="btn btn-success">
                                    {{ app()->getLocale() === 'ar' ? 'عرض التقرير' : 'View Report' }}
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card border-info">
                            <div class="card-body text-center">
                                <i class="bi bi-graph-up" style="font-size: 3rem; color: #f59e0b;"></i>
                                <h5 class="mt-3">{{ app()->getLocale() === 'ar' ? 'الميزانية العمومية' : 'Balance Sheet' }}</h5>
                                <p class="text-muted">{{ app()->getLocale() === 'ar' ? 'الأصول والخصوم وحقوق الملكية' : 'Assets, Liabilities and Equity' }}</p>
                                <a href="{{ url('/accounting/financial-reports/balance-sheet') }}" class="btn btn-info">
                                    {{ app()->getLocale() === 'ar' ? 'عرض التقرير' : 'View Report' }}
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card border-warning">
                            <div class="card-body text-center">
                                <i class="bi bi-pie-chart" style="font-size: 3rem; color: #e94560;"></i>
                                <h5 class="mt-3">{{ app()->getLocale() === 'ar' ? 'قائمة الدخل' : 'Income Statement' }}</h5>
                                <p class="text-muted">{{ app()->getLocale() === 'ar' ? 'الإيرادات والمصروفات' : 'Revenues and Expenses' }}</p>
                                <a href="{{ url('/accounting/financial-reports/income-statement') }}" class="btn btn-warning">
                                    {{ app()->getLocale() === 'ar' ? 'عرض التقرير' : 'View Report' }}
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card border-danger">
                            <div class="card-body text-center">
                                <i class="bi bi-cash-coin" style="font-size: 3rem; color: #8b5cf6;"></i>
                                <h5 class="mt-3">{{ app()->getLocale() === 'ar' ? 'قائمة التدفقات النقدية' : 'Cash Flow Statement' }}</h5>
                                <p class="text-muted">{{ app()->getLocale() === 'ar' ? 'التدفقات النقدية الداخلة والخارجة' : 'Cash inflows and outflows' }}</p>
                                <a href="{{ url('/accounting/financial-reports/cash-flow-statement') }}" class="btn btn-danger">
                                    {{ app()->getLocale() === 'ar' ? 'عرض التقرير' : 'View Report' }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

