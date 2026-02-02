<?php

namespace App\Services\Zatca;

use App\Models\Accounting\Invoice;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * توقيع فواتير ZATCA (UBL/XML) وتوليد QR.
 * MVP: placeholder لحفظ XML وتسجيل جاهزية الفاتورة للإرسال.
 * لاحقاً: buildUblXml + signXml + generateQr بتوقيع حقيقي.
 */
class ZatcaInvoiceSigner
{
    /**
     * بناء UBL/XML للفاتورة (متوافق ZATCA).
     * TODO: تنفيذ UBL 2.1 كامل عند ربط الشهادات.
     */
    public function buildUblXml(Invoice $invoice): string
    {
        $doc = new \DOMDocument('1.0', 'UTF-8');
        $doc->formatOutput = true;
        $root = $doc->createElementNS('urn:oasis:names:specification:ubl:schema:xsd:Invoice-2', 'Invoice');
        $root->setAttributeNS('http://www.w3.org/2000/xmlns/', 'xmlns:cac', 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2');
        $root->setAttributeNS('http://www.w3.org/2000/xmlns/', 'xmlns:cbc', 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2');
        $doc->appendChild($root);

        $cbc = function ($tag, $value) use ($doc) {
            return $doc->createElement('cbc:' . $tag, htmlspecialchars($value ?? '', ENT_XML1, 'UTF-8'));
        };
        $root->appendChild($cbc('ID', $invoice->invoice_number));
        $root->appendChild($cbc('IssueDate', $invoice->invoice_date ? $invoice->invoice_date->format('Y-m-d') : date('Y-m-d')));
        $root->appendChild($cbc('DocumentCurrencyCode', $invoice->currency ?? 'SAR'));

        return $doc->saveXML();
    }

    /**
     * توقيع XML بالمفتاح الخاص (placeholder - يُرجع نفس XML حالياً).
     * TODO: تنفيذ التوقيع الرقمي باستخدام OpenSSL عند ربط الشهادات.
     */
    public function signXml(string $xml, string $privateKeyPath): string
    {
        if (!File::exists($privateKeyPath)) {
            Log::warning('ZatcaInvoiceSigner: private key not found at ' . $privateKeyPath);
            return $xml;
        }
        // TODO: OpenSSL sign
        return $xml;
    }

    /**
     * توليد QR للفاتورة (TLV base64).
     */
    public function generateQr(Invoice $invoice): string
    {
        $tenant = $invoice->tenant;
        $sellerName = $invoice->seller_name ?: ($tenant->name ?? '');
        $sellerVat = $invoice->seller_tax_number ?: ($tenant->vat_number ?? $tenant->tax_number ?? '');
        $timestamp = $invoice->issued_at
            ? $invoice->issued_at->format('Y-m-d\TH:i:s\Z')
            : ($invoice->invoice_date ? $invoice->invoice_date->format('Y-m-d') . 'T00:00:00Z' : date('Y-m-d\TH:i:s\Z'));
        $totalWithVat = number_format((float) $invoice->total, 2, '.', '');
        $vatAmount = number_format((float) $invoice->vat_amount, 2, '.', '');

        $tlv = chr(1) . chr(strlen($sellerName)) . $sellerName
            . chr(2) . chr(strlen($sellerVat)) . $sellerVat
            . chr(3) . chr(strlen($timestamp)) . $timestamp
            . chr(4) . chr(strlen($totalWithVat)) . $totalWithVat
            . chr(5) . chr(strlen($vatAmount)) . $vatAmount;

        return base64_encode($tlv);
    }

    /**
     * حفظ XML placeholder في التخزين وتسجيل جاهزية الفاتورة للإرسال (MVP).
     */
    public function prepareForSubmission(Invoice $invoice): array
    {
        $tenant = $invoice->tenant;
        $device = \App\Models\ZatcaDevice::defaultForTenant($tenant->id, $tenant->zatca_status === 'production');
        $privateKeyPath = $device ? storage_path('app/' . $device->private_key_path) : null;

        $xml = $this->buildUblXml($invoice);
        $signedXml = $privateKeyPath ? $this->signXml($xml, $privateKeyPath) : $xml;

        $dir = config('zatca.storage_dir', 'zatca') . '/' . $tenant->id . '/invoices';
        $filename = $invoice->id . '_' . $invoice->invoice_number . '.xml';
        $path = $dir . '/' . $filename;

        Storage::disk(config('zatca.storage_disk', 'local'))->put($path, $signedXml);

        Log::info('ZATCA invoice prepared for submission', [
            'invoice_id' => $invoice->id,
            'path' => $path,
        ]);

        return [
            'path' => $path,
            'ready_for_submission' => true,
        ];
    }
}
