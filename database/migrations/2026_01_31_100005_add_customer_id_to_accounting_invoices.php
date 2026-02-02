<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('accounting_invoices', function (Blueprint $table) {
            if (!Schema::hasColumn('accounting_invoices', 'customer_id')) {
                $table->uuid('customer_id')->nullable()->after('tenant_id');
            }
        });

        Schema::table('accounting_invoices', function (Blueprint $table) {
            $foreignKeys = $this->getForeignKeys('accounting_invoices');
            if (Schema::hasColumn('accounting_invoices', 'customer_id') && !in_array('accounting_invoices_customer_id_foreign', $foreignKeys)) {
                $table->foreign('customer_id')->references('id')->on('customers')->onDelete('set null');
            }
        });
    }

    protected function getForeignKeys(string $table): array
    {
        $conn = Schema::getConnection();
        $db = $conn->getDatabaseName();
        try {
            $rows = $conn->select(
                "SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND REFERENCED_TABLE_NAME IS NOT NULL",
                [$db, $table]
            );
            return array_column($rows, 'CONSTRAINT_NAME');
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function down(): void
    {
        Schema::table('accounting_invoices', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropColumn('customer_id');
        });
    }
};
