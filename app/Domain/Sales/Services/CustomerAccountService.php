<?php

namespace App\Domain\Sales\Services;

use App\Models\Accounting\Account;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;

/**
 * إنشاء حسابات فرعية للعملاء تحت الذمم المدينة
 */
class CustomerAccountService
{
    public function createCustomerWithAccount(string $tenantId, array $data): Customer
    {
        return DB::transaction(function () use ($tenantId, $data) {
            $arAccount = $this->getOrCreateARAccount($tenantId);
            $account = $this->createSubAccount($tenantId, $arAccount, $data['name'], $data['name']);

            return Customer::create([
                'tenant_id' => $tenantId,
                'name' => $data['name'],
                'vat_number' => $data['vat_number'] ?? null,
                'email' => $data['email'] ?? null,
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'accounting_account_id' => $account->id,
                'is_active' => true,
            ]);
        });
    }

    protected function getOrCreateARAccount(string $tenantId): Account
    {
        $ar = Account::where('tenant_id', $tenantId)
            ->where(function ($q) {
                $q->where('account_category', 'receivable')
                    ->orWhere('name_ar', 'like', '%ذمم مدينة%')
                    ->orWhere('name_ar', 'like', '%عملاء%');
            })
            ->orderBy('code')
            ->first();

        if (!$ar) {
            throw new \RuntimeException('حساب الذمم المدينة غير موجود. قم بتحميل شجرة الحسابات أولاً.');
        }

        return $ar;
    }

    public function createSubAccount(string $tenantId, Account $parent, string $nameAr, string $nameEn = null): Account
    {
        $baseCode = preg_replace('/-\d+$/', '', trim($parent->code));
        $last = Account::withTrashed()
            ->where('tenant_id', $tenantId)
            ->where('parent_id', $parent->id)
            ->where('code', 'like', $baseCode . '-%')
            ->orderBy('code', 'desc')
            ->first();

        $suffix = '001';
        if ($last && preg_match('/-(\d+)$/', $last->code, $m)) {
            $suffix = str_pad((int) $m[1] + 1, 3, '0', STR_PAD_LEFT);
        }
        $code = $baseCode . '-' . $suffix;

        return Account::create([
            'tenant_id' => $tenantId,
            'code' => $code,
            'name_ar' => $nameAr,
            'name_en' => $nameEn ?? $nameAr,
            'parent_id' => $parent->id,
            'account_type' => 'asset',
            'account_category' => 'receivable',
            'balance_type' => 'debit',
            'opening_balance' => 0,
            'current_balance' => 0,
            'is_active' => true,
            'is_system' => false,
            'is_postable' => true,
            'allow_negative_balance' => false,
            'notes' => 'حساب عميل: ' . $nameAr,
        ]);
    }
}
