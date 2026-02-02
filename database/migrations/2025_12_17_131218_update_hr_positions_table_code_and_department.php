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
        $indexes = DB::select("SHOW INDEXES FROM hr_positions WHERE Column_name = 'code' AND Non_unique = 0");
        Schema::table('hr_positions', function (Blueprint $table) use ($indexes) {
            // Drop existing unique constraint on code if exists
            if (!empty($indexes)) {
                try {
                    $table->dropUnique(['code']);
                } catch (\Exception $e) {
                    try {
                        $table->dropUnique('hr_positions_code_unique');
                    } catch (\Exception $e2) {
                        // Index might not exist, continue
                    }
                }
            }
            
            // Make department_id nullable
            $table->uuid('department_id')->nullable()->change();
            
            // Add unique constraint on tenant_id and code combination
            $table->unique(['tenant_id', 'code']);
            
            // Update foreign key to allow null
            $table->dropForeign(['department_id']);
            $table->foreign('department_id')->references('id')->on('hr_departments')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hr_positions', function (Blueprint $table) {
            // Revert changes
            $table->dropUnique(['tenant_id', 'code']);
            $table->unique('code');
            $table->uuid('department_id')->nullable(false)->change();
            $table->dropForeign(['department_id']);
            $table->foreign('department_id')->references('id')->on('hr_departments')->onDelete('cascade');
        });
    }
};
