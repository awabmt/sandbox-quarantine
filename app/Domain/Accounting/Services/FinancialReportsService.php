<?php

namespace App\Domain\Accounting\Services;

use App\Models\Accounting\Account;
use App\Models\Accounting\JournalEntry;
use App\Models\Accounting\JournalEntryLine;
use Illuminate\Support\Facades\DB;

/**
 * خدمة التقارير المالية: الميزانية العمومية، قائمة الدخل، قائمة التدفقات النقدية
 */
class FinancialReportsService
{
    public function __construct(
        protected AccountingBalanceService $balanceService
    ) {}

    /**
     * الميزانية العمومية - الأصول = الخصوم + حقوق الملكية
     */
    public function balanceSheet(string $tenantId, ?string $asOfDate = null): array
    {
        $chartBalances = $this->balanceService->chartBalances($tenantId, $asOfDate, false);
        $byId = collect($chartBalances)->keyBy(fn ($x) => $x['account']->id);

        $assets = [];
        $liabilities = [];
        $equity = [];

        foreach ($chartBalances as $item) {
            $acc = $item['account'];
            $total = (float) $item['total_balance'];

            $row = [
                'code' => $acc->code,
                'name' => app()->getLocale() === 'ar' ? ($acc->name_ar ?? $acc->name) : ($acc->name_en ?? $acc->name),
                'balance' => $total,
                'level' => $this->getAccountLevel($acc),
            ];

            if ($acc->account_type === 'asset') {
                $assets[] = $row;
            } elseif ($acc->account_type === 'liability') {
                $liabilities[] = $row;
            } elseif ($acc->account_type === 'equity') {
                $equity[] = $row;
            }
        }

        $totalAssets = $this->sumRootBalances($chartBalances, 'asset');
        $totalLiabilities = $this->sumRootBalances($chartBalances, 'liability');
        $totalEquity = $this->sumRootBalances($chartBalances, 'equity');
        $totalLiabEquity = $totalLiabilities + $totalEquity;

        return [
            'assets' => $assets,
            'liabilities' => $liabilities,
            'equity' => $equity,
            'total_assets' => $totalAssets,
            'total_liabilities' => $totalLiabilities,
            'total_equity' => $totalEquity,
            'total_liabilities_equity' => $totalLiabEquity,
            'balanced' => abs($totalAssets - $totalLiabEquity) < 0.02,
        ];
    }

    private function getAccountLevel(Account $acc): int
    {
        $level = 0;
        $a = $acc;
        while ($a->parent_id) {
            $level++;
            $a = $a->parent ?? Account::find($a->parent_id);
            if (!$a) break;
        }
        return $level;
    }

    private function sumRootBalances($chartBalances, string $type): float
    {
        $sum = 0;
        foreach ($chartBalances as $item) {
            $acc = $item['account'];
            if ($acc->account_type === $type && $acc->parent_id === null) {
                $sum += (float) $item['total_balance'];
            }
        }
        return $sum;
    }

