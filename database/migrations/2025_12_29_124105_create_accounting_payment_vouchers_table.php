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
        Schema::create('accounting_payment_vouchers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->string('voucher_number')->unique();
            $table->date('voucher_date');
            $table->enum('payment_method', ['cash', 'bank', 'cheque', 'transfer'])->default('cash');
            $table->uuid('debit_account_id'); // الحساب المدين (مثل الصندوق أو البنك)
            $table->uuid('credit_account_id'); // الحساب الدائن (مثل المصروفات)
            $table->decimal('amount', 15, 2);
            $table->text('description')->nullable();
            $table->string('beneficiary_name')->nullable(); // اسم المستفيد
            $table->string('reference_number')->nullable(); // رقم المرجع (رقم الشيك مثلاً)
            $table->enum('status', ['draft', 'approved', 'posted', 'cancelled'])->default('draft');
            $table->unsignedBigInteger('prepared_by');
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->unsignedBigInteger('posted_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('posted_at')->nullable();
            $table->uuid('journal_entry_id')->nullable(); // ربط بالسجل المحاسبي
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('debit_account_id')->references('id')->on('accounting_accounts')->onDelete('restrict');
            $table->foreign('credit_account_id')->references('id')->on('accounting_accounts')->onDelete('restrict');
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
        Schema::dropIfExists('accounting_payment_vouchers');
    }
};
