<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('hr_departments')) {
            return;
        }

        if (!Schema::hasColumn('hr_departments', 'deleted_at')) {
            Schema::table('hr_departments', function (Blueprint $table) {
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('hr_departments') && Schema::hasColumn('hr_departments', 'deleted_at')) {
            Schema::table('hr_departments', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
};
