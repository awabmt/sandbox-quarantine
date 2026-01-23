# MERP Core Platform - Documentation

## 📚 الوثائق المتاحة

### 1. 📘 [Developer Guide - RLS](./README_RLS.md)
**دليل المطور الشامل لـ Row-Level Security**

- نظرة عامة عن RLS وأهميته
- البنية التحتية (9 جداول محمية)
- التثبيت والإعداد خطوة بخطوة
- الاستخدام في HTTP, Commands, Tinker, Seeders
- شرح الأمان (Policy, FORCE RLS, Fail-closed)
- الاختبار (RLS Status, Tenant Isolation, Fail-Closed)
- أمثلة عملية
- الأسئلة الشائعة

**الجمهور المستهدف:** Backend Developers, DevOps

---

### 2. 📋 [Changelog - RLS](./CHANGELOG_RLS.md)
**توثيق الاختلافات عن Execution Contract**

- نسبة التطابق: **~92%**
- ما تم تنفيذه بالضبط حسب الوثيقة
- الاختلافات (merp_seeder role + Policy modification)
- تحليل التأثير على الأمان والتطوير
- توصيات للـ Production
- خطة الترقية للوصول لـ 95%+

**الجمهور المستهدف:** Technical Leads, Architects, Auditors

---

### 3. 🆘 [Troubleshooting Guide - RLS](./TROUBLESHOOTING_RLS.md)
**دليل حل المشاكل الشائعة**

- مشاكل RLS Setup (6 مشاكل)
- مشاكل Seeding (4 مشاكل)
- مشاكل Tenant Isolation (3 مشاكل)
- مشاكل Testing (2 مشاكل)
- مشاكل Performance (3 مشاكل)
- أدوات التشخيص (6 أدوات SQL)
- حالات طوارئ (3 حالات)

**الجمهور المستهدف:** Backend Developers, DevOps, Support

---

### 4. 📄 [Execution Contract - MERP.1.2026](./MERP.1.2026.md)
**الوثيقة الأصلية - Core Platform Developer Execution Document**

- الوثيقة الكاملة للـ MERP Core Platform
- Database Schema
- RLS Policies (الأصلية)
- Laravel Components
- Testing Requirements

**الجمهور المستهدف:** All Team Members

---

## 🚀 Quick Start

### للمطورين الجدد

1. ✅ اقرأ [Developer Guide](./README_RLS.md)
2. ✅ شغّل `php artisan migrate`
3. ✅ شغّل `php artisan db:seed`
4. ✅ اختبر: `php artisan test:http-tenant-isolation`

### عند مواجهة مشاكل

1. ✅ راجع [Troubleshooting Guide](./TROUBLESHOOTING_RLS.md)
2. ✅ شغّل أدوات التشخيص
3. ✅ افتح Issue في GitHub

### للـ Technical Leads

1. ✅ راجع [Changelog](./CHANGELOG_RLS.md)
2. ✅ راجع الاختلافات عن Execution Contract
3. ✅ راجع توصيات Production

---

## 📊 إحصائيات الوثائق

| الملف | الأسطر | الحجم | الحالة |
|------|--------|-------|--------|
| README_RLS.md | 495 | ~15 KB | ✅ Complete |
| CHANGELOG_RLS.md | 308 | ~10 KB | ✅ Complete |
| TROUBLESHOOTING_RLS.md | 674 | ~20 KB | ✅ Complete |
| **الإجمالي** | **1,477** | **~45 KB** | ✅ Complete |

---

## 🔗 روابط مفيدة

- [PostgreSQL RLS Documentation](https://www.postgresql.org/docs/current/ddl-rowsecurity.html)
- [Laravel Database Documentation](https://laravel.com/docs/database)
- [GitHub Repository](https://github.com/merpapp/sandbox-quarantine)

---

## 📅 آخر تحديث

**التاريخ:** 23 يناير 2026  
**الإصدار:** 1.1.0  
**الحالة:** ✅ Tested & Documented

---

## 🤝 المساهمة

إذا وجدت أخطاء أو تحسينات محتملة:

1. افتح Issue في GitHub
2. أو أرسل Pull Request
3. أو تواصل مع الفريق

---

**Made with ❤️ by MERP Team**
