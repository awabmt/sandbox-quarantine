# وثيقة تشغيل Core Platform للمطورين

**النظام:** MERP
**النطاق:** Core Platform – Database Foundation & Code Refactoring
**المرجع:** MERP.1.2026
**الإصدار:** 1.0
**الحالة:** معتمد (APPROVED & LOCKED)
**تم إعداده بواسطة:** Abdullah
**تاريخ الاعتماد:** 2026-01-21

---

## جدول المحتويات

| القسم | العنوان | رقم الصفحة |
|--------|---------|-------------|
| **0** | **Security & Governance Rules** | 1 |
| 0.1 | طبيعة الوثيقة (Execution Contract) | 1 |
| 0.2 | قناة التنفيذ الرسمية (Execution Channel) | 1 |
| 0.3 | الأدوات المعتمدة للتنفيذ | 2 |
| 0.4 | قرار بنيوي نهائي (Non-Negotiable) | 2 |
| 0.5 | آلية Tenant Context الرسمية | 3 |
| 0.6 | قواعد الأمان والحوكمة | 4 |
| 0.7 | Target Tables (Sandbox Scope) | 4 |
| **1** | **تجهيز بيئة العمل (Environment Setup)** | 5 |
| **2** | **إعادة تنظيم الكود (Code Refactoring)** | 6 |
| 2.1 | العلاقة بين RLS و BelongsToTenant | 6 |
| 2.2 | البنية الجديدة المقترحة | 6 |
| 2.3 | إنشاء Trait | 7 |
| 2.4 | خطوات التنفيذ | 7 |
| **3** | **ترتيب التنفيذ الإلزامي** | 8 |
| **4** | **تنفيذ Core Platform – المرحلة الأولى (NO FORCE)** | 9 |
| **5** | **المراقبة وتصحيح المسارات** | 13 |
| **6** | **تنفيذ Core Platform – المرحلة الثانية (FORCE RLS)** | 14 |
| **7** | **تكامل الوحدات مع Core Platform** | 16 |
| **8** | **Shared Verification Query** | 19 |
| **9** | **تعريف النجاح (Success Definition)** | 20 |

---

## 0. Security & Governance Rules

### 0.1 طبيعة الوثيقة (Execution Contract)

هذه الوثيقة هي المرجع الوحيد لتنفيذ Core Platform داخل مستودع sandbox.

- هذه الوثيقة تجمع بين:
  - القرار المعماري (Design)
  - والتعليمات التنفيذية الحتمية (Deterministic Execution)

- لا يُسمح بتنفيذ أي خطوة تشغيلية خارج ما هو موصوف هنا.
- أي تعارض أو غموض يجب أن يؤدي إلى الإيقاف الفوري للتنفيذ (Fail-Fast).

**ملاحظة:**
أي نجاح يتم تحقيقه بناءً على هذه الوثيقة داخل sandbox قد يؤدي لاحقًا إلى تعديل الوثيقة الأساسية للنظام (MERP.1.2026)، لكن هذه الوثيقة لا تعدل MERP.1.2026 بذاتها.
### 0.1.1 Execution Lock Declaration (Sandbox – FINAL)

اعتبارًا من اعتماد هذه الوثيقة، يتم إعلانها كـ:

**Execution-Locked Document – Sandbox Core Platform v0.9**

وهذا يعني ما يلي بشكل صريح وغير قابل للتأويل:

1. هذه الوثيقة تمثل العقد التنفيذي النهائي لتطبيق Core Platform داخل مستودع sandbox.
2. جميع القرارات الواردة هنا (Database, RLS, Tenant Context, Middleware, Traits, Execution Order) تعتبر مغلقة (LOCKED) وغير قابلة للتعديل ضمن هذه الوثيقة.
3. أي ملاحظة، تحسين، حالة حافة (Edge Case)، أو سلوك إضافي يتم اكتشافه بعد هذا الإعلان:
   - لا يُضاف إلى هذه الوثيقة.
   - لا يُعد سببًا لإعادة فتح أو تعديل أي قسم هنا.
   - يجب تسجيله كأحد الخيارين فقط:
     a) Known Sandbox Limitation
     b) Change Request إلى MERP Core Spec (vNext)
4. الهدف من هذه الوثيقة هو:
   - تحقيق تنفيذ آمن وقابل للتكرار
   - يغطي ≥90% من متطلبات MERP.1.2026
   - بدون توسيع نطاق أو إعادة تصميم معماري
5. أي تنفيذ مطابق لهذه الوثيقة يُعتبر:
   - صحيحًا تشغيليًا
   - ناجحًا حوكميًا
   - ومقبولًا كأساس لتقييم sandbox

**أي محاولة لتعديل هذه الوثيقة بعد هذا الإعلان تُعد خرقًا للعقد التنفيذي (Execution Contract Violation).**

---


### 0.2 قناة التنفيذ الرسمية (Execution Channel)

لتفادي أي حالة غير قابلة للتكرار، تم اعتماد القنوات التالية حصراً:

1. **تنفيذ أوامر SQL**
   - يتم التنفيذ فقط عبر:
     - `psql -v ON_ERROR_STOP=1 -f <file.sql>`
   - يمنع تنفيذ أي سكربت SQL مباشرة من واجهات رسومية (مثل pgAdmin) كقناة تنفيذ.

2. **إدارة التعديلات**
   - جميع سكربتات SQL يجب أن تكون محفوظة كملفات داخل المستودع في مسارات ثابتة.
   - يمنع النسخ/اللصق اليدوي داخل بيئة قاعدة البيانات.

   **مسارات ملفات DB الرسمية:**
   - `db/core/preflight.sql`
   - `db/core/stage1.sql`
   - `db/core/stage2.sql`
   - `db/core/verify_rls_status.sql`
   - `db/core/verify_fail_closed.sql`
   - `db/core/verify_tenant_context_positive.sql`

   **ملاحظة حول FK Constraints:**
   في حال وجود قيود FK بأسماء مختلفة (legacy)، يُمنع تعديلها يدويًا في DB. يجب توحيد اسمها عبر migration/SQL داخل المستودع فقط.

3. **التسجيل (Logging)**
   - يجب تسجيل ناتج كل تنفيذ (stdout/stderr) وحفظه.
   - أي فشل يجب أن يوقف التنفيذ فورًا.

هذه القواعد مصممة لتكون قابلة للتنفيذ بواسطة أداة ذكاء اصطناعي بدون تدخل بشري.

### 0.3 الأدوات المعتمدة للتنفيذ

