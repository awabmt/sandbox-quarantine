<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Stage 1: Enable RLS and create tenant isolation policies
     * Stage 2: Force RLS (cannot be bypassed even by table owner)
     */
    public function up(): void
    {
        // RLS (Row Level Security) is PostgreSQL-only feature
        // Skip this migration if using MySQL/MariaDB
        if (DB::getDriverName() !== 'pgsql') {
            \Log::info('[CorePlatform][RLS] Skipping RLS setup - not using PostgreSQL', [
                'driver' => DB::getDriverName(),
            ]);
            return;
        }

        // Enable pgcrypto extension
        DB::statement('CREATE EXTENSION IF NOT EXISTS pgcrypto');

        // List of tables to apply RLS
        $tables = [
            'users',
            'subscriptions',
            'payments',
            'hr_departments',
            'hr_candidates',
            'hr_positions',
            'hr_job_offers',
            'audit_logs',
            'attachments',
        ];

        // Gate: Verify tenant_id exists in all target tables
        foreach ($tables as $table) {
            $exists = DB::select("
                SELECT 1 
                FROM information_schema.columns 
                WHERE table_schema = 'public' 
                  AND table_name = ? 
                  AND column_name = 'tenant_id'
                  AND udt_name = 'uuid'
            ", [$table]);

            if (empty($exists)) {
                throw new \Exception("GATE FAILED: Table {$table} does not have tenant_id UUID column. Aborting RLS setup.");
            }
        }

        // Stage 1: Enable RLS and create policies
        foreach ($tables as $table) {
            // Enable RLS
            DB::statement("ALTER TABLE public.{$table} ENABLE ROW LEVEL SECURITY");

            // Drop existing policy if exists
            DB::statement("DROP POLICY IF EXISTS tenant_isolation_policy ON public.{$table}");

            // Create tenant isolation policy (FAIL-CLOSED: no rows without tenant context)
            DB::statement("
                CREATE POLICY tenant_isolation_policy ON public.{$table}
                FOR ALL
                USING (
                    current_setting('app.tenant_id', true) IS NOT NULL
                    AND current_setting('app.tenant_id', true) <> ''
                    AND tenant_id = current_setting('app.tenant_id', true)::uuid
                )
                WITH CHECK (
                    current_setting('app.tenant_id', true) IS NOT NULL
                    AND current_setting('app.tenant_id', true) <> ''
                    AND tenant_id = current_setting('app.tenant_id', true)::uuid
                )
            ");
        }

        // Stage 2: Force RLS (cannot be bypassed)
        foreach ($tables as $table) {
            DB::statement("ALTER TABLE public.{$table} FORCE ROW LEVEL SECURITY");
        }

        // Log success
        \Log::info('[CorePlatform][RLS] Successfully enabled and forced RLS on all core tables', [
            'tables' => $tables,
            'timestamp' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // RLS (Row Level Security) is PostgreSQL-only feature
        // Skip this migration if using MySQL/MariaDB
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        $tables = [
            'users',
            'subscriptions',
            'payments',
            'hr_departments',
            'hr_candidates',
            'hr_positions',
            'hr_job_offers',
            'audit_logs',
            'attachments',
        ];

        foreach ($tables as $table) {
            // Drop policy
            DB::statement("DROP POLICY IF EXISTS tenant_isolation_policy ON public.{$table}");

            // Disable FORCE RLS
            DB::statement("ALTER TABLE public.{$table} NO FORCE ROW LEVEL SECURITY");

            // Disable RLS
            DB::statement("ALTER TABLE public.{$table} DISABLE ROW LEVEL SECURITY");
        }

        \Log::info('[CorePlatform][RLS] Successfully disabled RLS on all core tables', [
            'tables' => $tables,
            'timestamp' => now(),
        ]);
    }
};
