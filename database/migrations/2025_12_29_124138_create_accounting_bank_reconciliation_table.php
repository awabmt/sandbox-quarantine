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
        Schema::create('accounting_bank_reconciliation', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('bank_account_id'); // حساب البنك
            $table->date('reconciliation_date');
            $table->decimal('bank_balance', 15, 2); // رصيد البنك حسب الكشف
            $table->decimal('book_balance', 15, 2); // رصيد الدفاتر
            $table->decimal('deposits_in_transit', 15, 2)->default(0); // إيداعات قيد التحويل
            $table->decimal('outstanding_cheques', 15, 2)->default(0); // شيكات تحت التحصيل
            $table->decimal('bank_charges', 15, 2)->default(0); // رسوم البنك
            $table->decimal('interest_earned', 15, 2)->default(0); // فوائد محققة
            $table->decimal('adjusted_balance', 15, 2); // الرصيد المعدل
            $table->enum('status', ['draft', 'completed', 'cancelled'])->default('draft');
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('prepared_by');
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('bank_account_id')->references('id')->on('accounting_accounts')->onDelete('restrict');
            $table->foreign('prepared_by')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('restrict');
            $table->unique(['tenant_id', 'bank_account_id', 'reconciliation_date'], 'bank_recon_unique');
            $table->index(['tenant_id', 'reconciliation_date'], 'bank_recon_date_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounting_bank_reconciliation');
    }
};
