<?php

return [
    /*
    |--------------------------------------------------------------------------
    | MERP Application Settings
    |--------------------------------------------------------------------------
    */

    'name' => env('MERP_NAME', 'MERP'),
    'domain' => env('MERP_DOMAIN', 'merp.sa'),
    
    /*
    |--------------------------------------------------------------------------
    | Token Settings
    |--------------------------------------------------------------------------
    */
    'tokens' => [
        'access_expiration' => 15, // minutes
        'refresh_expiration' => 7, // days
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Subscription Settings
    |--------------------------------------------------------------------------
    */
    'subscription' => [
        'trial_days' => 14,
        'grace_period_days' => 3,
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Supported Locales
    |--------------------------------------------------------------------------
    */
    'locales' => ['ar', 'en'],
    'default_locale' => 'ar',
    
    /*
    |--------------------------------------------------------------------------
    | Currency Settings
    |--------------------------------------------------------------------------
    */
    'currency' => [
        'code' => 'SAR',
        'symbol' => 'ر.س',
        'decimal_places' => 2,
    ],
    
    /*
    |--------------------------------------------------------------------------
    | VAT Settings
    |--------------------------------------------------------------------------
    */
    'vat' => [
        'rate' => 15, // percentage
        'included' => false,
    ],
    
    /*
    |--------------------------------------------------------------------------
    | ZATCA Settings (هيئة الزكاة والضريبة والجمارك - الفوترة الإلكترونية)
    |--------------------------------------------------------------------------
    | المسار: Sandbox (امتثال) → Production (إنتاج) → إصدار فواتير معتمدة
    | المراجع: https://sandbox.zatca.gov.sa/IntegrationSandbox
    */
    /*
    |--------------------------------------------------------------------------
    | HR Mobile App - Attendance Geofencing
    |--------------------------------------------------------------------------
    | Tenant settings may include attendance_locations: [{ latitude, longitude, radius_meters }]
    | If empty, check-in/check-out are allowed from any location.
    */
    'attendance' => [
        'geofence_enabled' => env('HR_ATTENDANCE_GEOFENCE_ENABLED', false),
    ],

    'zatca' => [
        'enabled' => env('ZATCA_ENABLED', false),
        'environment' => env('ZATCA_ENVIRONMENT', 'sandbox'), // sandbox | production
        'sandbox' => [
            'base_url' => env('ZATCA_SANDBOX_URL', 'https://gw-fatoora.zatca.gov.sa/e-invoicing/developer-portal'),
            'compliance' => '/compliance',                    // POST طلب Compliance CSID (CSR + OTP)
            'compliance_invoices' => '/compliance/invoices',  // POST اختبار الامتثال (فواتير تجريبية)
            'production_csids' => '/production/csids',        // POST طلب Production CSID
        ],
        'production' => [
            'base_url' => env('ZATCA_PRODUCTION_URL', 'https://gw-fatoora.zatca.gov.sa/e-invoicing/core'),
            'clearance_single' => '/invoices/clearance/single', // POST فاتورة ضريبية B2B
            'reporting_single' => '/invoices/reporting/single',  // POST فاتورة مبسطة B2C
        ],
        'api_url' => env('ZATCA_API_URL', 'https://gw-fatoora.zatca.gov.sa/e-invoicing/developer-portal'), // للتوافق مع الكود القديم
    ],
];









