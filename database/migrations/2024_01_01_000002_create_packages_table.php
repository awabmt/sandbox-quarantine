<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name'); // اسم الباقة
            $table->string('name_en')->nullable();
            $table->string('code')->unique(); // hr, accounting, inventory, etc.
            $table->text('description')->nullable();
            $table->text('description_en')->nullable();
            $table->decimal('price_monthly', 10, 2)->default(0);
            $table->decimal('price_yearly', 10, 2)->default(0);
            $table->string('icon')->default('bi-box'); // Bootstrap Icon
            $table->string('color')->default('#0d6efd'); // لون الأيقونة
            $table->json('features')->nullable(); // مميزات الباقة
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};









