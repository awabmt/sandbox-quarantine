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
        // Make nationality nullable
        DB::statement('ALTER TABLE hr_employees MODIFY nationality VARCHAR(255) NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Set default for existing NULL values
        DB::statement('UPDATE hr_employees SET nationality = "SA" WHERE nationality IS NULL');
        // Make nationality NOT NULL again with default
        DB::statement('ALTER TABLE hr_employees MODIFY nationality VARCHAR(255) NOT NULL DEFAULT "SA"');
    }
};
