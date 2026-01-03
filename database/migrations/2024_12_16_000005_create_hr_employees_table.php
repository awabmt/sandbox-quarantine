<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hr_employees', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->string('employee_number')->unique();
            $table->unsignedBigInteger('user_id')->nullable(); // Link to system users table
            $table->uuid('job_offer_id')->nullable();
            
            // Personal Information
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone');
            $table->string('national_id')->unique();
            $table->date('birth_date');
            $table->enum('gender', ['male', 'female']);
            $table->string('nationality')->default('SA');
            $table->enum('marital_status', ['single', 'married', 'divorced', 'widowed'])->default('single');
            $table->text('address');
            $table->string('city');
            $table->string('photo_path')->nullable();
            
            // Employment Information
            $table->uuid('department_id');
            $table->uuid('position_id');
            $table->uuid('manager_id')->nullable();
            $table->date('hire_date');
            $table->date('probation_end_date')->nullable();
            $table->enum('employment_status', ['active', 'probation', 'resigned', 'terminated', 'retired'])->default('probation');
            $table->enum('employment_type', ['permanent', 'temporary', 'contract', 'part_time']);
            
            // GOSI Information
            $table->string('gosi_number')->nullable();
            $table->boolean('is_saudi')->default(false);
            $table->decimal('gosi_percentage', 5, 2)->default(9.75); // Saudi: 9.75%, Non-Saudi: 2%
            
            // Bank Information
            $table->string('bank_name')->nullable();
            $table->string('bank_account_number')->nullable();
            $table->string('iban')->nullable();
            
            // Emergency Contact
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_phone')->nullable();
            $table->string('emergency_contact_relationship')->nullable();
            
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('job_offer_id')->references('id')->on('hr_job_offers')->onDelete('set null');
            $table->foreign('department_id')->references('id')->on('hr_departments');
            $table->foreign('position_id')->references('id')->on('hr_positions');
            $table->foreign('manager_id')->references('id')->on('hr_employees')->onDelete('set null');
            
            $table->index(['tenant_id', 'employment_status', 'is_active']);
            $table->index(['tenant_id', 'department_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hr_employees');
    }
};

