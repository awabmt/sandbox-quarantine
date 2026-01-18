<?php

namespace App\Models\Accounting;

use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PaymentVoucher extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'accounting_payment_vouchers';

    protected $fillable = [
        'tenant_id',
        'voucher_number',
        'voucher_date',
        'payment_method',
        'debit_account_id',
        'credit_account_id',
        'amount',
        'description',
        'beneficiary_name',
        'reference_number',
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

    public function debitAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'debit_account_id');
    }

    public function creditAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'credit_account_id');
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

    // Methods
    public function approve(User $user): bool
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
     * ترحيل سند الصرف
     * @param User $user
     * @return array ['success' => bool, 'message' => string]
     */
    public function post(User $user): array
    {
        if (!in_array($this->status, ['approved', 'معتمد'])) {
            return [
                'success' => false,
                'message' => app()->getLocale() === 'ar' ? 'يجب اعتماد السند أولاً' : 'Voucher must be approved first'
            ];
        }

        // التحقق من الأرصدة السالبة
        $debitAccount = Account::find($this->debit_account_id);
        $creditAccount = Account::find($this->credit_account_id);

        // فحص الحساب المدين
        $debitCheck = $debitAccount->canAcceptTransaction($this->amount, 0);
        if (!$debitCheck['allowed']) {
            return ['success' => false, 'message' => $debitCheck['message']];
        }

        // فحص الحساب الدائن (سند الصرف يخفض من حساب الصندوق/البنك)
        $creditCheck = $creditAccount->canAcceptTransaction(0, $this->amount);
        if (!$creditCheck['allowed']) {
            return ['success' => false, 'message' => $creditCheck['message']];
        }

        // Create journal entry
        $entry = JournalEntry::create([
            'tenant_id' => $this->tenant_id,
            'entry_number' => 'PV-' . $this->voucher_number,
            'entry_date' => $this->voucher_date,
            'reference' => $this->voucher_number,
            'description' => $this->description ?? 'Payment Voucher',
            'total_debit' => $this->amount,
            'total_credit' => $this->amount,
            'status' => 'مراجع',
            'created_by' => $user->id,
            'posted_by' => $user->id,
            'posted_at' => now(),
        ]);

        // Create journal entry lines
        JournalEntryLine::create([
            'journal_entry_id' => $entry->id,
            'account_id' => $this->debit_account_id,
            'debit' => $this->amount,
            'credit' => 0,
            'description' => $this->description,
        ]);

        JournalEntryLine::create([
            'journal_entry_id' => $entry->id,
            'account_id' => $this->credit_account_id,
            'debit' => 0,
            'credit' => $this->amount,
            'description' => $this->description,
        ]);

        $this->status = 'posted';
        $this->posted_by = $user->id;
        $this->posted_at = now();
        $this->journal_entry_id = $entry->id;
        $this->save();

        return ['success' => true, 'message' => ''];
    }
}

