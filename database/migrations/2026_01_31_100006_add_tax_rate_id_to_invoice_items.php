<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('accounting_invoice_items', function (Blueprint $table) {
            if (!Schema::hasColumn('accounting_invoice_items', 'tax_rate_id')) {
                $table->uuid('tax_rate_id')->nullable()->after('vat_rate');
            }
        });

        Schema::table('accounting_invoice_items', function (Blueprint $table) {
            if (Schema::hasColumn('accounting_invoice_items', 'tax_rate_id')) {
                $table->foreign('tax_rate_id')->references('id')->on('tax_rates')->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        Schema::table('accounting_invoice_items', function (Blueprint $table) {
            $table->dropForeign(['tax_rate_id']);
            $table->dropColumn('tax_rate_id');
        });
    }
};
