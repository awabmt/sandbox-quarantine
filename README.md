# MERp System - نظام إدارة المؤسسات المتكامل

نظام ERP متكامل مبني على Laravel يتضمن إدارة الموارد البشرية، الحسابات، المخزون، والمزيد.

## المميزات

### 📊 نظام الحسابات المتكامل
- **شجرة الحسابات**: إدارة كاملة للحسابات المحاسبية
- **القيود اليومية**: تسجيل وإدارة القيود المحاسبية
- **سندات الصرف**: إدارة سندات الدفع
- **سندات القبض**: إدارة سندات الاستلام
- **الصندوق الصغير**: إدارة المصروفات النثرية
- **التسوية البنكية**: تسوية الحسابات البنكية
- **دفتر الأستاذ**: عرض الحركات المحاسبية
- **ميزان المراجعة**: تقرير ميزان المراجعة
- **التقارير المالية**: تقارير مالية شاملة

### 👥 إدارة الموارد البشرية
- إدارة الموظفين والهيكل التنظيمي
- الحضور والانصراف
- الإجازات والرواتب
- التأمينات الاجتماعية (GOSI)
- نظام مدد (WPS)

## المتطلبات

- PHP >= 8.1
- Composer
- MySQL 5.7+ أو MariaDB 10.3+
- Node.js & NPM (للبناء)

## التثبيت

```bash
# استنساخ المشروع
git clone https://github.com/YOUR_USERNAME/merpsystem.git
cd merpsystem

# تثبيت التبعيات
composer install
npm install

# إعداد ملف البيئة
cp .env.example .env
php artisan key:generate

# إعداد قاعدة البيانات في .env
# ثم تشغيل الميجرات
php artisan migrate

# إنشاء symbolic link للـ storage
php artisan storage:link

# البناء (للإنتاج)
npm run build
php artisan optimize
```

## الاستخدام

```bash
# تشغيل الخادم المحلي
php artisan serve

# الوصول للتطبيق
# http://localhost:8000
```

## البنية

```
merp/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── Modules/
│   │           ├── AccountingController.php
│   │           └── HRController.php
│   └── Models/
│       ├── Accounting/
│       │   ├── Account.php
│       │   ├── JournalEntry.php
│       │   ├── PaymentVoucher.php
│       │   └── ...
│       └── HR/
├── database/
│   └── migrations/
├── resources/
│   └── views/
│       └── modules/
│           ├── accounting/
│           └── hr/
├── routes/
│   └── web.php
└── public/
```

## المساهمة

نرحب بالمساهمات! يرجى إنشاء Pull Request.

## الرخصة

هذا المشروع محمي بحقوق الملكية.

## الدعم

للدعم الفني، يرجى التواصل عبر GitHub Issues.
