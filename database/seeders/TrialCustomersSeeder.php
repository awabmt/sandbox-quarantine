<?php

namespace Database\Seeders;

use App\Models\Accounting\Account;
use App\Models\Tenant;
use Illuminate\Database\Seeder;

class TrialCustomersSeeder extends Seeder
{
    /**
     * إضافة عملاء تجريبيين لجميع الشركات (Tenants) لاستخدامهم في فواتير المبيعات.
     */
    public function run(): void
    {
        $tenants = Tenant::all();

        if ($tenants->isEmpty()) {
            $this->command->warn('لا توجد شركات (tenants). قم بإنشاء شركة أولاً ثم شغّل هذا الـ seeder.');
            return;
        }

        $trialCustomers = [
            [
                'name_ar' => 'عميل تجريبي - أحمد',
                'name_en' => 'Trial Customer - Ahmed',
                'code_suffix' => '001',
            ],
            [
                'name_ar' => 'عميل تجريبي - محمد',
                'name_en' => 'Trial Customer - Mohammed',
                'code_suffix' => '002',
            ],
            [
                'name_ar' => 'عميل تجريبي - شركة النور',
                'name_en' => 'Trial Customer - Al Noor Co',
                'code_suffix' => '003',
            ],
            [
                'name_ar' => 'عميل تجريبي - مؤسسة الرائد',
                'name_en' => 'Trial Customer - Al Raed Est',
                'code_suffix' => '004',
            ],
            [
                'name_ar' => 'عميل تجريبي - سارة للتجارة',
                'name_en' => 'Trial Customer - Sara Trading',
                'code_suffix' => '005',
            ],
        ];

        foreach ($tenants as $tenant) {
            $this->seedCustomersForTenant($tenant, $trialCustomers);
        }

        $this->command->info('تم إضافة العملاء التجريبيين بنجاح.');
    }

    /**
     * إضافة العملاء التجريبيين لشركة واحدة.
     */
    protected function seedCustomersForTenant(Tenant $tenant, array $trialCustomers): void
    {
        // البحث عن حساب الذمم المدينة (عملاء) الأب - أول حساب receivable
        $parentAccount = Account::where('tenant_id', $tenant->id)
            ->where('account_type', 'asset')
            ->where(function ($q) {
                $q->where('account_category', 'receivable')
                    ->orWhere('name_ar', 'like', '%عملاء%')
                    ->orWhere('name_ar', 'like', '%ذمم مدينة%')
                    ->orWhere('name_ar', 'like', '%الذمم المدينة%')
                    ->orWhere('name_en', 'like', '%receivable%')
                    ->orWhere('name_en', 'like', '%customer%');
            })
            ->orderBy('code')
            ->first();

        if (!$parentAccount) {
            // إنشاء حساب الذمم المدينة إذا لم يكن موجوداً
            $parentAccount = Account::create([
                'tenant_id' => $tenant->id,
                'code' => '1120',
                'name_ar' => 'الذمم المدينة (عملاء)',
                'name_en' => 'Accounts Receivable / Customers',
                'parent_id' => null,
                'account_type' => 'asset',
                'account_category' => 'receivable',
                'balance_type' => 'debit',
                'opening_balance' => 0,
                'current_balance' => 0,
                'is_active' => true,
                'is_system' => false,
                'notes' => 'حساب الذمم المدينة / العملاء',
            ]);
        }

        foreach ($trialCustomers as $customer) {
            $code = $parentAccount->code . '-' . $customer['code_suffix'];

            // تجنب التكرار: إذا وُجد عميل بنفس الكود لهذه الشركة فلا نُنشئه مرة أخرى
            $exists = Account::where('tenant_id', $tenant->id)
                ->where('code', $code)
                ->exists();

            if ($exists) {
                continue;
            }

            Account::create([
                'tenant_id' => $tenant->id,
                'code' => $code,
                'name_ar' => $customer['name_ar'],
                'name_en' => $customer['name_en'],
                'parent_id' => $parentAccount->id,
                'account_type' => 'asset',
                'account_category' => 'receivable',
                'balance_type' => 'debit',
                'opening_balance' => 0,
                'current_balance' => 0,
                'is_active' => true,
                'is_system' => false,
                'notes' => 'عميل تجريبي - Trial customer',
            ]);
        }
    }
}
