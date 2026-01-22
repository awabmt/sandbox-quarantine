<?php

namespace App\Core\Services;

use Illuminate\Support\Facades\DB;

class TenantSession
{
    /**
     * تعيين سياق المستأجر للـ Jobs/Commands
     * Binds tenant_id into container for BelongsToTenant deterministic resolution
     */
    public function set(string $tenantId): void
    {
        // Bind tenant_id into container for BelongsToTenant
        app()->instance('tenant_id', $tenantId);

        // Set PostgreSQL session variable for RLS
        if (config('database.default') === 'pgsql') {
            DB::statement("SELECT set_config('app.tenant_id', ?, false)", [$tenantId]);
        }
    }

    /**
     * إزالة سياق المستأجر (يُستخدم في finally block)
     * Clears tenant_id from container and resets PostgreSQL session variable
     */
    public function reset(): void
    {
        // Remove tenant_id from container
        app()->forgetInstance('tenant_id');

        // Reset PostgreSQL session variable
        if (config('database.default') === 'pgsql') {
            try {
                DB::statement("RESET app.tenant_id");
            } catch (\Exception $e) {
                // Log warning but do not throw (defensive reset)
                \Log::warning('[CorePlatform][TenantSession] Failed to RESET app.tenant_id', [
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }
}
