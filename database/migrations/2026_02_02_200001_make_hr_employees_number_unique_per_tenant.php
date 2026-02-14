<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Make employee_number unique per tenant (not globally).
     * Fixes: Duplicate entry '01' for key 'hr_employees_employee_number_unique'
     */
    public function up(): void
    {
        Schema::table('hr_employees', function (Blueprint $table) {
            $table->dropUnique('hr_employees_employee_number_unique');
            $table->unique(['tenant_id', 'employee_number']);
        });
    }

    public function down(): void
    {
        Schema::table('hr_employees', function (Blueprint $table) {
            $table->dropUnique(['tenant_id', 'employee_number']);
            $table->unique('employee_number');
        });
    }
};
