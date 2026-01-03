<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hr_employment_contracts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('employee_id');
            $table->string('contract_number')->unique();
            
            // Contract Details
            $table->enum('contract_type', ['permanent', 'temporary', 'contract', 'part_time']);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->integer('probation_period_days')->default(90);
            $table->integer('notice_period_days')->default(30);
            
            // Salary Structure
            $table->decimal('basic_salary', 12, 2);
            $table->decimal('housing_allowance', 12, 2)->default(0);
            $table->decimal('transport_allowance', 12, 2)->default(0);
            $table->decimal('food_allowance', 12, 2)->default(0);
            $table->decimal('other_allowances', 12, 2)->default(0);
            $table->decimal('total_salary', 12, 2); // Calculated
            
            // GOSI
            $table->decimal('gosi_salary', 12, 2); // Salary used for GOSI calculation
            $table->decimal('gosi_employee_contribution', 12, 2)->default(0); // Calculated
            $table->decimal('gosi_employer_contribution', 12, 2)->default(0); // Calculated
            
            // Leave Entitlements
            $table->integer('annual_leave_days')->default(21);
            $table->integer('sick_leave_days')->default(30);
            
            // Working Hours
            $table->integer('working_hours_per_day')->default(8);
            $table->integer('working_days_per_week')->default(5);
            
            // Contract Status
            $table->enum('status', ['draft', 'active', 'expired', 'terminated', 'renewed'])->default('draft');
            $table->date('signed_date')->nullable();
            $table->string('contract_file_path')->nullable();
            
            $table->text('terms_conditions')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('employee_id')->references('id')->on('hr_employees')->onDelete('cascade');
            
            $table->index(['tenant_id', 'status']);
            $table->index(['tenant_id', 'employee_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hr_employment_contracts');
    }
};







