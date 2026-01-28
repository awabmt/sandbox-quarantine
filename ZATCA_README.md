# تكامل هيئة الزكاة والضريبة والجمارك (ZATCA) — منصة فاتورة (Fatoora)
## ERP Integration (B2B) — مرحلة التأهيل والاختبار (Compliance / Sandbox)

## 1) الهدف
هذا المستند يوضح متطلبات وخطوات تكامل نظامنا (ERP) مع منصة **فاتورة (Fatoora)** التابعة لهيئة الزكاة والضريبة والجمارك (ZATCA) من أجل:
- إصدار فواتير إلكترونية **B2B (Standard Tax Invoice)**
- اجتياز مرحلة **التأهيل والاختبار** قبل الإنتاج

---

## 2) نطاق العمل (Scope)
### داخل النطاق (Compliance / Testing)
- توليد فاتورة بصيغة **XML (UBL 2.1)**
- تجهيز الفاتورة للإرسال (UUID + Hash + Base64)
- الحصول على شهادات الاختبار (CSID)
- إرسال الفواتير عبر **Clearance API** (B2B)
- تخزين الاستجابة وحالة الفاتورة (Audit Trail)

### خارج النطاق (حالياً)
- تشغيل Production رسمي
- إدارة الفروع والأجهزة بشكل كامل
- واجهات UI كاملة لدورة حياة الفاتورة

---

## 3) الأدوات المستخدمة (ZATCA Developer Portal Tools)
- **SDK**: للتحقق من صحة XML و QR قبل الإرسال
- **Web Validator**: تحقق سريع عبر الويب
- **Integration Sandbox**: بيئة اختبار للـ APIs (Onboarding + Clearance)

---

## 4) المصطلحات المهمة
- **B2B Standard Invoice**: فاتورة ضريبية قياسية بين منشآت
- **Clearance**: اعتماد الفاتورة (مطلوب لـ B2B)
- **CSR**: طلب إصدار شهادة
- **CSID**: شهادة/هوية التشفير (تستخدم في المصادقة)
- **UUID / Invoice Hash**: معرفات مطلوبة للإرسال

---

## 5) المتطلبات الأساسية (Requirements)
### بيانات مطلوبة من النظام (ERP)
- بيانات المنشأة (VAT / اسم / عنوان)
- بيانات المشتري (B2B)
- البنود + الضريبة + الإجماليات
- رقم الفاتورة + تاريخ/وقت الإصدار

### متطلبات تقنية
- توليد XML UBL 2.1
- حساب:
  - UUID
  - Invoice Hash
- تحويل XML إلى Base64
- حفظ الاستجابة + الحالة + الأخطاء

---

## 6) خطوات التكامل (B2B Workflow)
1) توليد **XML UBL 2.1** من بيانات الفاتورة
2) التحقق من XML باستخدام **SDK / Web Validator**
3) إنشاء CSR والحصول على:
   - Compliance CSID
   - ثم Production CSID (اختباري)
4) تجهيز Payload للإرسال:
   - UUID
   - Invoice Hash
   - Base64 XML
5) إرسال الفاتورة عبر **Clearance API**
6) تخزين نتيجة الاعتماد:
   - Cleared / Warning / Rejected
   - Response كامل للرجوع له

---

## 7) المصادقة والأمان (Security)
- المصادقة تكون عبر **Basic Auth**
- يجب إرسال Header:
  - `accept-version: v2`
- ممنوع تخزين الأسرار داخل git
- يتم وضع CSID/Secret داخل `.env`

---

## 8) ملاحظة مهمة (Clearance Disabled)
في بعض حالات بيئة الاختبار قد يكون Clearance غير مفعّل.
إذا رجع **HTTP 303** من Clearance API:
- يتم استخدام **Reporting API** كحل بديل حسب توجيه بيئة الاختبار.

---

## 9) التخزين (Audit Trail)
يجب حفظ التالي لكل فاتورة:
- XML قبل الإرسال
- XML بعد التجهيز
- UUID + Hash
- حالة الإرسال
- Response من ZATCA
- وقت الإرسال والمحاولات

---

## 10) المخرجات المطلوبة (Deliverables)
- README (هذا الملف)
- Integration Skeleton (هيكل كود للتكامل):
  - config/zatca.php
  - ZatcaClient (HTTP Client)
  - ZatcaService (Workflow)
  - Command للتجربة
  - Migration لحفظ بيانات ZATCA
- اختبارات أولية (Basic Tests) حسب الحاجة

---

## 11) ملاحظات تشغيل
- المشروع: Laravel 10.x
- HTTP Client: Laravel Http::

