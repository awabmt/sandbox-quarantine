@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'دفتر الأستاذ العام' : 'General Ledger')
@section('module-color', '#10b981')
@section('module-icon', 'bi-book-fill')

@section('content')
<div class="row g-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-book-fill me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'دفتر الأستاذ العام' : 'General Ledger' }}
                </h5>
            </div>
            <div class="card-body">
                <!-- Filters -->
                <form method="GET" class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الحساب' : 'Account' }}</label>
                        <select name="account_id" class="form-select select-searchable">
                            <option value="">{{ app()->getLocale() === 'ar' ? 'جميع الحسابات' : 'All Accounts' }}</option>
                            @foreach($accounts as $account)
                                <option value="{{ $account->id }}" {{ request('account_id') == $account->id ? 'selected' : '' }}>
                                    {{ $account->code }} - {{ $account->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'من تاريخ' : 'From Date' }}</label>
                        <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'إلى تاريخ' : 'To Date' }}</label>
                        <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i>
                            {{ app()->getLocale() === 'ar' ? 'بحث' : 'Search' }}
                        </button>
                    </div>
                </form>

                @if($entries && $entries->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>{{ app()->getLocale() === 'ar' ? 'التاريخ' : 'Date' }}</th>
                                    <th>{{ app()->getLocale() === 'ar' ? 'رقم القيد' : 'Entry #' }}</th>
                                    <th>{{ app()->getLocale() === 'ar' ? 'الحساب' : 'Account' }}</th>
                                    <th>{{ app()->getLocale() === 'ar' ? 'الوصف' : 'Description' }}</th>
                                    <th class="text-end">{{ app()->getLocale() === 'ar' ? 'مدين' : 'Debit' }}</th>
                                    <th class="text-end">{{ app()->getLocale() === 'ar' ? 'دائن' : 'Credit' }}</th>
                                    <th class="text-end">{{ app()->getLocale() === 'ar' ? 'الرصيد' : 'Balance' }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $runningBalance = 0;
                                @endphp
                                @foreach($entries as $line)
                                    @php
                                        $account = $line->account;
                                        if ($account->balance_type === 'debit') {
                                            $runningBalance += $line->debit - $line->credit;
                                        } else {
                                            $runningBalance += $line->credit - $line->debit;
                                        }
                                    @endphp
                                    <tr>
                                        <td>{{ $line->journalEntry->entry_date->format('Y-m-d') }}</td>
                                        <td>{{ $line->journalEntry->entry_number }}</td>
                                        <td>{{ $account->code }} - {{ $account->name }}</td>
                                        <td>{{ $line->description ?? $line->journalEntry->description ?? '-' }}</td>
                                        <td class="text-end">{{ $line->debit > 0 ? number_format($line->debit, 2) . ' ر.س' : '-' }}</td>
                                        <td class="text-end">{{ $line->credit > 0 ? number_format($line->credit, 2) . ' ر.س' : '-' }}</td>
                                        <td class="text-end fw-bold">{{ number_format($runningBalance, 2) }} ر.س</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $entries->links() }}
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        {{ app()->getLocale() === 'ar' ? 'لا توجد معاملات في الفترة المحددة.' : 'No transactions found for the selected period.' }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

