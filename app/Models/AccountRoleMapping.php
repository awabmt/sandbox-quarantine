<?php

namespace App\Models;

use App\Models\Accounting\Account;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccountRoleMapping extends Model
{
    use HasUuids;

    protected $table = 'account_role_mappings';

    // Role Constants
    const ROLE_AR_CONTROL = 'AR_CONTROL';
    const ROLE_SALES_REVENUE = 'SALES_REVENUE';
    const ROLE_VAT_PAYABLE = 'VAT_PAYABLE';

    protected $fillable = [
        'tenant_id',
        'role',
        'account_id',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public static function getAvailableRoles(): array
    {
        return [
            self::ROLE_AR_CONTROL => [
                'name_ar' => 'حساب الذمم المدينة (AR Control)',
                'name_en' => 'Accounts Receivable Control',
                'description_ar' => 'الحساب الرئيسي للذمم المدينة - سيتم إنشاء حسابات العملاء الفرعية تحته',
                'description_en' => 'Main AR account - customer sub-accounts will be created under it',
                'required_type' => 'asset',
            ],
            self::ROLE_SALES_REVENUE => [
                'name_ar' => 'حساب الإيرادات',
                'name_en' => 'Sales Revenue Account',
                'description_ar' => 'حساب إيرادات المبيعات - يُستخدم عند ترحيل الفواتير',
                'description_en' => 'Revenue account used when posting invoices',
                'required_type' => 'revenue',
            ],
            self::ROLE_VAT_PAYABLE => [
                'name_ar' => 'حساب ضريبة المخرجات',
                'name_en' => 'VAT Payable Account',
                'description_ar' => 'حساب ضريبة القيمة المضافة المستحقة الدفع',
                'description_en' => 'VAT payable liability account',
                'required_type' => 'liability',
            ],
        ];
    }
}
