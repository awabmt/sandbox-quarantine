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
        Schema::create('accounting_invoice_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('invoice_id');
            $table->integer('line_number'); // رقم البند
            $table->string('item_name');
            $table->text('item_description')->nullable();
            $table->string('item_code')->nullable(); // كود الصنف
            $table->string('unit')->nullable(); // الوحدة (قطعة، كيلو، إلخ)
            $table->decimal('quantity', 10, 3)->default(1);
            $table->decimal('unit_price', 15, 2);
            $table->decimal('discount_rate', 5, 2)->default(0); // نسبة الخصم
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('subtotal', 15, 2); // الكمية × السعر - الخصم
            $table->decimal('vat_rate', 5, 2)->default(15); // نسبة الضريبة
            $table->decimal('vat_amount', 15, 2)->default(0);
            $table->decimal('total', 15, 2); // الإجمالي مع الضريبة
            
            $table->timestamps();
            $table->softDeletes();
            
            // Foreign Keys
            $table->foreign('invoice_id')->references('id')->on('accounting_invoices')->onDelete('cascade');
            $table->index(['invoice_id', 'line_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounting_invoice_items');
    }
};
