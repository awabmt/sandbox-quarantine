<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('accounting_accounts', function (Blueprint $table) {
            if (!Schema::hasColumn('accounting_accounts', 'is_customer_subaccount')) {
                $table->boolean('is_customer_subaccount')->default(false)->after('is_postable');
                $table->index(['tenant_id', 'is_customer_subaccount']);
            }
        });
    }

    public function down(): void
    {
        Schema::table('accounting_accounts', function (Blueprint $table) {
            $table->dropColumn('is_customer_subaccount');
        });
    }
};
