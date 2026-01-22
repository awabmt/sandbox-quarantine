# تقرير التحقق من الاختبارات – Core Platform v1.0.1

**الحالة:** Draft  
**الهدف:** توثيق وتنفيذ الاختبارات الثلاثة الحرجة لـ Core Platform

---

## نظرة عامة

هذا التقرير يوثق الاختبارات الثلاثة المطلوبة للتحقق من صحة Core Platform v1.0.1:

1. **Test 1:** Web terminate() Log Verification
2. **Test 2:** API JSON Responses Verification
3. **Test 3:** Job/Command TenantSession Verification

---

## المتطلبات الأساسية

قبل تنفيذ الاختبارات، تأكد من:

- ✅ Laravel application يعمل على `http://localhost:8000`
- ✅ PostgreSQL database متصل وRLS مفعل
- ✅ Core Platform files موجودة في `app/Core/`
- ✅ TenantMiddleware مُسجل في `app/Http/Kernel.php`
- ✅ يوجد tenant واحد على الأقل في قاعدة البيانات

---

## الاختبار 1: Web terminate() Log Verification

### الهدف

التحقق من أن `TenantMiddleware` ينفذ `terminate()` ويسجل log بعد كل طلب محمي.

### النص المتوقع في Log

```
[CorePlatform][TenantMiddleware] Tenant context RESET executed
```

### الخطوات

#### 1.1 تشغيل Script الاختبار

```bash
cd /path/to/sandbox-quarantine
./tests/CorePlatform/test-1-web-terminate-log.sh
```

#### 1.2 اتباع التعليمات

Script سيطلب منك:
1. زيارة route محمي (مثل `/dashboard`)
2. الضغط على Enter بعد الزيارة
3. سيتحقق من وجود Log

#### 1.3 الاختبار اليدوي (بديل)

**الخطوة 1:** افتح المتصفح وزر:
```
http://localhost:8000/dashboard
```

**الخطوة 2:** افتح terminal وشاهد logs:
```bash
tail -f storage/logs/laravel.log
```

**الخطوة 3:** تحقق من ظهور:
```
[CorePlatform][TenantMiddleware] Tenant context RESET executed
```

### معايير النجاح

| المعيار | الوصف | الحالة |
|---------|-------|--------|
| **Log Entry** | السطر يظهر في `laravel.log` | ⏳ |
| **tenant_id** | يحتوي على `tenant_id` (أو null) | ⏳ |
| **request_id** | يحتوي على `request_id` | ⏳ |
| **Format** | النص مطابق حرفياً | ⏳ |

### النتيجة المتوقعة

```
✅ PASS: Log entry found!

Log entries:
[2026-01-22 00:15:30] local.INFO: [CorePlatform][TenantMiddleware] Tenant context RESET executed {"tenant_id":"9d5e8c7a-1234-5678-90ab-cdef12345678","request_id":"abc123"}

✅ tenant_id present in log
✅ request_id present in log

==========================================
Test 1: PASSED ✅
==========================================
```

---

## الاختبار 2: API JSON Responses Verification

### الهدف

التحقق من أن `TenantMiddleware` يُرجع JSON responses (وليس HTML redirect) للطلبات API.

### السيناريوهات

#### 2.1 Unauthenticated Request (401 JSON)

**الهدف:** التحقق من إرجاع JSON 401 للطلبات غير المصادقة.

**الأمر:**
```bash
curl -X GET http://localhost:8000/api/users \
  -H "Accept: application/json"
```

**النتيجة المتوقعة:**
```json
{
  "message": "Unauthenticated.",
  "status": 401
}
```

**HTTP Status Code:** `401`

---

#### 2.2 Missing Tenant (403 JSON)

**الهدف:** التحقق من إرجاع JSON 403 لمستخدم بدون tenant.

**الإعداد:**

1. إنشاء مستخدم بدون `tenant_id`:
```sql
INSERT INTO users (id, name, email, password, tenant_id, created_at, updated_at)
VALUES (
  gen_random_uuid(),
  'Test User',
  'test@example.com',
  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password
  NULL, -- no tenant
  NOW(),
  NOW()
);
```

