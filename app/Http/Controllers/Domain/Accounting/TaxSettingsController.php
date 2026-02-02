<?php

namespace App\Http\Controllers\Domain\Accounting;

use App\Http\Controllers\Controller;
use App\Models\Accounting\Account;
use App\Models\TaxRate;
use App\Models\TaxSetting;
use Illuminate\Http\Request;

class TaxSettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['tenant.context', 'auth', 'tenant']);
        $this->middleware('rbac:owner,admin,accountant');
    }

    public function index()
    {
        $tenant = app('tenant');
        $settings = TaxSetting::forTenant($tenant->id);
        $rates = TaxRate::where('tenant_id', $tenant->id)->orderBy('sort_order')->get();

        $vatAccounts = Account::where('tenant_id', $tenant->id)
            ->where('account_type', 'liability')
            ->where(function ($q) {
                $q->where('account_category', 'vat')->orWhere('name_ar', 'like', '%ضريبة%');
            })
            ->active()
            ->orderBy('code')
            ->get();

        return view('domain.accounting.tax-settings', compact('settings', 'rates', 'vatAccounts', 'tenant'));
    }

    public function store(Request $request)
    {
        $tenant = app('tenant');
        $validated = $request->validate([
            'is_vat_enabled' => 'boolean',
            'default_rate_id' => 'nullable|uuid|exists:tax_rates,id',
            'vat_payable_account_id' => 'nullable|uuid|exists:accounting_accounts,id',
        ]);

        $settings = TaxSetting::updateOrCreate(
            ['tenant_id' => $tenant->id],
            [
                'is_vat_enabled' => $request->boolean('is_vat_enabled'),
                'default_rate_id' => $validated['default_rate_id'] ?? null,
                'vat_payable_account_id' => $validated['vat_payable_account_id'] ?? null,
            ]
        );

        return redirect()->back()->with('success', app()->getLocale() === 'ar' ? 'تم حفظ الإعدادات' : 'Settings saved');
    }

    public function storeRate(Request $request)
    {
        $tenant = app('tenant');
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'rate' => 'required|numeric|min:0|max:1',
            'is_active' => 'boolean',
        ]);

        TaxRate::create([
            'tenant_id' => $tenant->id,
            'name' => $validated['name'],
            'rate' => $validated['rate'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->back()->with('success', app()->getLocale() === 'ar' ? 'تم إضافة معدل الضريبة' : 'Tax rate added');
    }
}
