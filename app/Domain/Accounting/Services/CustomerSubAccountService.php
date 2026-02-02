<?php

namespace App\Domain\Accounting\Services;

use App\Models\AccountRoleMapping;
use App\Models\Accounting\Account;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;

class CustomerSubAccountService
{
    public function __construct(
        private AccountRoleService $accountRoleService
    ) {}

    /**
     * التأكد من وجود حساب فرعي للعميل تحت AR Control
     */
    public function ensureCustomerReceivableAccount(Customer $customer): Account
    {
        // إذا كان لديه حساب بالفعل، أرجعه
        if ($customer->accounting_account_id) {
            $account = Account::find($customer->accounting_account_id);
            if ($account && $account->tenant_id === $customer->tenant_id) {
                return $account;
            }
        }

        return DB::transaction(function () use ($customer) {
            // الحصول على حساب AR Control (يُرمى ValidationException إذا غير مُعد)
            $arControlAccountId = $this->accountRoleService->getAccountId(
                $customer->tenant_id,
                AccountRoleMapping::ROLE_AR_CONTROL
            );

            $arControlAccount = Account::findOrFail($arControlAccountId);

            // توليد كود فريد للعميل
            $code = $this->generateCustomerAccountCode($customer);

            // إنشاء الحساب الفرعي
            $account = Account::create([
                'tenant_id' => $customer->tenant_id,
                'code' => $code,
                'name_ar' => 'عميل - ' . $customer->name,
                'name_en' => 'Customer - ' . $customer->name,
                'parent_id' => $arControlAccountId,
                'account_type' => 'asset',
                'account_category' => 'receivable',
                'balance_type' => 'debit',
                'opening_balance' => 0,
                'current_balance' => 0,
                'is_active' => true,
                'is_system' => false,
                'is_postable' => true,
                'is_customer_subaccount' => true,
                'allow_negative_balance' => false,
                'notes' => 'حساب فرعي للعميل: ' . $customer->name . ' (ID: ' . $customer->id . ')',
            ]);

            // تحديث العميل
            $customer->update(['accounting_account_id' => $account->id]);

            return $account;
        });
    }

    /**
     * توليد كود فريد للعميل
     */
    private function generateCustomerAccountCode(Customer $customer): string
    {
        // استخدام CUST- + معرف العميل مع padding
        $baseCode = 'CUST-' . str_pad($customer->id, 6, '0', STR_PAD_LEFT);

        // التحقق من عدم وجود تعارض
        $suffix = '';
        $attempts = 0;
        while ($attempts < 100) {
            $code = $baseCode . $suffix;
            
            $exists = Account::where('tenant_id', $customer->tenant_id)
                ->where('code', $code)
                ->exists();

            if (!$exists) {
                return $code;
            }

            $attempts++;
            $suffix = '-' . $attempts;
        }

        // إذا فشل، استخدم UUID جزئي
        return 'CUST-' . substr($customer->id, 0, 8);
    }

    /**
     * الحصول على جميع حسابات العملاء لشركة
     */
    public function getCustomerSubAccounts(string $tenantId): \Illuminate\Database\Eloquent\Collection
    {
        return Account::where('tenant_id', $tenantId)
            ->where('is_customer_subaccount', true)
            ->where('is_active', true)
            ->orderBy('code')
            ->get();
    }

    /**
     * حذف حساب عميل (soft delete)
     */
    public function deleteCustomerSubAccount(Customer $customer): void
    {
        if ($customer->accounting_account_id) {
            $account = Account::find($customer->accounting_account_id);
            
            if ($account && $account->is_customer_subaccount) {
                // التحقق من عدم وجود معاملات
                $hasTransactions = DB::table('accounting_journal_entry_lines')
                    ->where('account_id', $account->id)
                    ->exists();

                if ($hasTransactions) {
                    // تعطيل فقط
                    $account->update(['is_active' => false]);
                } else {
                    // حذف ناعم
                    $account->delete();
                }

                $customer->update(['accounting_account_id' => null]);
            }
        }
    }
}
