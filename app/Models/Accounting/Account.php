<?php

namespace App\Models\Accounting;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Account extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'accounting_accounts';

    protected $fillable = [
        'tenant_id',
        'code',
        'name_ar',
        'name_en',
        'parent_id',
        'account_type', // asset, liability, equity, revenue, expense
        'account_category', // current_asset, fixed_asset, current_liability, etc.
        'balance_type', // debit, credit
        'opening_balance',
        'current_balance',
        'is_active',
        'is_system',
        'is_postable',
        'is_customer_subaccount',
        'allow_negative_balance', // السماح بالرصيد السالب
        'notes',
    ];

    protected $casts = [
        'opening_balance' => 'decimal:2',
        'current_balance' => 'decimal:2',
        'is_active' => 'boolean',
        'is_system' => 'boolean',
        'is_postable' => 'boolean',
        'is_customer_subaccount' => 'boolean',
        'allow_negative_balance' => 'boolean',
    ];

    /**
     * الحساب الأب
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'parent_id');
    }

    /**
     * الحسابات الفرعية
     */
    public function children(): HasMany
    {
        return $this->hasMany(Account::class, 'parent_id')->orderBy('code');
    }

    /**
     * الحسابات الفرعية النشطة فقط
     */
    public function activeChildren(): HasMany
    {
        return $this->children()->where('is_active', true);
    }

    /**
     * بنود القيود اليومية
     */
    public function journalEntryLines(): HasMany
    {
        return $this->hasMany(JournalEntryLine::class, 'account_id');
    }

    /**
     * الحصول على الاسم حسب اللغة
     */
    public function getNameAttribute(): string
    {
        return app()->getLocale() === 'ar' ? $this->name_ar : $this->name_en;
    }

    /**
     * الحصول على المسار الكامل للحساب
     */
    public function getFullPathAttribute(): string
    {
        $path = [];
        $account = $this;
        
        while ($account) {
            array_unshift($path, $account->code . ' - ' . $account->name);
            $account = $account->parent;
        }
        
        return implode(' > ', $path);
    }

    /**
     * الحصول على رصيد الحساب من القيود المراجعة
     */
    public function getCalculatedBalanceAttribute(): float
    {
        // حساب الرصيد من القيود المراجعة (يدعم كلتا الحالتين: 'posted' و 'مراجع')
        $debit = $this->journalEntryLines()
            ->whereHas('journalEntry', function($q) {
                $q->where(function($subQ) {
                    $subQ->where('status', 'posted')
                         ->orWhere('status', 'مراجع');
                });
            })
            ->sum('debit');
        
        $credit = $this->journalEntryLines()
            ->whereHas('journalEntry', function($q) {
                $q->where(function($subQ) {
                    $subQ->where('status', 'posted')
                         ->orWhere('status', 'مراجع');
                });
            })
            ->sum('credit');
        
        // حساب الرصيد حسب نوع الحساب
        if ($this->balance_type === 'debit') {
            $balance = ($this->opening_balance ?? 0) + $debit - $credit;
        } else {
            $balance = ($this->opening_balance ?? 0) + $credit - $debit;
        }
        
        return $balance;
    }

    /**
     * الحصول على إجمالي رصيد الحساب (مع الحسابات الفرعية) من القيود المراجعة
     */
    public function getTotalBalanceAttribute(): float
    {
        $balance = $this->calculated_balance;
        
        foreach ($this->children as $child) {
            $balance += $child->total_balance;
        }
        
        return $balance;
    }

    /**
     * Scope للحسابات النشطة
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope للحسابات الرئيسية (بدون أب)
     */
    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Scope حسب نوع الحساب
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('account_type', $type);
    }

    /**
     * Scope حسب الفئة
     */
    public function scopeOfCategory($query, string $category)
    {
        return $query->where('account_category', $category);
    }

    /**
     * التحقق من إمكانية تعديل الحساب
     * @return array ['allowed' => bool, 'message' => string]
     */
    public function canBeEdited(): array
    {
        // الحسابات النظامية لا يمكن تعديلها
        if ($this->is_system) {
            return [
                'allowed' => false,
                'message' => app()->getLocale() === 'ar' 
                    ? 'لا يمكن تعديل الحسابات النظامية' 
                    : 'Cannot edit system accounts'
            ];
        }

        // التحقق من وجود قيود مراجعة على هذا الحساب
        $hasPostedTransactions = $this->journalEntryLines()
            ->whereHas('journalEntry', function($q) {
                $q->where(function($subQ) {
                    $subQ->where('status', 'posted')
                         ->orWhere('status', 'مراجع');
                });
            })
            ->exists();

        if ($hasPostedTransactions) {
            return [
                'allowed' => false,
                'message' => app()->getLocale() === 'ar' 
                    ? "الحساب '{$this->code} - {$this->name_ar}' لديه معاملات مرحّلة. يمكن تعديل الاسم والملاحظات فقط." 
                    : "Account '{$this->code} - {$this->name_en}' has posted transactions. Only name and notes can be edited."
            ];
        }

        return ['allowed' => true, 'message' => ''];
    }

    /**
     * التحقق من إمكانية حذف الحساب
     * @return array ['allowed' => bool, 'message' => string]
     */
    public function canBeDeleted(): array
    {
        // الحسابات النظامية لا يمكن حذفها
        if ($this->is_system) {
            return [
                'allowed' => false,
                'message' => app()->getLocale() === 'ar' 
                    ? 'لا يمكن حذف الحسابات النظامية' 
                    : 'Cannot delete system accounts'
            ];
        }

        // التحقق من وجود حسابات فرعية
        if ($this->children()->count() > 0) {
            return [
                'allowed' => false,
                'message' => app()->getLocale() === 'ar' 
                    ? 'لا يمكن حذف الحساب لأنه يحتوي على حسابات فرعية' 
                    : 'Cannot delete account with sub-accounts'
            ];
        }

        // التحقق من وجود أي قيود (مراجعة أو مسودة)
        if ($this->journalEntryLines()->exists()) {
            return [
                'allowed' => false,
                'message' => app()->getLocale() === 'ar' 
                    ? 'لا يمكن حذف الحساب لأنه يحتوي على معاملات. سيتم تعطيله بدلاً من حذفه.' 
                    : 'Cannot delete account with transactions. It will be deactivated instead.',
                'should_deactivate' => true
            ];
        }

        return ['allowed' => true, 'message' => ''];
    }

    /**
     * التحقق من إمكانية قبول رصيد جديد (منع الرصيد السالب)
     * سياسة النظام: إيقاف الرصيد السالب نهائياً - لا يمكن أن يكون رصيد أي حساب سالباً (أقل من صفر).
     * @param float $debitAmount المبلغ المدين
     * @param float $creditAmount المبلغ الدائن
     * @return array ['allowed' => bool, 'message' => string, 'projected_balance' => float]
     */
    public function canAcceptTransaction(float $debitAmount, float $creditAmount): array
    {
        // سياسة النظام: الرصيد السالب ممنوع. allow_negative_balance معطّل لجميع الحسابات.
        $allowNegative = $this->allow_negative_balance === true;
        
        // حساب الرصيد الحالي من القيود المراجعة
        $currentBalance = $this->calculated_balance;
        
        // حساب الرصيد المتوقع بعد العملية
        if ($this->balance_type === 'debit') {
            // الحسابات المدينة: الأصول والمصروفات
            // تزيد بالمدين وتنقص بالدائن
            $projectedBalance = $currentBalance + $debitAmount - $creditAmount;
        } else {
            // الحسابات الدائنة: الخصوم وحقوق الملكية والإيرادات
            // تزيد بالدائن وتنقص بالمدين
            $projectedBalance = $currentBalance + $creditAmount - $debitAmount;
        }

        // التحقق من الرصيد السالب - لا نسمح بأي رصيد سالب
        if ($projectedBalance < 0 && !$allowNegative) {
            $accountName = app()->getLocale() === 'ar' ? $this->name_ar : $this->name_en;
            $message = app()->getLocale() === 'ar'
                ? "⛔ لا يمكن إتمام العملية: الحساب '{$this->code} - {$accountName}' سيصبح رصيده سالباً (" . number_format($projectedBalance, 2) . " ر.س). الرصيد الحالي: " . number_format($currentBalance, 2) . " ر.س. يجب أن يكون رصيد الحساب صفر أو أكثر."
                : "⛔ Cannot complete transaction: Account '{$this->code} - {$accountName}' would have negative balance (" . number_format($projectedBalance, 2) . "). Current balance: " . number_format($currentBalance, 2) . ". Account balance must be zero or greater.";
            
            return [
                'allowed' => false,
                'message' => $message,
                'projected_balance' => $projectedBalance,
                'current_balance' => $currentBalance
            ];
        }

        return ['allowed' => true, 'message' => '', 'projected_balance' => $projectedBalance, 'current_balance' => $currentBalance];
    }

    /**
     * الحصول على الحسابات في شكل شجرة
     */
    public static function getTree($tenantId, $includeCustomerSubaccounts = false)
    {
        $loadActiveChildren = function ($query) use (&$loadActiveChildren, $includeCustomerSubaccounts) {
            $query->where('is_active', true);
            if (!$includeCustomerSubaccounts) {
                $query->where('is_customer_subaccount', false);
            }
            $query->orderBy('code');
            $query->with(['children' => $loadActiveChildren]);
        };
        $query = static::where('tenant_id', $tenantId)
            ->whereNull('parent_id')
            ->where('is_active', true);
        
        if (!$includeCustomerSubaccounts) {
            $query->where('is_customer_subaccount', false);
        }
        
        $accounts = $query->with(['children' => $loadActiveChildren])
            ->orderBy('code')
            ->get();
        
        return $accounts;
    }
}

