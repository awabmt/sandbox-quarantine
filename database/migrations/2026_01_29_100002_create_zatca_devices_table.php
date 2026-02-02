<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * جدول أجهزة ZATCA (EGS units) مرتبط بالشركة (tenant).
     */
    public function up(): void
    {
        Schema::create('zatca_devices', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->string('common_name')->comment('CN unique per device');
            $table->string('serial_number', 100)->comment('1-ERP-2-V1-3-XXXX');
            $table->string('invoice_type', 4)->default('1100');
            $table->string('location')->nullable()->comment('city/address');
            $table->string('private_key_path')->nullable();
            $table->string('csr_path')->nullable();
            $table->string('csr_base64_path')->nullable();
            $table->text('csr_base64')->nullable();
            $table->text('compliance_csid')->nullable();
            $table->text('compliance_secret')->nullable();
            $table->string('compliance_request_id')->nullable();
            $table->text('production_csid')->nullable();
            $table->text('production_secret')->nullable();
            $table->enum('status', [
                'draft',
                'csr_generated',
                'compliance_issued',
                'production_issued'
            ])->default('draft');
            $table->timestamp('csr_generated_at')->nullable();
            $table->timestamp('compliance_requested_at')->nullable();
            $table->timestamp('production_requested_at')->nullable();
            $table->string('last_error_message', 500)->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->unique(['tenant_id', 'common_name']);
            $table->index(['tenant_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zatca_devices');
    }
};
