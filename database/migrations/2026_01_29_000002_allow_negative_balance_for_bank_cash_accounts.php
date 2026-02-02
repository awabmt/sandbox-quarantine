<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * السماح بالرصيد السالب (السحب على المكشوف) لحسابات البنك والصندوق والنقدية فقط.
     * يمنع ظهور خطأ "الحساب سيصبح رصيده سالباً" عند إصدار فاتورة إذا تم اختيار حساب بنك/صندوق بالخطأ كإيراد.
     */
    public function up(): void
    {
        DB::table('accounting_accounts')
            ->where('account_type', 'asset')
            ->where(function ($q) {
                $q->where('name_ar', 'like', '%بنك%')
                    ->orWhere('name_ar', 'like', '%صندوق%')
                    ->orWhere('name_ar', 'like', '%نقدية%')
                    ->orWhere('name_en', 'like', '%bank%')
                    ->orWhere('name_en', 'like', '%cash%');
            })
            ->update(['allow_negative_balance' => true]);
    }

    /**
     * Reverse the migration.
     */
    public function down(): void
    {
        DB::table('accounting_accounts')
            ->where('account_type', 'asset')
            ->where(function ($q) {
                $q->where('name_ar', 'like', '%بنك%')
                    ->orWhere('name_ar', 'like', '%صندوق%')
                    ->orWhere('name_ar', 'like', '%نقدية%')
                    ->orWhere('name_en', 'like', '%bank%')
                    ->orWhere('name_en', 'like', '%cash%');
            })
            ->update(['allow_negative_balance' => false]);
    }
};
