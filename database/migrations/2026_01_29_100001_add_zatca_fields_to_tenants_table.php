<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * إضافة حقول ZATCA Phase 2 لجدول tenants (الشركات).
     */
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->string('vat_number', 15)->nullable()->after('tax_number');
            $table->string('legal_name')->nullable()->after('name');
            $table->enum('zatca_status', [
                'not_connected',
                'csr_generated',
                'compliance',
                'production'
            ])->default('not_connected')->after('status');
            $table->timestamp('zatca_csr_generated_at')->nullable();
            $table->timestamp('zatca_compliance_requested_at')->nullable();
            $table->timestamp('zatca_production_requested_at')->nullable();
            $table->string('zatca_last_error_message', 500)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn([
                'vat_number',
                'legal_name',
                'zatca_status',
                'zatca_csr_generated_at',
                'zatca_compliance_requested_at',
                'zatca_production_requested_at',
                'zatca_last_error_message',
            ]);
        });
    }
};
