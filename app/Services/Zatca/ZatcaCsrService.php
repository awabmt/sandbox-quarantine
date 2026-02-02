<?php

namespace App\Services\Zatca;

use App\Models\Tenant;
use App\Models\ZatcaDevice;
use App\Services\Zatca\Generators\ZatcaCsrGenerator;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ZatcaCsrService
{
    public function __construct(
        protected ZatcaCsrGenerator $generator
    ) {}

    /**
     * إنشاء جهاز جديد وتوليد CSR + Private Key وحفظ الملفات.
     *
     * @param Tenant $tenant
     * @param array $input [vat_number, legal_name, address, city, invoice_type]
     * @return array{success: bool, device?: ZatcaDevice, message?: string}
     */
    public function generateAndStore(Tenant $tenant, array $input): array
    {
        $vatNumber = $input['vat_number'] ?? $tenant->vat_number ?? $tenant->tax_number ?? '';
        $legalName = $input['legal_name'] ?? $tenant->legal_name ?? $tenant->name ?? '';
        $address = $input['address'] ?? $tenant->address ?? '';
        $city = $input['city'] ?? $tenant->city ?? '';
        $invoiceType = $input['invoice_type'] ?? config('zatca.default_invoice_type', '1100');
        $location = trim($city . ' ' . $address);

        if (!ZatcaCsrGenerator::validateVatNumber($vatNumber)) {
            return [
                'success' => false,
                'message' => __('VAT number must be 15 digits and start and end with 3'),
            ];
        }
        if (!ZatcaCsrGenerator::validateInvoiceType($invoiceType)) {
            return [
                'success' => false,
                'message' => __('Invoice type must be 4 digits'),
            ];
        }
        if (empty(trim($legalName))) {
            return [
                'success' => false,
                'message' => __('Legal name is required'),
            ];
        }

        $commonName = $this->buildCommonName($tenant);

        // إعادة استخدام الجهاز إن وُجد بنفس common_name (يتجنب Duplicate entry)
        $device = ZatcaDevice::firstOrCreate(
            [
                'tenant_id' => $tenant->id,
                'common_name' => $commonName,
            ],
            [
                'invoice_type' => $invoiceType,
                'location' => $location ?: null,
                'serial_number' => '1-ERP-2-V1-3-TEMP',
                'status' => 'draft',
            ]
        );

        if (!$device->wasRecentlyCreated) {
            // تحديث الجهاز الموجود إذا كان في حالة يمكن إعادة التوليد فيها
            if (in_array($device->status, ['compliance_issued', 'production_issued'])) {
                return [
                    'success' => false,
                    'message' => __('This device is already issued. Create a new device with a different identifier for a new CSR.'),
                ];
            }
            $device->invoice_type = $invoiceType;
            $device->location = $location ?: null;
            $device->status = 'draft';
            $device->serial_number = '1-ERP-2-V1-3-TEMP';
            $device->save();
        }

        $device->serial_number = $this->buildSerialNumber($device);
        $device->save();

        $organizationUnit = $input['organization_unit'] ?? 'Main Branch';
        $result = $this->generator->generate(
            $device->common_name,
            $legalName,
            $device->serial_number,
            $vatNumber,
            $location ?: null,
            $organizationUnit,
            $invoiceType
        );

        if (isset($result['success']) && $result['success'] === false) {
            $device->last_error_message = $result['message'] ?? 'CSR generation failed';
            $device->save();
            return [
                'success' => false,
                'message' => $result['message'] ?? 'CSR generation failed',
            ];
        }

        $basePath = $this->deviceStoragePath($tenant->id, $device->id);
        $disk = config('zatca.storage_disk', 'local');
        $fullPath = storage_path('app/' . trim(config('zatca.storage_dir', 'zatca') . '/' . $tenant->id . '/' . $device->id, '/'));

        if (!File::isDirectory($fullPath)) {
            File::makeDirectory($fullPath, 0750, true);
        }

        $privateKeyPath = $fullPath . '/private_key.pem';
        $csrPath = $fullPath . '/csr.pem';
        $csrBase64Path = $fullPath . '/csr_base64.txt';

        File::put($privateKeyPath, $result['private_key_pem'], true);
        File::put($csrPath, $result['csr_pem'], true);
        File::put($csrBase64Path, $result['csr_base64'], true);

        if (function_exists('chmod')) {
            @chmod($privateKeyPath, 0600);
            @chmod($csrPath, 0640);
            @chmod($csrBase64Path, 0640);
        }

        $relativeDir = trim(config('zatca.storage_dir', 'zatca') . '/' . $tenant->id . '/' . $device->id, '/');
        $device->private_key_path = $relativeDir . '/private_key.pem';
        $device->csr_path = $relativeDir . '/csr.pem';
        $device->csr_base64_path = $relativeDir . '/csr_base64.txt';
        $device->csr_base64 = $result['csr_base64'];
        $device->status = 'csr_generated';
        $device->csr_generated_at = now();
        $device->last_error_message = null;
        $device->save();

        $tenant->zatca_status = 'csr_generated';
        $tenant->zatca_csr_generated_at = now();
        $tenant->zatca_last_error_message = null;
        $tenant->save();

        Log::info('ZATCA CSR generated', ['tenant_id' => $tenant->id, 'device_id' => $device->id]);

        return [
            'success' => true,
            'device' => $device,
        ];
    }

    protected function buildCommonName(Tenant $tenant): string
    {
        return 'ERP-' . Str::slug($tenant->id) . '-' . (config('app.env') ?: 'local');
    }

    protected function buildSerialNumber(ZatcaDevice $device): string
    {
        $short = str_replace('-', '', Str::limit($device->id, 8, ''));
        return '1-ERP-2-V1-3-' . strtoupper($short);
    }

    protected function deviceStoragePath(string $tenantId, string $deviceId): string
    {
        return trim(config('zatca.storage_dir', 'zatca') . '/' . $tenantId . '/' . $deviceId, '/');
    }
}
