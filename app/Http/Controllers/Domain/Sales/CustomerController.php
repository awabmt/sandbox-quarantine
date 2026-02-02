<?php

namespace App\Http\Controllers\Domain\Sales;

use App\Domain\Accounting\Services\AccountingBalanceService;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CustomerController extends Controller
{
    public function __construct()
    {
        $this->middleware(['tenant.context', 'auth', 'tenant']);
        $this->middleware('module.enabled:accounting');
    }

    public function index(AccountingBalanceService $balanceService)
    {
        $tenant = app('tenant');
        $customers = Customer::where('tenant_id', $tenant->id)
            ->with('accountingAccount')
            ->orderBy('name')
            ->get();

        $balances = [];
        foreach ($customers as $c) {
            $balances[$c->id] = $c->accounting_account_id
                ? $balanceService->customerBalance($c->id)
                : 0;
        }

        return view('domain.sales.customers.index', compact('customers', 'balances'));
    }

    public function create()
    {
        return view('domain.sales.customers.create');
    }

    public function store(Request $request)
    {
        $tenant = app('tenant');
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'vat_number' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
        ]);

        try {
            $customer = \DB::transaction(function () use ($tenant, $validated) {
                $customer = Customer::create([
                    'tenant_id' => $tenant->id,
                    'name' => $validated['name'],
                    'vat_number' => $validated['vat_number'] ?? null,
                    'email' => $validated['email'] ?? null,
                    'phone' => $validated['phone'] ?? null,
                    'address' => $validated['address'] ?? null,
                    'is_active' => true,
                ]);

                // إنشاء حساب فرعي تلقائياً
                $subAccountService = app(\App\Domain\Accounting\Services\CustomerSubAccountService::class);
                $subAccountService->ensureCustomerReceivableAccount($customer);

                return $customer;
            });

            return redirect()
                ->to(url('/accounting/customers'))
                ->with('success', app()->getLocale() === 'ar' ? 'تم إضافة العميل بنجاح' : 'Customer added successfully');

        } catch (ValidationException $e) {
            $msg = app()->getLocale() === 'ar'
                ? 'يرجى تكوين ربط الحسابات أولاً من المحاسبة → الإعدادات → ربط الحسابات.'
                : 'Please configure Account Mapping first. Go to Accounting → Settings → Account Mapping.';
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['error' => $msg, 'account_mapping_link' => url('/accounting/settings/account-mapping')]);
        } catch (\Throwable $e) {
            \Log::error('Customer create failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show(string $id, AccountingBalanceService $balanceService)
    {
        $tenant = app('tenant');
        $customer = Customer::where('tenant_id', $tenant->id)->with(['accountingAccount', 'invoices'])->findOrFail($id);
        $balance = $balanceService->customerBalance($id);

        return view('domain.sales.customers.show', compact('customer', 'balance'));
    }

    public function edit(string $id)
    {
        $tenant = app('tenant');
        $customer = Customer::where('tenant_id', $tenant->id)->findOrFail($id);

        return view('domain.sales.customers.edit', compact('customer'));
    }

    public function update(Request $request, string $id)
    {
        $tenant = app('tenant');
        $customer = Customer::where('tenant_id', $tenant->id)->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'vat_number' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $customer->update($validated);

        // إذا لم يكن لديه حساب فرعي، أنشئ له
        if (!$customer->accounting_account_id) {
            try {
                $subAccountService = app(\App\Domain\Accounting\Services\CustomerSubAccountService::class);
                $subAccountService->ensureCustomerReceivableAccount($customer);
            } catch (\RuntimeException $e) {
                // تجاهل الخطأ - قد يكون ربط الحسابات غير مكتمل
                \Log::warning("Could not create sub-account for customer {$customer->id}: " . $e->getMessage());
            }
        }

        return redirect()
            ->to(url('/accounting/customers'))
            ->with('success', app()->getLocale() === 'ar' ? 'تم تحديث العميل' : 'Customer updated');
    }

    public function destroy(string $id)
    {
        $tenant = app('tenant');
        $customer = Customer::where('tenant_id', $tenant->id)->findOrFail($id);
        $customer->delete();

        return redirect()
            ->to(url('/accounting/customers'))
            ->with('success', app()->getLocale() === 'ar' ? 'تم حذف العميل' : 'Customer deleted');
    }
}
