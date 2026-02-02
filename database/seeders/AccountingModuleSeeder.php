<?php

namespace Database\Seeders;

use App\Models\Accounting\Account;
use App\Models\Tenant;
use Illuminate\Database\Seeder;

/**
 * سيدر وحدة المحاسبة - شجرة حسابات افتراضية + ضريبة + إعدادات
 * يشمل: الأصول، الخصوم، حقوق الملكية، الإيرادات، المصروفات
 * + حساب الذمم المدينة (AR) + ضريبة القيمة المضافة
 */
class AccountingModuleSeeder extends Seeder
{
    public function run(): void
    {
        $tenants = Tenant::all();
        if ($tenants->isEmpty()) {
            $this->command->warn('لا توجد شركات (tenants). أنشئ شركة أولاً.');
            return;
        }

        foreach ($tenants as $tenant) {
            $this->seedForTenant($tenant);
        }

        $this->command->info('تم تحميل وحدة المحاسبة بنجاح.');
    }

    public function seedForTenant(Tenant $tenant): bool
    {
        if (Account::where('tenant_id', $tenant->id)->where('is_active', true)->count() > 0) {
            $this->command->warn("الشركة '{$tenant->name}' لديها حسابات. تم التخطي.");
            return false;
        }

        $created = [];
        $data = $this->getAccountsData();

        foreach ($data as $row) {
            [$code, $nameAr, $nameEn, $parentCode, $type, $category, $balanceType, $isPostable] = $row;
            $parentId = $parentCode ? ($created[$parentCode] ?? null) : null;

            $account = Account::create([
                'tenant_id' => $tenant->id,
                'code' => $code,
                'name_ar' => $nameAr,
                'name_en' => $nameEn,
                'parent_id' => $parentId,
                'account_type' => $type,
                'account_category' => $category,
                'balance_type' => $balanceType,
                'opening_balance' => 0,
                'current_balance' => 0,
                'is_active' => true,
                'is_system' => true,
                'is_postable' => $isPostable,
                'allow_negative_balance' => false,
                'notes' => null,
            ]);
            $created[$code] = $account->id;
        }

        // Tax rates + settings
        $this->seedTaxSettings($tenant, $created);

        return true;
    }

    protected function getAccountsData(): array
    {
        return [
            // الأصول
            ['1000', 'الأصول', 'Assets', null, 'asset', null, 'debit', false],
            ['1100', 'أصول متداولة', 'Current Assets', '1000', 'asset', 'current_asset', 'debit', false],
            ['1110', 'النقدية', 'Cash', '1100', 'asset', 'current_asset', 'debit', true],
            ['1120', 'الذمم المدينة (عملاء)', 'Accounts Receivable', '1100', 'asset', 'receivable', 'debit', false],
            ['1130', 'مدينون آخرون', 'Other Debtors', '1100', 'asset', 'current_asset', 'debit', true],
            ['1140', 'مخزون', 'Inventory', '1100', 'asset', 'inventory', 'debit', true],
            ['1200', 'أصول ثابتة', 'Fixed Assets', '1000', 'asset', 'fixed_asset', 'debit', false],
            ['1210', 'معدات', 'Equipment', '1200', 'asset', 'fixed_asset', 'debit', true],

            // الخصوم
            ['2000', 'الخصوم', 'Liabilities', null, 'liability', null, 'credit', false],
            ['2100', 'خصوم متداولة', 'Current Liabilities', '2000', 'liability', 'current_liability', 'credit', false],
            ['2110', 'موردون', 'Accounts Payable', '2100', 'liability', 'payable', 'credit', true],
            ['2150', 'ضريبة القيمة المضافة مستحقة الدفع', 'VAT Payable', '2100', 'liability', 'vat', 'credit', true],

            // حقوق الملكية
            ['3000', 'حقوق الملكية', 'Equity', null, 'equity', null, 'credit', false],
            ['3100', 'رأس المال', 'Capital', '3000', 'equity', 'capital', 'credit', true],
            ['3200', 'الأرباح المحتجزة', 'Retained Earnings', '3000', 'equity', 'retained_earnings', 'credit', true],

            // الإيرادات
            ['4000', 'الإيرادات', 'Revenue', null, 'revenue', null, 'credit', false],
            ['4100', 'المبيعات', 'Sales', '4000', 'revenue', 'sales', 'credit', false],
            ['4110', 'مبيعات البضاعة', 'Merchandise Sales', '4100', 'revenue', 'sales', 'credit', true],
            ['4120', 'مبيعات الخدمات', 'Service Sales', '4100', 'revenue', 'sales', 'credit', true],

            // المصروفات
            ['5000', 'المصروفات', 'Expenses', null, 'expense', null, 'debit', false],
            ['5100', 'تكلفة البضاعة المباعة', 'Cost of Goods Sold', '5000', 'expense', 'cogs', 'debit', true],
        ];
    }

    protected function seedTaxRates(Tenant $tenant): ?string
    {
        $exists = \DB::table('tax_rates')->where('tenant_id', $tenant->id)->exists();
        if ($exists) return \DB::table('tax_rates')->where('tenant_id', $tenant->id)->value('id');

        $id = (string) \Illuminate\Support\Str::uuid();
        \DB::table('tax_rates')->insert([
            'id' => $id,
            'tenant_id' => $tenant->id,
            'name' => 'ضريبة القيمة المضافة 15%',
            'rate' => 0.15,
            'is_active' => true,
            'sort_order' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return $id;
    }

    protected function seedTaxSettings(Tenant $tenant, array $accountIds): void
    {
        $exists = \DB::table('tax_settings')->where('tenant_id', $tenant->id)->exists();
        if ($exists) return;

        $defaultRateId = $this->seedTaxRates($tenant);
        $vatAccountId = $accountIds['2150'] ?? null;

        \DB::table('tax_settings')->insert([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'tenant_id' => $tenant->id,
            'is_vat_enabled' => true,
            'default_rate_id' => $defaultRateId,
            'vat_payable_account_id' => $vatAccountId,
            'vat_receivable_account_id' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
