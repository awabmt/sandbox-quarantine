<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name'); // اسم الشركة
            $table->string('subdomain')->unique(); // النطاق الفرعي
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->default('SA');
            $table->string('tax_number')->nullable(); // الرقم الضريبي
            $table->string('cr_number')->nullable(); // السجل التجاري
            $table->string('logo')->nullable();
            $table->enum('status', ['active', 'suspended', 'pending'])->default('pending');
            $table->json('settings')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};









