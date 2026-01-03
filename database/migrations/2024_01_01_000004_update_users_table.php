<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->uuid('tenant_id')->nullable()->after('id');
            $table->enum('role', ['owner', 'admin', 'user'])->default('user')->after('email');
            $table->string('phone')->nullable()->after('role');
            $table->string('job_title')->nullable();
            $table->string('avatar')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('token_version')->default(1);
            $table->timestamp('last_login_at')->nullable();
            $table->softDeletes();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropColumn([
                'tenant_id', 'role', 'phone', 'job_title', 
                'avatar', 'is_active', 'token_version', 'last_login_at', 'deleted_at'
            ]);
        });
    }
};









