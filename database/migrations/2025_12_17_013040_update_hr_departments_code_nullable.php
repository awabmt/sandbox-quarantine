<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if unique constraint on code exists before dropping
        $indexes = DB::select("SHOW INDEXES FROM hr_departments WHERE Column_name = 'code' AND Non_unique = 0");
        if (!empty($indexes)) {
            Schema::table('hr_departments', function (Blueprint $table) {
                // Drop the unique constraint on code (try different possible names)
                try {
                    $table->dropUnique(['code']);
                } catch (\Exception $e) {
                    // Try alternative index names
                    try {
                        $table->dropUnique('hr_departments_code_unique');
                    } catch (\Exception $e2) {
                        // Index might not exist, continue
                    }
                }
            });
        }

        Schema::table('hr_departments', function (Blueprint $table) {
            // Make code nullable
            $table->string('code')->nullable()->change();
            
            // Add unique constraint per tenant
            $table->unique(['tenant_id', 'code'], 'hr_departments_tenant_code_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hr_departments', function (Blueprint $table) {
            // Drop tenant-code unique constraint
            $table->dropUnique('hr_departments_tenant_code_unique');
        });

        Schema::table('hr_departments', function (Blueprint $table) {
            // Make code not nullable and unique
            $table->string('code')->nullable(false)->change();
            $table->unique('code');
        });
    }
};
