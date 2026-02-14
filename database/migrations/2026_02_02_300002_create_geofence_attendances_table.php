<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Geofence-based attendance records (site, coordinates, server-calculated distance).
     */
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->unsignedBigInteger('user_id');
            $table->uuid('site_id');
            $table->timestamp('checkin_at')->nullable();
            $table->timestamp('checkout_at')->nullable();
            $table->decimal('checkin_lat', 10, 7)->nullable();
            $table->decimal('checkin_lng', 10, 7)->nullable();
            $table->decimal('checkout_lat', 10, 7)->nullable();
            $table->decimal('checkout_lng', 10, 7)->nullable();
            $table->unsignedInteger('checkin_distance_meters')->nullable();
            $table->unsignedInteger('checkout_distance_meters')->nullable();
            $table->enum('status', ['open', 'closed'])->default('open');
            $table->string('device_id')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('site_id')->references('id')->on('company_sites')->onDelete('cascade');
            $table->index(['tenant_id', 'user_id', 'status']);
            $table->index('site_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