    /**
     * قائمة الدخل - الإيرادات - المصروفات = صافي الربح/الخسارة
     */
    public function incomeStatement(string $tenantId, ?string $fromDate = null, ?string $toDate = null): array
    {
        $toDate = $toDate ?: now()->format('Y-m-d');
        $periodTb = $this->trialBalanceForPeriod($tenantId, $fromDate, $toDate);
        $byId = collect($periodTb['accounts'])->keyBy('account_id');

        $revenueAccounts = Account::where('tenant_id', $tenantId)
            ->where('account_type', 'revenue')
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        $expenseAccounts = Account::where('tenant_id', $tenantId)
            ->where('account_type', 'expense')
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        $revenues = [];
        $totalRevenue = 0;
        foreach ($revenueAccounts as $acc) {
            $row = $byId->get($acc->id);
            $credit = $row ? (float) ($row['credit'] ?? 0) : 0;
            $debit = $row ? (float) ($row['debit'] ?? 0) : 0;
            $amount = $credit - $debit;
            if (abs($amount) >= 0.01) {
                $revenues[] = [
                    'code' => $acc->code,
                    'name' => app()->getLocale() === 'ar' ? ($acc->name_ar ?? $acc->name) : ($acc->name_en ?? $acc->name),
                    'amount' => $amount,
                ];
                $totalRevenue += $amount;
            }
        }

        $expenses = [];
        $totalExpense = 0;
        foreach ($expenseAccounts as $acc) {
            $row = $byId->get($acc->id);
            $debit = $row ? (float) ($row['debit'] ?? 0) : 0;
            $credit = $row ? (float) ($row['credit'] ?? 0) : 0;
            $amount = $debit - $credit;
            if (abs($amount) >= 0.01) {
                $expenses[] = [
                    'code' => $acc->code,
                    'name' => app()->getLocale() === 'ar' ? ($acc->name_ar ?? $acc->name) : ($acc->name_en ?? $acc->name),
                    'amount' => $amount,
                ];
                $totalExpense += $amount;
            }
        }

        $netIncome = $totalRevenue - $totalExpense;

        return [
            'revenues' => $revenues,
            'expenses' => $expenses,
            'total_revenue' => $totalRevenue,
            'total_expense' => $totalExpense,
            'net_income' => $netIncome,
        ];
    }

    /**
     * قائمة التدفقات النقدية - التدفقات التشغيلية، الاستثمارية، التمويلية
     */
    public function cashFlowStatement(string $tenantId, ?string $fromDate = null, ?string $toDate = null): array
    {
        $cashAccountIds = Account::where('tenant_id', $tenantId)
            ->where('account_type', 'asset')
            ->where(function ($q) {
                $q->where('account_category', 'current_asset')
                  ->orWhere('code', 'like', '111%')
                  ->orWhereNull('account_category');
            })
            ->where('is_active', true)
            ->pluck('id')
            ->toArray();

        if (empty($cashAccountIds)) {
            $cashAccountIds = Account::where('tenant_id', $tenantId)
                ->where('account_type', 'asset')
                ->where('is_active', true)
                ->pluck('id')
                ->toArray();
        }

        $openingDate = $fromDate ?: '1900-01-01';
        $openingCash = 0;
        foreach ($cashAccountIds as $aid) {
            $openingCash += $this->balanceService->accountBalance($aid, $fromDate ? date('Y-m-d', strtotime($fromDate . ' -1 day')) : null);
        }

        $query = JournalEntryLine::query()
            ->join('accounting_journal_entries', 'accounting_journal_entry_lines.journal_entry_id', '=', 'accounting_journal_entries.id')
            ->join('accounting_accounts', 'accounting_journal_entry_lines.account_id', '=', 'accounting_accounts.id')
            ->where('accounting_accounts.tenant_id', $tenantId)
            ->whereIn('accounting_journal_entries.status', ['posted', 'مراجع'])
            ->whereNull('accounting_journal_entries.deleted_at');

        if ($fromDate) {
            $query->where('accounting_journal_entries.entry_date', '>=', $fromDate);
        }
        if ($toDate) {
            $query->where('accounting_journal_entries.entry_date', '<=', $toDate);
        }

        $lines = $query->select(
            'accounting_journal_entry_lines.journal_entry_id',
            'accounting_journal_entry_lines.account_id',
            'accounting_journal_entry_lines.debit',
            'accounting_journal_entry_lines.credit',
            'accounting_journal_entries.entry_date',
            'accounting_accounts.account_type',
            'accounting_accounts.account_category'
        )->get();

        $operatingIn = 0;
        $operatingOut = 0;
        $investingIn = 0;
        $investingOut = 0;
        $financingIn = 0;
        $financingOut = 0;

        foreach ($lines->groupBy('journal_entry_id') as $entryId => $entryLines) {
            $cashLines = $entryLines->whereIn('account_id', $cashAccountIds);
            if ($cashLines->isEmpty()) continue;

            $cashNet = $cashLines->sum('debit') - $cashLines->sum('credit');
            $counterpartLines = $entryLines->whereNotIn('account_id', $cashAccountIds);
            if ($counterpartLines->isEmpty()) continue;

            foreach ($counterpartLines as $cl) {
                $amount = (float) $cl->debit - (float) $cl->credit;
                $isInflow = in_array($cl->account_id, $cashAccountIds) ? ($amount > 0) : ($amount < 0);
                $absAmount = abs($amount);

                if (in_array($cl->account_type, ['revenue', 'liability']) || $cl->account_category === 'receivable') {
                    if ($isInflow || $cl->account_type === 'revenue') {
                        $operatingIn += $absAmount;
                    } else {
                        $operatingOut += $absAmount;
                    }
                } elseif ($cl->account_type === 'expense' || $cl->account_category === 'payable') {
                    $operatingOut += $absAmount;
                } elseif (in_array($cl->account_type, ['asset']) && in_array($cl->account_category, ['fixed_asset', 'inventory'])) {
                    if ($amount > 0) $investingOut += $absAmount;
                    else $investingIn += $absAmount;
                } elseif (in_array($cl->account_type, ['liability', 'equity'])) {
                    if (str_contains($cl->account_category ?? '', 'loan') || $cl->account_category === 'long_term_liability') {
                        if ($amount > 0) $financingIn += $absAmount;
                        else $financingOut += $absAmount;
                    } else {
                        $operatingIn += $absAmount / 2;
                        $operatingOut += $absAmount / 2;
                    }
                } else {
                    $operatingIn += $absAmount / 2;
                    $operatingOut += $absAmount / 2;
                }
            }
        }

        $netOperating = $operatingIn - $operatingOut;
        $netInvesting = $investingIn - $investingOut;
        $netFinancing = $financingIn - $financingOut;
        $netChange = $netOperating + $netInvesting + $netFinancing;
        $closingCash = $openingCash + $netChange;

        return [
            'opening_cash' => $openingCash,
            'operating' => [
                'inflows' => $operatingIn,
                'outflows' => $operatingOut,
                'net' => $netOperating,
            ],
            'investing' => [
                'inflows' => $investingIn,
                'outflows' => $investingOut,
                'net' => $netInvesting,
            ],
            'financing' => [
                'inflows' => $financingIn,
                'outflows' => $financingOut,
                'net' => $netFinancing,
            ],
            'net_change' => $netChange,
            'closing_cash' => $closingCash,
        ];
    }

