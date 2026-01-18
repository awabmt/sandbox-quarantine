<?php

namespace App\Models\Accounting;

use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PettyCash extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'accounting_petty_cash';

    protected $fillable = [
        'tenant_id',
        'cash_account_id',
        'voucher_number',
        'voucher_date',
        'type',
        'amount',
        'description',
        'beneficiary_name',
        'expense_account_id',
        'status',
        'prepared_by',
        'approved_by',
        'posted_by',
        'approved_at',
        'posted_at',
        'journal_entry_id',
        'notes',
    ];

    protected $casts = [
        'voucher_date' => 'date',
        'amount' => 'decimal:2',
        'approved_at' => 'datetime',
        'posted_at' => 'datetime',
    ];

    // Relationships
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Tenant::class);
    }

    public function cashAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'cash_account_id');
    }

    public function expenseAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'expense_account_id');
    }

    public function preparedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'prepared_by');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function postedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    public function journalEntry(): BelongsTo
    {
        return $this->belongsTo(JournalEntry::class, 'journal_entry_id');
    }

    // Scopes
    public function scopeDraft($query)
    {
        return $query->where(function($q) {
            $q->where('status', 'draft')
              ->orWhere('status', 'مسودة');
        });
    }

    public function scopeApproved($query)
    {
        return $query->where(function($q) {
            $q->where('status', 'approved')
              ->orWhere('status', 'معتمد');
        });
    }

    public function scopePosted($query)
    {
        return $query->where(function($q) {
            $q->where('status', 'posted')
              ->orWhere('status', 'مراجع');
        });
    }

    public function scopeDisbursement($query)
    {
        return $query->where('type', 'disbursement');
    }

    /**
     * اعتماد السند
     * @param \App\Models\User $user
     * @return bool
     */
    public function approve(\App\Models\User $user): bool
    {
        if (!in_array($this->status, ['draft', 'مسودة'])) {
            return false;
        }

        $this->status = 'approved';
        $this->approved_by = $user->id;
        $this->approved_at = now();
        return $this->save();
    }

    /**
     * ترحيل سند الصندوق النقدي
     * @param \App\Models\User $user
     * @return array ['success' => bool, 'message' => string]
     */
    public function post(\App\Models\User $user): array
    {
        if (!in_array($this->status, ['approved', 'معتمد'])) {
            return [
                'success' => false,
                'message' => app()->getLocale() === 'ar' ? 'يجب اعتماد السند أولاً' : 'Voucher must be approved first'
            ];
        }

        // التحقق من وجود الحسابات
        $cashAccount = Account::find($this->cash_account_id);
        
        if (!$cashAccount) {
            return [
                'success' => false,
                'message' => app()->getLocale() === 'ar' ? 'حساب الصندوق غير موجود' : 'Cash account not found'
            ];
        }

        // للصرف (disbursement) يجب وجود حساب مصروف
        if ($this->type === 'disbursement' && !$this->expense_account_id) {
            return [
                'success' => false,
                'message' => app()->getLocale() === 'ar' ? 'يجب تحديد حساب المصروف لسندات الصرف' : 'Expense account is required for disbursement vouchers'
            ];
        }

        $expenseAccount = $this->expense_account_id ? Account::find($this->expense_account_id) : null;

        // التحقق من الأرصدة السالبة حسب نوع العملية
        if ($this->type === 'disbursement' && $expenseAccount) {
            // سند الصرف: المدين = المصروف، الدائن = الصندوق
            $expenseCheck = $expenseAccount->canAcceptTransaction($this->amount, 0);
            if (!$expenseCheck['allowed']) {
                return ['success' => false, 'message' => $expenseCheck['message']];
            }

            $cashCheck = $cashAccount->canAcceptTransaction(0, $this->amount);
            if (!$cashCheck['allowed']) {
                return ['success' => false, 'message' => $cashCheck['message']];
            }
        } elseif ($this->type === 'replenishment') {
            // تعبئة الصندوق: المدين = الصندوق، الدائن = المصدر
            $cashCheck = $cashAccount->canAcceptTransaction($this->amount, 0);
            if (!$cashCheck['allowed']) {
                return ['success' => false, 'message' => $cashCheck['message']];
            }
        }

        return \DB::transaction(function () use ($user, $cashAccount, $expenseAccount) {
            // إنشاء القيد المحاسبي
            $entry = JournalEntry::create([
                'tenant_id' => $this->tenant_id,
                'entry_number' => 'PC-' . $this->voucher_number,
                'entry_date' => $this->voucher_date,
                'reference' => $this->voucher_number,
                'description' => $this->description ?? (app()->getLocale() === 'ar' ? 'سند صندوق نقدي' : 'Petty Cash Voucher'),
                'total_debit' => $this->amount,
                'total_credit' => $this->amount,
                'status' => 'مراجع',
                'created_by' => $user->id,
                'posted_by' => $user->id,
                'posted_at' => now(),
            ]);

            if ($this->type === 'disbursement' && $expenseAccount) {
                // سند الصرف: من الصندوق إلى المصروف
                // دائن: حساب الصندوق (ينقص)
                JournalEntryLine::create([
                    'journal_entry_id' => $entry->id,
                    'account_id' => $this->cash_account_id,
                    'debit' => 0,
                    'credit' => $this->amount,
                    'description' => $this->description,
                ]);

                // مدين: حساب المصروف (يزيد)
                JournalEntryLine::create([
                    'journal_entry_id' => $entry->id,
                    'account_id' => $this->expense_account_id,
                    'debit' => $this->amount,
                    'credit' => 0,
                    'description' => $this->description,
                ]);
            } elseif ($this->type === 'replenishment' && $expenseAccount) {
                // تعبئة الصندوق: من المصدر إلى الصندوق
                // مدين: حساب الصندوق (يزيد)
                JournalEntryLine::create([
                    'journal_entry_id' => $entry->id,
                    'account_id' => $this->cash_account_id,
                    'debit' => $this->amount,
                    'credit' => 0,
                    'description' => $this->description,
                ]);

                // دائن: حساب المصدر (ينقص)
                JournalEntryLine::create([
                    'journal_entry_id' => $entry->id,
                    'account_id' => $this->expense_account_id,
                    'debit' => 0,
                    'credit' => $this->amount,
                    'description' => $this->description,
                ]);
            } elseif ($this->type === 'adjustment') {
                // تسوية: حسب الاتجاه
                if ($expenseAccount) {
                    // تسوية مع حساب آخر
                    JournalEntryLine::create([
                        'journal_entry_id' => $entry->id,
                        'account_id' => $this->cash_account_id,
                        'debit' => 0,
                        'credit' => $this->amount,
                        'description' => $this->description,
                    ]);

                    JournalEntryLine::create([
                        'journal_entry_id' => $entry->id,
                        'account_id' => $this->expense_account_id,
                        'debit' => $this->amount,
                        'credit' => 0,
                        'description' => $this->description,
                    ]);
                } else {
                    // لا يمكن إنشاء قيد بدون حساب مقابل
                    throw new \Exception(app()->getLocale() === 'ar' 
                        ? 'يجب تحديد حساب مقابل للتسوية' 
                        : 'Counter account is required for adjustment');
                }
            }

            $this->status = 'posted';
            $this->posted_by = $user->id;
            $this->posted_at = now();
            $this->journal_entry_id = $entry->id;
            $this->save();

            return ['success' => true, 'message' => ''];
        });
    }
}

