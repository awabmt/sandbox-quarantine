<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Skip if already exists (created by create_core_platform_tables)
        if (!Schema::hasTable('hr_candidates')) {
            Schema::create('hr_candidates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone');
            $table->string('national_id')->nullable();
            $table->date('birth_date')->nullable();
            $table->enum('gender', ['male', 'female']);
            $table->string('nationality')->default('SA');
            $table->text('address')->nullable();
            $table->string('cv_path')->nullable();
            $table->uuid('position_applied_id');
            $table->enum('status', ['new', 'screening', 'interview', 'offer', 'rejected', 'hired'])->default('new');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('position_applied_id')->references('id')->on('hr_positions');
            $table->index(['tenant_id', 'status']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('hr_candidates');
    }
};







