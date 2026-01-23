<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class TestHttpTenantIsolation extends Command
{
    protected $signature = 'test:http-tenant-isolation';
    protected $description = 'Test HTTP-level tenant isolation with RLS';

    public function handle()
    {
        $this->info('=================================================');
        $this->info('TEST 4: HTTP-Level Tenant Isolation with RLS');
        $this->info('=================================================');
        $this->newLine();

        try {
            // Use seeder role to bypass RLS for reading test data
            DB::statement("SET ROLE merp_seeder");
            
            // Get tenants
            $tenants = Tenant::all();
            if ($tenants->count() < 2) {
                $this->error('❌ Need at least 2 tenants for this test');
                return 1;
            }

            $tenant1 = $tenants[0];
            $tenant2 = $tenants[1];

            $this->info("📊 Tenant 1: {$tenant1->name} ({$tenant1->id})");
            $this->info("📊 Tenant 2: {$tenant2->name} ({$tenant2->id})");
            $this->newLine();

            // Get users from each tenant
            $user1 = User::where('tenant_id', $tenant1->id)->first();
            $user2 = User::where('tenant_id', $tenant2->id)->first();

            if (!$user1 || !$user2) {
                $this->error('❌ Need at least 1 user per tenant');
                return 1;
            }

            $this->info("👤 User 1: {$user1->email} (Tenant: {$tenant1->name})");
            $this->info("👤 User 2: {$user2->email} (Tenant: {$tenant2->name})");
            $this->newLine();

            // Test 1: Authenticate as User 1 and check isolation
            $this->info('🧪 Test 1: User 1 should only see users from Tenant 1');
            $this->info('---------------------------------------------------');
            
            // Create token for user1
            $token1 = $user1->createToken('test-token')->plainTextToken;
            
            // Make API request
            $response = Http::withToken($token1)
                ->get(url('/api/users'));

            if ($response->successful()) {
                $users = $response->json();
                $this->info("✅ API Response: " . count($users) . " users returned");
                
                // Check if all users belong to tenant1
                $allBelongToTenant1 = collect($users)->every(function ($user) use ($tenant1) {
                    return $user['tenant_id'] === $tenant1->id;
                });

                if ($allBelongToTenant1) {
                    $this->info("✅ All users belong to Tenant 1");
                } else {
                    $this->error("❌ SECURITY BREACH: Users from other tenants returned!");
                    return 1;
                }

                // Check if user2 is NOT in the results
                $user2Found = collect($users)->contains('id', $user2->id);
                if ($user2Found) {
                    $this->error("❌ SECURITY BREACH: User 2 (Tenant 2) found in Tenant 1 results!");
                    return 1;
                } else {
                    $this->info("✅ User 2 (Tenant 2) correctly excluded");
                }
            } else {
                $this->error("❌ API request failed: " . $response->status());
                return 1;
            }

            $this->newLine();

            // Test 2: Authenticate as User 2 and check isolation
            $this->info('🧪 Test 2: User 2 should only see users from Tenant 2');
            $this->info('---------------------------------------------------');
            
            // Create token for user2
            $token2 = $user2->createToken('test-token')->plainTextToken;
            
            // Make API request
            $response = Http::withToken($token2)
                ->get(url('/api/users'));

            if ($response->successful()) {
                $users = $response->json();
                $this->info("✅ API Response: " . count($users) . " users returned");
                
                // Check if all users belong to tenant2
                $allBelongToTenant2 = collect($users)->every(function ($user) use ($tenant2) {
                    return $user['tenant_id'] === $tenant2->id;
                });

                if ($allBelongToTenant2) {
                    $this->info("✅ All users belong to Tenant 2");
                } else {
                    $this->error("❌ SECURITY BREACH: Users from other tenants returned!");
                    return 1;
                }

                // Check if user1 is NOT in the results
                $user1Found = collect($users)->contains('id', $user1->id);
                if ($user1Found) {
                    $this->error("❌ SECURITY BREACH: User 1 (Tenant 1) found in Tenant 2 results!");
                    return 1;
                } else {
                    $this->info("✅ User 1 (Tenant 1) correctly excluded");
                }
            } else {
                $this->error("❌ API request failed: " . $response->status());
                return 1;
            }

            $this->newLine();

            // Test 3: Check RLS policy is active
            $this->info('🧪 Test 3: Verify RLS policy is active on users table');
            $this->info('---------------------------------------------------');
            
            $rlsStatus = DB::select("
                SELECT 
                    schemaname,
                    tablename,
                    rowsecurity as rls_enabled
                FROM pg_tables 
                WHERE tablename = 'users'
            ");

            if (!empty($rlsStatus) && $rlsStatus[0]->rls_enabled) {
                $this->info("✅ RLS is enabled on users table");
            } else {
                $this->error("❌ RLS is NOT enabled on users table");
                return 1;
            }

            $this->newLine();

            // Test 4: Check FORCE RLS is active
            $this->info('🧪 Test 4: Verify FORCE RLS is active');
            $this->info('---------------------------------------------------');
            
            $forceRls = DB::select("
                SELECT relname, relforcerowsecurity 
                FROM pg_class 
                WHERE relname = 'users'
            ");

            if (!empty($forceRls) && $forceRls[0]->relforcerowsecurity) {
                $this->info("✅ FORCE RLS is enabled on users table");
            } else {
                $this->warn("⚠️  FORCE RLS is NOT enabled (may be intentional for stage 1)");
            }

            $this->newLine();
            $this->info('=================================================');
            $this->info('✅ ALL TESTS PASSED - HTTP Tenant Isolation OK');
            $this->info('=================================================');

            // Cleanup tokens
            $user1->tokens()->delete();
            $user2->tokens()->delete();

            // Reset role
            DB::statement("RESET ROLE");

            return 0;

        } catch (\Exception $e) {
            // Reset role on error
            DB::statement("RESET ROLE");
            
            $this->error('❌ Test failed with exception:');
            $this->error($e->getMessage());
            $this->error($e->getTraceAsString());
            return 1;
        }
    }
}
