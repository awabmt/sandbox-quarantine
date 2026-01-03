<?php

namespace App\Services;

use App\Models\Tenant;
use Illuminate\Support\Str;

class CompanyCodeGenerator
{
    /**
     * توليد كود فريد للشركة
     * 
     * Format: XXXX-YYYY (مثال: MERP-A1B2)
     */
    public static function generate(): string
    {
        do {
            // توليد كود عشوائي من 8 أحرف وأرقام
            $code = 'MERP-' . strtoupper(Str::random(4));
            
            // التأكد من عدم وجود الكود
        } while (Tenant::where('company_code', $code)->exists());

        return $code;
    }

    /**
     * توليد كود من اسم الشركة + رقم عشوائي
     * 
     * Format: ABC-1234 (أول 3 أحرف من اسم الشركة + 4 أرقام)
     */
    public static function generateFromName(string $companyName): string
    {
        // استخراج أول 3 أحرف من اسم الشركة
        $prefix = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $companyName), 0, 3));
        
        // إذا كان أقل من 3 أحرف، أضف MRP
        if (strlen($prefix) < 3) {
            $prefix = 'MRP';
        }

        do {
            // إضافة 4 أرقام عشوائية
            $number = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
            $code = $prefix . '-' . $number;
            
        } while (Tenant::where('company_code', $code)->exists());

        return $code;
    }

    /**
     * التحقق من صحة الكود
     */
    public static function validate(string $code): bool
    {
        // Format: XXX-XXXX أو XXXX-XXXX
        return preg_match('/^[A-Z0-9]{3,4}-[A-Z0-9]{4}$/i', $code) === 1;
    }
}







