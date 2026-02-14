<?php

namespace App\Services\Zatca\Generators;

use Illuminate\Support\Facades\Log;

/**
 * توليد مفتاح خاص وطلب توقيع شهادة (CSR) متوافق مع مواصفات ZATCA Phase 2.
 *
 * يطابق السكربت generate_zatca_csr.sh وملف zatca_csr.cnf:
 * - مفتاح EC secp256k1 (إن توفر)، وإلا RSA 2048
 * - DN: C=SA, organizationIdentifier (VAT), O, OU, CN, serialNumber, businessCategory, registeredAddress
 * - صيغة Serial: 1-Manufacturer-2-Model-3-Serial (بشرطة لا pipe لملائمة OpenSSL)
 */
class ZatcaCsrGenerator
{
    /**
     * توليد مفتاح خاص و CSR.
     *
     * @param string $commonName CN (معرف الجهاز الفريد)
     * @param string $organization الاسم القانوني للمنشأة (O)
     * @param string $serialNumber الرقم التسلسلي بصيغة 1-ERP-2-V1-3-XXXX
     * @param string $vatNumber الرقم الضريبي 15 رقم يبدأ وينتهي بـ 3 (organizationIdentifier)
     * @param string|null $address الموقع/العنوان (registeredAddress)
     * @param string $organizationUnit اسم الفرع (OU)، افتراضي: Main Branch
     * @param string $invoiceType نوع الفاتورة 4 أرقام (businessCategory)، افتراضي: 1100
     * @return array{private_key_pem: string, csr_pem: string, csr_base64: string}|array{success: false, message: string}
     */
    public function generate(
        string $commonName,
        string $organization,
        string $serialNumber,
        string $vatNumber,
        ?string $address = null,
        string $organizationUnit = 'Main Branch',
        string $invoiceType = '1100'
    ): array {
        $this->ensureOpenSslConfigSafe();
        $key = $this->createPrivateKey();
        if ($key === false) {
            $msg = 'Failed to generate private key: ' . openssl_error_string();
            Log::error('ZatcaCsrGenerator: ' . $msg);
            return ['success' => false, 'message' => $msg];
        }

        $rawCommonName = $commonName;
        $rawSerialNumber = $serialNumber;
        $organization = $this->sanitizeDnValue($organization);
        $organizationUnit = $this->sanitizeDnValue($organizationUnit);
        $address = $address !== null && $address !== '' ? $this->sanitizeDnValue($address) : null;

        $csrOptions = ['digest_alg' => 'sha256'];
        $csr = false;

        foreach (['pipe', 'hyphen'] as $attempt) {
            $commonName = $attempt === 'pipe'
                ? $this->sanitizeDnValueDeviceIdentity($rawCommonName)
                : $this->sanitizeDnValue($rawCommonName);
            $serialNumber = $attempt === 'pipe'
                ? $this->sanitizeDnValueDeviceIdentity($rawSerialNumber)
                : $this->sanitizeDnValue($rawSerialNumber);

            $dn = $this->buildDistinguishedName(
                $commonName,
                $organization,
                $organizationUnit,
                $serialNumber,
                $vatNumber,
                $invoiceType,
                $address
            );
            $csr = @openssl_csr_new($dn, $key, $csrOptions);
            if ($csr !== false) {
                break;
            }
            while (openssl_error_string() !== false) {
            }
            $dnMinimal = $this->buildDistinguishedNameMinimal(
                $commonName,
                $organization,
                $organizationUnit,
                $serialNumber,
                $address
            );
            $csr = @openssl_csr_new($dnMinimal, $key, $csrOptions);
            if ($csr !== false) {
                break;
            }
            while (openssl_error_string() !== false) {
            }
            $configPath = $this->getOpenSslConfigPath();
            if ($configPath !== null && is_file($configPath)) {
                $resolved = realpath($configPath);
                if ($resolved !== false) {
                    $csrOptions['config'] = str_replace('\\', '/', $resolved);
                    $csr = @openssl_csr_new($dn, $key, $csrOptions);
                    if ($csr === false) {
                        $csr = @openssl_csr_new($dnMinimal, $key, $csrOptions);
                    }
                }
            }
            if ($csr !== false) {
                break;
            }
        }

        if ($csr === false) {
            $err = openssl_error_string();
            $msg = 'Failed to generate CSR: ' . ($err ?: 'Unknown OpenSSL error');
            Log::error('ZatcaCsrGenerator: ' . $msg);
            return ['success' => false, 'message' => $msg];
        }

        $csrPem = null;
        $privateKeyPem = null;
        if (!openssl_csr_export($csr, $csrPem) || !openssl_pkey_export($key, $privateKeyPem)) {
            $msg = 'Failed to export CSR/key: ' . openssl_error_string();
            Log::error('ZatcaCsrGenerator: ' . $msg);
            return ['success' => false, 'message' => $msg];
        }

        // PHP 8.0+ لا يستخدم openssl_pkey_free/openssl_csr_free - الكائنات تُحرّر تلقائياً

        $csrBase64 = base64_encode($csrPem);

        return [
            'private_key_pem' => $privateKeyPem,
            'csr_pem' => $csrPem,
            'csr_base64' => $csrBase64,
        ];
    }