| الأداة | الشعار | الاستخدام الأساسي | ملاحظات |
| --- | --- | --- | --- |
| **GitHub Desktop / CLI** | 💻 | **إدارة الكود المصدري:** `clone`, `pull`, `push`, `commit`. | لتنزيل التحديثات ورفع التعديلات. |
| **Cursor / VS Code** | ✍️ | **تحرير الكود:** إنشاء وتعديل ملفات `PHP`, `JS`, `CSS`. | الأداة الأساسية لكتابة وتعديل الكود. |
| **pgAdmin 4** | 🗄️ | **Read-only inspection & verification only** | **Not an execution channel** |
| **PowerShell / Terminal** | 命令行 | **تنفيذ الأوامر:** `psql`, `pg_dump`, `php artisan`. | لتشغيل الأدوات المساعدة من سطر الأوامر. |

### 0.4 قرار بنيوي نهائي (Non-Negotiable)

- **Core Platform** هي طبقة تأسيسية تشغيلية (Foundational Layer) وليست Module.
- في هذا الإصدار، يتم إنشاء Core Platform **فقط** داخل `app/Core`.
- **لا يتم نقل** الوحدات الحالية (HR, Accounting) إلى `app/Modules`. تبقى الوحدات على هيكلها الحالي.
- أي إعادة هيكلة للوحدات (Domain Modularization) تعتبر **خارج نطاق** هذه الوثيقة.

### 0.5 آلية Tenant Context الرسمية

**قرار نطاق (MERP – Canonical Tenant Selection):**
MERP في هذا الإصدار يعمل بنموذج **User ⇢ Tenant واحد فقط**.
يتم استخراج `tenant_id` حصراً من `Authenticated User->tenant_id` داخل `TenantMiddleware`.
أي دعم لنموذج "مستخدم يملك عدة مستأجرين/التبديل بين المستأجرين" يعتبر **Change Request خارج نطاق MERP.1.2026** ويتطلب تصميمًا جديدًا لـ Tenant Resolution وAuthorization.

**في `TenantMiddleware`:**
  
  - داخل `handle()`: `DB::statement("SELECT set_config('app.tenant_id', ?, false)", [$tenantId]);`
  - داخل `terminate()`: `DB::statement("RESET app.tenant_id");`

**شرط التنفيذ:** يجب أن يكون `TenantMiddleware` **Terminable Middleware** لضمان تنفيذ `terminate()` وبالتالي `RESET` بعد الطلب. هذا ضروري خصوصًا مع `connection pooling` (مثل PgBouncer) لتجنب تسرب سياق المستأجر بين الطلبات. يجب إضافة Log واضح داخل `terminate()` والتأكد من ظهوره عند كل طلب محمي.

**تنبيه تشغيل (Connection Pooling):**
إذا كانت بيئة sandbox تستخدم PgBouncer بوضع **transaction pooling**، فلا يُعتمد على أي session state بين الطلبات.
في هذه الحالة يجب ضمان أن ضبط/إزالة `app.tenant_id` يتم داخل نطاق تنفيذ مضمون (Transaction-safe) وبشكل لا يسمح بتسرب السياق بين عملاء مختلفين.
إذا لا يوجد PgBouncer أو كان **session pooling** فآلية `set_config(..., false)` + `RESET` في `terminate()` مقبولة.

**قاعدة الفشل السريع (Fail-Fast):** إذا لم يكن الطلب مصادقًا أو كان `Authenticated user->tenant_id` مفقودًا/غير صالح، يجب أن يوقف `TenantMiddleware` الطلب فورًا بخطأ واضح (مثل `401 Unauthorized` أو `403 Forbidden`) ويمنع استمرار التنفيذ.

**إلزامي:** داخل `TenantMiddleware::handle()` يجب بعد استخراج `tenant_id` تحميل كيان tenant (أو DTO) وربطه في الـ container عبر `app()->instance('tenant', $tenant)` لاستخدامه من `BelongsToTenant` وغيرها.

- **`TenantSession` (Jobs/Commands):** هو Service Class سيتم إنشاؤه في `app/Core/Services/TenantSession.php`. مسؤوليته ضبط السياق عبر `set_config('app.tenant_id', ..., false)` في بداية التنفيذ وإزالته عبر `RESET app.tenant_id` في النهاية (داخل `try/finally` block).

**الإزالة تتم حصراً عبر `RESET app.tenant_id` (Unset) وليس عبر تعيين قيمة فارغة.**

1.  **Web / API Requests:** يتم ضبط السياق عبر `TenantMiddleware` باستخدام `set_config('app.tenant_id', ..., false)`.
2.  **Jobs / Commands:** يتم تمرير `tenant_id` صراحة، ويتم ضبط السياق عبر `app(TenantSession::class)->set($tenantId)` في بداية التنفيذ.

### 0.6 قواعد الأمان والحوكمة

| القاعدة | الوصف التفصيلي |
| --- | --- |
| **1. ممنوع BYPASSRLS** | يمنع منعاً باتاً منح أي مستخدم (بما في ذلك `merp_user`) صلاحية `BYPASSRLS`. |
| **2. ممنوع Cross-Tenant IDs** | يمنع منعاً باتاً إنشاء علاقات (Foreign Keys) بين جداول تنتمي لمستأجرين مختلفين. |
| **3. الوصول لقاعدة البيانات** | مسموح استخدام Eloquent, Query Builder, أو SQL، لكن **Tenant Context إلزامي دائمًا** و RLS هو حد الأمان الحقيقي. `BelongsToTenant` موصى به وليس شرط أمان. |
| **4. السياق إلزامي** | **ممنوع** تنفيذ أي استعلام أو عملية على قاعدة البيانات قبل التأكد من أن `TenantMiddleware` قد تم تطبيقه وأن سياق المستأجر (`app.tenant_id`) موجود، كما هو موضح في `stage1.sql` (Fail-Closed policy). |
| **5. لا SQL خارج العقود** | مسموح SQL عند الحاجة (خصوصًا في migrations وعمليات Core DB)، لكن يُمنع SQL غير موثق داخل Controllers/Services. أي SQL تطبيقي يجب أن يكون في Scopes/Repositories أو Views/DB layer مع Tenant Context إلزامي. |

### 0.7 Target Tables (Sandbox Scope)

هذه هي القائمة الوحيدة للجداول المستهدفة بتطبيق RLS في sandbox، وتُستخدم حرفيًا في:
- db/core/stage1.sql
- db/core/stage2.sql
- db/core/verify_rls_status.sql

القائمة (يُمنع تغييرها إلا عبر PR يحدّث الثلاث ملفات معًا):
```
('users','subscriptions','payments','hr_departments','hr_candidates','hr_positions','hr_job_offers','audit_logs','attachments')
```

**قاعدة حاكمة:**
أي اختلاف بين هذه القائمة وبين محتوى stage1/stage2/verify يعتبر فشلًا (Fail-Fast) ويجب إيقاف التنفيذ فورًا.

---

## 1. تجهيز بيئة العمل (Environment Setup)