    /**
     * قائمة التدفقات النقدية (طريقة مبسطة) - بناءً على حركات حسابات النقد والبنك
     */
    public function cashFlowStatementSimple(string $tenantId, ?string $fromDate = null, ?string $toDate = null): array
    {
        $balanceService = app(AccountingBalanceService::class);
        $asOfEnd = $toDate ?: now()->format('Y-m-d');
        $asOfStart = $fromDate ? date('Y-m-d', strtotime($fromDate . ' -1 day')) : null;

        $cashAccounts = Account::where('tenant_id', $tenantId)
            ->where('account_type', 'asset')
            ->where(function ($q) {
                $q->where('code', 'like', '111%')
                  ->orWhere('account_category', 'current_asset')
                  ->orWhereNull('account_category');
            })
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        if ($cashAccounts->isEmpty()) {
            $cashAccounts = Account::where('tenant_id', $tenantId)
                ->where('account_type', 'asset')
                ->where('is_active', true)
                ->orderBy('code')
                ->get();
        }

        $openingCash = 0;
        $cashBalances = [];
        foreach ($cashAccounts as $acc) {
            $open = $asOfStart ? $balanceService->accountBalance($acc->id, $asOfStart) : 0;
            $close = $balanceService->accountBalance($acc->id, $asOfEnd);
            $openingCash += $open;
            $cashBalances[] = [
                'code' => $acc->code,
                'name' => app()->getLocale() === 'ar' ? ($acc->name_ar ?? $acc->name) : ($acc->name_en ?? $acc->name),
                'opening' => $open,
                'closing' => $close,
                'change' => $close - $open,
            ];
        }

        $closingCash = array_sum(array_column($cashBalances, 'closing'));
        $netChange = $closingCash - $openingCash;

        $lines = JournalEntryLine::query()
            ->join('accounting_journal_entries', 'accounting_journal_entry_lines.journal_entry_id', '=', 'accounting_journal_entries.id')
            ->whereIn('accounting_journal_entry_lines.account_id', $cashAccounts->pluck('id'))
            ->whereIn('accounting_journal_entries.status', ['posted', 'مراجع'])
            ->whereNull('accounting_journal_entries.deleted_at');

        if ($fromDate) {
            $lines->where('accounting_journal_entries.entry_date', '>=', $fromDate);
        }
        if ($toDate) {
            $lines->where('accounting_journal_entries.entry_date', '<=', $toDate);
        }

        $movements = $lines->select(
            DB::raw('SUM(accounting_journal_entry_lines.debit) as total_debit'),
            DB::raw('SUM(accounting_journal_entry_lines.credit) as total_credit')
        )->first();

        $totalIn = (float) ($movements->total_debit ?? 0);
        $totalOut = (float) ($movements->total_credit ?? 0);

        return [
            'opening_cash' => $openingCash,
            'cash_accounts' => $cashBalances,
            'total_inflows' => $totalIn,
            'total_outflows' => $totalOut,
            'net_change' => $totalIn - $totalOut,
            'closing_cash' => $closingCash,
        ];
    }

