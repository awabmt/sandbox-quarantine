<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('hr_positions', function (Blueprint $table) {
            // Drop existing unique constraint on code if exists
            $table->dropUnique(['code']);
            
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
