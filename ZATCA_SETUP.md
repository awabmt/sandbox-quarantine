# تفعيل تكامل ZATCA (الفوترة الإلكترونية)

## الخطوة 1: تعديل ملف `.env`

في **جذر المشروع** (نفس مجلد `artisan`) افتح ملف `.env`. إذا لم يكن موجوداً، انسخ `.env.example` إلى `.env` ثم عدّله.

أضف أو عدّل الأسطر التالية:

```env
# تفعيل ZATCA
ZATCA_ENABLED=true

# البيئة: sandbox للاختبار، production للإنتاج الحقيقي
ZATCA_SANDBOX=true
```

### متغيرات اختيارية (لها قيم افتراضية)

| المتغير | الوصف | الافتراضي |
|--------|--------|-----------|
| `ZATCA_SANDBOX` | `true` = بيئة تجريبية، `false` = إنتاج | `true` |
| `ZATCA_SANDBOX_URL` | عنوان بوابة Sandbox (Compliance / Production CSID) | `https://gw-fatoora.zatca.gov.sa/e-invoicing/developer-portal` |
| `ZATCA_PRODUCTION_URL` | عنوان بوابة الإنتاج | `https://gw-fatoora.zatca.gov.sa/e-invoicing/core` |

## مصادقة واجهات ZATCA (Basic Auth)

تعتمد واجهات ZATCA على **Basic Auth**:

- **اسم المستخدم (Username):** معرّف ختم التشفير (CSID) — إما **Compliance CSID** أو **Production CSID** حسب المرحلة.
- **كلمة المرور (Password):** الـ **Secret** المرتبط بنفس الشهادة (يُرجع من الهيئة مع الـ CSID).

في نظام MERP **لا تحتاج لإدخالها يدوياً** في `.env`:

1. من **إعدادات ZATCA** (`/settings/zatca`) تُنشئ جهازاً وتولّد طلب توقيع الشهادة (CSR).
2. تدخل **OTP** من بوابة فاتورة (أو بيئة التجربة) وتطلب **شهادة الامتثال (Compliance CSID)**.
3. يُحفظ تلقائياً عند الجهاز: `compliance_csid` (Username) و `compliance_secret` (Password).
4. عند طلب **شهادة الإنتاج (Production CSID)** تُستخدم نفس المصادقة، ثم يُحفظ `production_csid` و `production_secret` لاستخدامها لاحقاً في إرسال/اعتماد الفواتير.

عند استدعاء واجهات **الإرسال (Reporting)** أو **الاعتماد (Clearance)** سيتم استخدام الـ CSID والـ Secret المحفوظين للجهاز الحالي.

## سير العمل مع البيئة التجريبية

1. **Compliance CSID:** واجهة طلب شهادة الامتثال (`/compliance`) — تُستدعى من صفحة ZATCA عند إدخال OTP.
2. **Production CSID:** واجهة طلب شهادة الإنتاج (`/production/csids`) — تستخدم Basic Auth بـ Compliance CSID + Secret.
3. **Reporting API:** إرسال فواتير مبسّطة/ضريبية — تستخدم Basic Auth بـ Production CSID + Secret (بعد الاعتماد).
4. **Clearance API:** اعتماد فواتير ضريبية — نفس المصادقة؛ إن كانت آلية الاعتماد غير مفعّلة تُرجع 303 وتوجّه لاستخدام Reporting.

المراجع: [البيئة التجريبية لطلبات التكامل والربط](https://sandbox.zatca.gov.sa)، ودليل واجهات برمجة التطبيقات (Swagger) في البوابة.

## الخطوة 2: مسح الكاش

بعد حفظ `.env` نفّذ:

```bash
php artisan config:clear
```

أو إن أردت مسح كل الكاش:

```bash
php artisan config:clear
php artisan cache:clear
```

## التحقق

1. ادخل إلى **إعدادات ZATCA**: `http://127.0.0.1:8000/settings/zatca`
2. أنشئ جهازاً، ولّد CSR، ثم ادخل OTP واطلب شهادة الامتثال.
3. ادخل **المحاسبة** → **إنشاء فاتورة مبيعات**: `http://127.0.0.1:8000/accounting/sales-invoices/create`

## ملاحظات

- **Sandbox:** للاختبار والتأهيل (Compliance) فقط؛ الفواتير المرفوعة عبر البيئة التجريبية غير معتمدة رسمياً.
- **Production:** بعد الحصول على Production CSID من ZATCA يمكن إرسال/اعتماد الفواتير الحقيقية.
- لا تضف الـ CSID أو الـ Secret في `.env` أو في الكود؛ يتم تخزينهما في قاعدة البيانات مرتبطين بالجهاز والشركة.
