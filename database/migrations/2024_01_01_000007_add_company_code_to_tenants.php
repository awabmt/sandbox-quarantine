<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // التحقق من عدم وجود العمود بالفعل
        if (!Schema::hasColumn('tenants', 'company_code')) {
            Schema::table('tenants', function (Blueprint $table) {
                $table->string('company_code', 10)->unique()->after('subdomain');
            });
        }
    }

    public function down(): void
    {
        // التحقق من وجود العمود قبل محاولة حذفه
        if (Schema::hasColumn('tenants', 'company_code')) {
            try {
                Schema::table('tenants', function (Blueprint $table) {
                    $table->dropColumn('company_code');
                });
            } catch (\Exception $e) {
                // إذا فشل الحذف بسبب الصلاحيات، تجاهل الخطأ
                // العمود سيتم حذفه يدوياً من قبل المالك
                if (str_contains($e->getMessage(), 'must be owner')) {
                    \Log::warning('Cannot drop company_code column: insufficient privileges. Please drop manually as table owner.');
                } else {
                    throw $e;
                }
            }
        }
    }
};







