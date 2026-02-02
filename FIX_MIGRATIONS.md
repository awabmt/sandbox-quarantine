# إصلاح مشاكل Migrations

## المشاكل التي تم إصلاحها

### 1. Migration `add_reversed_by_to_journal_entries_table`
**المشكلة:** Migration يحاول تعديل جدول غير موجود.

**الحل:** تم إضافة التحقق من وجود الجدول والعمود قبل التعديل.

### 2. Migration `add_company_code_to_tenants`
**المشكلة:** مشكلة صلاحيات - المستخدم ليس مالك الجدول.

**الحل:** تم إضافة معالجة للأخطاء والتعامل مع مشاكل الصلاحيات.

## كيفية تشغيل Migrations

### على الخادم (Production)

```bash
# 1. التحقق من حالة Migrations
php artisan migrate:status

# 2. تشغيل Migrations المفقودة فقط
php artisan migrate --force

# 3. إذا فشل migration معين، يمكنك تخطيه مؤقتاً:
# أضف السطر التالي في بداية method up() في Migration:
# if (!Schema::hasTable('table_name')) return;
```

### حل مشكلة الصلاحيات

إذا استمرت مشكلة الصلاحيات مع جدول `tenants`:

```sql
-- على الخادم، قم بتشغيل هذا الأمر كـ postgres أو مالك قاعدة البيانات:
ALTER TABLE tenants OWNER TO merp_user;

-- أو منح الصلاحيات الكاملة:
GRANT ALL PRIVILEGES ON TABLE tenants TO merp_user;
ALTER TABLE tenants OWNER TO merp_user;
```

### إذا كان جدول `accounting_journal_entries` غير موجود

```bash
# تأكد من تشغيل migration إنشاء الجدول أولاً:
php artisan migrate --path=database/migrations/2025_12_29_120613_create_accounting_journal_entries_table.php

# ثم شغّل باقي migrations:
php artisan migrate --force
```

## ملاحظات مهمة

1. **ترتيب Migrations:** Laravel يشغّل migrations بالترتيب حسب التاريخ في اسم الملف
2. **الصلاحيات:** تأكد من أن المستخدم `merp_user` لديه صلاحيات كافية
3. **البيانات:** احذر من `migrate:refresh` في Production - سيحذف جميع البيانات!

## التحقق من النجاح

```bash
# التحقق من حالة جميع migrations
php artisan migrate:status

# التحقق من وجود الجداول
php artisan tinker
>>> Schema::hasTable('accounting_journal_entries')
>>> Schema::hasColumn('accounting_journal_entries', 'reversed_by')
>>> Schema::hasColumn('tenants', 'company_code')
```