**الهدف:** توحيد بيئة العمل لكل المطورين لضمان عدم وجود مشاكل توافقية.

| الخطوة | الوصف التفصيلي | الأداة | الأمر / الإجراء |
| --- | --- | --- | --- |
| **1** | **استنساخ المستودع** | 💻 **GitHub** | قم باستنساخ المستودع `merpapp/sandbox-quarantine` إلى جهازك المحلي.<br>`gh repo clone merpapp/sandbox-quarantine` |
| **2** | **تجهيز قاعدة البيانات** | 命令行 **psql / DBA** | هذه الخطوة تُنفذ مرة واحدة فقط بواسطة DBA أو عبر psql (وليست ضمن Stage1/Stage2):<br>- إنشاء قاعدة البيانات `merp_db`<br>- إنشاء المستخدم `merp_user`<br>- منحه صلاحيات قاعدة البيانات<br>ملاحظة: pgAdmin للفحص فقط وليس قناة تنفيذ. |
| **3** | **تثبيت أدوات الأوامر** | 命令行 **PowerShell** | تأكد من تثبيت `psql` و `pg_dump` على جهازك وإضافتهما إلى متغيرات البيئة (PATH). |
| **4** | **تجهيز محرر الكود** | ✍️ **Cursor** | قم بتثبيت الإضافات الموصى بها لفريق Laravel (مثل: Laravel Blade Snippets, Laravel Goto View). |

---

## 2. إعادة تنظيم الكود (Code Refactoring)

### 2.1 العلاقة بين RLS و BelongsToTenant (حسم الالتباس)

- **RLS (Row Level Security):** هو **طبقة الأمان الأساسية (Security Boundary)**. يجب أن يكون كافياً وحده لمنع أي وصول بين بيانات المستأجرين (Cross-Tenant Access).
- **BelongsToTenant Trait:** هو **طبقة راحة للمطور (Developer Convenience)** فقط. وجوده لا يغيّر ولا يستبدل RLS.

> **المرجع النهائي عند التعارض أو الشك هو RLS.**

**الهدف:** إنشاء بنية مركزية قابلة للتوسع لـ Core Platform وربط الوحدات الحالية بها.

### 2.2 البنية الجديدة المقترحة

- **المبدأ:** سيتم إنشاء `namespace` مركزي جديد باسم `Core` داخل `app/` لتجميع كل المكونات المشتركة.

```
app/
├── Core/                    # Namespace مركزي جديد
│   ├── Http/Middleware/
│   ├── Models/
│   ├── Traits/
│   └── Services/

```

### 2.3 إنشاء Trait (موصى به بشدة)

هذا Trait موصى به بشدة لتوحيد آلية تعيين `tenant_id` تلقائياً عند إنشاء سجل جديد، مما يقلل أخطاء الإدخال (INSERT). مع التأكيد أن الأمان يعتمد على RLS.

### 2.4 خطوات التنفيذ

| الخطوة | الوصف التفصيلي | الأداة | الإجراء |
| --- | --- | --- | --- |
| **1** | **إنشاء Trait موحد** | ✍️ **Cursor** | أنشئ الملف `app/Core/Traits/BelongsToTenant.php` وأضف الكود المرفق. |
| **2** | **تطبيق الـ Trait** | ✍️ **Cursor** | قم بالمرور على **جميع** النماذج (Models) التي يجب أن تخضع لنطاق المستأجر (Tenant-scoped) في **مساراتها الحالية** وأضف `use BelongsToTenant;` داخل الكلاس. |
| **3** | **نقل Middleware** | ✍️ **Cursor** | 1. **انقل** `app/Http/Middleware/TenantMiddleware.php` إلى `app/Core/Http/Middleware/TenantMiddleware.php`.<br>2. **عدّل** الـ `namespace` إلى `App\Core\Http\Middleware`.<br>3. **حدّث** المسار في `app/Http/Kernel.php`، مع التأكد من أن الـ alias (e.g., 'tenant') يشير إلى المسار الجديد. |
| **4** | **رفع التعديلات** | 💻 **GitHub** | قم بعمل `commit` لكل التعديلات السابقة مع رسالة واضحة (e.g., `refactor: Implement Core Platform structure`) ثم `push`. |

#### الأكواد المساعدة للخطوات أعلاه

**كود الخطوة 1: `BelongsToTenant.php`**

```php
<?php

namespace App\Core\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

trait BelongsToTenant
{
    private static function resolveTenantId(): ?string
    {
        if (app()->bound('tenant') && isset(app('tenant')->id)) {
            return (string) app('tenant')->id;
        }

        // Fallback for Jobs/Commands where TenantSession sets app.tenant_id
        $row = DB::selectOne("SELECT current_setting('app.tenant_id', true) AS tid");
        $tid = $row?->tid ?? null;

        return ($tid !== null && $tid !== '') ? (string) $tid : null;
    }

    public static function bootBelongsToTenant(): void
    {
        static::creating(function (Model $model) {
            $tid = self::resolveTenantId();
            if ($tid && empty($model->tenant_id)) {
                $model->tenant_id = $tid;
            }
        });

        static::addGlobalScope('tenant', function (Builder $query) {
            $tid = self::resolveTenantId();
            if ($tid) {
                $query->where($query->getModel()->getTable() . '.tenant_id', $tid);
            }
        });
    }
}
```

---

## 3. ترتيب التنفيذ الإلزامي (Mandatory Execution Order)

يجب الالتزام الحرفي بالترتيب التالي بدون أي اجتهاد:

1. Backup
2. Pre-flight checks
3. Stage 1 (ENABLE RLS بدون FORCE)
4. Verify RLS
5. Run verify_fail_closed.sql (expect all 0)
6. Run verify_tenant_context_positive.sql (expect non-zero where data exists)
7. اختبارات استخدام فعلية
8. إثبات تنظيف Tenant Context
9. Stage 2 (FORCE RLS)
10. Verify FORCE RLS

أي إخلال بالترتيب = إيقاف التنفيذ فورًا.

---

## 4. تنفيذ Core Platform على Staging – المرحلة الأولى (NO FORCE)

**الهدف:** تفعيل RLS وإنشاء الجداول الجديدة بدون فرض صارم، لإعطاء فرصة للمراقبة وتصحيح أي مسار منسي.

