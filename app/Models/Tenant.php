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
        'legal_name',
        'subdomain',
        'company_code',
        'email',
        'phone',
        'address',
        'city',
        'country',
        'tax_number',
        'vat_number',
        'cr_number',
        'logo',
        'status',
        'zatca_status',
        'zatca_csr_generated_at',
        'zatca_compliance_requested_at',
        'zatca_production_requested_at',
        'zatca_last_error_message',
        'settings',
    ];

    protected $casts = [
        'settings' => 'array',
        'zatca_csr_generated_at' => 'datetime',
        'zatca_compliance_requested_at' => 'datetime',
        'zatca_production_requested_at' => 'datetime',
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
     * أجهزة ZATCA (EGS) للشركة
     */
    public function zatcaDevices(): HasMany
    {
        return $this->hasMany(ZatcaDevice::class, 'tenant_id');
    }

    /**
     * هل الشركة مربوطة بـ ZATCA للإنتاج؟
     */
    public function isZatcaProduction(): bool
    {
        return $this->zatca_status === 'production';
    }

    /**
     * هل الشركة جاهزة لإصدار فواتير ZATCA (compliance في sandbox أو production)؟
     */
    public function isZatcaReadyForInvoicing(): bool
    {
        return in_array($this->zatca_status, ['compliance', 'production']);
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
            ->whereNotNull('end_date')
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
            ->whereNotNull('end_date')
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



