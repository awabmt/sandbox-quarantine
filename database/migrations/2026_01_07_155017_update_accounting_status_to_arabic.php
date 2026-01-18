<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // الخطوة 1: توسيع ENUM ليشمل كلتا القيمتين
        DB::statement("ALTER TABLE accounting_journal_entries MODIFY COLUMN status ENUM('draft', 'posted', 'cancelled', 'مسودة', 'مراجع', 'ملغى') DEFAULT 'draft'");
        DB::statement("ALTER TABLE accounting_payment_vouchers MODIFY COLUMN status ENUM('draft', 'approved', 'posted', 'cancelled', 'مسودة', 'مراجعة', 'مراجع', 'ملغى') DEFAULT 'draft'");
        DB::statement("ALTER TABLE accounting_receipt_vouchers MODIFY COLUMN status ENUM('draft', 'approved', 'posted', 'cancelled', 'مسودة', 'مراجعة', 'مراجع', 'ملغى') DEFAULT 'draft'");
        DB::statement("ALTER TABLE accounting_petty_cash MODIFY COLUMN status ENUM('draft', 'approved', 'posted', 'cancelled', 'مسودة', 'مراجعة', 'مراجع', 'ملغى') DEFAULT 'draft'");

        // الخطوة 2: تحديث القيود اليومية
        DB::table('accounting_journal_entries')
            ->where('status', 'draft')
            ->update(['status' => 'مسودة']);
        
        DB::table('accounting_journal_entries')
            ->where('status', 'posted')
            ->update(['status' => 'مراجع']);
        
        DB::table('accounting_journal_entries')
            ->where('status', 'cancelled')
            ->update(['status' => 'ملغى']);

        // تحديث سندات الصرف
        DB::table('accounting_payment_vouchers')
            ->where('status', 'draft')
            ->update(['status' => 'مسودة']);
        
        DB::table('accounting_payment_vouchers')
            ->where('status', 'approved')
            ->update(['status' => 'مراجعة']);
        
        DB::table('accounting_payment_vouchers')
            ->where('status', 'posted')
            ->update(['status' => 'مراجع']);
        
        DB::table('accounting_payment_vouchers')
            ->where('status', 'cancelled')
            ->update(['status' => 'ملغى']);

        // تحديث سندات القبض
        DB::table('accounting_receipt_vouchers')
            ->where('status', 'draft')
            ->update(['status' => 'مسودة']);
        
        DB::table('accounting_receipt_vouchers')
            ->where('status', 'approved')
            ->update(['status' => 'مراجعة']);
        
        DB::table('accounting_receipt_vouchers')
            ->where('status', 'posted')
            ->update(['status' => 'مراجع']);
        
        DB::table('accounting_receipt_vouchers')
            ->where('status', 'cancelled')
            ->update(['status' => 'ملغى']);

        // تحديث الخزينة النقدية
        DB::table('accounting_petty_cash')
            ->where('status', 'draft')
            ->update(['status' => 'مسودة']);
        
        DB::table('accounting_petty_cash')
            ->where('status', 'approved')
            ->update(['status' => 'مراجعة']);
        
        DB::table('accounting_petty_cash')
            ->where('status', 'posted')
            ->update(['status' => 'مراجع']);
        
        DB::table('accounting_petty_cash')
            ->where('status', 'cancelled')
            ->update(['status' => 'ملغى']);

        // الخطوة 3: تغيير ENUM النهائي (يدعم كلتا اللغتين للتوافق)
        DB::statement("ALTER TABLE accounting_journal_entries MODIFY COLUMN status ENUM('مسودة', 'مراجع', 'ملغى', 'draft', 'posted', 'cancelled') DEFAULT 'مسودة'");
        DB::statement("ALTER TABLE accounting_payment_vouchers MODIFY COLUMN status ENUM('مسودة', 'مراجعة', 'مراجع', 'ملغى', 'draft', 'approved', 'posted', 'cancelled') DEFAULT 'مسودة'");
        DB::statement("ALTER TABLE accounting_receipt_vouchers MODIFY COLUMN status ENUM('مسودة', 'مراجعة', 'مراجع', 'ملغى', 'draft', 'approved', 'posted', 'cancelled') DEFAULT 'مسودة'");
        DB::statement("ALTER TABLE accounting_petty_cash MODIFY COLUMN status ENUM('مسودة', 'مراجعة', 'مراجع', 'ملغى', 'draft', 'approved', 'posted', 'cancelled') DEFAULT 'مسودة'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // عكس التحديثات
        DB::table('accounting_journal_entries')
            ->where('status', 'مسودة')
            ->update(['status' => 'draft']);
        
        DB::table('accounting_journal_entries')
            ->where('status', 'مراجع')
            ->update(['status' => 'posted']);
        
        DB::table('accounting_journal_entries')
            ->where('status', 'ملغى')
            ->update(['status' => 'cancelled']);

        DB::table('accounting_payment_vouchers')
            ->where('status', 'مسودة')
            ->update(['status' => 'draft']);
        
        DB::table('accounting_payment_vouchers')
            ->where('status', 'مراجعة')
            ->update(['status' => 'approved']);
        
        DB::table('accounting_payment_vouchers')
            ->where('status', 'مراجع')
            ->update(['status' => 'posted']);
        
        DB::table('accounting_payment_vouchers')
            ->where('status', 'ملغى')
            ->update(['status' => 'cancelled']);

        DB::table('accounting_receipt_vouchers')
            ->where('status', 'مسودة')
            ->update(['status' => 'draft']);
        
        DB::table('accounting_receipt_vouchers')
            ->where('status', 'مراجعة')
            ->update(['status' => 'approved']);
        
        DB::table('accounting_receipt_vouchers')
            ->where('status', 'مراجع')
            ->update(['status' => 'posted']);
        
        DB::table('accounting_receipt_vouchers')
            ->where('status', 'ملغى')
            ->update(['status' => 'cancelled']);

        DB::table('accounting_petty_cash')
            ->where('status', 'مسودة')
            ->update(['status' => 'draft']);
        
        DB::table('accounting_petty_cash')
            ->where('status', 'مراجعة')
            ->update(['status' => 'approved']);
        
        DB::table('accounting_petty_cash')
            ->where('status', 'مراجع')
            ->update(['status' => 'posted']);
        
        DB::table('accounting_petty_cash')
            ->where('status', 'ملغى')
            ->update(['status' => 'cancelled']);

        // إعادة ENUM
        DB::statement("ALTER TABLE accounting_journal_entries MODIFY COLUMN status ENUM('draft', 'posted', 'cancelled') DEFAULT 'draft'");
        DB::statement("ALTER TABLE accounting_payment_vouchers MODIFY COLUMN status ENUM('draft', 'approved', 'posted', 'cancelled') DEFAULT 'draft'");
        DB::statement("ALTER TABLE accounting_receipt_vouchers MODIFY COLUMN status ENUM('draft', 'approved', 'posted', 'cancelled') DEFAULT 'draft'");
        DB::statement("ALTER TABLE accounting_petty_cash MODIFY COLUMN status ENUM('draft', 'approved', 'posted', 'cancelled') DEFAULT 'draft'");
    }
};
