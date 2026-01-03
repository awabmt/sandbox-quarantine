<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'name',
        'subdomain',
        'company_code',
        'email',
        'phone',
        'address',
        'city',
        'country',
        'tax_number',
        'cr_number',
        'logo',
        'status',
        'settings',
    ];

    protected $casts = [
        'settings' => 'array',
    ];

    /**
     * المستخدمين التابعين للحساب
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * الاشتراكات
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    /**
     * المدفوعات
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * مالك الحساب
     */
    public function owner()
    {
        return $this->users()->where('role', 'owner')->first();
    }

    /**
     * التحقق من الاشتراك في باقة معينة
     */
    public function isSubscribedTo(string $packageCode): bool
    {
        return $this->subscriptions()
            ->whereHas('package', fn($q) => $q->where('code', $packageCode))
            ->where('status', 'active')
            ->where('end_date', '>', now())
            ->exists();
    }

    /**
     * الحصول على الاشتراكات النشطة
     */
    public function activeSubscriptions()
    {
        return $this->subscriptions()
            ->where('status', 'active')
            ->where('end_date', '>', now());
    }

    /**
     * التحقق من أن الحساب نشط
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}



