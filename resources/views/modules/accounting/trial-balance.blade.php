@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'ميزان المراجعة' : 'Trial Balance')
@section('module-color', '#10b981')
@section('module-icon', 'bi-clipboard-check')

@section('content')
<div class="row g-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-clipboard-check me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'ميزان المراجعة' : 'Trial Balance' }}
                </h5>
            </div>
            <div class="card-body">
                <!-- Filters -->
                <form method="GET" class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'من تاريخ' : 'From Date' }}</label>
                        <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'إلى تاريخ' : 'To Date' }}</label>
                        <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i>
                            {{ app()->getLocale() === 'ar' ? 'بحث' : 'Search' }}
                        </button>
                    </div>
                </form>

                @if($trialBalance && $trialBalance->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-secondary">
                                <tr>
                                    <th>{{ app()->getLocale() === 'ar' ? 'كود الحساب' : 'Account Code' }}</th>
                                    <th>{{ app()->getLocale() === 'ar' ? 'اسم الحساب' : 'Account Name' }}</th>
                                    <th class="text-end">{{ app()->getLocale() === 'ar' ? 'رصيد الافتتاح (مدين)' : 'Opening (Debit)' }}</th>
                                    <th class="text-end">{{ app()->getLocale() === 'ar' ? 'رصيد الافتتاح (دائن)' : 'Opening (Credit)' }}</th>
                                    <th class="text-end">{{ app()->getLocale() === 'ar' ? 'الحركات (مدين)' : 'Movements (Debit)' }}</th>
                                    <th class="text-end">{{ app()->getLocale() === 'ar' ? 'الحركات (دائن)' : 'Movements (Credit)' }}</th>
                                    <th class="text-end">{{ app()->getLocale() === 'ar' ? 'الرصيد (مدين)' : 'Balance (Debit)' }}</th>
                                    <th class="text-end">{{ app()->getLocale() === 'ar' ? 'الرصيد (دائن)' : 'Balance (Credit)' }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($trialBalance as $item)
                                <tr>
                                    <td>{{ $item['account']->code }}</td>
                                    <td>{{ $item['account']->name }}</td>
                                    <td class="text-end">{{ number_format($item['opening_debit'], 2) }} ر.س</td>
                                    <td class="text-end">{{ number_format($item['opening_credit'], 2) }} ر.س</td>
                                    <td class="text-end">{{ number_format($item['debit'], 2) }} ر.س</td>
                                    <td class="text-end">{{ number_format($item['credit'], 2) }} ر.س</td>
                                    <td class="text-end">
                                        @if($item['balance_type'] === 'debit')
                                            <strong>{{ number_format($item['balance'], 2) }} ر.س</strong>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if($item['balance_type'] === 'credit')
                                            <strong>{{ number_format($item['balance'], 2) }} ر.س</strong>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                                <tr class="table-secondary fw-bold">
                                    <td colspan="2" class="text-end">{{ app()->getLocale() === 'ar' ? 'الإجمالي' : 'Total' }}</td>
                                    <td class="text-end">{{ number_format($trialBalance->sum('opening_debit'), 2) }} ر.س</td>
                                    <td class="text-end">{{ number_format($trialBalance->sum('opening_credit'), 2) }} ر.س</td>
                                    <td class="text-end">{{ number_format($trialBalance->sum('debit'), 2) }} ر.س</td>
                                    <td class="text-end">{{ number_format($trialBalance->sum('credit'), 2) }} ر.س</td>
                                    <td class="text-end">{{ number_format($trialBalance->where('balance_type', 'debit')->sum('balance'), 2) }} ر.س</td>
                                    <td class="text-end">{{ number_format($trialBalance->where('balance_type', 'credit')->sum('balance'), 2) }} ر.س</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    @if(abs($totalDebit - $totalCredit) > 0.01)
                        <div class="alert alert-danger mt-3">
                            <i class="bi bi-exclamation-triangle"></i>
                            {{ app()->getLocale() === 'ar' ? 'ميزان المراجعة غير متوازن! الفرق:' : 'Trial Balance is not balanced! Difference:' }} 
                            {{ number_format(abs($totalDebit - $totalCredit), 2) }} ر.س
                        </div>
                    @else
                        <div class="alert alert-success mt-3">
                            <i class="bi bi-check-circle"></i>
                            {{ app()->getLocale() === 'ar' ? 'ميزان المراجعة متوازن ✓' : 'Trial Balance is balanced ✓' }}
                        </div>
                    @endif
                @else
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        {{ app()->getLocale() === 'ar' ? 'لا توجد بيانات لعرضها.' : 'No data to display.' }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

