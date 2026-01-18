<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * تحديث القيمة الافتراضية لـ allow_negative_balance إلى FALSE
     * وتحديث جميع الحسابات الموجودة لمنع الأرصدة السالبة
     */
    public function up(): void
    {
        // تحديث جميع الحسابات الموجودة لتكون allow_negative_balance = false
        DB::table('accounting_accounts')->update(['allow_negative_balance' => false]);

        // تغيير القيمة الافتراضية للعمود
        Schema::table('accounting_accounts', function (Blueprint $table) {
            $table->boolean('allow_negative_balance')->default(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounting_accounts', function (Blueprint $table) {
            $table->boolean('allow_negative_balance')->default(true)->change();
        });
    }
};
