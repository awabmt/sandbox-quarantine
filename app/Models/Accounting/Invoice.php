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

class Invoice extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'accounting_invoices';

    protected $fillable = [
        'tenant_id',
        'customer_id',
        'invoice_number',
        'invoice_date',
        'due_date',
        'invoice_type',
        'status',
        'customer_name',
        'customer_tax_number',
        'customer_address',
        'customer_phone',
        'customer_email',
        'seller_name',
        'seller_tax_number',
        'seller_address',
        'subtotal',
        'vat_rate',
        'vat_amount',
        'discount_amount',
        'total',
        'currency',
        'zatca_xml',
        'zatca_qr_code',
        'zatca_uuid',
        'zatca_submitted_at',
        'zatca_status',
        'revenue_account_id',
        'vat_account_id',
        'receivable_account_id',
        'journal_entry_id',
        'created_by',
        'issued_by',
        'reviewed_by',
        'issued_at',
        'reviewed_at',
        'notes',
        'internal_notes',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'due_date' => 'date',
        'subtotal' => 'decimal:2',
        'vat_rate' => 'decimal:2',
        'vat_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total' => 'decimal:2',
        'zatca_submitted_at' => 'datetime',
        'issued_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    /**
     * المستأجر
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Customer::class);
    }

    /**
     * بنود الفاتورة
     */
    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class)->orderBy('line_number');
    }

    /**
     * حساب الإيرادات
     */
    public function revenueAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'revenue_account_id');
    }

    /**
     * حساب ضريبة القيمة المضافة
     */
    public function vatAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'vat_account_id');
    }

    /**
     * حساب العملاء
     */
    public function receivableAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'receivable_account_id');
    }

    /**
     * القيد المحاسبي
     */
    public function journalEntry(): BelongsTo
    {
        return $this->belongsTo(JournalEntry::class);
    }

    /**
     * منشئ الفاتورة
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * مصدر الفاتورة
     */
    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    /**
     * مراجع الفاتورة
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Scope للفواتير الصادرة
     */
    public function scopeIssued($query)
    {
        return $query->where(function($q) {
            $q->where('status', 'صادرة')
              ->orWhere('status', 'issued');
        });
    }

    /**
     * Scope للفواتير المسودة
     */
    public function scopeDraft($query)
    {
        return $query->where(function($q) {
            $q->where('status', 'مسودة')
              ->orWhere('status', 'draft');
        });
    }

    /**
     * التحقق من إمكانية الحذف
     */
    public function canBeDeleted(): bool
    {
        return in_array($this->status, ['مسودة', 'draft']);
    }

    /**
     * إصدار الفاتورة وإنشاء القيد المحاسبي
     * @return array ['success' => bool, 'message' => string]
     */
    public function issue(): array
    {
        if (!in_array($this->status, ['مسودة', 'draft'])) {
            return [
                'success' => false,
                'message' => app()->getLocale() === 'ar' ? 'الفاتورة ليست في حالة مسودة' : 'Invoice is not in draft status'
            ];
        }

        // التحقق من وجود الحسابات المطلوبة
        if (!$this->receivable_account_id || !$this->revenue_account_id) {
            return [
                'success' => false,
                'message' => app()->getLocale() === 'ar' ? 'يجب تحديد حسابات العملاء والإيرادات' : 'Receivable and Revenue accounts must be set'
            ];
        }

        // التحقق من الأرصدة السالبة
        $receivableAccount = Account::find($this->receivable_account_id);
        $revenueAccount = Account::find($this->revenue_account_id);

        if ($receivableAccount) {
            $check = $receivableAccount->canAcceptTransaction($this->total, 0);
            if (!$check['allowed']) {
                return ['success' => false, 'message' => $check['message']];
            }
        }

        if ($revenueAccount) {
            $check = $revenueAccount->canAcceptTransaction(0, $this->subtotal - $this->discount_amount);
            if (!$check['allowed']) {
                return ['success' => false, 'message' => $check['message']];
            }
        }

        if ($this->vat_account_id && $this->vat_amount > 0) {
            $vatAccount = Account::find($this->vat_account_id);
            if ($vatAccount) {
                $check = $vatAccount->canAcceptTransaction(0, $this->vat_amount);
                if (!$check['allowed']) {
                    return ['success' => false, 'message' => $check['message']];
                }
            }
        }

        return \DB::transaction(function () {
            // إنشاء القيد المحاسبي التلقائي
            $journalEntry = $this->createJournalEntry();
            
            if ($journalEntry) {
                $this->journal_entry_id = $journalEntry->id;
            }

            $this->status = 'صادرة';
            $this->issued_by = auth()->id();
            $this->issued_at = now();
            $this->save();
            
            return ['success' => true, 'message' => ''];
        });
    }

    /**
     * إنشاء القيد المحاسبي التلقائي للفاتورة
     * قيد المبيعات:
     * - مدين: حساب العملاء (الذمم المدينة) بإجمالي الفاتورة
     * - دائن: حساب الإيرادات بالمبلغ الصافي
     * - دائن: حساب ضريبة القيمة المضافة بمبلغ الضريبة
     */
    public function createJournalEntry(): ?JournalEntry
    {
        // التحقق من وجود الحسابات المطلوبة
        if (!$this->receivable_account_id || !$this->revenue_account_id) {
            return null;
        }

        $entry = JournalEntry::create([
            'tenant_id' => $this->tenant_id,
            'entry_number' => NumberSequence::getNextNumber($this->tenant_id, 'journal_entry', 'JE-'),
            'entry_date' => $this->invoice_date,
            'reference' => $this->invoice_number,
            'description' => app()->getLocale() === 'ar' 
                ? 'قيد فاتورة مبيعات رقم: ' . $this->invoice_number . ' - العميل: ' . $this->customer_name
                : 'Sales Invoice Entry #: ' . $this->invoice_number . ' - Customer: ' . $this->customer_name,
            'total_debit' => $this->total,
            'total_credit' => $this->total,
            'status' => 'مراجع', // القيد يُرحّل تلقائياً
            'created_by' => auth()->id(),
            'posted_by' => auth()->id(),
            'posted_at' => now(),
        ]);

        // مدين: حساب العملاء (الذمم المدينة)
        JournalEntryLine::create([
            'journal_entry_id' => $entry->id,
            'account_id' => $this->receivable_account_id,
            'debit' => $this->total,
            'credit' => 0,
            'description' => app()->getLocale() === 'ar' 
                ? 'ذمم مدينة من فاتورة: ' . $this->invoice_number
                : 'Receivable from Invoice: ' . $this->invoice_number,
        ]);

        // دائن: حساب الإيرادات (المبلغ الصافي قبل الضريبة)
        JournalEntryLine::create([
            'journal_entry_id' => $entry->id,
            'account_id' => $this->revenue_account_id,
            'debit' => 0,
            'credit' => $this->subtotal - $this->discount_amount,
            'description' => app()->getLocale() === 'ar' 
                ? 'إيرادات مبيعات من فاتورة: ' . $this->invoice_number
                : 'Sales Revenue from Invoice: ' . $this->invoice_number,
        ]);

        // دائن: حساب ضريبة القيمة المضافة (إن وجدت)
        if ($this->vat_amount > 0 && $this->vat_account_id) {
            JournalEntryLine::create([
                'journal_entry_id' => $entry->id,
                'account_id' => $this->vat_account_id,
                'debit' => 0,
                'credit' => $this->vat_amount,
                'description' => app()->getLocale() === 'ar' 
                    ? 'ضريبة القيمة المضافة من فاتورة: ' . $this->invoice_number
                    : 'VAT from Invoice: ' . $this->invoice_number,
            ]);
        }

        return $entry;
    }

    /**
     * حساب المجاميع من البنود
     */
    public function calculateTotals(): void
    {
        $subtotal = $this->items->sum(function ($item) {
            return $item->quantity * $item->unit_price;
        });

        $this->subtotal = $subtotal;
        $this->vat_amount = ($subtotal - $this->discount_amount) * ($this->vat_rate / 100);
        $this->total = $subtotal - $this->discount_amount + $this->vat_amount;
    }

    /**
     * توليد رقم فاتورة
     */
    public static function generateInvoiceNumber($tenantId): string
    {
        $sequence = NumberSequence::getNextNumber($tenantId, 'invoice', 'INV-');
        return $sequence;
    }
}
