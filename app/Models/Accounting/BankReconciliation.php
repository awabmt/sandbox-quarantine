<?php

namespace App\Models\Accounting;

use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankReconciliation extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'accounting_bank_reconciliation';

    protected $fillable = [
        'tenant_id',
        'bank_account_id',
        'reconciliation_date',
        'bank_balance',
        'book_balance',
        'deposits_in_transit',
        'outstanding_cheques',
        'bank_charges',
        'interest_earned',
        'adjusted_balance',
        'status',
        'notes',
        'prepared_by',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'reconciliation_date' => 'date',
        'bank_balance' => 'decimal:2',
        'book_balance' => 'decimal:2',
        'deposits_in_transit' => 'decimal:2',
        'outstanding_cheques' => 'decimal:2',
        'bank_charges' => 'decimal:2',
        'interest_earned' => 'decimal:2',
        'adjusted_balance' => 'decimal:2',
        'approved_at' => 'datetime',
    ];

    // Relationships
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Tenant::class);
    }

    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'bank_account_id');
    }

    public function preparedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'prepared_by');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Scopes
    public function scopeDraft($query)
    {
        return $query->where(function($q) {
            $q->where('status', 'draft')
              ->orWhere('status', 'مسودة');
        });
    }

    public function scopeCompleted($query)
    {
        return $query->where(function($q) {
            $q->where('status', 'completed')
              ->orWhere('status', 'مكتمل');
        });
    }
}