2. توليد token لهذا المستخدم (Sanctum/Passport)

3. تنفيذ الطلب:
```bash
curl -X GET http://localhost:8000/api/users \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Accept: application/json"
```

**النتيجة المتوقعة:**
```json
{
  "message": "No tenant associated with this user",
  "status": 403
}
```

**HTTP Status Code:** `403`

---

### تشغيل Script الاختبار

```bash
./tests/CorePlatform/test-2-api-json-responses.sh
```

**ملاحظة:** Script يختبر 2.1 تلقائياً، لكن 2.2 يتطلب اختبار يدوي.

### معايير النجاح

| السيناريو | HTTP Code | Response Type | Message | الحالة |
|-----------|-----------|---------------|---------|--------|
| **2.1 Unauthenticated** | 401 | JSON | "Unauthenticated" | ⏳ |
| **2.2 Missing Tenant** | 403 | JSON | "No tenant..." | ⏳ |
| **No HTML Redirect** | - | - | لا يوجد `<html>` | ⏳ |

### النتيجة المتوقعة

```
✅ Test 2.1: PASSED (401 JSON)
⚠️  Test 2.2: MANUAL VERIFICATION REQUIRED (403 JSON)

==========================================
Test 2: PARTIALLY PASSED ✅
==========================================
```

---

## الاختبار 3: Job/Command TenantSession Verification

### الهدف

التحقق من أن `TenantSession::set()` يسمح بالوصول إلى DB تحت RLS بدون أخطاء، وأن البيانات مُقيدة بـ tenant.

### الخطوات

#### 3.1 نسخ Command إلى Laravel

```bash
cp tests/CorePlatform/TestTenantContextCommand.php \
   app/Console/Commands/TestTenantContextCommand.php
```

#### 3.2 الحصول على Tenant ID

```bash
php artisan tinker
```

```php
\App\Models\Tenant::first()->id
// انسخ الـ UUID
exit
```

#### 3.3 تنفيذ Command

```bash
php artisan test:tenant-context "UUID_من_الخطوة_السابقة"
```

### النتيجة المتوقعة

```
==========================================
Test 3: Job/Command TenantSession
==========================================

📋 Test Configuration:
  - Tenant ID: 9d5e8c7a-1234-5678-90ab-cdef12345678

Step 1: Verifying tenant exists...
✅ Tenant found: شركة الاختبار

Step 2: Enabling query log...
✅ Query log enabled

Step 3: Setting tenant context...
✅ TenantSession::set() called successfully

Step 4: Querying users (scoped to tenant)...
✅ Query successful
  - Users count: 2
  - Sample user: محمد أحمد
  - User tenant_id: 9d5e8c7a-1234-5678-90ab-cdef12345678
✅ PASS: All users belong to correct tenant

Step 5: Checking for current_setting() DB queries...
  - Total queries: 3
  - current_setting() queries: 0
✅ PASS: No current_setting() DB calls (static cache working)

Step 6: Resetting tenant context...
✅ TenantSession::reset() called successfully

Step 7: Verifying context reset...
✅ PASS: Query blocked after reset (fail-closed working)

==========================================
Test 3: PASSED ✅
==========================================

Summary:
  ✅ No RLS violations
  ✅ Data scoped to tenant
  ✅ Static cache working (zero current_setting queries)
  ✅ Reset working (no context leakage)
```

### معايير النجاح

| المعيار | الوصف | الحالة |
|---------|-------|--------|
| **No RLS Violations** | لا توجد أخطاء RLS | ⏳ |
| **Data Scoped** | جميع النتائج تنتمي لنفس tenant | ⏳ |
| **Zero DB Queries** | لا توجد `current_setting()` queries | ⏳ |
| **Reset Works** | لا يوجد تسرب سياق بعد reset | ⏳ |

---

## ملخص النتائج

### جدول الاختبارات

| # | الاختبار | الهدف | الحالة | الملاحظات |
|---|----------|-------|--------|-----------|
| **1** | Web terminate() Log | إثبات تنفيذ RESET | ⏳ | - |
| **2.1** | API Unauthenticated | JSON 401 | ⏳ | - |
| **2.2** | API Missing Tenant | JSON 403 | ⏳ | يتطلب اختبار يدوي |
| **3** | Job/Command TenantSession | RLS + Scoping | ⏳ | - |

