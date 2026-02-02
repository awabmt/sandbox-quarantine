<?php

namespace App\Http\Controllers\Settings;

use App\Domain\Accounting\Services\AccountRoleService;
use App\Http\Controllers\Controller;
use App\Models\AccountRoleMapping;
use App\Models\Accounting\Account;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AccountingSettingsController extends Controller
{
    public function __construct(
        private AccountRoleService $accountRoleService
    ) {
        $this->middleware(['tenant.context', 'auth', 'tenant']);
        $this->middleware('rbac:owner,admin,accountant');
    }

    /**
     * صفحة ربط الحسابات
     */
    public function accountMappingIndex()
    {
        $tenant = app('tenant');
        
        // الحصول على الأدوار المحددة حالياً
        $mappings = $this->accountRoleService->getAllMappings($tenant->id);
        
        // الحصول على الحسابات المتاحة حسب النوع
        $assetAccounts = Account::where('tenant_id', $tenant->id)
            ->where('account_type', 'asset')
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        $revenueAccounts = Account::where('tenant_id', $tenant->id)
            ->where('account_type', 'revenue')
            ->where('is_active', true)
            ->where('is_postable', true)
            ->orderBy('code')
            ->get();

        $liabilityAccounts = Account::where('tenant_id', $tenant->id)
            ->where('account_type', 'liability')
            ->where('is_active', true)
            ->where('is_postable', true)
            ->orderBy('code')
            ->get();

        $isConfigured = $this->accountRoleService->isFullyConfigured($tenant->id);

        return view('settings.accounting.account-mapping', compact(
            'mappings',
            'assetAccounts',
            'revenueAccounts',
            'liabilityAccounts',
            'isConfigured'
        ));
    }

    /**
     * حفظ ربط الحسابات
     */
    public function accountMappingSave(Request $request)
    {
        $tenant = app('tenant');

        $rules = [
            'ar_control' => [
                'required',
                'uuid',
                Rule::exists('accounting_accounts', 'id')->where(function ($q) use ($tenant) {
                    $q->where('tenant_id', $tenant->id)
                      ->where('account_type', 'asset')
                      ->where('is_active', true);
                }),
            ],
            'sales_revenue' => [
                'required',
                'uuid',
                Rule::exists('accounting_accounts', 'id')->where(function ($q) use ($tenant) {
                    $q->where('tenant_id', $tenant->id)
                      ->where('account_type', 'revenue')
                      ->where('is_active', true)
                      ->where('is_postable', true);
                }),
            ],
            'vat_payable' => [
                'required',
                'uuid',
                Rule::exists('accounting_accounts', 'id')->where(function ($q) use ($tenant) {
                    $q->where('tenant_id', $tenant->id)
                      ->where('account_type', 'liability')
                      ->where('is_active', true)
                      ->where('is_postable', true);
                }),
            ],
        ];

        $messages = [
            'ar_control.required' => app()->getLocale() === 'ar' ? 'حساب الذمم المدينة مطلوب' : 'AR Control account is required',
            'sales_revenue.required' => app()->getLocale() === 'ar' ? 'حساب الإيرادات مطلوب' : 'Sales Revenue account is required',
            'vat_payable.required' => app()->getLocale() === 'ar' ? 'حساب ضريبة المخرجات مطلوب' : 'VAT Payable account is required',
        ];

        $validated = $request->validate($rules, $messages);

        try {
            \DB::transaction(function () use ($tenant, $validated) {
                $this->accountRoleService->setAccountRole(
                    $tenant->id,
                    AccountRoleMapping::ROLE_AR_CONTROL,
                    $validated['ar_control']
                );

                $this->accountRoleService->setAccountRole(
                    $tenant->id,
                    AccountRoleMapping::ROLE_SALES_REVENUE,
                    $validated['sales_revenue']
                );

                $this->accountRoleService->setAccountRole(
                    $tenant->id,
                    AccountRoleMapping::ROLE_VAT_PAYABLE,
                    $validated['vat_payable']
                );
            });

            return redirect()
                ->back()
                ->with('success', app()->getLocale() === 'ar' 
                    ? 'تم حفظ ربط الحسابات بنجاح' 
                    : 'Account mapping saved successfully');

        } catch (\InvalidArgumentException $e) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        } catch (\Throwable $e) {
            \Log::error('Account mapping save error: ' . $e->getMessage());
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['error' => app()->getLocale() === 'ar'
                    ? 'حدث خطأ أثناء الحفظ. يرجى المحاولة مرة أخرى.'
                    : 'An error occurred while saving. Please try again.']);
        }
    }
}
