<?php

namespace App\Domain\Accounting\Services;

use App\Models\Accounting\Account;
use App\Models\Accounting\JournalEntryLine;
use Illuminate\Support\Facades\DB;

/**
 * خدمة حساب الأرصدة - Trial Balance, Account Balance, Customer Balance
 */
class AccountingBalanceService
{
    /**
     * ميزان المراجعة
     */
    public function trialBalance(string $tenantId, ?string $asOfDate = null): array
    {
        $query = JournalEntryLine::query()
            ->join('accounting_journal_entries', 'accounting_journal_entry_lines.journal_entry_id', '=', 'accounting_journal_entries.id')
            ->join('accounting_accounts', 'accounting_journal_entry_lines.account_id', '=', 'accounting_accounts.id')
            ->where('accounting_accounts.tenant_id', $tenantId)
            ->whereIn('accounting_journal_entries.status', ['posted', 'مراجع'])
            ->whereNull('accounting_journal_entries.deleted_at')
            ->whereNull('accounting_journal_entry_lines.deleted_at');

        if ($asOfDate) {
            $query->where('accounting_journal_entries.entry_date', '<=', $asOfDate);
        }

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

        return [
            'accounts' => $accounts,
            'total_debit' => collect($accounts)->sum('debit'),
            'total_credit' => collect($accounts)->sum('credit'),
        ];
    }

    /**
     * Base balance for one account only (SUM(debit) - SUM(credit) from journal lines).
     */
    public function baseBalance(string $accountId, ?string $asOfDate = null): float
    {
        return $this->accountBalance($accountId, $asOfDate);
    }

    /**
     * Rolled-up balance: base balance + sum of all children rolled-up (recursive).
     */
    public function rolledUpBalance(string $accountId, ?string $asOfDate = null): float
    {
        return $this->treeBalance($accountId, $asOfDate);
    }

    /**
     * Return rolled-up balances for whole tenant (for COA tree rendering).
     * Keys: account_id => ['account' => Account, 'base_balance' => float, 'rolled_up_balance' => float]
     */
    public function rolledUpBalancesForCompany(string $tenantId, ?string $asOfDate = null, bool $includeCustomerSubaccounts = false): array
    {
        $tb = $this->trialBalance($tenantId, $asOfDate);
        $byId = collect($tb['accounts'])->keyBy('account_id');

        $query = Account::where('tenant_id', $tenantId)->where('is_active', true);
        if (!$includeCustomerSubaccounts) {
            $query->where('is_customer_subaccount', false);
        }
        $accounts = $query->orderBy('code')->get();

        $result = [];
        foreach ($accounts as $acc) {
            $row = $byId->get($acc->id);
            $base = $row ? (float) $row['balance'] : 0;
            $childrenBalance = $this->getChildrenBalance($acc->id, $byId);
            $rolledUp = $base + $childrenBalance;
            $result[$acc->id] = [
                'account' => $acc,
                'base_balance' => $base,
                'rolled_up_balance' => $rolledUp,
            ];
        }
        return $result;
    }

    /**
     * رصيد حساب
     */
    public function accountBalance(string $accountId, ?string $asOfDate = null): float
    {
        $account = Account::findOrFail($accountId);

        $query = JournalEntryLine::query()
            ->join('accounting_journal_entries', 'accounting_journal_entry_lines.journal_entry_id', '=', 'accounting_journal_entries.id')
            ->where('accounting_journal_entry_lines.account_id', $accountId)
            ->whereIn('accounting_journal_entries.status', ['posted', 'مراجع'])
            ->whereNull('accounting_journal_entries.deleted_at')
            ->whereNull('accounting_journal_entry_lines.deleted_at');

        if ($asOfDate) {
            $query->where('accounting_journal_entries.entry_date', '<=', $asOfDate);
        }

        $totals = $query->select(
            DB::raw('COALESCE(SUM(accounting_journal_entry_lines.debit), 0) as total_debit'),
            DB::raw('COALESCE(SUM(accounting_journal_entry_lines.credit), 0) as total_credit')
        )->first();

        $debit = (float) ($totals->total_debit ?? 0);
        $credit = (float) ($totals->total_credit ?? 0);

        return $account->balance_type === 'debit' ? ($debit - $credit) : ($credit - $debit);
    }

    /**
     * رصيد عميل (من حسابه الفرعي)
     */
    public function customerBalance(string $customerId, ?string $asOfDate = null): float
    {
        $customer = \App\Models\Customer::findOrFail($customerId);

        if (!$customer->accounting_account_id) {
            return 0;
        }

        return $this->accountBalance($customer->accounting_account_id, $asOfDate);
    }

    /**
     * أرصدة مجمعة لشجرة الحسابات
     */
    public function chartBalances(string $tenantId, ?string $asOfDate = null, bool $includeCustomerSubaccounts = false): array
    {
        $tb = $this->trialBalance($tenantId, $asOfDate);
        $byId = collect($tb['accounts'])->keyBy('account_id');

        $query = Account::where('tenant_id', $tenantId)->where('is_active', true);
        
        if (!$includeCustomerSubaccounts) {
            $query->where('is_customer_subaccount', false);
        }
        
        $accounts = $query->orderBy('code')->get();

        $result = [];
        foreach ($accounts as $acc) {
            $row = $byId->get($acc->id);
            $balance = $row ? (float) $row['balance'] : 0;
            
            // إذا كان حساباً أباً، احسب رصيد الأبناء
            $childrenBalance = $this->getChildrenBalance($acc->id, $byId);
            $totalBalance = $balance + $childrenBalance;
            
            $result[] = [
                'account' => $acc,
                'own_balance' => $balance,
                'children_balance' => $childrenBalance,
                'total_balance' => $totalBalance,
                'debit' => $totalBalance > 0 ? $totalBalance : 0,
                'credit' => $totalBalance < 0 ? abs($totalBalance) : 0,
            ];
        }

        return $result;
    }

    /**
     * حساب رصيد الحسابات الفرعية (recursive)
     */
    private function getChildrenBalance(string $accountId, \Illuminate\Support\Collection $balanceById): float
    {
        $children = Account::where('parent_id', $accountId)
            ->where('is_active', true)
            ->get();

        $total = 0;
        foreach ($children as $child) {
            $row = $balanceById->get($child->id);
            $childBalance = $row ? (float) $row['balance'] : 0;
            $total += $childBalance;
            
            // Recursive للأحفاد
            $total += $this->getChildrenBalance($child->id, $balanceById);
        }

        return $total;
    }

    /**
     * رصيد حساب مع الأبناء (Tree Balance)
     */
    public function treeBalance(string $accountId, ?string $asOfDate = null): float
    {
        $account = Account::findOrFail($accountId);
        $tb = $this->trialBalance($account->tenant_id, $asOfDate);
        $byId = collect($tb['accounts'])->keyBy('account_id');

        $row = $byId->get($accountId);
        $ownBalance = $row ? (float) $row['balance'] : 0;
        $childrenBalance = $this->getChildrenBalance($accountId, $byId);

        return $ownBalance + $childrenBalance;
    }
}
