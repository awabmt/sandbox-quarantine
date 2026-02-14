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

        $portalDeviceUuid = isset($input['portal_device_uuid']) && $input['portal_device_uuid'] !== ''
            ? trim(strtolower($input['portal_device_uuid']))
            : null;

        // تنسيق ZATCA: 1-SME-2-SME-3-{uuid} — إذا أدخل المستخدم معرّف جهاز المنصة نربط نفس الجهاز
        $device = $this->getOrCreateDeviceForCsr($tenant, $invoiceType, $location, $portalDeviceUuid);
        if (is_array($device)) {
            return $device; // ['success' => false, 'message' => ...]
        }

        // تنسيق المنصة: 1-SME|2-SME|3-{uuid} — نستخدمه في الشهادة ليطابق جهاز المنصة؛ التهريب في المولّد
        $commonName = '1-SME|2-SME|3-' . $device->id;
        $device->common_name = $commonName;
        $device->serial_number = $commonName;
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

    /**
     * الحصول على جهاز قائم قابِل لإعادة التوليد أو إنشاء جهاز جديد.
     * إذا تم تمرير portal_device_uuid (معرّف الجهاز من منصة ZATCA) نربط نفس الجهاز ليقبل OTP.
     *
     * @param string|null $portalDeviceUuid معرّف الجهاز من المنصة (مثل fcc998f6-0094-4b0b-af75-7cb74ab80112)
     * @return ZatcaDevice|array{success: false, message: string}
     */
    protected function getOrCreateDeviceForCsr(Tenant $tenant, string $invoiceType, string $location, ?string $portalDeviceUuid = null): ZatcaDevice|array
    {
        if ($portalDeviceUuid !== null) {
            $portalDeviceUuid = strtolower(trim($portalDeviceUuid));
            // التحقق بالمعرّف أولاً (أي tenant) لتجنب Duplicate entry for key PRIMARY
            $existingById = ZatcaDevice::find($portalDeviceUuid);
            if ($existingById) {
                if ($existingById->tenant_id !== $tenant->id) {
                    return [
                        'success' => false,
                        'message' => app()->getLocale() === 'ar'
                            ? 'معرّف الجهاز هذا مرتبط بشركة أخرى. استخدم معرّف جهاز أنشأته لهذه الشركة في المنصة.'
                            : 'This device ID is linked to another company. Use a device ID you created for this company on the portal.',
                    ];
                }
                $linked = $existingById;
                if (in_array($linked->status, ['compliance_issued', 'production_issued'])) {
                    return [
                        'success' => false,
                        'message' => __('This device is already issued. Use it for invoicing or enter a different portal device UUID.'),
                    ];
                }
                $linked->invoice_type = $invoiceType;
                $linked->location = $location ?: null;
                $linked->status = 'draft';
                $linked->save();
                return $linked;
            }
            $device = new ZatcaDevice();
            $device->id = $portalDeviceUuid;
            $device->tenant_id = $tenant->id;
            $device->invoice_type = $invoiceType;
            $device->location = $location ?: null;
            $device->status = 'draft';
            $device->common_name = '1-SME-2-SME-3-' . $portalDeviceUuid;
            $device->serial_number = '1-SME-2-SME-3-' . $portalDeviceUuid;
            $device->save();
            return $device;
        }

        $existing = ZatcaDevice::where('tenant_id', $tenant->id)
            ->orderBy('created_at', 'desc')
            ->first();

        if ($existing && in_array($existing->status, ['compliance_issued', 'production_issued'])) {
            return [
                'success' => false,
                'message' => __('This device is already issued. Use the same device for invoicing or contact support for a new device.'),
            ];
        }

        if ($existing && in_array($existing->status, ['draft', 'csr_generated'])) {
            $existing->invoice_type = $invoiceType;
            $existing->location = $location ?: null;
            $existing->status = 'draft';
            $existing->save();
            return $existing;
        }

        $tempUuid = Str::uuid()->toString();
        $device = new ZatcaDevice();
        $device->tenant_id = $tenant->id;
        $device->invoice_type = $invoiceType;
        $device->location = $location ?: null;
        $device->status = 'draft';
        $device->serial_number = '1-SME-2-SME-3-' . $tempUuid;
        $device->common_name = '1-SME-2-SME-3-' . $tempUuid;
        $device->save();

        $device->common_name = '1-SME-2-SME-3-' . $device->id;
        $device->serial_number = $device->common_name;
        $device->save();

        return $device;
    }

    protected function deviceStoragePath(string $tenantId, string $deviceId): string
    {
        return trim(config('zatca.storage_dir', 'zatca') . '/' . $tenantId . '/' . $deviceId, '/');
    }
}