    /**
     * ميزان مراجعة لفترة معينة (للإيرادات والمصروفات)
     */
    private function trialBalanceForPeriod(string $tenantId, ?string $fromDate, string $toDate): array
    {
        $query = JournalEntryLine::query()
            ->join('accounting_journal_entries', 'accounting_journal_entry_lines.journal_entry_id', '=', 'accounting_journal_entries.id')
            ->join('accounting_accounts', 'accounting_journal_entry_lines.account_id', '=', 'accounting_accounts.id')
            ->where('accounting_accounts.tenant_id', $tenantId)
            ->whereIn('accounting_accounts.account_type', ['revenue', 'expense'])
            ->whereIn('accounting_journal_entries.status', ['posted', 'مراجع'])
            ->whereNull('accounting_journal_entries.deleted_at');

        if ($fromDate) {
            $query->where('accounting_journal_entries.entry_date', '>=', $fromDate);
        }
        $query->where('accounting_journal_entries.entry_date', '<=', $toDate);

        $lines = $query->select(
            'accounting_accounts.id as account_id',
            'accounting_accounts.code',
            'accounting_accounts.name_ar',
            'accounting_accounts.name_en',
            'accounting_accounts.account_type',
            'accounting_accounts.balance_type',
            DB::raw('SUM(accounting_journal_entry_lines.debit) as total_debit'),
            DB::raw('SUM(accounting_journal_entry_lines.credit) as total_credit')
        )->groupBy('accounting_accounts.id', 'accounting_accounts.code', 'accounting_accounts.name_ar', 'accounting_accounts.name_en', 'accounting_accounts.account_type', 'accounting_accounts.balance_type')
            ->get();

        $accounts = [];
        foreach ($lines as $row) {
            $debit = (float) $row->total_debit;
            $credit = (float) $row->total_credit;
            $balance = $debit - $credit;
            $accounts[] = [
                'account_id' => $row->account_id,
                'code' => $row->code,
                'name_ar' => $row->name_ar,
                'name_en' => $row->name_en,
                'account_type' => $row->account_type,
                'debit' => $balance > 0 ? $balance : 0,
                'credit' => $balance < 0 ? abs($balance) : 0,
                'balance' => $balance,
            ];
        }

        return ['accounts' => $accounts];
    }
}
