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
        // Make address and city nullable
        DB::statement('ALTER TABLE hr_employees MODIFY address TEXT NULL');
        DB::statement('ALTER TABLE hr_employees MODIFY city VARCHAR(255) NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Set defaults for existing NULL values
        DB::statement('UPDATE hr_employees SET address = "N/A" WHERE address IS NULL');
        DB::statement('UPDATE hr_employees SET city = "Riyadh" WHERE city IS NULL');
        // Make NOT NULL again
        DB::statement('ALTER TABLE hr_employees MODIFY address TEXT NOT NULL');
        DB::statement('ALTER TABLE hr_employees MODIFY city VARCHAR(255) NOT NULL');
    }
};
