<?php

namespace App\Services;

use App\Models\Invoice;
use Illuminate\Support\Facades\Http;
use DOMDocument;

class ZatcaService
{
    protected $apiUrl;
    protected $environment;

    public function __construct()
    {
        $this->apiUrl = config('merp.zatca.api_url');
        $this->environment = config('merp.zatca.environment');
    }

    /**
     * توليد XML للفاتورة بتنسيق UBL 2.1
     */
    public function generateXml($invoice): string
    {
        $doc = new DOMDocument('1.0', 'UTF-8');
        $doc->formatOutput = true;

        // إنشاء عنصر الفاتورة الرئيسي
        $invoiceElement = $doc->createElementNS(
            'urn:oasis:names:specification:ubl:schema:xsd:Invoice-2',
            'Invoice'
        );

        // إضافة الـ namespaces
        $invoiceElement->setAttribute('xmlns:cac', 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2');
        $invoiceElement->setAttribute('xmlns:cbc', 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2');
        $invoiceElement->setAttribute('xmlns:ext', 'urn:oasis:names:specification:ubl:schema:xsd:CommonExtensionComponents-2');

        $doc->appendChild($invoiceElement);

        // رقم الفاتورة
        $id = $doc->createElement('cbc:ID', $invoice->number ?? 'INV-001');
        $invoiceElement->appendChild($id);

        // تاريخ الإصدار
        $issueDate = $doc->createElement('cbc:IssueDate', $invoice->date ?? date('Y-m-d'));
        $invoiceElement->appendChild($issueDate);

        // نوع الفاتورة
        $invoiceTypeCode = $doc->createElement('cbc:InvoiceTypeCode', '388');
        $invoiceTypeCode->setAttribute('name', '0100000');
        $invoiceElement->appendChild($invoiceTypeCode);

        // العملة
        $currencyCode = $doc->createElement('cbc:DocumentCurrencyCode', 'SAR');
        $invoiceElement->appendChild($currencyCode);

        // TODO: إضافة باقي عناصر الفاتورة

        return $doc->saveXML();
    }

    /**
     * توقيع الفاتورة
     */
    public function signInvoice(string $xml, string $certificatePath, string $privateKeyPath): string
    {
        // TODO: تنفيذ التوقيع الرقمي
        return $xml;
    }

    /**
     * إرسال الفاتورة إلى ZATCA
     */
    public function sendInvoice($invoice): array
    {
        if (!config('merp.zatca.enabled')) {
            return [
                'success' => false,
                'message' => 'ZATCA integration is disabled',
            ];
        }

        $xml = $this->generateXml($invoice);
        $signedXml = $this->signInvoice($xml, '', '');

        // إرسال للـ API
        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/xml',
                'Accept' => 'application/json',
            ])->post($this->apiUrl . '/invoices/reporting/single', [
                'invoice' => base64_encode($signedXml),
            ]);

            return [
                'success' => $response->successful(),
                'data' => $response->json(),
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * التحقق من صحة الفاتورة
     */
    public function validateInvoice($invoice): array
    {
        $xml = $this->generateXml($invoice);

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/xml',
                'Accept' => 'application/json',
            ])->post($this->apiUrl . '/invoices/compliance', [
                'invoice' => base64_encode($xml),
            ]);

            return [
                'valid' => $response->successful(),
                'errors' => $response->json('validationResults.errors', []),
                'warnings' => $response->json('validationResults.warnings', []),
            ];
        } catch (\Exception $e) {
            return [
                'valid' => false,
                'errors' => [$e->getMessage()],
            ];
        }
    }

    /**
     * توليد QR Code للفاتورة
     */
    public function generateQrCode($invoice): string
    {
        // TLV format for ZATCA QR
        $tlv = '';

        // Tag 1: Seller Name
        $tlv .= $this->encodeTlv(1, $invoice->seller_name ?? 'MERP');

        // Tag 2: VAT Number
        $tlv .= $this->encodeTlv(2, $invoice->vat_number ?? '');

        // Tag 3: Timestamp
        $tlv .= $this->encodeTlv(3, $invoice->date ?? date('Y-m-d\TH:i:s\Z'));

        // Tag 4: Total with VAT
        $tlv .= $this->encodeTlv(4, number_format($invoice->total ?? 0, 2, '.', ''));

        // Tag 5: VAT Amount
        $tlv .= $this->encodeTlv(5, number_format($invoice->vat_amount ?? 0, 2, '.', ''));

        return base64_encode($tlv);
    }

    /**
     * Encode TLV
     */
    protected function encodeTlv(int $tag, string $value): string
    {
        return chr($tag) . chr(strlen($value)) . $value;
    }
}









