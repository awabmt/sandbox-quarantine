<?php

namespace App\Services\Zatca;

use App\Models\ZatcaDevice;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ZatcaApiService
{
    protected string $baseUrl;

    public function __construct()
    {
        $sandbox = config('zatca.sandbox', true);
        $this->baseUrl = $sandbox
            ? rtrim(config('zatca.base_url_sandbox', ''), '/')
            : rtrim(config('zatca.base_url_production', ''), '/');
    }

    /**
     * طلب شهادة الامتثال (Compliance CSID).
     * POST {base_url}/compliance
     * Headers: OTP, Accept-Version: V2, Content-Type: application/json
     * Body: { "csr": "<base64>" }
     */
    public function requestComplianceCsid(string $csrBase64, string $otp): array
    {
        $url = $this->baseUrl . '/compliance';

        try {
            $response = Http::timeout(30)
                ->withHeaders([
                    'OTP' => $otp,
                    'Accept-Version' => 'V2',
                    'Content-Type' => 'application/json',
                ])
                ->post($url, ['csr' => $csrBase64]);

            $body = $response->json();
            $success = $response->successful();

            if (!$success) {
                $message = $body['message'] ?? $body['error'] ?? $response->body();
                if (is_array($message)) {
                    $message = json_encode($message);
                }
                Log::warning('ZATCA compliance request failed', [
                    'status' => $response->status(),
                    'body' => $body,
                ]);
                $displayMessage = $message;
                if (stripos($message, 'Invalid Request') !== false || stripos($message, 'invalid request') !== false) {
                    $displayMessage = app()->getLocale() === 'ar'
                        ? 'استجابة ZATCA: «طلب غير صالح». جرّب: 1) حدّث الصفحة (F5) وأدخل OTP مرة أخرى. 2) تأكد أن OTP صادر للجهاز نفسه (1-SME|2-SME|3-معرّفك) ولم ينتهِ. 3) أعد توليد CSR في الخطوة 2 مع معرّف جهاز المنصة ثم اطلب OTP جديداً من المنصة.'
                        : 'ZATCA returned "Invalid Request". Try: 1) Refresh the page (F5), re-enter OTP. 2) Ensure OTP is for the same device (1-SME|2-SME|3-your-uuid) and not expired. 3) Regenerate CSR in Step 2 with the portal device UUID, then request a new OTP from the portal.';
                }
                return [
                    'success' => false,
                    'message' => $displayMessage,
                ];
            }

            return [
                'success' => true,
                'binarySecurityToken' => $body['binarySecurityToken'] ?? null,
                'secret' => $body['secret'] ?? null,
                'requestID' => $body['requestID'] ?? null,
            ];
        } catch (\Exception $e) {
            Log::error('ZATCA compliance request exception: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * طلب شهادة الإنتاج (Production CSID).
     * POST {base_url}/production/csids
     * BasicAuth: compliance_csid + compliance_secret
     * Body: { "compliance_request_id": "..." }
     */
    public function requestProductionCsid(string $complianceRequestId, string $complianceCsid, string $complianceSecret): array
    {
        $url = $this->baseUrl . '/production/csids';

        try {
            $response = Http::timeout(30)
                ->withBasicAuth($complianceCsid, $complianceSecret)
                ->withHeaders([
                    'Accept-Version' => 'V2',
                    'Content-Type' => 'application/json',
                ])
                ->post($url, ['compliance_request_id' => $complianceRequestId]);

            $body = $response->json();
            $success = $response->successful();

            if (!$success) {
                $message = $body['message'] ?? $body['error'] ?? $response->body();
                Log::warning('ZATCA production request failed', [
                    'status' => $response->status(),
                    'body' => $body,
                ]);
                return [
                    'success' => false,
                    'message' => is_string($message) ? $message : json_encode($message),
                ];
            }

            return [
                'success' => true,
                'binarySecurityToken' => $body['binarySecurityToken'] ?? null,
                'secret' => $body['secret'] ?? null,
            ];
        } catch (\Exception $e) {
            Log::error('ZATCA production request exception: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * إرسال طلب الامتثال وحفظ النتائج في الجهاز والشركة.
     */
    public function submitComplianceAndSave(ZatcaDevice $device, string $otp): array
    {
        $csrBase64 = $device->csr_base64;
        if (empty($csrBase64)) {
            return ['success' => false, 'message' => __('CSR not found. Generate CSR first.')];
        }

        $result = $this->requestComplianceCsid($csrBase64, $otp);

        if (!$result['success']) {
            $device->last_error_message = $result['message'] ?? 'Unknown error';
            $device->save();
            $device->tenant->zatca_last_error_message = $device->last_error_message;
            $device->tenant->save();
            return $result;
        }

        $device->compliance_csid = $result['binarySecurityToken'] ?? null;
        $device->compliance_secret = $result['secret'] ?? null;
        $device->compliance_request_id = $result['requestID'] ?? null;
        $device->status = 'compliance_issued';
        $device->compliance_requested_at = now();
        $device->last_error_message = null;
        $device->save();

        $tenant = $device->tenant;
        $tenant->zatca_status = 'compliance';
        $tenant->zatca_compliance_requested_at = now();
        $tenant->zatca_last_error_message = null;
        $tenant->save();

        Log::info('ZATCA compliance issued', ['tenant_id' => $tenant->id, 'device_id' => $device->id]);

        return [
            'success' => true,
            'message' => __('Compliance CSID issued successfully. You can now request Production CSID when ready.'),
        ];
    }

    /**
     * طلب شهادة الإنتاج وحفظ النتائج.
     */
    public function submitProductionAndSave(ZatcaDevice $device): array
    {
        if ($device->status !== 'compliance_issued') {
            return ['success' => false, 'message' => __('Device must have Compliance CSID first.')];
        }
        if (empty($device->compliance_request_id) || empty($device->compliance_csid) || empty($device->compliance_secret)) {
            return ['success' => false, 'message' => __('Compliance credentials missing.')];
        }

        $result = $this->requestProductionCsid(
            $device->compliance_request_id,
            $device->compliance_csid,
            $device->compliance_secret
        );

        if (!$result['success']) {
            $device->last_error_message = $result['message'] ?? 'Unknown error';
            $device->save();
            $device->tenant->zatca_last_error_message = $device->last_error_message;
            $device->tenant->save();
            return $result;
        }

        $device->production_csid = $result['binarySecurityToken'] ?? null;
        $device->production_secret = $result['secret'] ?? null;
        $device->status = 'production_issued';
        $device->production_requested_at = now();
        $device->last_error_message = null;
        $device->save();

        $tenant = $device->tenant;
        $tenant->zatca_status = 'production';
        $tenant->zatca_production_requested_at = now();
        $tenant->zatca_last_error_message = null;
        $tenant->save();

        Log::info('ZATCA production issued', ['tenant_id' => $tenant->id, 'device_id' => $device->id]);

        return [
            'success' => true,
            'message' => __('Production CSID issued successfully. You can now issue ZATCA-compliant invoices.'),
        ];
    }
}
