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
        Schema::table('hr_employees', function (Blueprint $table) {
            // Drop the old unique constraint on national_id
            $table->dropUnique(['national_id']);
        });

        // Make national_id nullable
        DB::statement('ALTER TABLE hr_employees MODIFY national_id VARCHAR(255) NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Make national_id NOT NULL again (set default for existing NULL values first)
        DB::statement('UPDATE hr_employees SET national_id = CONCAT("TEMP-", id) WHERE national_id IS NULL');
        DB::statement('ALTER TABLE hr_employees MODIFY national_id VARCHAR(255) NOT NULL');

        Schema::table('hr_employees', function (Blueprint $table) {
            // Restore the old unique constraint
            $table->unique('national_id');
        });
    }
};
