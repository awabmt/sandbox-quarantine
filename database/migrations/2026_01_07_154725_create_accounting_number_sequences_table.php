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
        Schema::create('accounting_number_sequences', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->string('sequence_type'); // مثل: 'journal_entry', 'invoice', 'payment_voucher'
            $table->string('prefix')->nullable(); // مثل: 'JE-', 'INV-'
            $table->string('suffix')->nullable();
            $table->integer('current_number')->default(0); // آخر رقم مستخدم
            $table->integer('min_length')->default(6); // الحد الأدنى لطول الرقم
            $table->boolean('include_year')->default(true); // تضمين السنة في الرقم
            $table->boolean('include_month')->default(false); // تضمين الشهر في الرقم
            $table->boolean('reset_yearly')->default(true); // إعادة التعيين سنوياً
            $table->text('format')->nullable(); // تنسيق مخصص
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            // Foreign Keys
            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            
            // Unique constraint
            $table->unique(['tenant_id', 'sequence_type']);
            $table->index(['tenant_id', 'sequence_type', 'is_active'], 'acc_num_seq_tenant_type_active_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounting_number_sequences');
    }
};
