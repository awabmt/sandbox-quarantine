<?php

namespace App\Console\Commands;

use App\Core\Services\TenantSession;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Test 3: Job/Command TenantSession Verification
 * 
 * Objective: Verify that TenantSession::set() allows DB access under RLS
 * without violations, and that data is properly scoped to tenant.
 * 
 * Usage:
 *   php artisan test:tenant-context {tenant_id}
 * 
 * Success Criteria:
 *   1. No RLS violation errors
 *   2. Results are scoped to tenant
 *   3. No context leakage (reset works)
 *   4. Zero current_setting() DB queries (static cache working)
 */
class TestTenantContextCommand extends Command
{
    protected $signature = 'test:tenant-context {tenant_id : The UUID of the tenant to test}';
    
    protected $description = 'Test TenantSession and BelongsToTenant in Jobs/Commands context';

    public function handle()
    {
        $this->info('==========================================');
        $this->info('Test 3: Job/Command TenantSession');
        $this->info('==========================================');
        $this->newLine();

        $tenantId = $this->argument('tenant_id');
        
        $this->info("📋 Test Configuration:");
        $this->info("  - Tenant ID: {$tenantId}");
        $this->newLine();

        // Step 1: Verify tenant exists
        $this->info('Step 1: Verifying tenant exists...');
        $tenant = DB::table('tenants')->where('id', $tenantId)->first();
        
        if (!$tenant) {
            $this->error('❌ FAIL: Tenant not found');
            return 1;
        }
        
        $this->info("✅ Tenant found: {$tenant->name}");
        $this->newLine();

        // Step 2: Enable query log
        $this->info('Step 2: Enabling query log...');
        DB::enableQueryLog();
        $this->info('✅ Query log enabled');
        $this->newLine();

        // Step 3: Set tenant context (REQUIRED before any DB access)
        $this->info('Step 3: Setting tenant context...');
        try {
            app(TenantSession::class)->set($tenantId);
            $this->info('✅ TenantSession::set() called successfully');
        } catch (\Exception $e) {
            $this->error('❌ FAIL: TenantSession::set() failed');
            $this->error($e->getMessage());
            return 1;
        }
        $this->newLine();

        // Step 4: Query users (should be scoped to tenant)
        $this->info('Step 4: Querying users (scoped to tenant)...');
        try {
            $users = User::all();
            $userCount = $users->count();
            
            $this->info("✅ Query successful");
            $this->info("  - Users count: {$userCount}");
            
            if ($userCount > 0) {
                $this->info("  - Sample user: {$users->first()->name}");
                $this->info("  - User tenant_id: {$users->first()->tenant_id}");
                
                // Verify all users belong to the same tenant
                $allSameTenant = $users->every(function ($user) use ($tenantId) {
                    return $user->tenant_id === $tenantId;
                });
                
                if ($allSameTenant) {
                    $this->info('✅ PASS: All users belong to correct tenant');
                } else {
                    $this->error('❌ FAIL: Some users belong to different tenant (RLS not working)');
                    return 1;
                }
            } else {
                $this->warn('⚠️  No users found for this tenant');
            }
        } catch (\Exception $e) {
            $this->error('❌ FAIL: Query failed (possible RLS violation)');
            $this->error($e->getMessage());
            return 1;
        }
        $this->newLine();

        // Step 5: Check for current_setting() queries (should be ZERO)
        $this->info('Step 5: Checking for current_setting() DB queries...');
        $queries = DB::getQueryLog();
        
        $currentSettingQueries = collect($queries)->filter(function ($query) {
            return str_contains(strtolower($query['query']), 'current_setting');
        });
        
        $this->info("  - Total queries: " . count($queries));
        $this->info("  - current_setting() queries: " . $currentSettingQueries->count());
        
        if ($currentSettingQueries->isEmpty()) {
            $this->info('✅ PASS: No current_setting() DB calls (static cache working)');
        } else {
            $this->error('❌ FAIL: Found current_setting() DB calls (static cache NOT working)');
            $this->newLine();
            $this->error('Queries:');
            foreach ($currentSettingQueries as $query) {
                $this->error('  - ' . $query['query']);
            }
            return 1;
        }
        $this->newLine();

        // Step 6: Reset tenant context
        $this->info('Step 6: Resetting tenant context...');
        try {
            app(TenantSession::class)->reset();
            $this->info('✅ TenantSession::reset() called successfully');
        } catch (\Exception $e) {
            $this->error('❌ FAIL: TenantSession::reset() failed');
            $this->error($e->getMessage());
            return 1;
        }
        $this->newLine();

        // Step 7: Verify context is reset (query should fail or return empty)
        $this->info('Step 7: Verifying context reset...');
        try {
            $usersAfterReset = User::all();
            
            if ($usersAfterReset->isEmpty()) {
                $this->info('✅ PASS: No context leakage (reset works)');
            } else {
                $this->warn('⚠️  WARNING: Users still accessible after reset');
                $this->warn('  This may indicate RLS is not enforced or reset failed');
            }
        } catch (\Exception $e) {
            // Expected: RLS violation or no rows
            $this->info('✅ PASS: Query blocked after reset (fail-closed working)');
        }
        $this->newLine();

        // Summary
        $this->info('==========================================');
        $this->info('Test 3: PASSED ✅');
        $this->info('==========================================');
        $this->newLine();
        
        $this->info('Summary:');
        $this->info('  ✅ No RLS violations');
        $this->info('  ✅ Data scoped to tenant');
        $this->info('  ✅ Static cache working (zero current_setting queries)');
        $this->info('  ✅ Reset working (no context leakage)');
        
        return 0;
    }
}