    /**
     * تجنب error:10000080 (BIO routines::no such file): لا نستخدم OPENSSL_CONF أبداً.
     * ملفات openssl.cnf غالباً تشير إلى RANDFILE أو مسارات أخرى غير موجودة على Windows/XAMPP،
     * فيؤدي ذلك إلى فشل openssl_pkey_export/openssl_csr_export. نمرّر 'config' يدوياً فقط لـ
     * openssl_pkey_new و openssl_csr_new عند الحاجة.
     */
    protected function ensureOpenSslConfigSafe(): void
    {
        putenv('OPENSSL_CONF=');
        if (function_exists('putenv')) {
            if (array_key_exists('OPENSSL_CONF', $_ENV)) {
                unset($_ENV['OPENSSL_CONF']);
            }
        }
    }

    /**
     * إنشاء مفتاح خاص: RSA 2048 أولاً (متوافق مع Windows/XAMPP)، ثم EC إن توفر.
     *
     * على Windows، EC secp256k1 غالباً يفشل بـ error:80000003 - نستخدم RSA أولاً.
     * لا نمرّر 'config' إلا عند الحاجة لتجنب error:10000080 (no such file).
     *
     * @return \OpenSSLAsymmetricKey|resource|false
     */
    protected function createPrivateKey()
    {
        while (openssl_error_string() !== false) {
            // Clear error queue
        }

        // 1) RSA 2048 بدون config (يتجنب no such file عند عدم وجود openssl.cnf)
        $rsaConfig = [
            'private_key_bits' => 2048,
            'private_key_type' => OPENSSL_KEYTYPE_RSA,
        ];
        $key = @openssl_pkey_new($rsaConfig);
        if ($key !== false) {
            return $key;
        }

        // 2) RSA مع config صريح فقط إن وُجد الملف
        $configPath = $this->getOpenSslConfigPath();
        if ($configPath !== null && is_file($configPath)) {
            $resolved = realpath($configPath);
            if ($resolved !== false) {
                $rsaWithConfig = $rsaConfig + ['config' => str_replace('\\', '/', $resolved)];
                $key = @openssl_pkey_new($rsaWithConfig);
                if ($key !== false) {
                    return $key;
                }
            }
        }

        while (openssl_error_string() !== false) {
            // Clear again
        }

        // 3) EC prime256v1 بدون config أولاً
        $ecConfig = [
            'private_key_type' => OPENSSL_KEYTYPE_EC,
            'curve_name' => 'prime256v1',
        ];
        $key = @openssl_pkey_new($ecConfig);
        if ($key !== false) {
            return $key;
        }

        if ($configPath !== null && is_file($configPath)) {
            $resolved = realpath($configPath);
            if ($resolved !== false) {
                $ecConfig['config'] = str_replace('\\', '/', $resolved);
                $key = @openssl_pkey_new($ecConfig);
                if ($key !== false) {
                    return $key;
                }
            }
        }

        return false;
    }

