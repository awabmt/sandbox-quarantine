<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hr_performance_cycles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->string('name');
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('status', ['draft', 'active', 'closed'])->default('draft');
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->index(['tenant_id', 'status']);
        });

        Schema::create('hr_performance_reviews', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('cycle_id');
            $table->uuid('employee_id');
            $table->uuid('manager_id')->nullable();
            $table->enum('status', ['draft', 'submitted', 'manager_review', 'finalized'])->default('draft');
            $table->decimal('self_score', 5, 2)->nullable();
            $table->decimal('manager_score', 5, 2)->nullable();
            $table->decimal('final_score', 5, 2)->nullable();
            $table->text('self_comment')->nullable();
            $table->text('manager_comment')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('finalized_at')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('cycle_id')->references('id')->on('hr_performance_cycles')->onDelete('cascade');
            $table->foreign('employee_id')->references('id')->on('hr_employees')->onDelete('cascade');
            $table->foreign('manager_id')->references('id')->on('hr_employees')->onDelete('set null');
            $table->unique(['tenant_id', 'cycle_id', 'employee_id']);
            $table->index(['tenant_id', 'cycle_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hr_performance_reviews');
        Schema::dropIfExists('hr_performance_cycles');
    }
};
