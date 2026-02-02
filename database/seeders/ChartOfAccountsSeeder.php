<?php

namespace Database\Seeders;

use App\Models\Accounting\Account;
use App\Models\Tenant;
use Illuminate\Database\Seeder;

/**
 * سيدر شجرة الحسابات المحاسبية الكاملة
 * يحتوي على كل بيانات الحسابات: الأصول، الخصوم، حقوق الملكية، الإيرادات، المصروفات.
 * الاستخدام: php artisan db:seed --class=ChartOfAccountsSeeder
 */
class ChartOfAccountsSeeder extends Seeder
{
    /**
     * كل بيانات حسابات شجرة الحسابات المحاسبية الكاملة والمتكاملة
     * (كود، اسم عربي، اسم إنجليزي، كود الأب، النوع، الفئة، نوع الرصيد).
     * 
     * يشمل: الأصول (متداولة وثابتة)، الخصوم (متداولة وطويلة الأجل)، حقوق الملكية، الإيرادات، المصروفات.
     * إجمالي: 70+ حساباً في شجرة هرمية كاملة.
     */
    protected static function accountsData(): array
    {
        return [
            // ============================================
            // 1. الأصول (Assets) - 1xxx
            // ============================================
            ['1000', 'الأصول', 'Assets', null, 'asset', null, 'debit'],
            
            // 1.1 أصول متداولة (Current Assets) - 11xx
            ['1100', 'أصول متداولة', 'Current Assets', '1000', 'asset', 'current_asset', 'debit'],
            ['1110', 'النقدية', 'Cash', '1100', 'asset', 'current_asset', 'debit'],
            ['1111', 'الصندوق', 'Cash Box', '1100', 'asset', 'current_asset', 'debit'],
            ['1112', 'البنك الأهلي', 'Al Ahli Bank', '1100', 'asset', 'current_asset', 'debit'],
            ['1113', 'البنك الراجحي', 'Al Rajhi Bank', '1100', 'asset', 'current_asset', 'debit'],
            ['1114', 'البنك السعودي الفرنسي', 'Saudi French Bank', '1100', 'asset', 'current_asset', 'debit'],
            ['1115', 'البنك العربي الوطني', 'Arab National Bank', '1100', 'asset', 'current_asset', 'debit'],
            ['1120', 'الذمم المدينة (عملاء)', 'Accounts Receivable / Customers', '1100', 'asset', 'receivable', 'debit'],
            ['1130', 'مدينون آخرون', 'Other Debtors', '1100', 'asset', 'current_asset', 'debit'],
            ['1140', 'مخزون', 'Inventory', '1100', 'asset', 'inventory', 'debit'],
            ['1141', 'مخزون بضاعة جاهزة', 'Finished Goods Inventory', '1100', 'asset', 'inventory', 'debit'],
            ['1142', 'مخزون مواد خام', 'Raw Materials Inventory', '1100', 'asset', 'inventory', 'debit'],
            ['1150', 'مصروفات مدفوعة مقدماً', 'Prepaid Expenses', '1100', 'asset', 'current_asset', 'debit'],
            ['1151', 'إيجار مدفوع مقدماً', 'Prepaid Rent', '1100', 'asset', 'current_asset', 'debit'],
            ['1152', 'تأمين مدفوع مقدماً', 'Prepaid Insurance', '1100', 'asset', 'current_asset', 'debit'],
            ['1160', 'أوراق القبض', 'Notes Receivable', '1100', 'asset', 'current_asset', 'debit'],
            
            // 1.2 أصول ثابتة (Fixed Assets) - 12xx
            ['1200', 'أصول ثابتة', 'Fixed Assets', '1000', 'asset', 'fixed_asset', 'debit'],
            ['1210', 'أراضي', 'Land', '1200', 'asset', 'fixed_asset', 'debit'],
            ['1220', 'مباني', 'Buildings', '1200', 'asset', 'fixed_asset', 'debit'],
            ['1230', 'معدات', 'Equipment', '1200', 'asset', 'fixed_asset', 'debit'],
            ['1231', 'معدات إنتاج', 'Production Equipment', '1200', 'asset', 'fixed_asset', 'debit'],
            ['1232', 'معدات مكتبية', 'Office Equipment', '1200', 'asset', 'fixed_asset', 'debit'],
            ['1240', 'سيارات', 'Vehicles', '1200', 'asset', 'fixed_asset', 'debit'],
            ['1250', 'أثاث وتجهيزات', 'Furniture & Fixtures', '1200', 'asset', 'fixed_asset', 'debit'],
            ['1260', 'مجمع إهلاك الأصول الثابتة', 'Accumulated Depreciation', '1200', 'asset', 'fixed_asset', 'credit'],

            // ============================================
            // 2. الخصوم (Liabilities) - 2xxx
            // ============================================
            ['2000', 'الخصوم', 'Liabilities', null, 'liability', null, 'credit'],
            
            // 2.1 خصوم متداولة (Current Liabilities) - 21xx
            ['2100', 'خصوم متداولة', 'Current Liabilities', '2000', 'liability', 'current_liability', 'credit'],
            ['2110', 'موردون', 'Suppliers / Payables', '2100', 'liability', 'payable', 'credit'],
            ['2120', 'دائنون آخرون', 'Other Creditors', '2100', 'liability', 'current_liability', 'credit'],
            ['2130', 'قروض قصيرة الأجل', 'Short-term Loans', '2100', 'liability', 'current_liability', 'credit'],
            ['2140', 'إيرادات مستحقة', 'Accrued Revenue', '2100', 'liability', 'current_liability', 'credit'],
            ['2141', 'رواتب مستحقة', 'Accrued Salaries', '2100', 'liability', 'current_liability', 'credit'],
            ['2142', 'فوائد مستحقة', 'Accrued Interest', '2100', 'liability', 'current_liability', 'credit'],
            ['2150', 'ضريبة القيمة المضافة', 'VAT', '2100', 'liability', 'vat', 'credit'],
            ['2151', 'ضريبة القيمة المضافة مستحقة الدفع', 'VAT Payable', '2100', 'liability', 'vat', 'credit'],
            ['2152', 'ضريبة القيمة المضافة مستحقة الاسترداد', 'VAT Receivable', '2100', 'liability', 'vat', 'debit'],
            ['2160', 'أوراق الدفع', 'Notes Payable', '2100', 'liability', 'current_liability', 'credit'],
            
            // 2.2 خصوم طويلة الأجل (Long-term Liabilities) - 22xx
            ['2200', 'خصوم طويلة الأجل', 'Long-term Liabilities', '2000', 'liability', 'long_term_liability', 'credit'],
            ['2210', 'قروض طويلة الأجل', 'Long-term Loans', '2200', 'liability', 'long_term_liability', 'credit'],
            ['2220', 'سندات مستحقة الدفع', 'Bonds Payable', '2200', 'liability', 'long_term_liability', 'credit'],

            // ============================================
            // 3. حقوق الملكية (Equity) - 3xxx
            // ============================================
            ['3000', 'حقوق الملكية', 'Equity', null, 'equity', null, 'credit'],
            ['3100', 'رأس المال', 'Capital', '3000', 'equity', 'capital', 'credit'],
            ['3101', 'رأس المال المدفوع', 'Paid-in Capital', '3000', 'equity', 'capital', 'credit'],
            ['3102', 'رأس المال المصرح به', 'Authorized Capital', '3000', 'equity', 'capital', 'credit'],
            ['3200', 'الأرباح المحتجزة', 'Retained Earnings', '3000', 'equity', 'retained_earnings', 'credit'],
            ['3300', 'صافي الربح/الخسارة', 'Net Profit/Loss', '3000', 'equity', 'profit_loss', 'credit'],

            // ============================================
            // 4. الإيرادات (Revenue) - 4xxx
            // ============================================
            ['4000', 'الإيرادات', 'Revenue', null, 'revenue', null, 'credit'],
            
            // 4.1 المبيعات (Sales) - 41xx
            ['4100', 'المبيعات', 'Sales', '4000', 'revenue', 'sales', 'credit'],
            ['4110', 'مبيعات البضاعة', 'Merchandise Sales', '4100', 'revenue', 'sales', 'credit'],
            ['4111', 'مبيعات بالجملة', 'Wholesale Sales', '4100', 'revenue', 'sales', 'credit'],
            ['4112', 'مبيعات بالتجزئة', 'Retail Sales', '4100', 'revenue', 'sales', 'credit'],
            ['4120', 'مبيعات الخدمات', 'Service Sales', '4100', 'revenue', 'sales', 'credit'],
            ['4130', 'خصم المبيعات', 'Sales Discount', '4100', 'revenue', 'sales', 'debit'],
            ['4140', 'مرتجعات المبيعات', 'Sales Returns', '4100', 'revenue', 'sales', 'debit'],
            ['4150', 'مسموحات المبيعات', 'Sales Allowances', '4100', 'revenue', 'sales', 'debit'],
            
            // 4.2 إيرادات أخرى (Other Revenue) - 42xx
            ['4200', 'إيرادات أخرى', 'Other Revenue', '4000', 'revenue', 'other_revenue', 'credit'],
            ['4210', 'إيرادات إيجار', 'Rental Income', '4200', 'revenue', 'other_revenue', 'credit'],
            ['4220', 'إيرادات فوائد', 'Interest Income', '4200', 'revenue', 'other_revenue', 'credit'],
            ['4230', 'إيرادات أخرى', 'Miscellaneous Income', '4200', 'revenue', 'other_revenue', 'credit'],
            ['4240', 'إيرادات استثمارات', 'Investment Income', '4200', 'revenue', 'other_revenue', 'credit'],

            // ============================================
            // 5. المصروفات (Expenses) - 5xxx
            // ============================================
            ['5000', 'المصروفات', 'Expenses', null, 'expense', null, 'debit'],
            
            // 5.1 تكاليف البضاعة المباعة (COGS) - 51xx
            ['5100', 'تكاليف البضاعة المباعة', 'Cost of Goods Sold', '5000', 'expense', 'cogs', 'debit'],
            ['5110', 'تكلفة البضاعة المباعة', 'Cost of Merchandise Sold', '5100', 'expense', 'cogs', 'debit'],
            ['5120', 'تكلفة الخدمات المقدمة', 'Cost of Services Provided', '5100', 'expense', 'cogs', 'debit'],
            
            // 5.2 مصروفات تشغيلية (Operating Expenses) - 52xx
            ['5200', 'مصروفات تشغيلية', 'Operating Expenses', '5000', 'expense', 'operating', 'debit'],
            ['5210', 'رواتب', 'Salaries', '5200', 'expense', 'operating', 'debit'],
            ['5211', 'رواتب الموظفين', 'Employee Salaries', '5200', 'expense', 'operating', 'debit'],
            ['5212', 'بدلات', 'Allowances', '5200', 'expense', 'operating', 'debit'],
            ['5220', 'إيجار', 'Rent', '5200', 'expense', 'operating', 'debit'],
            ['5230', 'كهرباء وماء', 'Utilities', '5200', 'expense', 'operating', 'debit'],
            ['5231', 'كهرباء', 'Electricity', '5200', 'expense', 'operating', 'debit'],
            ['5232', 'ماء', 'Water', '5200', 'expense', 'operating', 'debit'],
            ['5233', 'غاز', 'Gas', '5200', 'expense', 'operating', 'debit'],
            ['5240', 'صيانة', 'Maintenance', '5200', 'expense', 'operating', 'debit'],
            ['5250', 'نقل ومواصلات', 'Transportation', '5200', 'expense', 'operating', 'debit'],
            ['5260', 'إعلانات وتسويق', 'Advertising & Marketing', '5200', 'expense', 'operating', 'debit'],
            ['5261', 'إعلانات', 'Advertising', '5200', 'expense', 'operating', 'debit'],
            ['5262', 'تسويق', 'Marketing', '5200', 'expense', 'operating', 'debit'],
            
            // 5.3 مصروفات إدارية (Administrative Expenses) - 53xx
            ['5300', 'مصروفات إدارية', 'Administrative Expenses', '5000', 'expense', 'administrative', 'debit'],
            ['5310', 'مصروفات مكتبية', 'Office Expenses', '5300', 'expense', 'administrative', 'debit'],
            ['5311', 'قرطاسية', 'Stationery', '5300', 'expense', 'administrative', 'debit'],
            ['5312', 'طباعة', 'Printing', '5300', 'expense', 'administrative', 'debit'],
            ['5320', 'اتصالات', 'Communications', '5300', 'expense', 'administrative', 'debit'],
            ['5321', 'هاتف', 'Telephone', '5300', 'expense', 'administrative', 'debit'],
            ['5322', 'إنترنت', 'Internet', '5300', 'expense', 'administrative', 'debit'],
            ['5330', 'استشارات', 'Consulting Fees', '5300', 'expense', 'administrative', 'debit'],
            ['5340', 'تأمين', 'Insurance', '5300', 'expense', 'administrative', 'debit'],
            ['5350', 'إهلاك', 'Depreciation', '5300', 'expense', 'administrative', 'debit'],
            ['5360', 'رسوم قانونية', 'Legal Fees', '5300', 'expense', 'administrative', 'debit'],
            
            // 5.4 مصروفات مالية (Financial Expenses) - 54xx
            ['5400', 'مصروفات مالية', 'Financial Expenses', '5000', 'expense', 'financial', 'debit'],
            ['5410', 'فوائد القروض', 'Interest Expense', '5400', 'expense', 'financial', 'debit'],
            ['5420', 'رسوم بنكية', 'Bank Charges', '5400', 'expense', 'financial', 'debit'],
            ['5430', 'خسائر صرف العملات', 'Foreign Exchange Losses', '5400', 'expense', 'financial', 'debit'],
            ['5440', 'رسوم تحويل', 'Transfer Fees', '5400', 'expense', 'financial', 'debit'],
        ];
    }

