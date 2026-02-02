<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Skip if already exists (created by create_core_platform_tables)
        if (!Schema::hasTable('hr_positions')) {
            Schema::create('hr_positions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->string('title');
            $table->string('code');
            $table->uuid('department_id')->nullable();
            $table->text('description')->nullable();
            $table->decimal('min_salary', 12, 2)->nullable();
            $table->decimal('max_salary', 12, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('department_id')->references('id')->on('hr_departments')->onDelete('set null');
            $table->unique(['tenant_id', 'code']);
            $table->index(['tenant_id', 'department_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('hr_positions');
    }
};