| الخطوة | الوصف التفصيلي | الأداة | الأمر / الإجراء |
| --- | --- | --- | --- |
| **1** | **أخذ نسخة احتياطية** | 命令行 **PowerShell** | **إلزامي:** قم بأخذ نسخة احتياطية كاملة من قاعدة البيانات قبل أي تغيير.<br>`pg_dump -h <host> -U <user> -d <db> --format=custom --no-owner --no-privileges -f backup_YYYYMMDD_HHMMSS.dump` |
| **2** | **تنفيذ Pre-flight (db/core/preflight.sql)** | 命令行 **PowerShell** | نفّذ السكربت `db/core/preflight.sql` للتأكد من جاهزية قاعدة البيانات.<br>`psql -h <host> -U <user> -d <db> -v ON_ERROR_STOP=1 -f db/core/preflight.sql` |
| **3** | **حفظ سكربت المرحلة الأولى** | ✍️ **Cursor** | قم بنسخ السكربت الكامل للمرحلة الأولى (المرفق أدناه) واحفظه في ملف باسم `db/core/stage1.sql`. |
| **4** | **تنفيذ السكربت** | 命令行 **PowerShell** | نفّذ السكربت باستخدام `psql` لضمان التوقف عند حدوث أي خطأ.<br>`psql -h <host> -U <user> -d <db> -v ON_ERROR_STOP=1 -f db/core/stage1.sql` |
| **5** | **التحقق بعد التنفيذ** | 命令行 **PowerShell** | نفّذ Query `verify_rls_status.sql`؛ يجب أن تظهر كل الجداول `rls_enabled=true`. |

#### الأكواد المساعدة للخطوات أعلاه

**كود الخطوة 2: `db/core/preflight.sql`**

```sql
-- db/core/preflight.sql
-- Fail-fast preflight checks (must abort on any violation)

DO $$
BEGIN
  -- pgcrypto availability (must exist in available extensions)
  IF NOT EXISTS (SELECT 1 FROM pg_available_extensions WHERE name = 'pgcrypto') THEN
    RAISE EXCEPTION 'CRITICAL: pgcrypto is not available on this PostgreSQL instance.';
  END IF;

  -- Current user must NOT be superuser
  IF EXISTS (SELECT 1 FROM pg_user WHERE usename = current_user AND usesuper = true) THEN
    RAISE EXCEPTION 'CRITICAL: current_user=% is superuser. Aborting.', current_user;
  END IF;

  -- Current user must NOT have BYPASSRLS
  IF EXISTS (SELECT 1 FROM pg_user WHERE usename = current_user AND usebypassrls = true) THEN
    RAISE EXCEPTION 'CRITICAL: current_user=% has BYPASSRLS. Aborting.', current_user;
  END IF;

  -- row_security must be ON (enforce RLS policies)
  IF current_setting('row_security', true) IS DISTINCT FROM 'on' THEN
    RAISE EXCEPTION 'CRITICAL: row_security is %, expected on. Aborting.', current_setting('row_security', true);
  END IF;
END $$;
```

**كود الخطوة 3: `db/core/stage1.sql`**

```sql
-- db/core/stage1.sql
-- Core Platform Database Foundation – Stage 1 (RLS ENABLE, NO FORCE)

-- Enable pgcrypto extension
CREATE EXTENSION IF NOT EXISTS pgcrypto;

-- Create tenants table (foundation). Not part of Target Tables / RLS scope.
CREATE TABLE IF NOT EXISTS public.tenants (
  id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
  name VARCHAR(255) NOT NULL,
  slug VARCHAR(100) UNIQUE NOT NULL,
  is_active BOOLEAN DEFAULT true,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create Core Platform infrastructure tables only

-- NOTE (sandbox constraint):
-- attachments.attachable_id is UUID in this stage. If any legacy tables use BIGINT ids,
-- do NOT attach them until MERP core spec revisits this decision.
CREATE TABLE IF NOT EXISTS public.attachments (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    tenant_id UUID NOT NULL,
    attachable_type VARCHAR(255) NOT NULL,
    attachable_id UUID NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_path TEXT NOT NULL,
    mime_type VARCHAR(100),
    size_bytes BIGINT,
    disk VARCHAR(50) DEFAULT 'default',
    uploaded_by BIGINT,  -- BIGINT for compatibility with existing sandbox tables
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Add FK and Indexes for attachments
ALTER TABLE public.attachments
  DROP CONSTRAINT IF EXISTS fk_attachments_tenant;

ALTER TABLE public.attachments
  ADD CONSTRAINT fk_attachments_tenant
  FOREIGN KEY (tenant_id) REFERENCES public.tenants(id) ON DELETE RESTRICT;

CREATE INDEX IF NOT EXISTS idx_attachments_tenant_attachable
  ON public.attachments(tenant_id, attachable_type, attachable_id);

-- NOTE (sandbox constraint):
-- audit_logs.user_id is BIGINT for sandbox compatibility. If users.id is UUID in target MERP,
-- this must be revised in MERP core spec.
CREATE TABLE IF NOT EXISTS public.audit_logs (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    tenant_id UUID NOT NULL,
    user_id BIGINT NULL,  -- BIGINT for compatibility with existing sandbox tables
    auditable_type VARCHAR(255) NOT NULL,
    auditable_id BIGINT NOT NULL,  -- NOTE: auditable_id kept BIGINT for sandbox compatibility. If modules use UUID ids, this must be revisited in MERP core spec.
    event VARCHAR(50) NOT NULL,
    old_values JSONB,
    new_values JSONB,
    ip_address INET,
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Add FK and Indexes for audit_logs
ALTER TABLE public.audit_logs
  DROP CONSTRAINT IF EXISTS fk_audit_logs_tenant;

ALTER TABLE public.audit_logs
  ADD CONSTRAINT fk_audit_logs_tenant
  FOREIGN KEY (tenant_id) REFERENCES public.tenants(id) ON DELETE RESTRICT;

CREATE INDEX IF NOT EXISTS idx_audit_logs_tenant_created
  ON public.audit_logs(tenant_id, created_at DESC);

CREATE INDEX IF NOT EXISTS idx_audit_logs_auditable
  ON public.audit_logs(tenant_id, auditable_type, auditable_id);

-- Note: user_id kept as BIGINT for compatibility with existing tables in sandbox.
-- No changes to legacy ID types are within the scope of this document.

-- Gate: Verify tenant_id exists in all target tables before enabling RLS
DO $$
DECLARE
  tbl TEXT;
  tables_list TEXT[] := ARRAY['users', 'subscriptions', 'payments', 'hr_departments', 
                               'hr_candidates', 'hr_positions', 'hr_job_offers',
                               'audit_logs', 'attachments'];
BEGIN
  FOREACH tbl IN ARRAY tables_list
  LOOP
    IF NOT EXISTS (
      SELECT 1 FROM information_schema.columns 
      WHERE table_schema = 'public' 
        AND table_name = tbl 
        AND column_name = 'tenant_id'
        AND udt_name = 'uuid'
    ) THEN
      RAISE EXCEPTION 'GATE FAILED: Table %.% does not have tenant_id UUID column. Aborting RLS setup.', 'public', tbl;
    END IF;
  END LOOP;
END $$;

-- Enable RLS and create policies (FAIL-CLOSED: no rows without tenant context)
DO $$
DECLARE
  tbl TEXT;
  tables_list TEXT[] := ARRAY['users', 'subscriptions', 'payments', 'hr_departments', 
                               'hr_candidates', 'hr_positions', 'hr_job_offers',
                               'audit_logs', 'attachments'];
BEGIN
  FOREACH tbl IN ARRAY tables_list
  LOOP
    EXECUTE format('ALTER TABLE public.%I ENABLE ROW LEVEL SECURITY', tbl);
    
    EXECUTE format('DROP POLICY IF EXISTS tenant_isolation_policy ON public.%I', tbl);
    
    EXECUTE format('
      CREATE POLICY tenant_isolation_policy ON public.%I
      FOR ALL
      USING (
        current_setting(''app.tenant_id'', true) IS NOT NULL
        AND current_setting(''app.tenant_id'', true) <> ''''
        AND tenant_id = current_setting(''app.tenant_id'', true)::uuid
      )
      WITH CHECK (
        current_setting(''app.tenant_id'', true) IS NOT NULL
        AND current_setting(''app.tenant_id'', true) <> ''''
        AND tenant_id = current_setting(''app.tenant_id'', true)::uuid
      )
    ', tbl);
  END LOOP;
END $$;
```

