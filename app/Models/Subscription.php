<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subscription extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'tenant_id',
        'package_id',
        'billing_cycle',
        'price',
        'status',
        'start_date',
        'end_date',
        'cancelled_at',
        'payment_method',
        'transaction_id',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    /**
     * الحساب المالك
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * الباقة
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    /**
     * المدفوعات
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * الاشتراكات النشطة
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active')
            ->where('end_date', '>', now());
    }

    /**
     * هل الاشتراك نشط
     */
    public function isActive(): bool
    {
        if (!$this->end_date) {
            return false;
        }
        return $this->status === 'active' && $this->end_date > now();
    }

    /**
     * هل الاشتراك منتهي
     */
    public function isExpired(): bool
    {
        return $this->end_date <= now();
    }

    /**
     * الأيام المتبقية
     */
    public function daysRemaining(): int
    {
        if (!$this->end_date) {
            return 0;
        }
        
        if ($this->end_date <= now()) {
            return 0;
        }
        
        try {
            return now()->diffInDays($this->end_date);
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * تجديد الاشتراك
     */
    public function renew(): void
    {
        $this->start_date = now();
        $this->end_date = $this->billing_cycle === 'yearly' 
            ? now()->addYear() 
            : now()->addMonth();
        $this->status = 'active';
        $this->save();
    }

    /**
     * إلغاء الاشتراك
     */
    public function cancel(): void
    {
        $this->status = 'cancelled';
        $this->cancelled_at = now();
        $this->save();
    }
}









