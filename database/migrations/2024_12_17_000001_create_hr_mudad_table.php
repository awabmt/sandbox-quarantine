<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hr_mudad', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('employee_id');
            $table->uuid('payroll_id')->nullable();
            
            // WPS Information
            $table->string('wps_file_number')->nullable();
            $table->date('transfer_date');
            $table->decimal('salary_amount', 12, 2);
            
            // Bank Information
            $table->string('bank_name')->nullable();
            $table->string('bank_account')->nullable();
            $table->string('iban')->nullable();
            
            // Status
            $table->enum('status', ['pending', 'submitted', 'approved', 'rejected', 'transferred'])->default('pending');
            $table->timestamp('submission_date')->nullable();
            $table->timestamp('approval_date')->nullable();
            $table->text('rejection_reason')->nullable();
            
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('employee_id')->references('id')->on('hr_employees')->onDelete('cascade');
            $table->foreign('payroll_id')->references('id')->on('hr_payroll')->onDelete('set null');
            
            $table->index(['tenant_id', 'status']);
            $table->index(['tenant_id', 'transfer_date']);
            $table->index(['tenant_id', 'employee_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hr_mudad');
    }
};

