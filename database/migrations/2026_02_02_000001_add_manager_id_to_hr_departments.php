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

        if (!Schema::hasColumn('hr_departments', 'manager_id')) {
            Schema::table('hr_departments', function (Blueprint $table) {
                $table->uuid('manager_id')->nullable()->after('code');
                $table->foreign('manager_id')->references('id')->on('hr_employees')->onDelete('set null');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('hr_departments') && Schema::hasColumn('hr_departments', 'manager_id')) {
            Schema::table('hr_departments', function (Blueprint $table) {
                $table->dropForeign(['manager_id']);
                $table->dropColumn('manager_id');
            });
        }
    }
};
