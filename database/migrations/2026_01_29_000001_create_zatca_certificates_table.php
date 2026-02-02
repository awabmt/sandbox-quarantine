<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * تخزين شهادات ZATCA (Compliance CSID / Production CSID) بشكل آمن.
     */
    public function up(): void
    {
        Schema::create('zatca_certificates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->string('type', 20); // compliance | production
            $table->text('binary_security_token')->nullable(); // الشهادة من ZATCA
            $table->text('secret')->nullable(); // كلمة المرور الخاصة بالشهادة
            $table->string('request_id', 100)->nullable(); // معرف الطلب
            $table->timestamp('requested_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->index(['tenant_id', 'type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('zatca_certificates');
    }
};
