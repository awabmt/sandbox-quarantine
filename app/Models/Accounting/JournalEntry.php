<?php

namespace App\Models\Accounting;

use App\Models\User;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class JournalEntry extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'accounting_journal_entries';

    protected $fillable = [
        'tenant_id',
        'entry_number',
        'entry_date',
        'reference',
        'description',
        'total_debit',
        'total_credit',
        'status', // draft, posted, cancelled
        'posted_by',
        'posted_at',
        'created_by',
    ];

    protected $casts = [
        'entry_date' => 'date',
        'total_debit' => 'decimal:2',
        'total_credit' => 'decimal:2',
        'posted_at' => 'datetime',
    ];

    /**
     * المستأجر
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * منشئ القيد
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * مراجع القيد
     */
    public function poster(): BelongsTo
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    /**
     * بنود القيد
     */
    public function lines(): HasMany
    {
        return $this->hasMany(JournalEntryLine::class, 'journal_entry_id')->orderBy('id');
    }

    /**
     * Scope للقيود المراجعة
     */
    public function scopePosted($query)
    {
        return $query->where('status', 'posted');
    }

    /**
     * Scope للقيود المسودة
     */
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * التحقق من توازن القيد
     */
    public function isBalanced(): bool
    {
        return abs($this->total_debit - $this->total_credit) < 0.01;
    }

    /**
     * ترحيل القيد
     */
    public function post(): bool
    {
        if (!$this->isBalanced()) {
            return false;
        }

        if ($this->status === 'posted') {
            return false;
        }

        \DB::transaction(function () {
            $this->status = 'posted';
            $this->posted_by = auth()->id();
            $this->posted_at = now();
            $this->save();

            // تحديث أرصدة الحسابات
            foreach ($this->lines as $line) {
                $account = $line->account;
                if ($line->debit > 0) {
                    $account->current_balance += $line->debit;
                } else {
                    $account->current_balance -= $line->credit;
                }
                $account->save();
            }
        });

        return true;
    }

    /**
     * إلغاء ترحيل القيد
     */
    public function unpost(): bool
    {
        if ($this->status !== 'posted') {
            return false;
        }

        \DB::transaction(function () {
            $this->status = 'draft';
            $this->posted_by = null;
            $this->posted_at = null;
            $this->save();

            // عكس أرصدة الحسابات
            foreach ($this->lines as $line) {
                $account = $line->account;
                if ($line->debit > 0) {
                    $account->current_balance -= $line->debit;
                } else {
                    $account->current_balance += $line->credit;
                }
                $account->save();
            }
        });

        return true;
    }

    /**
     * توليد رقم القيد
     */
    public static function generateEntryNumber($tenantId): string
    {
        $count = static::where('tenant_id', $tenantId)
            ->whereYear('created_at', now()->year)
            ->count();
        
        return 'JE-' . now()->year . '-' . str_pad($count + 1, 6, '0', STR_PAD_LEFT);
    }
}

