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
        'notes',
    ];

    protected $casts = [
        'opening_balance' => 'decimal:2',
        'current_balance' => 'decimal:2',
        'is_active' => 'boolean',
        'is_system' => 'boolean',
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
     * الحصول على إجمالي رصيد الحساب (مع الحسابات الفرعية)
     */
    public function getTotalBalanceAttribute(): float
    {
        $balance = $this->current_balance ?? 0;
        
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
     * الحصول على الحسابات في شكل شجرة
     */
    public static function getTree($tenantId)
    {
        $accounts = static::where('tenant_id', $tenantId)
            ->whereNull('parent_id')
            ->with(['children' => function ($query) {
                $query->orderBy('code');
                $query->with('children');
            }])
            ->orderBy('code')
            ->get();
        
        return $accounts;
    }
}