**ملاحظة Idempotency:**
السكربت مصمم ليكون Idempotent (قابل للتنفيذ أكثر من مرة بدون أخطاء). استخدام `IF NOT EXISTS` و `DROP POLICY IF EXISTS` يضمن ذلك.

---

## 5. المراقبة وتصحيح المسارات (Monitoring & Path Correction)

**الهدف:** التأكد من أن جميع المسارات (Routes) والعمليات تعمل بشكل صحيح مع RLS المفعّل.

| الخطوة | الوصف التفصيلي | الأداة | الإجراء |
| --- | --- | --- | --- |
| **1** | **تحديث المسارات** | ✍️ **Cursor** | تأكد من أن جميع المسارات المحمية (Protected Routes) تستخدم `TenantMiddleware`.<br>**web.php:** `['auth', 'tenant']`<br>**api.php:** `['auth:sanctum', 'tenant']` |
| **2** | **تفعيل المراقبة** | 命令行 **PowerShell** | قم بتفعيل مراقبة سجلات PostgreSQL:<br>`ALTER SYSTEM SET log_min_error_statement = 'error';`<br>`SELECT pg_reload_conf();` |
| **3** | **مراقبة السجلات** | 🗄️ **pgAdmin** (Read-only) | راقب السجل بحثًا عن:<br>- **أخطاء RLS** مثل `permission denied for relation ...` أو `violates row-level security policy`.<br>- **أي تنفيذ لاستعلامات قبل ضبط `app.tenant_id`** (أي طلب/Job بدون سياق).<br><br>**ملاحظة:** عدم وجود `WHERE tenant_id` ليس مؤشر خطأ طالما RLS مفعل والسياسات صحيحة. |

### معايير الانتقال للمرحلة الثانية

يجب تحقق **جميع** الشروط التالية قبل الانتقال:

- ✅ لا توجد أخطاء RLS في السجلات
- ✅ جميع المسارات المحمية تعمل بشكل صحيح
- ✅ تم اختبار Job واحد وCommand واحد يدوياً وتأكدت أنهما يعملان مع Tenant Context

---

## 6. تنفيذ Core Platform على Staging – المرحلة الثانية (ENABLE FORCE)

**الهدف:** فرض RLS بشكل صارم لضمان عدم إمكانية تجاوز العزل بأي شكل.

### 6.1 Checklist إلزامي قبل التنفيذ

| الاختبار | الحالة | ملاحظات |
| --- | --- | --- |
| **Job واحد من Queue الحقيقي** | ☐ Done | يجب تنفيذ Job واحد يحتوي على `app(TenantSession::class)->set($tenantId)` والتأكد من نجاحه. |
| **Command واحد مع `--tenant=`** | ☐ Done | يجب تنفيذ Command واحد يمرر `tenant_id` صراحة والتأكد من نجاحه. |
| **توثيق إلزامي** | ☐ Done | **يجب إرفاق Screenshot/Log للنتيجة في PR/Change Request قبل تنفيذ stage2.sql** |

**توصية:** عند تفعيل FORCE RLS، أي jobs/commands تعمل بدون tenant ستفشل فورًا، لذا يجب اختبار تنفيذ Job واحد وCommand واحد "يدوياً" قبل اعتماد FORCE.

### 6.2 خطوات التنفيذ

| الخطوة | الوصف التفصيلي | الأداة | الأمر / الإجراء |
| --- | --- | --- | --- |
| **1** | **حفظ سكربت المرحلة الثانية** | ✍️ **Cursor** | قم بنسخ السكربت الكامل للمرحلة الثانية (المرفق أدناه) واحفظه في ملف باسم `db/core/stage2.sql`. |
| **2** | **تنفيذ السكربت** | 命令行 **PowerShell** | نفّذ السكربت باستخدام `psql` لضمان التوقف عند حدوث أي خطأ.<br>`psql -h <host> -U <user> -d <db> -v ON_ERROR_STOP=1 -f db/core/stage2.sql` |
| **3** | **التحقق بعد التنفيذ** | 命令行 **PowerShell** | نفّذ Query `verify_rls_status.sql`؛ يجب أن تظهر كل الجداول `rls_forced=true`. |

#### الأكواد المساعدة للخطوات أعلاه

**كود الخطوة 1: `db/core/stage2.sql`**

```sql
-- db/core/stage2.sql
-- Core Platform Database Foundation – Stage 2 (FORCE RLS)

DO $$
DECLARE
  tbl TEXT;
  tables_list TEXT[] := ARRAY['users', 'subscriptions', 'payments', 'hr_departments', 
                               'hr_candidates', 'hr_positions', 'hr_job_offers',
                               'audit_logs', 'attachments'];
BEGIN
  FOREACH tbl IN ARRAY tables_list
  LOOP
    EXECUTE format('ALTER TABLE public.%I FORCE ROW LEVEL SECURITY', tbl);
  END LOOP;
END $$;
```

---

## 7. تكامل الوحدات مع Core Platform (Module Integration)

### 7.1 المبدأ الأساسي (غير قابل للتفاوض)

Core Platform تقدم **4 عقود (Contracts)** يجب على جميع الوحدات (Modules) الالتزام بها:

1. **Contract 1: Tenant Context**
2. **Contract 2: Database Schema**
3. **Contract 3: Routing & Middleware**
4. **Contract 4: Eloquent Models**

### 7.2 العقود الأربعة (The Four Contracts)

