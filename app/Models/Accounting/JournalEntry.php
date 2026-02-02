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
        'source_type',
        'source_id',
        'total_debit',
        'total_credit',
        'status', // مسودة، مراجع، ملغى
        'posted_by',
        'posted_at',
        'created_by',
        'reversed_by', // القيد الذي عكس هذا القيد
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
     * القيد الأصلي الذي تم عكسه
     */
    public function reversedEntry(): BelongsTo
    {
        return $this->belongsTo(JournalEntry::class, 'reversed_by');
    }

    /**
     * القيود العكسية لهذا القيد
     */
    public function reversingEntries(): HasMany
    {
        return $this->hasMany(JournalEntry::class, 'reversed_by');
    }

    /**
     * Scope للقيود المراجعة
     */
    public function scopePosted($query)
    {
        return $query->where(function($q) {
            $q->where('status', 'مراجع')
              ->orWhere('status', 'posted');
        });
    }

    /**
     * Scope للقيود المسودة
     */
    public function scopeDraft($query)
    {
        return $query->where(function($q) {
            $q->where('status', 'مسودة')
              ->orWhere('status', 'draft');
        });
    }

    /**
     * التحقق من حالة القيد
     */
    public function isPosted(): bool
    {
        return in_array($this->status, ['مراجع', 'posted']);
    }

    public function isDraft(): bool
    {
        return in_array($this->status, ['مسودة', 'draft']);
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
     * @return array ['success' => bool, 'message' => string]
     */
    public function post(): array
    {
        if (!$this->isBalanced()) {
            return [
                'success' => false, 
                'message' => app()->getLocale() === 'ar' ? 'القيد غير متوازن' : 'Entry is not balanced'
            ];
        }

        if (in_array($this->status, ['مراجع', 'posted'])) {
            return [
                'success' => false, 
                'message' => app()->getLocale() === 'ar' ? 'القيد مرحّل بالفعل' : 'Entry is already posted'
            ];
        }

        // التحقق من الأرصدة السالبة لجميع الحسابات
        $negativeBalanceErrors = [];
        foreach ($this->lines as $line) {
            $account = $line->account;
            $check = $account->canAcceptTransaction($line->debit ?? 0, $line->credit ?? 0);
            if (!$check['allowed']) {
                $negativeBalanceErrors[] = $check['message'];
            }
        }

        if (!empty($negativeBalanceErrors)) {
            return [
                'success' => false,
                'message' => implode("\n", $negativeBalanceErrors)
            ];
        }

        \DB::transaction(function () {
            $this->status = 'مراجع';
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

        return ['success' => true, 'message' => ''];
    }

    /**
     * إنشاء قيد عكسي (بدلاً من إلغاء الترحيل)
     */
    public function reverse(): ?JournalEntry
    {
        if (!in_array($this->status, ['مراجع', 'posted'])) {
            return null;
        }

        // التحقق من وجود قيد عكسي مسبقاً
        if ($this->reversingEntries()->exists()) {
            return null;
        }

        return \DB::transaction(function () {
            $tenant = app('tenant');
            
            // إنشاء قيد عكسي جديد
            $reversedEntry = static::create([
                'tenant_id' => $this->tenant_id,
                'entry_number' => NumberSequence::getNextNumber($tenant->id, 'journal_entry', 'JE-'),
                'entry_date' => now()->toDateString(),
                'reference' => 'عكس: ' . $this->entry_number,
                'description' => 'قيد عكسي لـ: ' . ($this->description ?? $this->entry_number),
                'total_debit' => $this->total_credit, // عكس المدين والدائن
                'total_credit' => $this->total_debit,
                'status' => 'مراجع', // القيد العكسي يتم ترحيله مباشرة
                'created_by' => auth()->id(),
                'posted_by' => auth()->id(),
                'posted_at' => now(),
                'reversed_by' => $this->id, // ربط بالقيد الأصلي
            ]);

            // إنشاء بنود القيد العكسي
            foreach ($this->lines as $line) {
                JournalEntryLine::create([
                    'journal_entry_id' => $reversedEntry->id,
                    'account_id' => $line->account_id,
                    'debit' => $line->credit, // عكس المدين والدائن
                    'credit' => $line->debit,
                    'description' => 'عكس: ' . ($line->description ?? ''),
                    'reference' => $line->reference,
                ]);
            }

            // تحديث أرصدة الحسابات (عكس القيد الأصلي)
            foreach ($reversedEntry->lines as $line) {
                $account = $line->account;
                if ($line->debit > 0) {
                    $account->current_balance += $line->debit;
                } else {
                    $account->current_balance -= $line->credit;
                }
                $account->save();
            }

            return $reversedEntry;
        });
    }

    /**
     * توليد رقم القيد (باستخدام NumberSequence)
     */
    public static function generateEntryNumber($tenantId): string
    {
        return NumberSequence::getNextNumber($tenantId, 'journal_entry', 'JE-');
    }
}

