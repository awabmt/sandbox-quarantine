<?php

namespace Database\Seeders;

use App\Models\Accounting\Account;
use App\Models\Tenant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * إنشاء عملاء تجريبيين مع حسابات فرعية تحت الذمم المدينة
 */
class CustomersSeeder extends Seeder
{
    public function run(): void
    {
        $tenants = Tenant::all();
        if ($tenants->isEmpty()) return;

        foreach ($tenants as $tenant) {
            $this->seedForTenant($tenant);
        }
    }

    protected function seedForTenant(Tenant $tenant): void
    {
        $arAccount = Account::where('tenant_id', $tenant->id)
            ->where(function ($q) {
                $q->where('account_category', 'receivable')
                    ->orWhere('name_ar', 'like', '%ذمم مدينة%')
                    ->orWhere('name_ar', 'like', '%عملاء%');
            })
            ->orderBy('code')
            ->first();

        if (!$arAccount) return;

        $customers = [
            ['أحمد محمد', 'Trial Customer - Ahmed', null],
            ['شركة النور', 'Al Noor Company', '300000000000003'],
        ];

        foreach ($customers as $c) {
            [$nameAr, $nameEn, $vat] = $c;
            $exists = \DB::table('customers')->where('tenant_id', $tenant->id)->where('name', $nameAr)->exists();
            if ($exists) continue;

            $account = $this->createCustomerAccount($tenant, $arAccount, $nameAr, $nameEn);
            if (!$account) continue;

            \DB::table('customers')->insert([
                'id' => (string) Str::uuid(),
                'tenant_id' => $tenant->id,
                'name' => $nameAr,
                'vat_number' => $vat,
                'email' => null,
                'phone' => null,
                'address' => null,
                'accounting_account_id' => $account->id,
                'is_active' => true,
                'notes' => 'عميل تجريبي',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    protected function createCustomerAccount(Tenant $tenant, Account $parent, string $nameAr, string $nameEn): ?Account
    {
        $baseCode = preg_replace('/-\d+$/', '', trim($parent->code));
        $last = Account::withTrashed()
            ->where('tenant_id', $tenant->id)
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
            'tenant_id' => $tenant->id,
            'code' => $code,
            'name_ar' => $nameAr,
            'name_en' => $nameEn,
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