| العقد | الوصف التفصيلي |
| --- | --- |
| **Contract 1: Tenant Context** | **Web / API:** يتم ضبط السياق عبر `TenantMiddleware` باستخدام `set_config('app.tenant_id', ..., false)`.<br>**Jobs / Commands:** يتم تمرير `tenant_id` صراحة، ويتم ضبط السياق عبر `app(TenantSession::class)->set($tenantId)` في بداية التنفيذ. |
| **Contract 2: Database Schema** | كل جدول Tenant-scoped يجب أن يحتوي على:<br>- `tenant_id UUID NOT NULL`<br>- سياسة RLS قياسية (Fail-Closed):<br>`CREATE POLICY tenant_isolation_policy ON <table> FOR ALL`<br>`USING (`<br>`  current_setting('app.tenant_id', true) IS NOT NULL`<br>`  AND current_setting('app.tenant_id', true) <> ''`<br>`  AND tenant_id = current_setting('app.tenant_id', true)::uuid`<br>`)`<br>`WITH CHECK (`<br>`  current_setting('app.tenant_id', true) IS NOT NULL`<br>`  AND current_setting('app.tenant_id', true) <> ''`<br>`  AND tenant_id = current_setting('app.tenant_id', true)::uuid`<br>`);`<br>Core Platform تملك نموذج العزل (Isolation Model)، والوحدات تتبعه. |
| **Contract 3: Routing & Middleware** | جميع المسارات المحمية يجب أن تستخدم:<br>- **web.php:** `['auth', 'tenant']`<br>- **api.php:** `['auth:sanctum', 'tenant']`<br>Core Platform تملك `TenantMiddleware`، والوحدات تستخدمه. |
| **Contract 4: Eloquent Models** | يوصى لها باستخدام `BelongsToTenant` Trait، لكنه ليس شرط أمان. الأمان الحقيقي يعتمد على RLS + Tenant Context. |

### 7.3 ربط الوحدات الحالية (HR, Accounting)

الوحدات الحالية (HR, Accounting) **تبقى في مساراتها الحالية** ولا يتم نقلها إلى `app/Modules`. يتم ربطها بـ Core Platform عبر:

1. **استخدام `TenantMiddleware`** في جميع المسارات المحمية.
2. **إضافة `BelongsToTenant` Trait** (موصى به) إلى جميع Models الـ Tenant-scoped.
3. **التأكد من أن جميع الجداول** تحتوي على `tenant_id UUID` وسياسات RLS.

### 7.4 ربط وحدة مستقبلية (مثال: Inventory)

عند إضافة وحدة جديدة (مثل Inventory):

1. **أنشئ الجداول** مع `tenant_id UUID NOT NULL`.
2. **أضف الجداول** إلى `stage1.sql` و `stage2.sql` (RLS + FORCE).
3. **استخدم `TenantMiddleware`** في جميع المسارات المحمية.
4. **أضف `BelongsToTenant` Trait** (موصى به) إلى جميع Models الـ Tenant-scoped.

**قاعدة Merge Gate:** أي PR يضيف جدول Tenant-scoped جديد يجب أن يتضمن تحديث `stage1.sql` و `stage2.sql` (RLS + FORCE) وإلا يتم رفض الدمج.

### 7.5 ما لا تفعله الوحدات (Anti-Patterns)

| الممارسة الخاطئة | السبب |
| --- | --- |
| **إنشاء Middleware خاص بها للـ Tenant Context** | Core Platform تملك `TenantMiddleware` الوحيد. |
| **استخدام `SET LOCAL` لضبط السياق** | محظور. يجب استخدام `set_config(..., false)` فقط. |
| **تجاوز `BelongsToTenant`** | يزيد احتمال أخطاء التطبيق (Developer mistakes)، بينما الأمان الحقيقي يعتمد على RLS + Tenant Context. |
| **إنشاء Foreign Keys بين مستأجرين** | محظور منعاً باتاً (Cross-Tenant IDs). |

### 7.6 متى نعتبر Core Platform مكتملة؟

Core Platform تعتبر مكتملة عندما:

- ✅ جميع الجداول الـ Tenant-scoped تحتوي على `tenant_id UUID` وسياسات RLS.
- ✅ `TenantMiddleware` يعمل بشكل صحيح على جميع المسارات المحمية.
- ✅ `TenantSession` يعمل بشكل صحيح في Jobs/Commands.
- ✅ FORCE RLS مفعّل على جميع الجداول.
- ✅ لا توجد أخطاء RLS في السجلات.

### 7.7 الخلاصة التشغيلية

| المسؤولية | من يملكها؟ |
| --- | --- |
| **Tenant Context (Web/API)** | Core Platform (`TenantMiddleware`) |
| **Tenant Context (Jobs/Commands)** | Core Platform (`TenantSession`) |
| **RLS Policies** | Core Platform (stage1.sql, stage2.sql) |
| **BelongsToTenant Trait** | Core Platform (موصى به للوحدات) |
| **Business Logic** | الوحدات (HR, Accounting, Inventory, ...) |
| **Queries بدون `WHERE tenant_id`** | مسموح (RLS يطبق التصفية تلقائياً) |
| **Queries مع `WHERE tenant_id`** | مسموح لتحسين الأداء أو الوضوح، لكن ممنوع اعتباره آلية أمان بديلة عن RLS. |

---

## 8. Shared Verification Query

**Query: `verify_rls_status.sql`**

```sql
-- db/core/verify_rls_status.sql
-- Verify RLS and FORCE RLS status for all tables

SELECT
  c.relname AS table_name,
  c.relrowsecurity AS rls_enabled,
  c.relforcerowsecurity AS rls_forced
FROM pg_class c
JOIN pg_namespace n ON n.oid = c.relnamespace
WHERE n.nspname = 'public'
  AND c.relkind = 'r'
  AND c.relname IN (
    'users', 'subscriptions', 'payments', 'hr_departments',
    'hr_candidates', 'hr_positions', 'hr_job_offers',
    'audit_logs', 'attachments'
  )
ORDER BY c.relname;
```

**طريقة التشغيل:**
```bash
psql -h <host> -U <user> -d <db> -v ON_ERROR_STOP=1 -f db/core/verify_rls_status.sql
```

---

**Query: `verify_fail_closed.sql`**

