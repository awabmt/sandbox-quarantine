<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * إيقاف الرصيد السالب نهائياً في نظام الحسابات.
     * جميع الحسابات تصبح غير مسموح لها بالرصيد السالب (لا سحب على المكشوف).
     */
    public function up(): void
    {
        DB::table('accounting_accounts')->update(['allow_negative_balance' => false]);
    }

    public function down(): void
    {
        // لا نعيد تفعيل الرصيد السالب تلقائياً
    }
};
