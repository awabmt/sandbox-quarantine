<?php

return [
    /*
    |--------------------------------------------------------------------------
    | ZATCA Phase 2 - إعدادات الفوترة الإلكترونية
    |--------------------------------------------------------------------------
    */

    'sandbox' => env('ZATCA_SANDBOX', true),

    'base_url_sandbox' => env('ZATCA_SANDBOX_URL', 'https://gw-fatoora.zatca.gov.sa/e-invoicing/developer-portal'),
    'base_url_production' => env('ZATCA_PRODUCTION_URL', 'https://gw-fatoora.zatca.gov.sa/e-invoicing/core'),

    'default_invoice_type' => env('ZATCA_DEFAULT_INVOICE_TYPE', '1100'),

    'storage_disk' => env('ZATCA_STORAGE_DISK', 'local'),
    'storage_dir' => 'zatca',

    /*
    | مسار التخزين: storage/app/zatca/{tenant_id}/{device_id}/
    */
];