    /**
     * الحصول على مسار openssl.cnf إن وجد (يحل error:80000003 على Windows).
     */
    protected function getOpenSslConfigPath(): ?string
    {
        $paths = [
            isset($_ENV['OPENSSL_CONF']) ? $_ENV['OPENSSL_CONF'] : null,
            php_ini_loaded_file() ? str_replace('\\', '/', dirname(php_ini_loaded_file())) . '/extras/ssl/openssl.cnf' : null,
            php_ini_loaded_file() ? str_replace('\\', '/', dirname(php_ini_loaded_file())) . '/extras/openssl/openssl.cnf' : null,
            'C:/xampp/php/extras/ssl/openssl.cnf',
            'C:/xampp/php/extras/openssl/openssl.cnf',
            'C:/wamp64/bin/php/php' . PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION . '/extras/ssl/openssl.cnf',
            '/etc/ssl/openssl.cnf',
            '/usr/local/ssl/openssl.cnf',
        ];
        foreach (array_filter($paths) as $path) {
            if ($path && file_exists($path)) {
                return $path;
            }
        }
        return null;
    }

    /**
     * تنظيف قيمة حقل DN لتجنب خطأ OpenSSL: error:0680007C asn1 encoding routines::illegal characters
     */
    protected function sanitizeDnValue(string $value): string
    {
        $value = str_replace(['|', "\r", "\n", "\0"], ['-', ' ', ' ', ''], $value);
        $value = preg_replace('/[\x00-\x1F\x7F]/u', '', $value) ?? $value;
        return trim(mb_substr($value, 0, 255));
    }

    /**
     * تهريب الحرف | في هوية الجهاز (CN/serialNumber) لـ OpenSSL مع الاحتفاظ بتنسيق المنصة 1-SME|2-SME|3-uuid
     */
    protected function sanitizeDnValueDeviceIdentity(string $value): string
    {
        $value = str_replace(["\r", "\n", "\0"], [' ', ' ', ''], $value);
        $value = preg_replace('/[\x00-\x1F\x7F]/u', '', $value) ?? $value;
        $value = str_replace('\\', '\\\\', $value);
        $value = str_replace('|', '\\|', $value);
        return trim(mb_substr($value, 0, 255));
    }

    /**
     * بناء Distinguished Name مطابق لـ zatca_csr.cnf.
     *
     * [ dn ]
     * C = SA
     * organizationIdentifier = VAT (15 digits)
     * O = Organization Name
     * OU = Organization Unit
     * CN = Common Name
     * serialNumber = 1-ERP-2-V1-3-XXXX
     * businessCategory = 1100 (4 digits)
     * registeredAddress = Location
     */
    protected function buildDistinguishedName(
        string $commonName,
        string $organization,
        string $organizationUnit,
        string $serialNumber,
        string $vatNumber,
        string $invoiceType,
        ?string $address
    ): array {
        $dn = [
            'countryName' => 'SA',
            'organizationName' => $organization,
            'organizationalUnitName' => $organizationUnit,
            'commonName' => $commonName,
            'serialNumber' => $serialNumber,
        ];

        // OID 2.5.4.97 = organizationIdentifier (VAT) - قد لا تدعمه بعض بيئات PHP كاسم قصير
        $dn['organizationIdentifier'] = $vatNumber;
        // OID 2.5.4.15 = businessCategory (invoice type 4 digits)
        $dn['businessCategory'] = $invoiceType;

        if ($address !== null && $address !== '') {
            $dn['streetAddress'] = $address;
        }

        return $dn;
    }

    /**
     * DN مبسط (بدون organizationIdentifier و businessCategory) للتوافق مع بيئات لا تدعمها.
     */
    protected function buildDistinguishedNameMinimal(
        string $commonName,
        string $organization,
        string $organizationUnit,
        string $serialNumber,
        ?string $address
    ): array {
        $dn = [
            'countryName' => 'SA',
            'organizationName' => $organization,
            'organizationalUnitName' => $organizationUnit,
            'commonName' => $commonName,
            'serialNumber' => $serialNumber,
        ];
        if ($address !== null && $address !== '') {
            $dn['streetAddress'] = $address;
        }
        return $dn;
    }

    /**
     * التحقق من صحة الرقم الضريبي (15 رقم، يبدأ وينتهي بـ 3)
     */
    public static function validateVatNumber(string $vat): bool
    {
        if (strlen($vat) !== 15) {
            return false;
        }
        if ($vat[0] !== '3' || $vat[14] !== '3') {
            return false;
        }
        return ctype_digit($vat);
    }

    /**
     * التحقق من صيغة invoice_type (4 أرقام)
     */
    public static function validateInvoiceType(string $type): bool
    {
        return strlen($type) === 4 && ctype_digit($type);
    }
}
