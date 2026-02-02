<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'tenant_id',
        'role',
        'phone',
        'job_title',
        'avatar',
        'is_active',
        'token_version',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'token_version',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    /**
     * الحساب التابع له
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * هل هو مالك الحساب
     */
    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    /**
     * هل هو مدير
     */
    public function isAdmin(): bool
    {
        return in_array($this->role, ['owner', 'admin']);
    }

    /**
     * هل هو مستخدم نشط
     */
    public function isActive(): bool
    {
        return $this->is_active;
    }

    /**
     * تحديث آخر تسجيل دخول
     */
    public function updateLastLogin(): void
    {
        $this->last_login_at = now();
        $this->save();
    }

    /**
     * زيادة إصدار التوكن (إلغاء جميع الجلسات)
     */
    public function incrementTokenVersion(): void
    {
        $this->token_version++;
        $this->save();
    }

    /**
     * البرامج المسموح بها للمستخدم
     */
    public function modules()
    {
        return $this->hasMany(UserModule::class);
    }

    /**
     * التحقق من الصلاحية للباقة
     */
    public function canAccessPackage(string $packageCode): bool
    {
        if (!$this->tenant) {
            return false;
        }
        
        // المالك له صلاحية كاملة إذا كان هناك اشتراك نشط
        if ($this->isOwner()) {
            return $this->tenant->isSubscribedTo($packageCode);
        }

        // المدير له صلاحية كاملة أيضاً
        if ($this->isAdmin()) {
            return $this->tenant->isSubscribedTo($packageCode);
        }

        // المستخدمين الآخرين: التحقق من البرامج المخصصة لهم
        return $this->modules()
            ->whereHas('package', fn($q) => $q->where('code', $packageCode))
            ->where('is_active', true)
            ->exists();
    }

    /**
     * الحصول على صلاحيات المستخدم في برنامج معين
     */
    public function getModulePermissions(string $packageCode): array
    {
        if ($this->isOwner()) {
            return ['read', 'create', 'update', 'delete'];
        }

        $module = $this->modules()
            ->whereHas('package', fn($q) => $q->where('code', $packageCode))
            ->where('is_active', true)
            ->first();

        return $module?->permissions ?? [];
    }

    /**
     * التحقق من صلاحية معينة في برنامج
     */
    public function canPerform(string $packageCode, string $permission): bool
    {
        if ($this->isOwner()) {
            return true;
        }

        return in_array($permission, $this->getModulePermissions($packageCode));
    }

    /**
     * الحصول على الحرف الأول من الاسم
     */
    public function getInitialsAttribute(): string
    {
        $words = explode(' ', $this->name);
        $initials = '';
        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= mb_substr($word, 0, 1);
        }
        return $initials;
    }
}
