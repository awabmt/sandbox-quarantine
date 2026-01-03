<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hr_muqeem', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('employee_id');
            
            // Request Type
            $table->enum('type', ['iqama_renewal', 'exit_reentry', 'final_exit']);
            
            // Iqama Information
            $table->string('iqama_number');
            $table->date('iqama_expiry_date')->nullable();
            $table->date('new_expiry_date')->nullable();
            
            // Request Details
            $table->date('request_date');
            $table->timestamp('submission_date')->nullable();
            $table->timestamp('approval_date')->nullable();
            
            // Status
            $table->enum('status', ['pending', 'submitted', 'approved', 'rejected', 'completed'])->default('pending');
            $table->text('rejection_reason')->nullable();
            
            // Documents
            $table->string('document_path')->nullable();
            $table->string('reference_number')->nullable();
            
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('employee_id')->references('id')->on('hr_employees')->onDelete('cascade');
            
            $table->index(['tenant_id', 'type']);
            $table->index(['tenant_id', 'status']);
            $table->index(['tenant_id', 'employee_id']);
            $table->index(['tenant_id', 'request_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hr_muqeem');
    }
};

