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
        Schema::create('accounting_petty_cash', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('cash_account_id'); // حساب الصندوق
            $table->string('voucher_number')->unique();
            $table->date('voucher_date');
            $table->enum('type', ['disbursement', 'replenishment', 'adjustment'])->default('disbursement');
            $table->decimal('amount', 15, 2);
            $table->text('description');
            $table->string('beneficiary_name')->nullable();
            $table->uuid('expense_account_id')->nullable(); // حساب المصروف في حالة الصرف
            $table->enum('status', ['draft', 'approved', 'posted', 'cancelled'])->default('draft');
            $table->unsignedBigInteger('prepared_by');
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->unsignedBigInteger('posted_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('posted_at')->nullable();
            $table->uuid('journal_entry_id')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('cash_account_id')->references('id')->on('accounting_accounts')->onDelete('restrict');
            $table->foreign('expense_account_id')->references('id')->on('accounting_accounts')->onDelete('restrict');
            $table->foreign('prepared_by')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('posted_by')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('journal_entry_id')->references('id')->on('accounting_journal_entries')->onDelete('set null');
            $table->index(['tenant_id', 'voucher_date']);
            $table->index(['tenant_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounting_petty_cash');
    }
};