```sql
-- db/core/verify_fail_closed.sql
-- Expect ZERO rows when app.tenant_id is NOT set (fail-closed)

-- Gate: Ensure RLS is enabled before testing
DO $$
BEGIN
  IF EXISTS (
    SELECT 1 FROM pg_class c
    JOIN pg_namespace n ON n.oid=c.relnamespace
    WHERE n.nspname='public'
      AND c.relname IN ('users','subscriptions','payments','hr_departments','hr_candidates','hr_positions','hr_job_offers','audit_logs','attachments')
      AND c.relrowsecurity = false
  ) THEN
    RAISE EXCEPTION 'RLS is not enabled on all target tables. Run stage1.sql first.';
  END IF;
END $$;

RESET app.tenant_id;

SELECT 'users' AS table_name, count(*) AS visible_rows FROM public.users
UNION ALL
SELECT 'subscriptions', count(*) FROM public.subscriptions
UNION ALL
SELECT 'payments', count(*) FROM public.payments
UNION ALL
SELECT 'hr_departments', count(*) FROM public.hr_departments
UNION ALL
SELECT 'hr_candidates', count(*) FROM public.hr_candidates
UNION ALL
SELECT 'hr_positions', count(*) FROM public.hr_positions
UNION ALL
SELECT 'hr_job_offers', count(*) FROM public.hr_job_offers
UNION ALL
SELECT 'audit_logs', count(*) FROM public.audit_logs
UNION ALL
SELECT 'attachments', count(*) FROM public.attachments;
```

**طريقة التشغيل:**
```bash
psql -h <host> -U <user> -d <db> -v ON_ERROR_STOP=1 -f db/core/verify_fail_closed.sql
```

**النتيجة المتوقعة:** جميع القيم `visible_rows` يجب أن تكون `0` (لا بيانات مرئية بدون tenant context).

---

**Query: `verify_tenant_context_positive.sql`**

```sql
-- db/core/verify_tenant_context_positive.sql
-- Proves "positive" tenant context works (not only fail-closed)
-- Fail-fast and auto-pick an existing tenant

DO $$
DECLARE
  tid uuid;
BEGIN
  SELECT id INTO tid FROM public.tenants ORDER BY created_at NULLS LAST, id LIMIT 1;
  IF tid IS NULL THEN
    RAISE EXCEPTION 'No tenants found in public.tenants. Create at least one tenant before running this check.';
  END IF;

  PERFORM set_config('app.tenant_id', tid::text, false);
END $$;

SELECT 'users' AS table_name, count(*) AS visible_rows FROM public.users
UNION ALL
SELECT 'subscriptions', count(*) FROM public.subscriptions
UNION ALL
SELECT 'payments', count(*) FROM public.payments
UNION ALL
SELECT 'hr_departments', count(*) FROM public.hr_departments
UNION ALL
SELECT 'hr_candidates', count(*) FROM public.hr_candidates
UNION ALL
SELECT 'hr_positions', count(*) FROM public.hr_positions
UNION ALL
SELECT 'hr_job_offers', count(*) FROM public.hr_job_offers
UNION ALL
SELECT 'audit_logs', count(*) FROM public.audit_logs
UNION ALL
SELECT 'attachments', count(*) FROM public.attachments;

RESET app.tenant_id;
```

**طريقة التشغيل:**
```bash
psql -h <host> -U <user> -d <db> -v ON_ERROR_STOP=1 -f db/core/verify_tenant_context_positive.sql
```

**النتيجة المتوقعة:** قد تكون `visible_rows` غير صفر إذا كانت هناك بيانات لهذا الـ tenant. المهم أن الفحص يعمل ويستخدم tenant موجود فعليًا.

---

## 9. تعريف النجاح (Success Definition)

يُعتبر التنفيذ ناجحًا فقط إذا تحققت جميع الشروط التالية:

- ✅ Backup موجود وسليم
- ✅ Stage1 نفذ بدون أخطاء
- ✅ RLS مفعّل (relrowsecurity = true)
- ✅ terminate() مثبت بالـ logs
- ✅ Stage2 نفذ بدون أخطاء
- ✅ FORCE RLS مفعّل (relforcerowsecurity = true)
- ✅ لا توجد أخطاء RLS في السجلات
- ✅ Fail-Closed مثبت: `verify_fail_closed.sql` نتائجه جميعها `0` (عند تنفيذ أي Query بدون `app.tenant_id` يجب ألا تظهر أي بيانات).



---

## 10. ERRATA v1.0.1 (Execution-Locked Amendments)

**تاريخ الاعتماد:** 2026-01-22  
**التصنيف:** Functional Correctness (Mandatory Fixes)  
**الحالة:** APPROVED & LOCKED  
**الإصدار:** v1.0.1 (Single Source of Truth)

---

### 10.1 Execution Lock Declaration

اعتبارًا من هذا التاريخ، يتم اعتماد **CORE_PLATFORM_RUNBOOK v1.0.1** كـ:

**المصدر الوحيد للحقيقة (Single Source of Truth) – Execution-Locked**

هذا يعني:

1. جميع التعديلات الواردة في هذا القسم (ERRATA v1.0.1) تُعتبر **جزءًا لا يتجزأ** من العقد التنفيذي.
2. أي تنفيذ يجب أن يتطابق حرفيًا مع v1.0.1 (بما في ذلك التعديلات الواردة هنا).
3. **ممنوع** أي:
   - Refactoring
   - Performance optimization
   - Behavior change
   
   إلا عبر **Change Request موثق** يُعتمد رسميًا.

4. أي انحراف عن v1.0.1 يُعتبر **خرقًا للعقد التنفيذي (Execution Contract Violation)**.

---

### 10.2 Amendments Applied

#### 10.2.1 TenantMiddleware – API-Safe Behavior

**التوثيق الرسمي:**

`TenantMiddleware` يجب أن يتعامل مع Web Requests و API Requests بشكل مختلف:

| نوع الطلب | السلوك المطلوب |
|----------|----------------|
| **Web Request** (`!expectsJson()`) | `redirect()->route('login')` |
| **API Request** (`expectsJson()`) | `response()->json(['message' => '...'], 401/403)` |

**الحالات المُطبقة:**

1. **Unauthenticated (401):**
   ```php
   if (!auth()->check()) {
       if ($request->expectsJson()) {
           return response()->json([
               'message' => 'Unauthenticated. Please provide valid credentials.'
           ], 401);
       }
       return redirect()->route('login');
   }
   ```

2. **No Tenant / Tenant Not Found / Tenant Inactive (403):**
   ```php
   if ($request->expectsJson()) {
       return response()->json([
           'message' => '<specific error message>'
       ], 403);
   }
   return redirect()->route('login')->with('error', '<arabic message>');
   ```

**قاعدة إلزامية:**  
أي Middleware يتعامل مع Authentication/Authorization يجب أن يطبق نفس المنطق (API-safe behavior).

---

#### 10.2.2 TenantMiddleware – Defensive RESET Handling

**التوثيق الرسمي:**

`RESET app.tenant_id` في `terminate()` يجب أن يكون محميًا بـ `try/catch` لتجنب crash عند فشل الاتصال بقاعدة البيانات.

**الكود المعتمد:**

