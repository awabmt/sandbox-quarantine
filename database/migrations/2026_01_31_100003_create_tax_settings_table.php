<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tax_settings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id')->unique();
            $table->boolean('is_vat_enabled')->default(true);
            $table->uuid('default_rate_id')->nullable();
            $table->uuid('vat_payable_account_id')->nullable(); // حساب ضريبة مخرجات
            $table->uuid('vat_receivable_account_id')->nullable(); // حساب ضريبة مدخلات
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('default_rate_id')->references('id')->on('tax_rates')->onDelete('set null');
            $table->foreign('vat_payable_account_id')->references('id')->on('accounting_accounts')->onDelete('set null');
            $table->foreign('vat_receivable_account_id')->references('id')->on('accounting_accounts')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tax_settings');
    }
};
