<?php

namespace App\Core\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait BelongsToTenant
{
    /**
     * Static cache for tenant_id per request/job lifecycle
     */
    private static ?string $cachedTenantId = null;
    private static bool $tenantIdResolved = false;

    /**
     * Resolve tenant_id from container (set by TenantMiddleware or TenantSession)
     * No DB queries; deterministic resolution from container only.
     */
    private static function resolveTenantId(): ?string
    {
        // Return cached value if already resolved in this request/job
        if (self::$tenantIdResolved) {
            return self::$cachedTenantId;
        }

        // Resolve from container (bound by TenantMiddleware or TenantSession)
        if (app()->bound('tenant') && isset(app('tenant')->id)) {
            self::$cachedTenantId = (string) app('tenant')->id;
            self::$tenantIdResolved = true;
            return self::$cachedTenantId;
        }

        // Fallback: check if tenant_id is bound directly (for Jobs/Commands via TenantSession)
        if (app()->bound('tenant_id')) {
            self::$cachedTenantId = (string) app('tenant_id');
            self::$tenantIdResolved = true;
            return self::$cachedTenantId;
        }

        // No tenant context available
        self::$tenantIdResolved = true;
        self::$cachedTenantId = null;
        return null;
    }

    public static function bootBelongsToTenant(): void
    {
        static::creating(function (Model $model) {
            $tid = self::resolveTenantId();
            if ($tid && empty($model->tenant_id)) {
                $model->tenant_id = $tid;
            }
        });

        static::addGlobalScope('tenant', function (Builder $query) {
            $tid = self::resolveTenantId();
            if ($tid) {
                $query->where($query->getModel()->getTable() . '.tenant_id', $tid);
            }
        });
    }

    /**
     * Clear cached tenant_id (for testing or explicit reset scenarios)
     */
    public static function clearTenantCache(): void
    {
        self::$cachedTenantId = null;
        self::$tenantIdResolved = false;
    }
}