```php
public function terminate(Request $request, Response $response): void
{
    $tenantId = app()->bound('tenant') ? app('tenant')->id : null;

    if (config('database.default') === 'pgsql') {
        try {
            DB::statement("RESET app.tenant_id");
        } catch (\Exception $e) {
            Log::warning('[CorePlatform][TenantMiddleware] Failed to RESET app.tenant_id', [
                'tenant_id' => $tenantId ?? null,
                'error' => $e->getMessage(),
                'request_id' => request()?->header('X-Request-Id'),
            ]);
            return;
        }
    }

    Log::info('[CorePlatform][TenantMiddleware] Tenant context RESET executed', [
        'tenant_id' => $tenantId ?? null,
        'request_id' => request()?->header('X-Request-Id'),
    ]);
}
```

**نص الـ Log (مُثبت حرفيًا):**
```
[CorePlatform][TenantMiddleware] Tenant context RESET executed
```

**ممنوع تغيير هذا النص تحت أي ظرف.**

---

#### 10.2.3 BelongsToTenant – Zero DB Queries (Hard Rule)

**التوثيق الرسمي:**

`BelongsToTenant` **ممنوع منعًا باتًا** أن ينفذ أي `DB::selectOne()` أو أي استعلام قاعدة بيانات.

**آلية الحل المعتمدة:**

`BelongsToTenant` يحل `tenant_id` **فقط** من container عبر:

1. **Web/API Requests:**
   ```php
   if (app()->bound('tenant') && isset(app('tenant')->id)) {
       return (string) app('tenant')->id;
   }
   ```

2. **Jobs/Commands:**
   ```php
   if (app()->bound('tenant_id')) {
       return (string) app('tenant_id');
   }
   ```

**Static Cache (إلزامي):**

```php
private static ?string $cachedTenantId = null;
private static bool $tenantIdResolved = false;

private static function resolveTenantId(): ?string
{
    // Return cached value if already resolved
    if (self::$tenantIdResolved) {
        return self::$cachedTenantId;
    }
    
    // Resolve from container (NO DB QUERIES)
    // ... (as documented above)
    
    self::$tenantIdResolved = true;
    return self::$cachedTenantId;
}
```

**قاعدة حاكمة (Non-Negotiable):**

- ✅ مسموح: `app('tenant')->id` أو `app('tenant_id')`
- ❌ ممنوع: `DB::selectOne()`, `DB::select()`, `current_setting()` via DB

أي مخالفة تُعد **خرقًا للعقد التنفيذي**.

---

#### 10.2.4 TenantSession – Container Binding (Hard Rule)

**التوثيق الرسمي:**

`TenantSession::set()` يجب أن يربط `tenant_id` في container **بالإضافة** إلى ضبط PostgreSQL session variable.

**الكود المعتمد:**

```php
public function set(string $tenantId): void
{
    // Bind tenant_id into container for BelongsToTenant
    app()->instance('tenant_id', $tenantId);

    // Set PostgreSQL session variable for RLS
    if (config('database.default') === 'pgsql') {
        DB::statement("SELECT set_config('app.tenant_id', ?, false)", [$tenantId]);
    }
}

public function reset(): void
{
    // Remove tenant_id from container
    app()->forgetInstance('tenant_id');

    // Reset PostgreSQL session variable (defensive)
    if (config('database.default') === 'pgsql') {
        try {
            DB::statement("RESET app.tenant_id");
        } catch (\Exception $e) {
            \Log::warning('[CorePlatform][TenantSession] Failed to RESET app.tenant_id', [
                'error' => $e->getMessage(),
            ]);
        }
    }
}
```

**ملاحظة حرجة:**

`TenantSession` يربط **فقط** `tenant_id` (string) وليس `tenant` object.

هذا يختلف عن `TenantMiddleware` الذي يربط `app()->instance('tenant', $tenant)`.

---

### 10.3 Hard Rule: TenantSession::set() Before Any DB Access

**قاعدة حاكمة (Non-Negotiable):**

أي **Job** أو **Command** يجب أن يستدعي:

```php
app(TenantSession::class)->set($tenantId);
```

**قبل** أي:

- ✅ DB access (مباشر أو غير مباشر)
- ✅ Eloquent model usage
- ✅ Repository/Service يلمس قاعدة البيانات
- ✅ أي استعلام يتطلب Tenant Context

**الصيغة الإلزامية:**

```php
use App\Core\Services\TenantSession;

public function handle()
{
    $tenantSession = app(TenantSession::class);
    
    try {
        $tenantSession->set($this->tenantId);
        
        // Your business logic here
        // ...
        
    } finally {
        $tenantSession->reset();
    }
}
```

**أي مخالفة تُعد خرقًا للعقد التنفيذي (Execution Contract Violation).**

---

### 10.4 Updated Success Definition

يُعتبر التنفيذ ناجحًا فقط إذا تحققت **جميع** الشروط التالية:

- ✅ Backup موجود وسليم
- ✅ Stage1 نفذ بدون أخطاء
- ✅ RLS مفعّل (relrowsecurity = true)
- ✅ terminate() مثبت بالـ logs
- ✅ Stage2 نفذ بدون أخطاء
- ✅ FORCE RLS مفعّل (relforcerowsecurity = true)
- ✅ لا توجد أخطاء RLS في السجلات
- ✅ Fail-Closed مثبت: `verify_fail_closed.sql` نتائجه جميعها `0`
- ✅ **API-safe behavior مثبت:** طلب API غير مصادق يُرجع JSON 401 (ليس redirect)
- ✅ **Job/Command مثبت:** تنفيذ Job واحد وCommand واحد بنجاح بعد `TenantSession::set()`

**البندان الجديدان (9 و 10) إلزاميان لاعتماد v1.0.1.**

---

### 10.5 Files Modified (Final)

| الملف | التعديلات | الحالة |
|------|-----------|--------|
| `app/Core/Http/Middleware/TenantMiddleware.php` | API-safe behavior + defensive RESET | ✅ LOCKED |
| `app/Core/Traits/BelongsToTenant.php` | Static cache + zero DB queries | ✅ LOCKED |
| `app/Core/Services/TenantSession.php` | Container binding + defensive reset | ✅ LOCKED |
| `CORE_PLATFORM_RUNBOOK.md` | ERRATA v1.0.1 + Hard Rules | ✅ LOCKED |

---

### 10.6 Execution Lock Confirmation

**اعتبارًا من هذا التاريخ:**

- ✅ v1.0.1 هو المصدر الوحيد للحقيقة
- ✅ جميع التعديلات مُوثقة ومُعتمدة
- ✅ Hard Rules مُطبقة وغير قابلة للتفاوض
- ✅ Success Definition مُحدثة

**أي تغيير بعد هذا الإعلان يتطلب Change Request رسمي.**

**Status:** 🔒 EXECUTION-LOCKED

---
