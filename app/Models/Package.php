<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'name',
        'name_en',
        'code',
        'description',
        'description_en',
        'price_monthly',
        'price_yearly',
        'icon',
        'color',
        'features',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'features' => 'array',
        'price_monthly' => 'decimal:2',
        'price_yearly' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * الاشتراكات لهذه الباقة
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    /**
     * الباقات النشطة فقط
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * ترتيب حسب الأولوية
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    /**
     * الحصول على السعر بناءً على دورة الفوترة
     */
    public function getPrice(string $cycle = 'monthly'): float
    {
        return $cycle === 'yearly' ? $this->price_yearly : $this->price_monthly;
    }

    /**
     * الاسم المحلي
     */
    public function getLocalizedNameAttribute(): string
    {
        return app()->getLocale() === 'ar' ? $this->name : ($this->name_en ?? $this->name);
    }

    /**
     * الوصف المحلي
     */
    public function getLocalizedDescriptionAttribute(): string
    {
        return app()->getLocale() === 'ar' ? $this->description : ($this->description_en ?? $this->description);
    }
}









