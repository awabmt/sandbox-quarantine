<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('accounting_invoices', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->string('invoice_number')->unique();
            $table->date('invoice_date');
            $table->date('due_date')->nullable();
            $table->enum('invoice_type', ['فاتورة_ضريبية', 'فاتورة_مبسطة', 'فاتورة_تصدير', 'فاتورة_استيراد'])->default('فاتورة_ضريبية');
            $table->enum('status', ['مسودة', 'صادرة', 'مراجعة', 'ملغاة'])->default('مسودة');
            
            // بيانات العميل
            $table->string('customer_name');
            $table->string('customer_tax_number')->nullable();
            $table->string('customer_address')->nullable();
            $table->string('customer_phone')->nullable();
            $table->string('customer_email')->nullable();
            
            // بيانات البائع
            $table->string('seller_name')->nullable();
            $table->string('seller_tax_number')->nullable();
            $table->string('seller_address')->nullable();
            
            // المبالغ
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('vat_rate', 5, 2)->default(15); // نسبة الضريبة
            $table->decimal('vat_amount', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);
            $table->string('currency', 3)->default('SAR');
            
            // ZATCA Integration
            $table->text('zatca_xml')->nullable();
            $table->text('zatca_qr_code')->nullable();
            $table->string('zatca_uuid')->nullable();
            $table->timestamp('zatca_submitted_at')->nullable();
            $table->enum('zatca_status', ['غير_مرسلة', 'مرسلة', 'مرفوضة', 'معتمدة'])->default('غير_مرسلة');
            
            // الحسابات المحاسبية
            $table->uuid('revenue_account_id')->nullable(); // حساب الإيرادات
            $table->uuid('vat_account_id')->nullable(); // حساب ضريبة القيمة المضافة
            $table->uuid('receivable_account_id')->nullable(); // حساب العملاء
            $table->uuid('journal_entry_id')->nullable(); // ربط بالسجل المحاسبي
            
            // المستخدمون
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('issued_by')->nullable(); // من أصدر الفاتورة
            $table->unsignedBigInteger('reviewed_by')->nullable(); // من راجع الفاتورة
            $table->timestamp('issued_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            
            // ملاحظات
            $table->text('notes')->nullable();
            $table->text('internal_notes')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Foreign Keys
            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('revenue_account_id')->references('id')->on('accounting_accounts')->onDelete('restrict');
            $table->foreign('vat_account_id')->references('id')->on('accounting_accounts')->onDelete('restrict');
            $table->foreign('receivable_account_id')->references('id')->on('accounting_accounts')->onDelete('restrict');
            $table->foreign('journal_entry_id')->references('id')->on('accounting_journal_entries')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('issued_by')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('reviewed_by')->references('id')->on('users')->onDelete('restrict');
            
            // Indexes
            $table->index(['tenant_id', 'invoice_date']);
            $table->index(['tenant_id', 'status']);
            $table->index(['tenant_id', 'invoice_number']);
            $table->index('zatca_uuid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounting_invoices');
    }
};
