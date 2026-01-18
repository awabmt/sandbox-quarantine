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
use App\Models\Accounting\Invoice;
use App\Models\Accounting\InvoiceItem;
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

        // حساب إجمالي المدين والدائن من بنود القيود المراجعة مباشرة
        $totalDebitFromLines = JournalEntryLine::whereHas('journalEntry', function($q) use ($tenant) {
            $q->where('tenant_id', $tenant->id)
              ->where(function($statusQ) {
                  $statusQ->where('status', 'مراجع')
                          ->orWhere('status', 'posted');
              });
        })->sum('debit');

        $totalCreditFromLines = JournalEntryLine::whereHas('journalEntry', function($q) use ($tenant) {
            $q->where('tenant_id', $tenant->id)
              ->where(function($statusQ) {
                  $statusQ->where('status', 'مراجع')
                          ->orWhere('status', 'posted');
              });
        })->sum('credit');

        // إحصائيات
        $stats = [
            'total_accounts' => Account::where('tenant_id', $tenant->id)->active()->count(),
            'total_entries' => JournalEntry::where('tenant_id', $tenant->id)->posted()->count(),
            'draft_entries' => JournalEntry::where('tenant_id', $tenant->id)->draft()->count(),
            'total_debit' => $totalDebitFromLines,
            'total_credit' => $totalCreditFromLines,
            'payment_vouchers' => PaymentVoucher::where('tenant_id', $tenant->id)->count(),
            'receipt_vouchers' => ReceiptVoucher::where('tenant_id', $tenant->id)->count(),
            'petty_cash' => PettyCash::where('tenant_id', $tenant->id)->count(),
            'pending_payments' => PaymentVoucher::where('tenant_id', $tenant->id)->whereIn('status', ['draft', 'approved'])->count(),
            'pending_receipts' => ReceiptVoucher::where('tenant_id', $tenant->id)->whereIn('status', ['draft', 'approved'])->count(),
        ];

        // الحسابات الرئيسية وأرصدتها (محسوبة من القيود المراجعة)
        $mainAccounts = Account::where('tenant_id', $tenant->id)
            ->whereNull('parent_id')
            ->with(['children' => function($query) {
                $query->active();
            }])
            ->active()
            ->orderBy('code')
            ->get()
            ->map(function($account) {
                // حساب الرصيد الكلي للحساب الرئيسي (مع الحسابات الفرعية)
                $balance = $account->total_balance;
                return [
                    'id' => $account->id,
                    'code' => $account->code,
                    'name' => $account->name,
                    'balance' => $balance, // الرصيد مع الإشارة
                    'balance_abs' => abs($balance), // الرصيد بالقيمة المطلقة
                    'type' => $account->account_type,
                    'balance_type' => $account->balance_type,
                ];
            });

        // آخر القيود اليومية
        $recentEntries = JournalEntry::where('tenant_id', $tenant->id)
            ->with(['creator', 'lines.account'])
            ->latest()
            ->take(10)
            ->get();

        // حساب الأصول والخصوم وحقوق الملكية من القيود المراجعة
        // نستخدم calculated_balance (بدون الأبناء) لتجنب الحساب المزدوج
        $assets = Account::where('tenant_id', $tenant->id)
            ->ofType('asset')
            ->active()
            ->get()
            ->sum(function($account) {
                return $account->calculated_balance; // الرصيد الفعلي من القيود
            });
        
        $liabilities = Account::where('tenant_id', $tenant->id)
            ->ofType('liability')
            ->active()
            ->get()
            ->sum(function($account) {
                return $account->calculated_balance;
            });
        
        $equity = Account::where('tenant_id', $tenant->id)
            ->ofType('equity')
            ->active()
            ->get()
            ->sum(function($account) {
                return $account->calculated_balance;
            });
        
        // حساب الإيرادات والمصروفات
        $revenue = Account::where('tenant_id', $tenant->id)
            ->ofType('revenue')
            ->active()
            ->get()
            ->sum(function($account) {
                return $account->calculated_balance;
            });
        
        $expenses = Account::where('tenant_id', $tenant->id)
            ->ofType('expense')
            ->active()
            ->get()
            ->sum(function($account) {
                return $account->calculated_balance;
            });

        return view('modules.accounting.index', compact(
            'tenant', 
            'user', 
            'stats', 
            'mainAccounts',
            'recentEntries',
            'assets',
            'liabilities',
            'equity',
            'revenue',
            'expenses'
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
            'code' => [
                'required', 
                'string', 
                'max:50', 
                Rule::unique('accounting_accounts')
                    ->where('tenant_id', $tenant->id)
                    ->whereNull('deleted_at')  // السماح بإعادة استخدام كود الحسابات المحذوفة
            ],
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

        // التحقق من إمكانية تعديل الحساب
        $canEdit = $account->canBeEdited();
        
        if (!$canEdit['allowed']) {
            // إذا كان هناك معاملات مرحلة، نسمح بتعديل الاسم والملاحظات فقط
            $validated = $request->validate([
                'name_ar' => 'required|string|max:255',
                'name_en' => 'required|string|max:255',
                'is_active' => 'boolean',
                'notes' => 'nullable|string',
            ]);

            $account->update([
                'name_ar' => $validated['name_ar'],
                'name_en' => $validated['name_en'],
                'is_active' => $validated['is_active'] ?? $account->is_active,
                'notes' => $validated['notes'] ?? $account->notes,
            ]);

            return redirect()
                ->route('accounting.chart-of-accounts')
                ->with('warning', $canEdit['message'] . (app()->getLocale() === 'ar' ? ' تم تحديث الاسم والملاحظات فقط.' : ' Only name and notes were updated.'));
        }

        $validated = $request->validate([
            'code' => [
                'required', 
                'string', 
                'max:50', 
                Rule::unique('accounting_accounts')
                    ->where('tenant_id', $tenant->id)
                    ->whereNull('deleted_at')  // السماح بإعادة استخدام كود الحسابات المحذوفة
                    ->ignore($account->id)
            ],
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
            ->route('accounting.chart-of-accounts')
            ->with('success', app()->getLocale() === 'ar' ? 'تم تحديث الحساب بنجاح' : 'Account updated successfully');
    }

    /**
     * حذف حساب
     */
    public function deleteAccount($id)
    {
        $tenant = app('tenant');
        $account = Account::where('tenant_id', $tenant->id)->findOrFail($id);

        // استخدام طريقة canBeDeleted للتحقق
        $canDelete = $account->canBeDeleted();

        if (!$canDelete['allowed']) {
            // إذا كان يجب تعطيله بدلاً من حذفه
            if (isset($canDelete['should_deactivate']) && $canDelete['should_deactivate']) {
                // التحقق من الرصيد - لا يمكن تعطيل حساب برصيد غير صفري
                $balance = $account->calculated_balance;
                if (abs($balance) > 0.01) {
                    return redirect()
                        ->route('accounting.chart-of-accounts')
                        ->with('error', app()->getLocale() === 'ar' 
                            ? "لا يمكن حذف أو تعطيل الحساب '{$account->code} - {$account->name_ar}' لأن رصيده (" . number_format($balance, 2) . ") غير صفري. يجب ترصيد الحساب أولاً." 
                            : "Cannot delete or deactivate account '{$account->code} - {$account->name_en}' because its balance (" . number_format($balance, 2) . ") is not zero. Account must be zeroed first.");
                }

                $account->is_active = false;
                $account->save();
                
                return redirect()
                    ->route('accounting.chart-of-accounts')
                    ->with('warning', app()->getLocale() === 'ar' 
                        ? 'تم تعطيل الحساب بدلاً من حذفه لأنه يحتوي على معاملات سابقة' 
                        : 'Account was deactivated instead of deleted because it has previous transactions');
            }

            return redirect()
                ->route('accounting.chart-of-accounts')
                ->with('error', $canDelete['message']);
        }

        $account->delete();

        return redirect()
            ->route('accounting.chart-of-accounts')
            ->with('success', app()->getLocale() === 'ar' ? 'تم حذف الحساب بنجاح' : 'Account deleted successfully');
    }

    /**
     * تفعيل/تعطيل حساب
     */
    public function toggleAccount($id)
    {
        $tenant = app('tenant');
        $account = Account::where('tenant_id', $tenant->id)->findOrFail($id);

        if ($account->is_system) {
            return redirect()
                ->route('accounting.chart-of-accounts')
                ->with('error', app()->getLocale() === 'ar' ? 'لا يمكن تعديل حالة الحسابات النظامية' : 'Cannot modify system account status');
        }

        $account->is_active = !$account->is_active;
        $account->save();

        $message = $account->is_active 
            ? (app()->getLocale() === 'ar' ? 'تم تفعيل الحساب بنجاح' : 'Account activated successfully')
            : (app()->getLocale() === 'ar' ? 'تم تعطيل الحساب بنجاح' : 'Account deactivated successfully');

        return redirect()
            ->route('accounting.chart-of-accounts')
            ->with('success', $message);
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
     * طباعة قيد يومي
     */
    public function printJournalEntry($id)
    {
        $tenant = app('tenant');
        $entry = JournalEntry::where('tenant_id', $tenant->id)
            ->with(['creator', 'poster', 'lines.account', 'tenant'])
            ->findOrFail($id);

        return view('modules.accounting.journal-entry-print', compact('entry'));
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
            ->route('accounting.journal-entries')
            ->with('success', app()->getLocale() === 'ar' ? 'تم إنشاء القيد اليومي بنجاح' : 'Journal entry created successfully');
    }

    /**
     * تعديل قيد يومي (فقط للقيود المسودة)
     */
    public function editJournalEntry($id)
    {
        $tenant = app('tenant');
        $entry = JournalEntry::where('tenant_id', $tenant->id)
            ->where('status', 'draft')
            ->with(['lines.account'])
            ->findOrFail($id);

        $accounts = Account::where('tenant_id', $tenant->id)
            ->active()
            ->orderBy('code')
            ->get();

        return view('modules.accounting.journal-entry-edit', compact('entry', 'accounts'));
    }

    /**
     * تحديث قيد يومي
     */
    public function updateJournalEntry(Request $request, $id)
    {
        $tenant = app('tenant');
        $entry = JournalEntry::where('tenant_id', $tenant->id)
            ->where('status', 'draft')
            ->findOrFail($id);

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

        DB::transaction(function() use ($entry, $validated, $totalDebit, $totalCredit) {
            // تحديث بيانات القيد
            $entry->update([
                'entry_date' => $validated['entry_date'],
                'reference' => $validated['reference'] ?? null,
                'description' => $validated['description'] ?? null,
                'total_debit' => $totalDebit,
                'total_credit' => $totalCredit,
            ]);

            // حذف البنود القديمة
            $entry->lines()->delete();

            // إضافة البنود الجديدة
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
            ->route('accounting.journal-entry.show', $entry->id)
            ->with('success', app()->getLocale() === 'ar' ? 'تم تحديث القيد اليومي بنجاح' : 'Journal entry updated successfully');
    }

    /**
     * ترحيل قيد يومي
     */
    public function postJournalEntry($id)
    {
        $tenant = app('tenant');
        $entry = JournalEntry::where('tenant_id', $tenant->id)->findOrFail($id);

        $result = $entry->post();
        
        if ($result['success']) {
            return redirect()
                ->route('accounting.journal-entry.show', $entry->id)
                ->with('success', app()->getLocale() === 'ar' ? 'تم ترحيل القيد بنجاح' : 'Entry posted successfully');
        }

        return redirect()
            ->route('accounting.journal-entry.show', $entry->id)
            ->with('error', $result['message'] ?? (app()->getLocale() === 'ar' ? 'فشل ترحيل القيد' : 'Failed to post entry'));
    }

    /**
     * عكس قيد يومي (إنشاء قيد عكسي)
     */
    public function reverseJournalEntry($id)
    {
        $tenant = app('tenant');
        $entry = JournalEntry::where('tenant_id', $tenant->id)->findOrFail($id);

        $reversedEntry = $entry->reverse();

        if ($reversedEntry) {
            return redirect()
                ->route('accounting.journal-entry.show', $reversedEntry->id)
                ->with('success', app()->getLocale() === 'ar' ? 'تم إنشاء القيد العكسي بنجاح' : 'Reversal entry created successfully');
        }

        return redirect()
            ->route('accounting.journal-entry.show', $entry->id)
            ->with('error', app()->getLocale() === 'ar' ? 'فشل عكس القيد. تأكد من أن القيد مراجع وليس له قيد عكسي مسبقاً' : 'Failed to reverse entry. Make sure the entry is posted and has no previous reversal');
    }

    /**
     * دفتر الأستاذ العام
     */
    public function generalLedger(Request $request)
    {
        $tenant = app('tenant');

        // الحصول على جميع بنود القيود المراجعة للمستأجر
        $query = JournalEntryLine::whereHas('journalEntry', function($q) use ($tenant) {
            $q->where('tenant_id', $tenant->id)
              ->where(function($statusQ) {
                  $statusQ->where('status', 'مراجع')
                          ->orWhere('status', 'posted');
              });
        })->with(['journalEntry', 'account']);

        // تصفية حسب الحساب
        if ($request->filled('account_id')) {
            $query->where('account_id', $request->account_id);
        }

        // تصفية حسب تاريخ البداية
        if ($request->filled('from_date')) {
            $query->whereHas('journalEntry', function($q) use ($request) {
                $q->whereDate('entry_date', '>=', $request->from_date);
            });
        }

        // تصفية حسب تاريخ النهاية
        if ($request->filled('to_date')) {
            $query->whereHas('journalEntry', function($q) use ($request) {
                $q->whereDate('entry_date', '<=', $request->to_date);
            });
        }

        // الترتيب حسب تاريخ القيد ثم رقم القيد
        $entries = $query->join('accounting_journal_entries', 'accounting_journal_entry_lines.journal_entry_id', '=', 'accounting_journal_entries.id')
            ->orderBy('accounting_journal_entries.entry_date')
            ->orderBy('accounting_journal_entries.entry_number')
            ->select('accounting_journal_entry_lines.*')
            ->paginate(50);
            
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
            // حساب الأرصدة من القيود المراجعة
            $trialBalance = $query->get()->map(function($account) {
                $debit = $account->journalEntryLines()
                    ->whereHas('journalEntry', function($q) {
                        $q->where('status', 'posted');
                    })
                    ->sum('debit');
                
                $credit = $account->journalEntryLines()
                    ->whereHas('journalEntry', function($q) {
                        $q->where('status', 'posted');
                    })
                    ->sum('credit');
                
                $openingBalance = $account->opening_balance ?? 0;
                
                if ($account->balance_type === 'debit') {
                    $balance = $openingBalance + $debit - $credit;
                    $openingDebit = $openingBalance >= 0 ? $openingBalance : 0;
                    $openingCredit = $openingBalance < 0 ? abs($openingBalance) : 0;
                } else {
                    $balance = $openingBalance + $credit - $debit;
                    $openingDebit = $openingBalance < 0 ? abs($openingBalance) : 0;
                    $openingCredit = $openingBalance >= 0 ? $openingBalance : 0;
                }
                
                return [
                    'account' => $account,
                    'opening_debit' => $openingDebit,
                    'opening_credit' => $openingCredit,
                    'debit' => $account->balance_type === 'debit' ? $debit : 0,
                    'credit' => $account->balance_type === 'credit' ? $credit : 0,
                    'balance' => abs($balance),
                    'balance_type' => $balance >= 0 ? ($account->balance_type === 'debit' ? 'debit' : 'credit') : ($account->balance_type === 'debit' ? 'credit' : 'debit'),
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
        
        // البحث عن حسابات الصندوق والبنك (cash/bank)
        $cashAccounts = Account::where('tenant_id', $tenant->id)
            ->where('account_type', 'asset')
            ->where(function($q) {
                $q->where('account_category', 'cash')
                  ->orWhere('account_category', 'bank')
                  ->orWhere('account_category', 'current_asset')
                  ->orWhereNull('account_category');
            })
            ->active()
            ->orderBy('code')
            ->get();

        // إذا لم توجد حسابات محددة، نعرض جميع حسابات الأصول النشطة
        if ($cashAccounts->isEmpty()) {
            $cashAccounts = Account::where('tenant_id', $tenant->id)
                ->where('account_type', 'asset')
                ->active()
                ->orderBy('code')
                ->get();
        }

        // حسابات المصروفات
        $expenseAccounts = Account::where('tenant_id', $tenant->id)
            ->where('account_type', 'expense')
            ->active()
            ->orderBy('code')
            ->get();

        // إذا لم توجد حسابات مصروفات، نعرض جميع الحسابات النشطة كبديل
        if ($expenseAccounts->isEmpty()) {
            $expenseAccounts = Account::where('tenant_id', $tenant->id)
                ->whereIn('account_type', ['expense', 'liability'])
                ->active()
                ->orderBy('code')
                ->get();
        }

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

        $result = $voucher->post($user);
        
        if ($result['success']) {
            return redirect()->back()->with('success', app()->getLocale() === 'ar' ? 'تم ترحيل السند بنجاح' : 'Voucher posted successfully');
        }

        return redirect()->back()->with('error', $result['message'] ?? (app()->getLocale() === 'ar' ? 'فشل ترحيل السند' : 'Failed to post voucher'));
    }

    /**
     * تعديل سند الصرف (للمسودة فقط)
     */
    public function editPaymentVoucher($id)
    {
        $voucher = PaymentVoucher::findOrFail($id);
        
        if (!in_array($voucher->status, ['draft', 'مسودة'])) {
            return redirect()
                ->route('accounting.payment-voucher.show', $id)
                ->with('error', app()->getLocale() === 'ar' ? 'لا يمكن تعديل سند غير مسودة' : 'Cannot edit non-draft voucher');
        }

        $tenant = app('tenant');
        
        $debitAccounts = Account::where('tenant_id', $tenant->id)
            ->whereIn('account_type', ['expense', 'asset'])
            ->active()
            ->orderBy('code')
            ->get();

        $creditAccounts = Account::where('tenant_id', $tenant->id)
            ->where('account_type', 'asset')
            ->where(function($q) {
                $q->where('account_category', 'cash')
                  ->orWhere('account_category', 'bank')
                  ->orWhere('account_category', 'current_asset')
                  ->orWhereNull('account_category');
            })
            ->active()
            ->orderBy('code')
            ->get();

        return view('modules.accounting.payment-voucher-edit', compact('voucher', 'debitAccounts', 'creditAccounts'));
    }

    /**
     * تحديث سند الصرف
     */
    public function updatePaymentVoucher(Request $request, $id)
    {
        $voucher = PaymentVoucher::findOrFail($id);
        
        if (!in_array($voucher->status, ['draft', 'مسودة'])) {
            return redirect()
                ->route('accounting.payment-voucher.show', $id)
                ->with('error', app()->getLocale() === 'ar' ? 'لا يمكن تعديل سند غير مسودة' : 'Cannot edit non-draft voucher');
        }

        $validated = $request->validate([
            'voucher_date' => 'required|date',
            'amount' => 'required|numeric|min:0.01',
            'debit_account_id' => 'required|exists:accounting_accounts,id',
            'credit_account_id' => 'required|exists:accounting_accounts,id',
            'payment_method' => 'required|in:cash,bank,cheque,transfer',
            'beneficiary_name' => 'nullable|string|max:255',
            'reference_number' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $voucher->update($validated);

        return redirect()
            ->route('accounting.payment-voucher.show', $id)
            ->with('success', app()->getLocale() === 'ar' ? 'تم تحديث السند بنجاح' : 'Voucher updated successfully');
    }

    /**
     * حذف سند الصرف (للمسودة فقط)
     */
    public function deletePaymentVoucher($id)
    {
        $voucher = PaymentVoucher::findOrFail($id);
        
        if (!in_array($voucher->status, ['draft', 'مسودة'])) {
            return redirect()
                ->route('accounting.payment-vouchers')
                ->with('error', app()->getLocale() === 'ar' ? 'لا يمكن حذف سند غير مسودة' : 'Cannot delete non-draft voucher');
        }

        $voucher->delete();

        return redirect()
            ->route('accounting.payment-vouchers')
            ->with('success', app()->getLocale() === 'ar' ? 'تم حذف السند بنجاح' : 'Voucher deleted successfully');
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
        
        // البحث عن حسابات الصندوق والبنك (cash/bank) - تشمل جميع أنواع الحسابات النقدية
        $cashAccounts = Account::where('tenant_id', $tenant->id)
            ->where('account_type', 'asset')
            ->where(function($q) {
                $q->where('account_category', 'cash')
                  ->orWhere('account_category', 'bank')
                  ->orWhere('account_category', 'current_asset')
                  ->orWhere('name_ar', 'like', '%صندوق%')
                  ->orWhere('name_ar', 'like', '%بنك%')
                  ->orWhere('name_ar', 'like', '%خزينة%')
                  ->orWhere('name_ar', 'like', '%نقد%')
                  ->orWhere('name_en', 'like', '%cash%')
                  ->orWhere('name_en', 'like', '%bank%')
                  ->orWhereNull('account_category');
            })
            ->active()
            ->orderBy('code')
            ->get();

        // إذا لم توجد حسابات محددة، نعرض جميع حسابات الأصول النشطة
        if ($cashAccounts->isEmpty()) {
            $cashAccounts = Account::where('tenant_id', $tenant->id)
                ->where('account_type', 'asset')
                ->active()
                ->orderBy('code')
                ->get();
        }

        // حسابات الإيرادات وحسابات العملاء (الذمم المدينة) للحساب الدائن
        $creditAccounts = Account::where('tenant_id', $tenant->id)
            ->where(function($q) {
                $q->where('account_type', 'revenue')
                  ->orWhere(function($q2) {
                      $q2->where('account_type', 'asset')
                         ->where(function($q3) {
                             $q3->where('account_category', 'receivable')
                               ->orWhere('name_ar', 'like', '%عملاء%')
                               ->orWhere('name_ar', 'like', '%ذمم مدينة%')
                               ->orWhere('name_en', 'like', '%receivable%')
                               ->orWhere('name_en', 'like', '%customer%');
                         });
                  });
            })
            ->active()
            ->orderBy('account_type')
            ->orderBy('code')
            ->get();

        // إذا لم توجد حسابات، نعرض جميع الحسابات النشطة
        if ($creditAccounts->isEmpty()) {
            $creditAccounts = Account::where('tenant_id', $tenant->id)
                ->whereIn('account_type', ['revenue', 'liability', 'asset'])
                ->active()
                ->orderBy('code')
                ->get();
        }

        $lastVoucher = ReceiptVoucher::where('tenant_id', $tenant->id)
            ->orderBy('voucher_number', 'desc')
            ->first();
        
        $nextNumber = $lastVoucher ? intval(str_replace('RV-', '', $lastVoucher->voucher_number)) + 1 : 1;
        $voucherNumber = 'RV-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);

        return view('modules.accounting.receipt-voucher-create', compact('cashAccounts', 'creditAccounts', 'voucherNumber'));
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

        $result = $voucher->post($user);
        
        if ($result['success']) {
            return redirect()->back()->with('success', app()->getLocale() === 'ar' ? 'تم ترحيل السند بنجاح' : 'Voucher posted successfully');
        }

        return redirect()->back()->with('error', $result['message'] ?? (app()->getLocale() === 'ar' ? 'فشل ترحيل السند' : 'Failed to post voucher'));
    }

    /**
     * تعديل سند القبض (للمسودة فقط)
     */
    public function editReceiptVoucher($id)
    {
        $voucher = ReceiptVoucher::findOrFail($id);
        
        // التحقق من أن السند مسودة
        if (!in_array($voucher->status, ['draft', 'مسودة'])) {
            return redirect()
                ->route('accounting.receipt-voucher.show', $id)
                ->with('error', app()->getLocale() === 'ar' ? 'لا يمكن تعديل سند غير مسودة' : 'Cannot edit non-draft voucher');
        }

        $tenant = app('tenant');
        
        // حسابات النقد والبنك
        $cashAccounts = Account::where('tenant_id', $tenant->id)
            ->where('account_type', 'asset')
            ->where(function($q) {
                $q->where('account_category', 'cash')
                  ->orWhere('account_category', 'bank')
                  ->orWhere('account_category', 'current_asset')
                  ->orWhereNull('account_category');
            })
            ->active()
            ->orderBy('code')
            ->get();

        // حسابات الإيرادات والذمم
        $creditAccounts = Account::where('tenant_id', $tenant->id)
            ->where(function($q) {
                $q->where('account_type', 'revenue')
                  ->orWhere(function($q2) {
                      $q2->where('account_type', 'asset')
                         ->where(function($q3) {
                             $q3->where('account_category', 'receivable')
                               ->orWhere('name_ar', 'like', '%عملاء%')
                               ->orWhere('name_ar', 'like', '%ذمم مدينة%');
                         });
                  });
            })
            ->active()
            ->orderBy('code')
            ->get();

        if ($creditAccounts->isEmpty()) {
            $creditAccounts = Account::where('tenant_id', $tenant->id)
                ->whereIn('account_type', ['revenue', 'liability', 'asset'])
                ->active()
                ->orderBy('code')
                ->get();
        }

        return view('modules.accounting.receipt-voucher-edit', compact('voucher', 'cashAccounts', 'creditAccounts'));
    }

    /**
     * تحديث سند القبض
     */
    public function updateReceiptVoucher(Request $request, $id)
    {
        $voucher = ReceiptVoucher::findOrFail($id);
        
        // التحقق من أن السند مسودة
        if (!in_array($voucher->status, ['draft', 'مسودة'])) {
            return redirect()
                ->route('accounting.receipt-voucher.show', $id)
                ->with('error', app()->getLocale() === 'ar' ? 'لا يمكن تعديل سند غير مسودة' : 'Cannot edit non-draft voucher');
        }

        $validated = $request->validate([
            'voucher_date' => 'required|date',
            'amount' => 'required|numeric|min:0.01',
            'debit_account_id' => 'required|exists:accounting_accounts,id',
            'credit_account_id' => 'required|exists:accounting_accounts,id',
            'payment_method' => 'required|in:cash,bank,cheque,transfer',
            'payer_name' => 'nullable|string|max:255',
            'reference_number' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $voucher->update($validated);

        return redirect()
            ->route('accounting.receipt-voucher.show', $id)
            ->with('success', app()->getLocale() === 'ar' ? 'تم تحديث السند بنجاح' : 'Voucher updated successfully');
    }

    /**
     * حذف سند القبض (للمسودة فقط)
     */
    public function deleteReceiptVoucher($id)
    {
        $voucher = ReceiptVoucher::findOrFail($id);
        
        // التحقق من أن السند مسودة
        if (!in_array($voucher->status, ['draft', 'مسودة'])) {
            return redirect()
                ->route('accounting.receipt-vouchers')
                ->with('error', app()->getLocale() === 'ar' ? 'لا يمكن حذف سند غير مسودة' : 'Cannot delete non-draft voucher');
        }

        $voucher->delete();

        return redirect()
            ->route('accounting.receipt-vouchers')
            ->with('success', app()->getLocale() === 'ar' ? 'تم حذف السند بنجاح' : 'Voucher deleted successfully');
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
        
        // البحث عن حسابات الخزينة النقدية (cash/bank/current_asset)
        $cashAccounts = Account::where('tenant_id', $tenant->id)
            ->where('account_type', 'asset')
            ->where(function($q) {
                $q->where('account_category', 'cash')
                  ->orWhere('account_category', 'bank')
                  ->orWhere('account_category', 'current_asset')
                  ->orWhereNull('account_category');
            })
            ->active()
            ->orderBy('code')
            ->get();

        // إذا لم توجد حسابات محددة، نعرض جميع حسابات الأصول النشطة
        if ($cashAccounts->isEmpty()) {
            $cashAccounts = Account::where('tenant_id', $tenant->id)
                ->where('account_type', 'asset')
                ->active()
                ->orderBy('code')
                ->get();
        }

        // حسابات المصروفات
        $expenseAccounts = Account::where('tenant_id', $tenant->id)
            ->where('account_type', 'expense')
            ->active()
            ->orderBy('code')
            ->get();

        // إذا لم توجد حسابات مصروفات، نعرض جميع الحسابات النشطة كبديل
        if ($expenseAccounts->isEmpty()) {
            $expenseAccounts = Account::where('tenant_id', $tenant->id)
                ->whereIn('account_type', ['expense', 'liability'])
                ->active()
                ->orderBy('code')
                ->get();
        }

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
            'expense_account_id' => 'required|exists:accounting_accounts,id', // مطلوب دائماً لضمان توازن القيد
            'amount' => 'required|numeric|min:0.01',
            'description' => 'required|string',
            'beneficiary_name' => 'nullable|string',
            'notes' => 'nullable|string',
        ], [
            'expense_account_id.required' => app()->getLocale() === 'ar' 
                ? 'يجب تحديد الحساب المقابل (حساب المصروف أو المصدر)' 
                : 'Counter account (expense or source) is required',
        ]);

        $validated['tenant_id'] = $tenant->id;
        $validated['prepared_by'] = $user->id;
        $validated['voucher_number'] = $request->voucher_number;

        $voucher = PettyCash::create($validated);

        return redirect()->route('accounting.petty-cash.show', $voucher->id)
            ->with('success', app()->getLocale() === 'ar' ? 'تم إنشاء السند النقدي بنجاح' : 'Cash voucher created successfully');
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

        if ($voucher->approve($user)) {
            return redirect()->back()->with('success', app()->getLocale() === 'ar' ? 'تم اعتماد السند بنجاح' : 'Voucher approved successfully');
        }

        return redirect()->back()->with('error', app()->getLocale() === 'ar' ? 'لا يمكن اعتماد هذا السند' : 'Cannot approve this voucher');
    }

    public function postPettyCash($id)
    {
        $voucher = PettyCash::findOrFail($id);
        $user = auth()->user();

        $result = $voucher->post($user);
        
        if ($result['success']) {
            return redirect()->back()->with('success', app()->getLocale() === 'ar' ? 'تم ترحيل السند بنجاح' : 'Voucher posted successfully');
        }

        return redirect()->back()->with('error', $result['message'] ?? (app()->getLocale() === 'ar' ? 'فشل ترحيل السند' : 'Failed to post voucher'));
    }

    /**
     * تعديل سند الصندوق النقدي (للمسودة فقط)
     */
    public function editPettyCash($id)
    {
        $voucher = PettyCash::findOrFail($id);
        
        if (!in_array($voucher->status, ['draft', 'مسودة'])) {
            return redirect()
                ->route('accounting.petty-cash.show', $id)
                ->with('error', app()->getLocale() === 'ar' ? 'لا يمكن تعديل سند غير مسودة' : 'Cannot edit non-draft voucher');
        }

        $tenant = app('tenant');
        
        $cashAccounts = Account::where('tenant_id', $tenant->id)
            ->where('account_type', 'asset')
            ->where(function($q) {
                $q->where('account_category', 'cash')
                  ->orWhere('account_category', 'bank')
                  ->orWhere('account_category', 'current_asset')
                  ->orWhereNull('account_category');
            })
            ->active()
            ->orderBy('code')
            ->get();

        $expenseAccounts = Account::where('tenant_id', $tenant->id)
            ->where('account_type', 'expense')
            ->active()
            ->orderBy('code')
            ->get();

        return view('modules.accounting.petty-cash-edit', compact('voucher', 'cashAccounts', 'expenseAccounts'));
    }

    /**
     * تحديث سند الصندوق النقدي
     */
    public function updatePettyCash(Request $request, $id)
    {
        $voucher = PettyCash::findOrFail($id);
        
        if (!in_array($voucher->status, ['draft', 'مسودة'])) {
            return redirect()
                ->route('accounting.petty-cash.show', $id)
                ->with('error', app()->getLocale() === 'ar' ? 'لا يمكن تعديل سند غير مسودة' : 'Cannot edit non-draft voucher');
        }

        $validated = $request->validate([
            'voucher_date' => 'required|date',
            'type' => 'required|in:disbursement,replenishment,adjustment',
            'amount' => 'required|numeric|min:0.01',
            'cash_account_id' => 'required|exists:accounting_accounts,id',
            'expense_account_id' => 'nullable|exists:accounting_accounts,id',
            'beneficiary_name' => 'nullable|string|max:255',
            'description' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $voucher->update($validated);

        return redirect()
            ->route('accounting.petty-cash.show', $id)
            ->with('success', app()->getLocale() === 'ar' ? 'تم تحديث السند بنجاح' : 'Voucher updated successfully');
    }

    /**
     * حذف سند الصندوق النقدي (للمسودة فقط)
     */
    public function deletePettyCash($id)
    {
        $voucher = PettyCash::findOrFail($id);
        
        if (!in_array($voucher->status, ['draft', 'مسودة'])) {
            return redirect()
                ->route('accounting.petty-cash')
                ->with('error', app()->getLocale() === 'ar' ? 'لا يمكن حذف سند غير مسودة' : 'Cannot delete non-draft voucher');
        }

        $voucher->delete();

        return redirect()
            ->route('accounting.petty-cash')
            ->with('success', app()->getLocale() === 'ar' ? 'تم حذف السند بنجاح' : 'Voucher deleted successfully');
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

    // =====================================
    // Sales Invoices (فواتير المبيعات)
    // =====================================
    
    /**
     * عرض قائمة فواتير المبيعات
     */
    public function salesInvoices(Request $request)
    {
        $tenant = app('tenant');
        
        $query = Invoice::where('tenant_id', $tenant->id)
            ->with(['creator', 'receivableAccount', 'revenueAccount']);

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        if ($request->has('from_date') && $request->from_date) {
            $query->whereDate('invoice_date', '>=', $request->from_date);
        }

        if ($request->has('to_date') && $request->to_date) {
            $query->whereDate('invoice_date', '<=', $request->to_date);
        }

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        $invoices = $query->orderBy('invoice_date', 'desc')->paginate(20);

        return view('modules.accounting.sales-invoices', compact('invoices'));
    }

    /**
     * عرض نموذج إنشاء فاتورة مبيعات جديدة
     */
    public function createSalesInvoice()
    {
        $tenant = app('tenant');
        
        // حسابات الإيرادات
        $revenueAccounts = Account::where('tenant_id', $tenant->id)
            ->where('account_type', 'revenue')
            ->active()
            ->orderBy('code')
            ->get();

        // حسابات العملاء (الذمم المدينة)
        $receivableAccounts = Account::where('tenant_id', $tenant->id)
            ->where('account_type', 'asset')
            ->where(function($q) {
                $q->where('account_category', 'receivable')
                  ->orWhere('name_ar', 'like', '%عملاء%')
                  ->orWhere('name_ar', 'like', '%ذمم مدينة%')
                  ->orWhere('name_en', 'like', '%receivable%')
                  ->orWhere('name_en', 'like', '%customer%');
            })
            ->active()
            ->orderBy('code')
            ->get();

        // إذا لم توجد حسابات محددة، نعرض جميع حسابات الأصول
        if ($receivableAccounts->isEmpty()) {
            $receivableAccounts = Account::where('tenant_id', $tenant->id)
                ->where('account_type', 'asset')
                ->active()
                ->orderBy('code')
                ->get();
        }

        // حسابات ضريبة القيمة المضافة
        $vatAccounts = Account::where('tenant_id', $tenant->id)
            ->where('account_type', 'liability')
            ->where(function($q) {
                $q->where('account_category', 'vat')
                  ->orWhere('name_ar', 'like', '%ضريبة%')
                  ->orWhere('name_en', 'like', '%vat%')
                  ->orWhere('name_en', 'like', '%tax%');
            })
            ->active()
            ->orderBy('code')
            ->get();

        // توليد رقم الفاتورة
        $invoiceNumber = Invoice::generateInvoiceNumber($tenant->id);

        return view('modules.accounting.sales-invoice-create', compact(
            'revenueAccounts', 
            'receivableAccounts', 
            'vatAccounts', 
            'invoiceNumber'
        ));
    }

    /**
     * حفظ فاتورة مبيعات جديدة
     */
    public function storeSalesInvoice(Request $request)
    {
        $tenant = app('tenant');
        $user = auth()->user();

        $validated = $request->validate([
            'invoice_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:invoice_date',
            'invoice_type' => 'required|in:فاتورة_ضريبية,فاتورة_مبسطة,فاتورة_تصدير,فاتورة_استيراد',
            'customer_name' => 'required|string|max:255',
            'customer_tax_number' => 'nullable|string|max:50',
            'customer_address' => 'nullable|string',
            'customer_phone' => 'nullable|string|max:20',
            'customer_email' => 'nullable|email|max:255',
            'revenue_account_id' => 'required|exists:accounting_accounts,id',
            'receivable_account_id' => 'required|exists:accounting_accounts,id',
            'vat_account_id' => 'nullable|exists:accounting_accounts,id',
            'vat_rate' => 'required|numeric|min:0|max:100',
            'discount_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string|max:500',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.unit' => 'nullable|string|max:50',
        ]);

        // حساب المجاميع
        $subtotal = 0;
        foreach ($validated['items'] as $item) {
            $subtotal += $item['quantity'] * $item['unit_price'];
        }

        $discountAmount = floatval($validated['discount_amount'] ?? 0);
        $vatRate = floatval($validated['vat_rate']);
        $vatAmount = ($subtotal - $discountAmount) * ($vatRate / 100);
        $total = $subtotal - $discountAmount + $vatAmount;

        DB::transaction(function() use ($tenant, $user, $validated, $subtotal, $discountAmount, $vatAmount, $total, $request) {
            // إنشاء الفاتورة
            $invoice = Invoice::create([
                'tenant_id' => $tenant->id,
                'invoice_number' => $request->invoice_number,
                'invoice_date' => $validated['invoice_date'],
                'due_date' => $validated['due_date'] ?? null,
                'invoice_type' => $validated['invoice_type'],
                'status' => 'مسودة',
                'customer_name' => $validated['customer_name'],
                'customer_tax_number' => $validated['customer_tax_number'] ?? null,
                'customer_address' => $validated['customer_address'] ?? null,
                'customer_phone' => $validated['customer_phone'] ?? null,
                'customer_email' => $validated['customer_email'] ?? null,
                'subtotal' => $subtotal,
                'vat_rate' => $validated['vat_rate'],
                'vat_amount' => $vatAmount,
                'discount_amount' => $discountAmount,
                'total' => $total,
                'revenue_account_id' => $validated['revenue_account_id'],
                'receivable_account_id' => $validated['receivable_account_id'],
                'vat_account_id' => $validated['vat_account_id'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'created_by' => $user->id,
            ]);

            // إضافة البنود
            $lineNumber = 1;
            foreach ($validated['items'] as $item) {
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'line_number' => $lineNumber++,
                    'description' => $item['description'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'unit' => $item['unit'] ?? null,
                    'total' => $item['quantity'] * $item['unit_price'],
                ]);
            }
        });

        return redirect()
            ->route('accounting.sales-invoices')
            ->with('success', app()->getLocale() === 'ar' ? 'تم إنشاء الفاتورة بنجاح' : 'Invoice created successfully');
    }

    /**
     * عرض فاتورة مبيعات
     */
    public function showSalesInvoice($id)
    {
        $tenant = app('tenant');
        $invoice = Invoice::where('tenant_id', $tenant->id)
            ->with(['items', 'revenueAccount', 'receivableAccount', 'vatAccount', 'journalEntry', 'creator', 'issuer'])
            ->findOrFail($id);

        return view('modules.accounting.sales-invoice-show', compact('invoice'));
    }

    /**
     * إصدار الفاتورة وإنشاء القيد المحاسبي
     */
    public function issueSalesInvoice($id)
    {
        $tenant = app('tenant');
        $invoice = Invoice::where('tenant_id', $tenant->id)->findOrFail($id);

        $result = $invoice->issue();
        
        if ($result['success']) {
            return redirect()
                ->back()
                ->with('success', app()->getLocale() === 'ar' 
                    ? 'تم إصدار الفاتورة وإنشاء القيد المحاسبي بنجاح' 
                    : 'Invoice issued and journal entry created successfully');
        }

        return redirect()
            ->back()
            ->with('error', $result['message'] ?? (app()->getLocale() === 'ar' 
                ? 'فشل إصدار الفاتورة. تأكد من أنها في حالة مسودة' 
                : 'Failed to issue invoice. Make sure it is in draft status'));
    }

    /**
     * حذف فاتورة (فقط المسودات)
     */
    public function deleteSalesInvoice($id)
    {
        $tenant = app('tenant');
        $invoice = Invoice::where('tenant_id', $tenant->id)->findOrFail($id);

        if (!$invoice->canBeDeleted()) {
            return redirect()
                ->back()
                ->with('error', app()->getLocale() === 'ar' 
                    ? 'لا يمكن حذف الفاتورة. فقط الفواتير المسودة يمكن حذفها' 
                    : 'Cannot delete invoice. Only draft invoices can be deleted');
        }

        $invoice->items()->delete();
        $invoice->delete();

        return redirect()
            ->route('accounting.sales-invoices')
            ->with('success', app()->getLocale() === 'ar' ? 'تم حذف الفاتورة بنجاح' : 'Invoice deleted successfully');
    }
}







