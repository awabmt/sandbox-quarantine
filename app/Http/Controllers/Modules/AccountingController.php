<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use App\Models\Accounting\Account;
use App\Models\Accounting\JournalEntry;
use App\Models\Accounting\JournalEntryLine;
use App\Models\Accounting\PaymentVoucher;
use App\Models\Accounting\ReceiptVoucher;
use App\Models\Accounting\PettyCash;
use App\Models\Accounting\BankReconciliation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AccountingController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'App\Http\Middleware\TenantMiddleware']);
        $this->middleware('App\Http\Middleware\CheckSubscription:accounting');
    }

    /**
     * لوحة التحكم الرئيسية
     */
    public function index()
    {
        $tenant = app('tenant');
        $user = auth()->user();

        // إحصائيات
        $stats = [
            'total_accounts' => Account::where('tenant_id', $tenant->id)->active()->count(),
            'total_entries' => JournalEntry::where('tenant_id', $tenant->id)->posted()->count(),
            'draft_entries' => JournalEntry::where('tenant_id', $tenant->id)->draft()->count(),
            'total_debit' => JournalEntry::where('tenant_id', $tenant->id)->posted()->sum('total_debit'),
            'total_credit' => JournalEntry::where('tenant_id', $tenant->id)->posted()->sum('total_credit'),
            'payment_vouchers' => PaymentVoucher::where('tenant_id', $tenant->id)->count(),
            'receipt_vouchers' => ReceiptVoucher::where('tenant_id', $tenant->id)->count(),
            'petty_cash' => PettyCash::where('tenant_id', $tenant->id)->count(),
            'pending_payments' => PaymentVoucher::where('tenant_id', $tenant->id)->whereIn('status', ['draft', 'approved'])->count(),
            'pending_receipts' => ReceiptVoucher::where('tenant_id', $tenant->id)->whereIn('status', ['draft', 'approved'])->count(),
        ];

        // الحسابات الرئيسية وأرصدتها
        $mainAccounts = Account::where('tenant_id', $tenant->id)
            ->whereNull('parent_id')
            ->with(['children' => function($query) {
                $query->active();
            }])
            ->active()
            ->orderBy('code')
            ->get()
            ->map(function($account) {
                return [
                    'id' => $account->id,
                    'code' => $account->code,
                    'name' => $account->name,
                    'balance' => $account->total_balance,
                    'type' => $account->account_type,
                ];
            });

        // آخر القيود اليومية
        $recentEntries = JournalEntry::where('tenant_id', $tenant->id)
            ->with(['creator', 'lines.account'])
            ->latest()
            ->take(10)
            ->get();

        // حساب الأصول والخصوم وحقوق الملكية
        $assets = Account::where('tenant_id', $tenant->id)
            ->ofType('asset')
            ->active()
            ->get()
            ->sum('total_balance');
        
        $liabilities = Account::where('tenant_id', $tenant->id)
            ->ofType('liability')
            ->active()
            ->get()
            ->sum('total_balance');
        
        $equity = Account::where('tenant_id', $tenant->id)
            ->ofType('equity')
            ->active()
            ->get()
            ->sum('total_balance');

        return view('modules.accounting.index', compact(
            'tenant', 
            'user', 
            'stats', 
            'mainAccounts',
            'recentEntries',
            'assets',
            'liabilities',
            'equity'
        ));
    }

    /**
     * عرض شجرة الحسابات
     */
    public function chartOfAccounts()
    {
        $tenant = app('tenant');
        $accounts = Account::getTree($tenant->id);
        
        return view('modules.accounting.chart-of-accounts', compact('accounts'));
    }

    /**
     * إنشاء حساب جديد
     */
    public function createAccount(Request $request)
    {
        $tenant = app('tenant');

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('accounting_accounts')->where('tenant_id', $tenant->id)],
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:accounting_accounts,id',
            'account_type' => 'required|in:asset,liability,equity,revenue,expense',
            'account_category' => 'nullable|string|max:50',
            'balance_type' => 'required|in:debit,credit',
            'opening_balance' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);

        $validated['tenant_id'] = $tenant->id;
        $validated['current_balance'] = $validated['opening_balance'] ?? 0;

        $account = Account::create($validated);

        return redirect()
            ->route('modules.accounting.chart-of-accounts')
            ->with('success', app()->getLocale() === 'ar' ? 'تم إنشاء الحساب بنجاح' : 'Account created successfully');
    }

    /**
     * تحديث حساب
     */
    public function updateAccount(Request $request, $id)
    {
        $tenant = app('tenant');
        $account = Account::where('tenant_id', $tenant->id)->findOrFail($id);

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('accounting_accounts')->where('tenant_id', $tenant->id)->ignore($account->id)],
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'parent_id' => ['nullable', 'exists:accounting_accounts,id', function($attribute, $value, $fail) use ($account) {
                if ($value && Account::find($value)->parent_id === $account->id) {
                    $fail(app()->getLocale() === 'ar' ? 'لا يمكن جعل الحساب أباً لحسابه الأب' : 'Cannot make account parent of its own parent');
                }
            }],
            'account_type' => 'required|in:asset,liability,equity,revenue,expense',
            'account_category' => 'nullable|string|max:50',
            'balance_type' => 'required|in:debit,credit',
            'is_active' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        $account->update($validated);

        return redirect()
            ->route('modules.accounting.chart-of-accounts')
            ->with('success', app()->getLocale() === 'ar' ? 'تم تحديث الحساب بنجاح' : 'Account updated successfully');
    }

    /**
     * حذف حساب
     */
    public function deleteAccount($id)
    {
        $tenant = app('tenant');
        $account = Account::where('tenant_id', $tenant->id)->findOrFail($id);

        if ($account->is_system) {
            return redirect()
                ->route('modules.accounting.chart-of-accounts')
                ->with('error', app()->getLocale() === 'ar' ? 'لا يمكن حذف الحسابات النظامية' : 'Cannot delete system accounts');
        }

        if ($account->children()->count() > 0) {
            return redirect()
                ->route('modules.accounting.chart-of-accounts')
                ->with('error', app()->getLocale() === 'ar' ? 'لا يمكن حذف الحساب لأنه يحتوي على حسابات فرعية' : 'Cannot delete account with sub-accounts');
        }

        if ($account->journalEntryLines()->count() > 0) {
            return redirect()
                ->route('modules.accounting.chart-of-accounts')
                ->with('error', app()->getLocale() === 'ar' ? 'لا يمكن حذف الحساب لأنه يحتوي على معاملات' : 'Cannot delete account with transactions');
        }

        $account->delete();

        return redirect()
            ->route('modules.accounting.chart-of-accounts')
            ->with('success', app()->getLocale() === 'ar' ? 'تم حذف الحساب بنجاح' : 'Account deleted successfully');
    }

    /**
     * عرض القيود اليومية
     */
    public function journalEntries(Request $request)
    {
        $tenant = app('tenant');
        
        $query = JournalEntry::where('tenant_id', $tenant->id)
            ->with(['creator', 'poster']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('from_date')) {
            $query->whereDate('entry_date', '>=', $request->from_date);
        }

        if ($request->has('to_date')) {
            $query->whereDate('entry_date', '<=', $request->to_date);
        }

        $entries = $query->latest()->paginate(20);

        return view('modules.accounting.journal-entries', compact('entries'));
    }

    /**
     * عرض قيد يومي محدد
     */
    public function showJournalEntry($id)
    {
        $tenant = app('tenant');
        $entry = JournalEntry::where('tenant_id', $tenant->id)
            ->with(['creator', 'poster', 'lines.account'])
            ->findOrFail($id);

        return view('modules.accounting.journal-entry-show', compact('entry'));
    }

    /**
     * إنشاء قيد يومي جديد
     */
    public function createJournalEntry()
    {
        $tenant = app('tenant');
        $accounts = Account::where('tenant_id', $tenant->id)
            ->active()
            ->orderBy('code')
            ->get();

        return view('modules.accounting.journal-entry-create', compact('accounts'));
    }

    /**
     * حفظ قيد يومي جديد
     */
    public function storeJournalEntry(Request $request)
    {
        $tenant = app('tenant');

        $validated = $request->validate([
            'entry_date' => 'required|date',
            'reference' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'lines' => 'required|array|min:2',
            'lines.*.account_id' => 'required|exists:accounting_accounts,id',
            'lines.*.debit' => 'nullable|numeric|min:0',
            'lines.*.credit' => 'nullable|numeric|min:0',
            'lines.*.description' => 'nullable|string',
            'lines.*.reference' => 'nullable|string|max:255',
        ]);

        // التحقق من توازن القيد
        $totalDebit = 0;
        $totalCredit = 0;

        foreach ($validated['lines'] as $line) {
            $debit = floatval($line['debit'] ?? 0);
            $credit = floatval($line['credit'] ?? 0);

            if ($debit > 0 && $credit > 0) {
                return back()
                    ->withInput()
                    ->withErrors(['lines' => app()->getLocale() === 'ar' ? 'لا يمكن أن يكون للحساب مدين ودائن في نفس الوقت' : 'Account cannot have both debit and credit']);
            }

            if ($debit == 0 && $credit == 0) {
                return back()
                    ->withInput()
                    ->withErrors(['lines' => app()->getLocale() === 'ar' ? 'يجب إدخال قيمة مدين أو دائن لكل حساب' : 'Each line must have debit or credit amount']);
            }

            $totalDebit += $debit;
            $totalCredit += $credit;
        }

        if (abs($totalDebit - $totalCredit) > 0.01) {
            return back()
                ->withInput()
                ->withErrors(['balance' => app()->getLocale() === 'ar' ? 'القيد غير متوازن' : 'Entry is not balanced']);
        }

        DB::transaction(function() use ($tenant, $validated, $totalDebit, $totalCredit) {
            $entry = JournalEntry::create([
                'tenant_id' => $tenant->id,
                'entry_number' => JournalEntry::generateEntryNumber($tenant->id),
                'entry_date' => $validated['entry_date'],
                'reference' => $validated['reference'] ?? null,
                'description' => $validated['description'] ?? null,
                'total_debit' => $totalDebit,
                'total_credit' => $totalCredit,
                'status' => 'draft',
                'created_by' => auth()->id(),
            ]);

            foreach ($validated['lines'] as $line) {
                JournalEntryLine::create([
                    'journal_entry_id' => $entry->id,
                    'account_id' => $line['account_id'],
                    'debit' => floatval($line['debit'] ?? 0),
                    'credit' => floatval($line['credit'] ?? 0),
                    'description' => $line['description'] ?? null,
                    'reference' => $line['reference'] ?? null,
                ]);
            }
        });

        return redirect()
            ->route('modules.accounting.journal-entries')
            ->with('success', app()->getLocale() === 'ar' ? 'تم إنشاء القيد اليومي بنجاح' : 'Journal entry created successfully');
    }

    /**
     * ترحيل قيد يومي
     */
    public function postJournalEntry($id)
    {
        $tenant = app('tenant');
        $entry = JournalEntry::where('tenant_id', $tenant->id)->findOrFail($id);

        if ($entry->post()) {
            return redirect()
                ->route('modules.accounting.journal-entry.show', $entry->id)
                ->with('success', app()->getLocale() === 'ar' ? 'تم ترحيل القيد بنجاح' : 'Entry posted successfully');
        }

        return redirect()
            ->route('modules.accounting.journal-entry.show', $entry->id)
            ->with('error', app()->getLocale() === 'ar' ? 'فشل ترحيل القيد. تأكد من أنه متوازن' : 'Failed to post entry. Make sure it is balanced');
    }

    /**
     * إلغاء ترحيل قيد يومي
     */
    public function unpostJournalEntry($id)
    {
        $tenant = app('tenant');
        $entry = JournalEntry::where('tenant_id', $tenant->id)->findOrFail($id);

        if ($entry->unpost()) {
            return redirect()
                ->route('modules.accounting.journal-entry.show', $entry->id)
                ->with('success', app()->getLocale() === 'ar' ? 'تم إلغاء ترحيل القيد بنجاح' : 'Entry unposted successfully');
        }

        return redirect()
            ->route('modules.accounting.journal-entry.show', $entry->id)
            ->with('error', app()->getLocale() === 'ar' ? 'فشل إلغاء ترحيل القيد' : 'Failed to unpost entry');
    }

    /**
     * دفتر الأستاذ العام
     */
    public function generalLedger(Request $request)
    {
        $tenant = app('tenant');

        $query = JournalEntryLine::whereHas('journalEntry', function($q) use ($tenant) {
            $q->where('tenant_id', $tenant->id)->posted();
        })->with(['journalEntry', 'account']);

        if ($request->has('account_id')) {
            $query->where('account_id', $request->account_id);
        }

        if ($request->has('from_date')) {
            $query->whereHas('journalEntry', function($q) use ($request) {
                $q->whereDate('entry_date', '>=', $request->from_date);
            });
        }

        if ($request->has('to_date')) {
            $query->whereHas('journalEntry', function($q) use ($request) {
                $q->whereDate('entry_date', '<=', $request->to_date);
            });
        }

        $entries = $query->orderBy('created_at')->paginate(50);
        $accounts = Account::where('tenant_id', $tenant->id)->active()->orderBy('code')->get();

        return view('modules.accounting.general-ledger', compact('entries', 'accounts'));
    }

    /**
     * ميزان المراجعة
     */
    public function trialBalance(Request $request)
    {
        $tenant = app('tenant');

        $query = Account::where('tenant_id', $tenant->id)->active();

        if ($request->has('from_date') || $request->has('to_date')) {
            // حساب الأرصدة من القيود في الفترة المحددة
            $accounts = $query->with(['journalEntryLines' => function($q) use ($request) {
                $q->whereHas('journalEntry', function($entryQuery) use ($request) {
                    $entryQuery->posted();
                    if ($request->has('from_date')) {
                        $entryQuery->whereDate('entry_date', '>=', $request->from_date);
                    }
                    if ($request->has('to_date')) {
                        $entryQuery->whereDate('entry_date', '<=', $request->to_date);
                    }
                });
            }])->get();

            $trialBalance = $accounts->map(function($account) {
                $debit = $account->journalEntryLines->sum('debit');
                $credit = $account->journalEntryLines->sum('credit');
                $balance = $account->balance_type === 'debit' 
                    ? ($account->opening_balance + $debit - $credit)
                    : ($account->opening_balance + $credit - $debit);

                return [
                    'account' => $account,
                    'opening_debit' => $account->balance_type === 'debit' ? $account->opening_balance : 0,
                    'opening_credit' => $account->balance_type === 'credit' ? $account->opening_balance : 0,
                    'debit' => $account->balance_type === 'debit' ? $debit : 0,
                    'credit' => $account->balance_type === 'credit' ? $credit : 0,
                    'balance' => abs($balance),
                    'balance_type' => $balance >= 0 ? ($account->balance_type === 'debit' ? 'debit' : 'credit') : ($account->balance_type === 'debit' ? 'credit' : 'debit'),
                ];
            });
        } else {
            // استخدام الأرصدة الحالية
            $trialBalance = $query->get()->map(function($account) {
                $balance = abs($account->current_balance);
                return [
                    'account' => $account,
                    'opening_debit' => 0,
                    'opening_credit' => 0,
                    'debit' => $account->balance_type === 'debit' ? $balance : 0,
                    'credit' => $account->balance_type === 'credit' ? $balance : 0,
                    'balance' => $balance,
                    'balance_type' => $account->balance_type,
                ];
            });
        }

        $totalDebit = $trialBalance->sum('debit');
        $totalCredit = $trialBalance->sum('credit');

        return view('modules.accounting.trial-balance', compact('trialBalance', 'totalDebit', 'totalCredit'));
    }

    /**
     * التقارير المالية
     */
    public function financialReports()
    {
        return view('modules.accounting.financial-reports');
    }

    // Payment Vouchers (سندات الصرف)
    public function paymentVouchers()
    {
        $tenant = app('tenant');
        $vouchers = PaymentVoucher::where('tenant_id', $tenant->id)
            ->with(['debitAccount', 'creditAccount', 'preparedBy', 'approvedBy'])
            ->orderBy('voucher_date', 'desc')
            ->paginate(20);

        return view('modules.accounting.payment-vouchers', compact('vouchers'));
    }

    public function createPaymentVoucher()
    {
        $tenant = app('tenant');
        $cashAccounts = Account::where('tenant_id', $tenant->id)
            ->where('account_type', 'asset')
            ->where(function($q) {
                $q->where('account_category', 'cash')
                  ->orWhere('account_category', 'bank');
            })
            ->active()
            ->orderBy('code')
            ->get();

        $expenseAccounts = Account::where('tenant_id', $tenant->id)
            ->where('account_type', 'expense')
            ->active()
            ->orderBy('code')
            ->get();

        $lastVoucher = PaymentVoucher::where('tenant_id', $tenant->id)
            ->orderBy('voucher_number', 'desc')
            ->first();
        
        $nextNumber = $lastVoucher ? intval(str_replace('PV-', '', $lastVoucher->voucher_number)) + 1 : 1;
        $voucherNumber = 'PV-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);

        return view('modules.accounting.payment-voucher-create', compact('cashAccounts', 'expenseAccounts', 'voucherNumber'));
    }

    public function storePaymentVoucher(Request $request)
    {
        $tenant = app('tenant');
        $user = auth()->user();

        $validated = $request->validate([
            'voucher_date' => 'required|date',
            'payment_method' => 'required|in:cash,bank,cheque,transfer',
            'debit_account_id' => 'required|exists:accounting_accounts,id',
            'credit_account_id' => 'required|exists:accounting_accounts,id',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string',
            'beneficiary_name' => 'nullable|string',
            'reference_number' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $validated['tenant_id'] = $tenant->id;
        $validated['prepared_by'] = $user->id;
        $validated['voucher_number'] = $request->voucher_number;

        $voucher = PaymentVoucher::create($validated);

        return redirect()->route('accounting.payment-voucher.show', $voucher->id)
            ->with('success', app()->getLocale() === 'ar' ? 'تم إنشاء سند الصرف بنجاح' : 'Payment voucher created successfully');
    }

    public function showPaymentVoucher($id)
    {
        $voucher = PaymentVoucher::with(['debitAccount', 'creditAccount', 'preparedBy', 'approvedBy', 'postedBy', 'journalEntry'])
            ->findOrFail($id);

        return view('modules.accounting.payment-voucher-show', compact('voucher'));
    }

    public function approvePaymentVoucher($id)
    {
        $voucher = PaymentVoucher::findOrFail($id);
        $user = auth()->user();

        if ($voucher->approve($user)) {
            return redirect()->back()->with('success', app()->getLocale() === 'ar' ? 'تم اعتماد السند بنجاح' : 'Voucher approved successfully');
        }

        return redirect()->back()->with('error', app()->getLocale() === 'ar' ? 'فشل اعتماد السند' : 'Failed to approve voucher');
    }

    public function postPaymentVoucher($id)
    {
        $voucher = PaymentVoucher::findOrFail($id);
        $user = auth()->user();

        if ($voucher->post($user)) {
            return redirect()->back()->with('success', app()->getLocale() === 'ar' ? 'تم ترحيل السند بنجاح' : 'Voucher posted successfully');
        }

        return redirect()->back()->with('error', app()->getLocale() === 'ar' ? 'فشل ترحيل السند' : 'Failed to post voucher');
    }

    // Receipt Vouchers (سندات القبض)
    public function receiptVouchers()
    {
        $tenant = app('tenant');
        $vouchers = ReceiptVoucher::where('tenant_id', $tenant->id)
            ->with(['debitAccount', 'creditAccount', 'preparedBy', 'approvedBy'])
            ->orderBy('voucher_date', 'desc')
            ->paginate(20);

        return view('modules.accounting.receipt-vouchers', compact('vouchers'));
    }

    public function createReceiptVoucher()
    {
        $tenant = app('tenant');
        $cashAccounts = Account::where('tenant_id', $tenant->id)
            ->where('account_type', 'asset')
            ->where(function($q) {
                $q->where('account_category', 'cash')
                  ->orWhere('account_category', 'bank');
            })
            ->active()
            ->orderBy('code')
            ->get();

        $revenueAccounts = Account::where('tenant_id', $tenant->id)
            ->where('account_type', 'revenue')
            ->active()
            ->orderBy('code')
            ->get();

        $lastVoucher = ReceiptVoucher::where('tenant_id', $tenant->id)
            ->orderBy('voucher_number', 'desc')
            ->first();
        
        $nextNumber = $lastVoucher ? intval(str_replace('RV-', '', $lastVoucher->voucher_number)) + 1 : 1;
        $voucherNumber = 'RV-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);

        return view('modules.accounting.receipt-voucher-create', compact('cashAccounts', 'revenueAccounts', 'voucherNumber'));
    }

    public function storeReceiptVoucher(Request $request)
    {
        $tenant = app('tenant');
        $user = auth()->user();

        $validated = $request->validate([
            'voucher_date' => 'required|date',
            'payment_method' => 'required|in:cash,bank,cheque,transfer',
            'debit_account_id' => 'required|exists:accounting_accounts,id',
            'credit_account_id' => 'required|exists:accounting_accounts,id',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string',
            'payer_name' => 'nullable|string',
            'reference_number' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $validated['tenant_id'] = $tenant->id;
        $validated['prepared_by'] = $user->id;
        $validated['voucher_number'] = $request->voucher_number;

        $voucher = ReceiptVoucher::create($validated);

        return redirect()->route('accounting.receipt-voucher.show', $voucher->id)
            ->with('success', app()->getLocale() === 'ar' ? 'تم إنشاء سند القبض بنجاح' : 'Receipt voucher created successfully');
    }

    public function showReceiptVoucher($id)
    {
        $voucher = ReceiptVoucher::with(['debitAccount', 'creditAccount', 'preparedBy', 'approvedBy', 'postedBy', 'journalEntry'])
            ->findOrFail($id);

        return view('modules.accounting.receipt-voucher-show', compact('voucher'));
    }

    public function approveReceiptVoucher($id)
    {
        $voucher = ReceiptVoucher::findOrFail($id);
        $user = auth()->user();

        if ($voucher->approve($user)) {
            return redirect()->back()->with('success', app()->getLocale() === 'ar' ? 'تم اعتماد السند بنجاح' : 'Voucher approved successfully');
        }

        return redirect()->back()->with('error', app()->getLocale() === 'ar' ? 'فشل اعتماد السند' : 'Failed to approve voucher');
    }

    public function postReceiptVoucher($id)
    {
        $voucher = ReceiptVoucher::findOrFail($id);
        $user = auth()->user();

        if ($voucher->post($user)) {
            return redirect()->back()->with('success', app()->getLocale() === 'ar' ? 'تم ترحيل السند بنجاح' : 'Voucher posted successfully');
        }

        return redirect()->back()->with('error', app()->getLocale() === 'ar' ? 'فشل ترحيل السند' : 'Failed to post voucher');
    }

    // Petty Cash (الصندوق الصغير)
    public function pettyCash()
    {
        $tenant = app('tenant');
        $vouchers = PettyCash::where('tenant_id', $tenant->id)
            ->with(['cashAccount', 'expenseAccount', 'preparedBy', 'approvedBy'])
            ->orderBy('voucher_date', 'desc')
            ->paginate(20);

        return view('modules.accounting.petty-cash', compact('vouchers'));
    }

    public function createPettyCash()
    {
        $tenant = app('tenant');
        $cashAccounts = Account::where('tenant_id', $tenant->id)
            ->where('account_type', 'asset')
            ->where('account_category', 'cash')
            ->active()
            ->orderBy('code')
            ->get();

        $expenseAccounts = Account::where('tenant_id', $tenant->id)
            ->where('account_type', 'expense')
            ->active()
            ->orderBy('code')
            ->get();

        $lastVoucher = PettyCash::where('tenant_id', $tenant->id)
            ->orderBy('voucher_number', 'desc')
            ->first();
        
        $nextNumber = $lastVoucher ? intval(str_replace('PC-', '', $lastVoucher->voucher_number)) + 1 : 1;
        $voucherNumber = 'PC-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);

        return view('modules.accounting.petty-cash-create', compact('cashAccounts', 'expenseAccounts', 'voucherNumber'));
    }

    public function storePettyCash(Request $request)
    {
        $tenant = app('tenant');
        $user = auth()->user();

        $validated = $request->validate([
            'voucher_date' => 'required|date',
            'type' => 'required|in:disbursement,replenishment,adjustment',
            'cash_account_id' => 'required|exists:accounting_accounts,id',
            'expense_account_id' => 'nullable|exists:accounting_accounts,id',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'required|string',
            'beneficiary_name' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $validated['tenant_id'] = $tenant->id;
        $validated['prepared_by'] = $user->id;
        $validated['voucher_number'] = $request->voucher_number;

        $voucher = PettyCash::create($validated);

        return redirect()->route('accounting.petty-cash.show', $voucher->id)
            ->with('success', app()->getLocale() === 'ar' ? 'تم إنشاء إذن الصندوق الصغير بنجاح' : 'Petty cash voucher created successfully');
    }

    public function showPettyCash($id)
    {
        $voucher = PettyCash::with(['cashAccount', 'expenseAccount', 'preparedBy', 'approvedBy', 'postedBy', 'journalEntry'])
            ->findOrFail($id);

        return view('modules.accounting.petty-cash-show', compact('voucher'));
    }

    public function approvePettyCash($id)
    {
        $voucher = PettyCash::findOrFail($id);
        $user = auth()->user();

        if ($voucher->status !== 'draft') {
            return redirect()->back()->with('error', app()->getLocale() === 'ar' ? 'لا يمكن اعتماد هذا السند' : 'Cannot approve this voucher');
        }

        $voucher->status = 'approved';
        $voucher->approved_by = $user->id;
        $voucher->approved_at = now();
        $voucher->save();

        return redirect()->back()->with('success', app()->getLocale() === 'ar' ? 'تم اعتماد السند بنجاح' : 'Voucher approved successfully');
    }

    public function postPettyCash($id)
    {
        $voucher = PettyCash::findOrFail($id);
        $user = auth()->user();

        if ($voucher->status !== 'approved') {
            return redirect()->back()->with('error', app()->getLocale() === 'ar' ? 'يجب اعتماد السند أولاً' : 'Voucher must be approved first');
        }

        // Create journal entry similar to payment voucher
        $entry = JournalEntry::create([
            'tenant_id' => $voucher->tenant_id,
            'entry_number' => 'PC-' . $voucher->voucher_number,
            'entry_date' => $voucher->voucher_date,
            'reference' => $voucher->voucher_number,
            'description' => $voucher->description ?? 'Petty Cash Voucher',
            'total_debit' => $voucher->amount,
            'total_credit' => $voucher->amount,
            'status' => 'posted',
            'created_by' => $user->id,
            'posted_by' => $user->id,
            'posted_at' => now(),
        ]);

        if ($voucher->expense_account_id) {
            JournalEntryLine::create([
                'journal_entry_id' => $entry->id,
                'account_id' => $voucher->cash_account_id,
                'debit' => 0,
                'credit' => $voucher->amount,
                'description' => $voucher->description,
            ]);

            JournalEntryLine::create([
                'journal_entry_id' => $entry->id,
                'account_id' => $voucher->expense_account_id,
                'debit' => $voucher->amount,
                'credit' => 0,
                'description' => $voucher->description,
            ]);
        }

        $voucher->status = 'posted';
        $voucher->posted_by = $user->id;
        $voucher->posted_at = now();
        $voucher->journal_entry_id = $entry->id;
        $voucher->save();

        return redirect()->back()->with('success', app()->getLocale() === 'ar' ? 'تم ترحيل السند بنجاح' : 'Voucher posted successfully');
    }

    // Bank Reconciliation (التسوية البنكية)
    public function bankReconciliation()
    {
        $tenant = app('tenant');
        $reconciliations = BankReconciliation::where('tenant_id', $tenant->id)
            ->with(['bankAccount', 'preparedBy', 'approvedBy'])
            ->orderBy('reconciliation_date', 'desc')
            ->paginate(20);

        return view('modules.accounting.bank-reconciliation', compact('reconciliations'));
    }

    public function createBankReconciliation()
    {
        $tenant = app('tenant');
        $bankAccounts = Account::where('tenant_id', $tenant->id)
            ->where('account_type', 'asset')
            ->where('account_category', 'bank')
            ->active()
            ->orderBy('code')
            ->get();

        return view('modules.accounting.bank-reconciliation-create', compact('bankAccounts'));
    }

    public function storeBankReconciliation(Request $request)
    {
        $tenant = app('tenant');
        $user = auth()->user();

        $validated = $request->validate([
            'bank_account_id' => 'required|exists:accounting_accounts,id',
            'reconciliation_date' => 'required|date',
            'bank_balance' => 'required|numeric',
            'book_balance' => 'required|numeric',
            'deposits_in_transit' => 'nullable|numeric|min:0',
            'outstanding_cheques' => 'nullable|numeric|min:0',
            'bank_charges' => 'nullable|numeric|min:0',
            'interest_earned' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        // Calculate adjusted balance
        $validated['adjusted_balance'] = $validated['book_balance']
            + ($validated['deposits_in_transit'] ?? 0)
            - ($validated['outstanding_cheques'] ?? 0)
            - ($validated['bank_charges'] ?? 0)
            + ($validated['interest_earned'] ?? 0);

        $validated['tenant_id'] = $tenant->id;
        $validated['prepared_by'] = $user->id;

        $reconciliation = BankReconciliation::create($validated);

        return redirect()->route('accounting.bank-reconciliation.show', $reconciliation->id)
            ->with('success', app()->getLocale() === 'ar' ? 'تم إنشاء التسوية البنكية بنجاح' : 'Bank reconciliation created successfully');
    }

    public function showBankReconciliation($id)
    {
        $reconciliation = BankReconciliation::with(['bankAccount', 'preparedBy', 'approvedBy'])
            ->findOrFail($id);

        return view('modules.accounting.bank-reconciliation-show', compact('reconciliation'));
    }
}