    public function run(): void
    {
        $tenants = Tenant::all();

        if ($tenants->isEmpty()) {
            $this->command->warn('لا توجد شركات (tenants). قم بإنشاء شركة أولاً ثم شغّل: php artisan db:seed --class=ChartOfAccountsSeeder');
            return;
        }

        foreach ($tenants as $tenant) {
            $this->seedForTenant($tenant);
        }

        $this->command->info('تم تحميل شجرة الحسابات المحاسبية بنجاح لجميع الشركات.');
    }

    /**
     * تحميل كل حسابات شجرة الحسابات لشركة واحدة.
     * @return bool true إذا تم التحميل، false إذا تم التخطي (موجود حسابات)
     */
    public function seedForTenant(Tenant $tenant): bool
    {
        if (Account::where('tenant_id', $tenant->id)->where('is_active', true)->count() > 0) {
            if ($this->command) {
                $this->command->warn("⚠️  الشركة '{$tenant->name}' لديها حسابات. تم التخطي.");
            }
            return false;
        }

        if ($this->command) {
            $this->command->info("📊 تحميل شجرة الحسابات للشركة: {$tenant->name}");
        }

        $data = static::accountsData();
        $created = []; // code => id

        foreach ($data as $row) {
            [$code, $nameAr, $nameEn, $parentCode, $accountType, $accountCategory, $balanceType] = $row;
            $parentId = $parentCode === null ? null : ($created[$parentCode] ?? null);

            $account = Account::create([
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
                'is_active' => true,
                'is_system' => false,
                'allow_negative_balance' => false,
                'notes' => null,
            ]);
            $created[$code] = $account->id;
        }

        if ($this->command) {
            $this->command->info("✅ تم تحميل " . count($data) . " حساباً للشركة: {$tenant->name}");
        }
        return true;
    }
}
