<?php

namespace App\Services;

use App\Models\Accounting\Invoice;
use App\Models\ZatcaCertificate;
use App\Models\Tenant;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use DOMDocument;

class ZatcaService
{
    protected string $environment;
    protected string $baseUrl;

    public function __construct()
    {
        $this->environment = config('merp.zatca.environment', 'sandbox');
        $config = $this->environment === 'production'
            ? config('merp.zatca.production', [])
            : config('merp.zatca.sandbox', []);
        $this->baseUrl = $config['base_url'] ?? config('merp.zatca.api_url', '');
    }

    /**
     * توليد XML للفاتورة بتنسيق UBL 2.1 (متوافق مع ZATCA)
     */
    public function generateXml(Invoice $invoice): string
    {
        $doc = new DOMDocument('1.0', 'UTF-8');
        $doc->formatOutput = true;

        $invoiceElement = $doc->createElementNS(
            'urn:oasis:names:specification:ubl:schema:xsd:Invoice-2',
            'Invoice'
        );
        $invoiceElement->setAttribute('xmlns:cac', 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2');
        $invoiceElement->setAttribute('xmlns:cbc', 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2');
        $invoiceElement->setAttribute('xmlns:ext', 'urn:oasis:names:specification:ubl:schema:xsd:CommonExtensionComponents-2');
        $doc->appendChild($invoiceElement);

        $invoiceElement->appendChild($doc->createElement('cbc:ID', $invoice->invoice_number ?? 'INV-001'));
        $invoiceElement->appendChild($doc->createElement('cbc:IssueDate', $invoice->invoice_date ? $invoice->invoice_date->format('Y-m-d') : date('Y-m-d')));
        $invoiceTypeCode = $doc->createElement('cbc:InvoiceTypeCode', '388');
        $invoiceTypeCode->setAttribute('name', '0100000');
        $invoiceElement->appendChild($invoiceTypeCode);
        $invoiceElement->appendChild($doc->createElement('cbc:DocumentCurrencyCode', $invoice->currency ?? 'SAR'));

        return $doc->saveXML();
    }

    /**
     * توقيع الفاتورة (يُستخدم مع الشهادة والمفتاح الخاص)
     */
    public function signInvoice(string $xml, string $certificatePath, string $privateKeyPath): string
    {
        // TODO: تنفيذ التوقيع الرقمي باستخدام OpenSSL عند ربط الشهادات
        return $xml;
    }

    /**
     * توليد QR Code للفاتورة بتنسيق TLV (متطلب ZATCA)
     * Tag 1: Seller name, 2: VAT number, 3: Timestamp, 4: Total with VAT, 5: VAT amount
     */
    public function generateQrCode(Invoice $invoice, ?Tenant $tenant = null): string
    {
        $tenant = $tenant ?? $invoice->tenant;
        $sellerName = $invoice->seller_name ?: ($tenant->name ?? 'MERP');
        $sellerVat = $invoice->seller_tax_number ?: ($tenant->tax_number ?? '');
        $timestamp = $invoice->issued_at
            ? $invoice->issued_at->format('Y-m-d\TH:i:s\Z')
            : ($invoice->invoice_date ? $invoice->invoice_date->format('Y-m-d') . 'T00:00:00Z' : date('Y-m-d\TH:i:s\Z'));
        $totalWithVat = number_format((float) $invoice->total, 2, '.', '');
        $vatAmount = number_format((float) $invoice->vat_amount, 2, '.', '');

        $tlv = '';
        $tlv .= $this->encodeTlv(1, $sellerName);
        $tlv .= $this->encodeTlv(2, $sellerVat);
        $tlv .= $this->encodeTlv(3, $timestamp);
        $tlv .= $this->encodeTlv(4, $totalWithVat);
        $tlv .= $this->encodeTlv(5, $vatAmount);

        return base64_encode($tlv);
    }

    protected function encodeTlv(int $tag, string $value): string
    {
        return chr($tag) . chr(strlen($value)) . $value;
    }

    /**
     * إرسال الفاتورة إلى ZATCA حسب النوع:
     * - فاتورة ضريبية (B2B) → clearance/single
     * - فاتورة مبسطة (B2C) → reporting/single
     */
    public function submitInvoice(Invoice $invoice): array
    {
        if (!config('merp.zatca.enabled')) {
            return ['success' => false, 'message' => 'ZATCA integration is disabled'];
        }

        $xml = $this->generateXml($invoice);
        $cert = ZatcaCertificate::where('tenant_id', $invoice->tenant_id)->production()->latest()->first();
        if (!$cert) {
            $signedXml = $xml; // بدون توقيع إذا لم توجد شهادة إنتاج
        } else {
            $signedXml = $this->signInvoice($xml, '', '');
        }

        $payload = base64_encode($signedXml);
        $isB2B = in_array($invoice->invoice_type, ['فاتورة_ضريبية', 'فاتورة_تصدير', 'فاتورة_استيراد']);
        $endpoint = $isB2B
            ? (config('merp.zatca.production.clearance_single') ?? '/invoices/clearance/single')
            : (config('merp.zatca.production.reporting_single') ?? '/invoices/reporting/single');

        $url = rtrim($this->baseUrl, '/') . $endpoint;

        try {
            $response = Http::timeout(30)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ])
                ->post($url, ['invoice' => $payload]);

            $success = $response->successful();
            $body = $response->json();

            return [
                'success' => $success,
                'message' => $body['message'] ?? ($success ? 'OK' : $response->body()),
                'data' => $body,
            ];
        } catch (\Exception $e) {
            Log::error('ZATCA submit error: ' . $e->getMessage(), ['invoice_id' => $invoice->id]);
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * التحقق من صحة الفاتورة (بيئة الامتثال)
     */
    public function validateInvoice(Invoice $invoice): array
    {
        $xml = $this->generateXml($invoice);
        $url = rtrim($this->baseUrl, '/') . (config('merp.zatca.sandbox.compliance_invoices') ?? '/compliance/invoices');

        try {
            $response = Http::timeout(30)
                ->withHeaders(['Content-Type' => 'application/json', 'Accept' => 'application/json'])
                ->post($url, ['invoice' => base64_encode($xml)]);

            return [
                'valid' => $response->successful(),
                'errors' => $response->json('validationResults.errors', []),
                'warnings' => $response->json('validationResults.warnings', []),
                'body' => $response->json(),
            ];
        } catch (\Exception $e) {
            return ['valid' => false, 'errors' => [$e->getMessage()]];
        }
    }

    /**
     * توليد طلب توقيع الشهادة (CSR) - للمرحلة 1 من الاعتماد
     */
    public function generateCSR(Tenant $tenant): array
    {
        // TODO: توليد مفتاح خاص و CSR بناءً على بيانات المنشأة (الرقم الضريبي، الاسم، إلخ)
        return ['success' => false, 'message' => 'Not implemented - use ZATCA portal documentation'];
    }

    /**
     * طلب شهادة الامتثال (Compliance CSID) - المرحلة 3
     */
    public function requestComplianceCSID(string $otp, string $csrContent): array
    {
        $url = rtrim($this->baseUrl, '/') . (config('merp.zatca.sandbox.compliance') ?? '/compliance');
        try {
            $response = Http::post($url, [
                'csr' => $csrContent,
                'otp' => $otp,
            ]);
            return [
                'success' => $response->successful(),
                'binarySecurityToken' => $response->json('binarySecurityToken'),
                'secret' => $response->json('secret'),
                'data' => $response->json(),
            ];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * طلب شهادة الإنتاج (Production CSID) - المرحلة 5
     */
    public function requestProductionCSID(string $tenantId): array
    {
        $cert = ZatcaCertificate::where('tenant_id', $tenantId)->compliance()->latest()->first();
        if (!$cert) {
            return ['success' => false, 'message' => 'No compliance certificate found'];
        }
        $url = rtrim($this->baseUrl, '/') . (config('merp.zatca.sandbox.production_csids') ?? '/production/csids');
        try {
            $response = Http::post($url, [
                'compliance_request_id' => $cert->request_id,
                'binary_security_token' => $cert->binary_security_token,
            ]);
            return [
                'success' => $response->successful(),
                'data' => $response->json(),
            ];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}