### Success Definition Status

| # | المتطلب | الحالة |
|---|---------|--------|
| 1 | Backup موجود وسليم | ✅ |
| 2 | Stage1 نفذ بدون أخطاء | ✅ |
| 3 | RLS مفعل | ✅ |
| 4 | terminate() مثبت بالـ logs | ⏳ |
| 5 | Stage2 نفذ بدون أخطاء | ✅ |
| 6 | FORCE RLS مفعل | ✅ |
| 7 | لا توجد أخطاء RLS | ⏳ |
| 8 | Fail-Closed مثبت | ⏳ |
| 9 | API-safe behavior مثبت | ⏳ |
| 10 | Job/Command مثبت | ⏳ |

**Database Phase:** ✅ 6/10 completed  
**Application Phase:** ⏳ 0/4 completed

---

## الأوامر السريعة

### تشغيل جميع الاختبارات

```bash
# Test 1
./tests/CorePlatform/test-1-web-terminate-log.sh

# Test 2
./tests/CorePlatform/test-2-api-json-responses.sh

# Test 3
cp tests/CorePlatform/TestTenantContextCommand.php app/Console/Commands/
php artisan test:tenant-context "YOUR_TENANT_UUID"
```

### مشاهدة Logs

```bash
# Laravel logs
tail -f storage/logs/laravel.log

# PostgreSQL logs (if needed)
docker logs merp_db -f
```

### التحقق من RLS Status

```bash
psql -h localhost -U merp_user -d merp_db -c "
SELECT tablename, rowsecurity, forcerowsecurity
FROM pg_tables
WHERE schemaname = 'public'
AND tablename IN ('users', 'subscriptions', 'payments');
"
```

---

## استكشاف الأخطاء

### مشكلة: Log لا يظهر

**الأسباب المحتملة:**
1. TenantMiddleware غير مُسجل في Kernel
2. Route غير محمي بالـ middleware
3. terminate() لم يتم تنفيذه

**الحل:**
```bash
# تحقق من Kernel.php
grep -n "TenantMiddleware" app/Http/Kernel.php

# تحقق من routes
grep -n "tenant" routes/web.php
```

---

### مشكلة: API يُرجع HTML بدلاً من JSON

**السبب:** `expectsJson()` check غير موجود في Middleware.

**الحل:**
تحقق من وجود هذا الكود في `TenantMiddleware.php`:
```php
if ($request->expectsJson()) {
    return response()->json([
        'message' => 'Unauthenticated.',
        'status' => 401
    ], 401);
}
```

---

### مشكلة: RLS Violation في Command

**السبب:** `TenantSession::set()` لم يتم استدعاؤه قبل DB access.

**الحل:**
تأكد من استدعاء `set()` قبل أي query:
```php
app(TenantSession::class)->set($tenantId);
$users = User::all(); // الآن آمن
```

---

### مشكلة: current_setting() queries موجودة

**السبب:** Static cache في `BelongsToTenant` لا يعمل.

**الحل:**
تحقق من وجود هذا الكود في `BelongsToTenant.php`:
```php
protected static $cachedTenantId = null;
protected static $tenantIdResolved = false;
```

---

## الخطوات التالية

بعد اكتمال جميع الاختبارات:

1. ✅ ملء جدول "ملخص النتائج" بالحالة الفعلية
2. ✅ تحديث Success Definition في RUNBOOK
3. ✅ توثيق أي مشاكل أو ملاحظات
4. ✅ إغلاق Core Platform Phase
5. ✅ الانتقال إلى تطوير Modules

---

## المراجع

- **CORE_PLATFORM_RUNBOOK.md** - الوثيقة المرجعية الكاملة
- **CORE_PLATFORM_EXECUTION_REPORT_v1.0.1.md** - تقرير التنفيذ
- **README.DOCKER.md** - دليل Docker (إذا استخدمت Docker)

---

**END OF REPORT**
