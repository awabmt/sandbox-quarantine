<?php

namespace App\Domain\Accounting\Services;

use App\Models\AccountRoleMapping;
use App\Models\Accounting\Account;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;

class AccountRoleService
{
    /** Message when a role mapping is missing (used by UI and logs). */
    public const MESSAGE_MISSING_MAPPING = 'Missing mapping for %s. Go to Accounting → Settings → Account Mapping.';

    /**
     * Get mapped account_id for a role.
     *
     * @throws ValidationException when mapping is missing (clear message + settings link)
     */
    public function getAccountId(string $tenantId, string $role): string
    {
        $cacheKey = "account_role:{$tenantId}:{$role}";

        $accountId = Cache::remember($cacheKey, 3600, function () use ($tenantId, $role) {
            $mapping = AccountRoleMapping::where('tenant_id', $tenantId)
                ->where('role', $role)
                ->first();

            return $mapping?->account_id;
        });

        if (!$accountId) {
            $message = sprintf(self::MESSAGE_MISSING_MAPPING, $role);
            $settingsUrl = url('/accounting/settings/account-mapping');
            if (app()->getLocale() === 'ar') {
                $message = "ربط الحساب غير محدد لدور: {$role}. انتقل إلى المحاسبة → الإعدادات → ربط الحسابات.";
            }
            throw ValidationException::withMessages([
                'account_mapping' => [$message . ' ' . $settingsUrl],
            ]);
        }

        return $accountId;
    }

    /**
     * Set account for a role. Validates account belongs to tenant.
     */
    public function setRole(string $tenantId, string $role, string $accountId): void
    {
        $this->setAccountRole($tenantId, $role, $accountId);
    }

    /**
     * تعيين حساب لـ role (alias: setRole)
     */
    public function setAccountRole(string $tenantId, string $role, string $accountId): void
    {
        // التحقق من أن الحساب موجود ويخص نفس الشركة
        $account = Account::where('id', $accountId)
            ->where('tenant_id', $tenantId)
            ->firstOrFail();

        // التحقق من نوع الحساب المطلوب
        $roleInfo = AccountRoleMapping::getAvailableRoles()[$role] ?? null;
        if ($roleInfo && isset($roleInfo['required_type'])) {
            if ($account->account_type !== $roleInfo['required_type']) {
                throw new \InvalidArgumentException(
                    app()->getLocale() === 'ar'
                        ? "نوع الحساب غير مناسب. يجب أن يكون من نوع: {$roleInfo['required_type']}"
                        : "Invalid account type. Must be: {$roleInfo['required_type']}"
                );
            }
        }

        // التحقق من أن الحساب postable (للإيرادات والضريبة)
        if (in_array($role, [AccountRoleMapping::ROLE_SALES_REVENUE, AccountRoleMapping::ROLE_VAT_PAYABLE])) {
            if (!$account->is_postable) {
                throw new \InvalidArgumentException(
                    app()->getLocale() === 'ar'
                        ? 'الحساب المختار غير قابل للترحيل. اختر حساباً قابلاً للترحيل.'
                        : 'Selected account is not postable. Choose a postable account.'
                );
            }
        }

        AccountRoleMapping::updateOrCreate(
            ['tenant_id' => $tenantId, 'role' => $role],
            ['account_id' => $accountId]
        );

        // مسح الكاش
        Cache::forget("account_role:{$tenantId}:{$role}");
    }

    /**
     * Ensure all required roles (AR_CONTROL, SALES_REVENUE, VAT_PAYABLE) exist.
     *
     * @throws ValidationException when any role is missing
     */
    public function ensureRequiredRoles(string $tenantId): void
    {
        $requiredRoles = [
            AccountRoleMapping::ROLE_AR_CONTROL,
            AccountRoleMapping::ROLE_SALES_REVENUE,
            AccountRoleMapping::ROLE_VAT_PAYABLE,
        ];

        foreach ($requiredRoles as $role) {
            $this->getAccountId($tenantId, $role);
        }
    }

    /**
     * الحصول على جميع الأدوار المحددة لشركة
     */
    public function getAllMappings(string $tenantId): array
    {
        $mappings = AccountRoleMapping::where('tenant_id', $tenantId)
            ->with('account')
            ->get()
            ->keyBy('role');

        $result = [];
        foreach (AccountRoleMapping::getAvailableRoles() as $role => $info) {
            $result[$role] = [
                'info' => $info,
                'mapping' => $mappings->get($role),
            ];
        }

        return $result;
    }

    /**
     * Check if all required role mappings are configured.
     */
    public function isFullyConfigured(string $tenantId): bool
    {
        try {
            $this->ensureRequiredRoles($tenantId);
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }
}
