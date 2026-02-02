<?php

namespace Database\Seeders;

use App\Models\Accounting\Account;
use App\Models\Tenant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TrialAccountsSeeder extends Seeder
{
    /**
     * إضافة حسابات تجريبية متكاملة لجميع الشركات (Tenants) في شجرة الحسابات.
     * يشمل: الأصول، الخصوم، حقوق الملكية، الإيرادات، المصروفات.
     */
    public function run(): void
    {
        $tenants = Tenant::all();

        if ($tenants->isEmpty()) {
            $this->command->warn('لا توجد شركات (tenants). قم بإنشاء شركة أولاً ثم شغّل هذا الـ seeder.');
            return;
        }

        foreach ($tenants as $tenant) {
            $this->seedAccountsForTenant($tenant);
        }

        $this->command->info('تم إضافة الحسابات التجريبية المتكاملة بنجاح لجميع الشركات.');
    }

    /**
     * إضافة الحسابات التجريبية لشركة واحدة (قابل للاستدعاء من الواجهة أو الأوامر).
     * @return bool true إذا تم التحميل، false إذا تم التخطي (موجود حسابات)
     */
    public function seedAccountsForTenant(Tenant $tenant): bool
    {
        // التحقق من وجود حسابات بالفعل - لتجنب التكرار
        $existingAccounts = Account::where('tenant_id', $tenant->id)->count();
        if ($existingAccounts > 0) {
            if ($this->command) {
                $this->command->warn("⚠️  الشركة '{$tenant->name}' لديها حسابات موجودة ({$existingAccounts} حساب). سيتم تخطيها لتجنب التكرار.");
            }
            return false;
        }

        if ($this->command) {
            $this->command->info("📊 إضافة الحسابات التجريبية للشركة: {$tenant->name}");
        }

        // 1. الأصول (Assets) - 1xxx
        $assets = $this->createAccount($tenant, null, '1000', 'الأصول', 'Assets', 'asset', null, 'debit', true);
        
        // 1.1 أصول متداولة (Current Assets) - 11xx
        $currentAssets = $this->createAccount($tenant, $assets->id, '1100', 'أصول متداولة', 'Current Assets', 'asset', 'current_asset', 'debit', true);
        
        $this->createAccount($tenant, $currentAssets->id, '1110', 'النقدية', 'Cash', 'asset', 'current_asset', 'debit', true);
        $this->createAccount($tenant, $currentAssets->id, '1111', 'الصندوق', 'Cash Box', 'asset', 'current_asset', 'debit', true);
        $this->createAccount($tenant, $currentAssets->id, '1112', 'البنك الأهلي', 'Al Ahli Bank', 'asset', 'current_asset', 'debit', true);
        $this->createAccount($tenant, $currentAssets->id, '1113', 'البنك الراجحي', 'Al Rajhi Bank', 'asset', 'current_asset', 'debit', true);
        
        $receivables = $this->createAccount($tenant, $currentAssets->id, '1120', 'الذمم المدينة (عملاء)', 'Accounts Receivable / Customers', 'asset', 'receivable', 'debit', true);
        $this->createAccount($tenant, $currentAssets->id, '1130', 'مدينون آخرون', 'Other Debtors', 'asset', 'current_asset', 'debit', true);
        $this->createAccount($tenant, $currentAssets->id, '1140', 'مخزون', 'Inventory', 'asset', 'inventory', 'debit', true);
        $this->createAccount($tenant, $currentAssets->id, '1150', 'مصروفات مدفوعة مقدماً', 'Prepaid Expenses', 'asset', 'current_asset', 'debit', true);
        $this->createAccount($tenant, $currentAssets->id, '1160', 'أوراق القبض', 'Notes Receivable', 'asset', 'current_asset', 'debit', true);
        
        // 1.2 أصول ثابتة (Fixed Assets) - 12xx
        $fixedAssets = $this->createAccount($tenant, $assets->id, '1200', 'أصول ثابتة', 'Fixed Assets', 'asset', 'fixed_asset', 'debit', true);
        
        $this->createAccount($tenant, $fixedAssets->id, '1210', 'أراضي', 'Land', 'asset', 'fixed_asset', 'debit', true);
        $this->createAccount($tenant, $fixedAssets->id, '1220', 'مباني', 'Buildings', 'asset', 'fixed_asset', 'debit', true);
        $this->createAccount($tenant, $fixedAssets->id, '1230', 'معدات', 'Equipment', 'asset', 'fixed_asset', 'debit', true);
        $this->createAccount($tenant, $fixedAssets->id, '1240', 'سيارات', 'Vehicles', 'asset', 'fixed_asset', 'debit', true);
        $this->createAccount($tenant, $fixedAssets->id, '1250', 'أثاث وتجهيزات', 'Furniture & Fixtures', 'asset', 'fixed_asset', 'debit', true);
        $this->createAccount($tenant, $fixedAssets->id, '1260', 'مجمع إهلاك الأصول الثابتة', 'Accumulated Depreciation', 'asset', 'fixed_asset', 'credit', true);

        // 2. الخصوم (Liabilities) - 2xxx
        $liabilities = $this->createAccount($tenant, null, '2000', 'الخصوم', 'Liabilities', 'liability', null, 'credit', true);
        
        // 2.1 خصوم متداولة (Current Liabilities) - 21xx
        $currentLiabilities = $this->createAccount($tenant, $liabilities->id, '2100', 'خصوم متداولة', 'Current Liabilities', 'liability', 'current_liability', 'credit', true);
        
        $this->createAccount($tenant, $currentLiabilities->id, '2110', 'موردون', 'Suppliers / Payables', 'liability', 'payable', 'credit', true);
        $this->createAccount($tenant, $currentLiabilities->id, '2120', 'دائنون آخرون', 'Other Creditors', 'liability', 'current_liability', 'credit', true);
        $this->createAccount($tenant, $currentLiabilities->id, '2130', 'قروض قصيرة الأجل', 'Short-term Loans', 'liability', 'current_liability', 'credit', true);
        $this->createAccount($tenant, $currentLiabilities->id, '2140', 'إيرادات مستحقة', 'Accrued Revenue', 'liability', 'current_liability', 'credit', true);
        $this->createAccount($tenant, $currentLiabilities->id, '2150', 'ضريبة القيمة المضافة', 'VAT', 'liability', 'vat', 'credit', true);
        $this->createAccount($tenant, $currentLiabilities->id, '2160', 'أوراق الدفع', 'Notes Payable', 'liability', 'current_liability', 'credit', true);
        
        // 2.2 خصوم طويلة الأجل (Long-term Liabilities) - 22xx
        $longTermLiabilities = $this->createAccount($tenant, $liabilities->id, '2200', 'خصوم طويلة الأجل', 'Long-term Liabilities', 'liability', 'long_term_liability', 'credit', true);
        
        $this->createAccount($tenant, $longTermLiabilities->id, '2210', 'قروض طويلة الأجل', 'Long-term Loans', 'liability', 'long_term_liability', 'credit', true);
        $this->createAccount($tenant, $longTermLiabilities->id, '2220', 'سندات مستحقة الدفع', 'Bonds Payable', 'liability', 'long_term_liability', 'credit', true);

        // 3. حقوق الملكية (Equity) - 3xxx
        $equity = $this->createAccount($tenant, null, '3000', 'حقوق الملكية', 'Equity', 'equity', null, 'credit', true);
        
        $this->createAccount($tenant, $equity->id, '3100', 'رأس المال', 'Capital', 'equity', 'capital', 'credit', true);
        $this->createAccount($tenant, $equity->id, '3200', 'الأرباح المحتجزة', 'Retained Earnings', 'equity', 'retained_earnings', 'credit', true);
        $this->createAccount($tenant, $equity->id, '3300', 'صافي الربح/الخسارة', 'Net Profit/Loss', 'equity', 'profit_loss', 'credit', true);

        // 4. الإيرادات (Revenue) - 4xxx
        $revenue = $this->createAccount($tenant, null, '4000', 'الإيرادات', 'Revenue', 'revenue', null, 'credit', true);
        
        // 4.1 المبيعات (Sales) - 41xx
        $sales = $this->createAccount($tenant, $revenue->id, '4100', 'المبيعات', 'Sales', 'revenue', 'sales', 'credit', true);
        
        $this->createAccount($tenant, $sales->id, '4110', 'مبيعات البضاعة', 'Merchandise Sales', 'revenue', 'sales', 'credit', true);
        $this->createAccount($tenant, $sales->id, '4120', 'مبيعات الخدمات', 'Service Sales', 'revenue', 'sales', 'credit', true);
        $this->createAccount($tenant, $sales->id, '4130', 'خصم المبيعات', 'Sales Discount', 'revenue', 'sales', 'debit', true);
        $this->createAccount($tenant, $sales->id, '4140', 'مرتجعات المبيعات', 'Sales Returns', 'revenue', 'sales', 'debit', true);
        
        // 4.2 إيرادات أخرى (Other Revenue) - 42xx
        $otherRevenue = $this->createAccount($tenant, $revenue->id, '4200', 'إيرادات أخرى', 'Other Revenue', 'revenue', 'other_revenue', 'credit', true);
        
        $this->createAccount($tenant, $otherRevenue->id, '4210', 'إيرادات إيجار', 'Rental Income', 'revenue', 'other_revenue', 'credit', true);
        $this->createAccount($tenant, $otherRevenue->id, '4220', 'إيرادات فوائد', 'Interest Income', 'revenue', 'other_revenue', 'credit', true);
        $this->createAccount($tenant, $otherRevenue->id, '4230', 'إيرادات أخرى', 'Miscellaneous Income', 'revenue', 'other_revenue', 'credit', true);

        // 5. المصروفات (Expenses) - 5xxx
        $expenses = $this->createAccount($tenant, null, '5000', 'المصروفات', 'Expenses', 'expense', null, 'debit', true);
        
        // 5.1 تكاليف البضاعة المباعة (COGS) - 51xx
        $cogs = $this->createAccount($tenant, $expenses->id, '5100', 'تكاليف البضاعة المباعة', 'Cost of Goods Sold', 'expense', 'cogs', 'debit', true);
        
        $this->createAccount($tenant, $cogs->id, '5110', 'تكلفة البضاعة المباعة', 'Cost of Merchandise Sold', 'expense', 'cogs', 'debit', true);
        $this->createAccount($tenant, $cogs->id, '5120', 'تكلفة الخدمات المقدمة', 'Cost of Services Provided', 'expense', 'cogs', 'debit', true);
        
        // 5.2 مصروفات تشغيلية (Operating Expenses) - 52xx
        $operatingExpenses = $this->createAccount($tenant, $expenses->id, '5200', 'مصروفات تشغيلية', 'Operating Expenses', 'expense', 'operating', 'debit', true);
        
        $this->createAccount($tenant, $operatingExpenses->id, '5210', 'رواتب', 'Salaries', 'expense', 'operating', 'debit', true);
        $this->createAccount($tenant, $operatingExpenses->id, '5220', 'إيجار', 'Rent', 'expense', 'operating', 'debit', true);
        $this->createAccount($tenant, $operatingExpenses->id, '5230', 'كهرباء وماء', 'Utilities', 'expense', 'operating', 'debit', true);
        $this->createAccount($tenant, $operatingExpenses->id, '5240', 'صيانة', 'Maintenance', 'expense', 'operating', 'debit', true);
        $this->createAccount($tenant, $operatingExpenses->id, '5250', 'نقل ومواصلات', 'Transportation', 'expense', 'operating', 'debit', true);
        $this->createAccount($tenant, $operatingExpenses->id, '5260', 'إعلانات وتسويق', 'Advertising & Marketing', 'expense', 'operating', 'debit', true);
        
        // 5.3 مصروفات إدارية (Administrative Expenses) - 53xx
        $adminExpenses = $this->createAccount($tenant, $expenses->id, '5300', 'مصروفات إدارية', 'Administrative Expenses', 'expense', 'administrative', 'debit', true);
        
        $this->createAccount($tenant, $adminExpenses->id, '5310', 'مصروفات مكتبية', 'Office Expenses', 'expense', 'administrative', 'debit', true);
        $this->createAccount($tenant, $adminExpenses->id, '5320', 'اتصالات', 'Communications', 'expense', 'administrative', 'debit', true);
        $this->createAccount($tenant, $adminExpenses->id, '5330', 'استشارات', 'Consulting Fees', 'expense', 'administrative', 'debit', true);
        $this->createAccount($tenant, $adminExpenses->id, '5340', 'تأمين', 'Insurance', 'expense', 'administrative', 'debit', true);
        $this->createAccount($tenant, $adminExpenses->id, '5350', 'إهلاك', 'Depreciation', 'expense', 'administrative', 'debit', true);
        
        // 5.4 مصروفات مالية (Financial Expenses) - 54xx
        $financialExpenses = $this->createAccount($tenant, $expenses->id, '5400', 'مصروفات مالية', 'Financial Expenses', 'expense', 'financial', 'debit', true);
        
        $this->createAccount($tenant, $financialExpenses->id, '5410', 'فوائد القروض', 'Interest Expense', 'expense', 'financial', 'debit', true);
        $this->createAccount($tenant, $financialExpenses->id, '5420', 'رسوم بنكية', 'Bank Charges', 'expense', 'financial', 'debit', true);
        $this->createAccount($tenant, $financialExpenses->id, '5430', 'خسائر صرف العملات', 'Foreign Exchange Losses', 'expense', 'financial', 'debit', true);

        if ($this->command) {
            $this->command->info("✅ تم إضافة الحسابات التجريبية للشركة: {$tenant->name}");
        }
        return true;
    }

    /**
     * إنشاء حساب جديد.
     */
    protected function createAccount(
        Tenant $tenant,
        ?string $parentId,
        string $code,
        string $nameAr,
        string $nameEn,
        string $accountType,
        ?string $accountCategory,
        string $balanceType,
        bool $isActive
    ): Account {
        return Account::create([
            'tenant_id' => $tenant->id,
            'code' => $code,
            'name_ar' => $nameAr,
            'name_en' => $nameEn,
            'parent_id' => $parentId,
            'account_type' => $accountType,
            'account_category' => $accountCategory,
            'balance_type' => $balanceType,
            'opening_balance' => 0,
            'current_balance' => 0,
            'is_active' => $isActive,
            'is_system' => false,
            'allow_negative_balance' => false,
            'notes' => null,
        ]);
    }
}
