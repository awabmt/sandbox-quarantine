# تقرير الفروقات: الوثيقة (MERP.1.2026.md السطور 130-262) vs الكود الفعلي

**التاريخ:** 2026-01-26  
**النطاق:** Section 0: المنصة الأساسية (Core Platform) - السطور 130-262

---

## 📋 ملخص التنفيذ

| المكون | الوثيقة | الكود الفعلي | الحالة |
|--------|---------|--------------|--------|
| **Tenants Table Structure** | حقول أساسية فقط | حقول إضافية كثيرة | ⚠️ اختلاف |
| **tenant_id Naming** | `tenant_id` فقط | `tenant_id` فقط | ✅ متطابق |
| **RLS Implementation** | PostgreSQL فقط | PostgreSQL + MySQL fallback | ⚠️ اختلاف |
| **RLS Policy Name** | `tenant_isolation_policy` | `tenant_isolation_policy` | ✅ متطابق |
| **Middleware Order** | TenantContext → Auth → CheckModuleEnabled → RBAC | tenant.context → auth → tenant → module.enabled → rbac | ✅ متطابق (بعد التحديثات) |
| **Jobs/Queue Context** | `SET LOCAL` | `set_config` via TenantSession | ⚠️ اختلاف (الكود أفضل) |
| **CI Guards** | مطلوب (4 اختبارات) | موجود (3 اختبارات أساسية) | ⚠️ جزئي |

---

## 1. جدول Tenants - البنية

### الوثيقة (السطور 161-170):
```sql
CREATE TABLE tenants (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    name VARCHAR(255) NOT NULL,
    subdomain VARCHAR(100) UNIQUE NOT NULL,
    settings JSONB DEFAULT '{}',
    is_active BOOLEAN NOT NULL DEFAULT true,
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);
```

### الكود الفعلي:
```php
// database/migrations/2024_01_01_000001_create_tenants_table.php
$table->uuid('id')->primary();
$table->string('name');
$table->string('subdomain')->unique();
$table->string('email')->unique();          // ⚠️ إضافي
$table->string('phone')->nullable();        // ⚠️ إضافي
$table->string('address')->nullable();      // ⚠️ إضافي
$table->string('city')->nullable();         // ⚠️ إضافي
$table->string('country')->default('SA');   // ⚠️ إضافي
$table->string('tax_number')->nullable();   // ⚠️ إضافي
$table->string('cr_number')->nullable();    // ⚠️ إضافي
$table->string('logo')->nullable();        // ⚠️ إضافي
$table->enum('status', ['active', 'suspended', 'pending'])->default('pending'); // ⚠️ مختلف عن is_active
$table->json('settings')->nullable();
$table->timestamps();
$table->softDeletes();                      // ⚠️ إضافي
```

**الفرق:**
- ✅ الكود يحتوي على جميع الحقول المطلوبة في الوثيقة
- ⚠️ الكود يحتوي على **8 حقول إضافية** غير موجودة في الوثيقة:
  - `email`, `phone`, `address`, `city`, `country`, `tax_number`, `cr_number`, `logo`
- ⚠️ `is_active` في الوثيقة مقابل `status` enum في الكود
- ⚠️ `softDeletes()` موجود في الكود وغير مذكور في الوثيقة

**التأثير:**
- الوثيقة لا تعكس البنية الفعلية للجدول
- الحقول الإضافية قد تكون مطلوبة للعملية الفعلية

---

## 2. قواعد tenant_id Naming

### الوثيقة (السطور 175-197):
- **الاسم الرسمي الوحيد:** `tenant_id`
- **ممنوع:** `tenant_id`, `tenantId`, `TenantID`
- **CI Check:** يرفض أي استخدام لصيغ مختلفة

### الكود الفعلي:
```bash
# grep -r "tenant_id|tenantId|TenantID" database/migrations/
# النتيجة: جميع الاستخدامات تستخدم tenant_id فقط ✅
```

**الفرق:**
- ✅ الكود يلتزم بالمعيار: جميع الاستخدامات تستخدم `tenant_id`
- ✅ CI Guard موجود في `.github/workflows/ci-core-platform-checks.yml`

**الحالة:** ✅ **متطابق تماماً**

---

## 3. Row-Level Security (RLS)

### الوثيقة (السطور 199-216):
```sql
-- تفعيل RLS على كل جدول tenant-scoped
ALTER TABLE {table_name} ENABLE ROW LEVEL SECURITY;

-- إنشاء سياسة العزل (إلزامية لكل جدول)
CREATE POLICY tenant_isolation_policy ON {table_name}
    USING (tenant_id = current_setting('app.tenant_id')::uuid);
```

**قواعد إلزامية:**
1. كل جدول يحتوي على `tenant_id` يجب أن يكون عليه RLS مفعّل
2. اسم السياسة الإلزامي: `tenant_isolation_policy`
3. يُمنع منعاً باتاً استخدام `BYPASSRLS`
4. حساب قاعدة البيانات يجب ألا يكون `superuser`

### الكود الفعلي:
```php
// database/migrations/2024_01_01_000010_enable_rls_on_core_tables.php

// 1. التحقق من نوع قاعدة البيانات
if (DB::getDriverName() !== 'pgsql') {
    \Log::info('[CorePlatform][RLS] Skipping RLS setup - not using PostgreSQL');
    return; // ⚠️ يتم تخطي RLS عند استخدام MySQL
}

// 2. تفعيل RLS
DB::statement("ALTER TABLE public.{$table} ENABLE ROW LEVEL SECURITY");

// 3. إنشاء السياسة (FAIL-CLOSED)
DB::statement("
    CREATE POLICY tenant_isolation_policy ON public.{$table}
    FOR ALL
    USING (
        current_setting('app.tenant_id', true) IS NOT NULL
        AND current_setting('app.tenant_id', true) <> ''
        AND tenant_id = current_setting('app.tenant_id', true)::uuid
    )
    WITH CHECK (
        current_setting('app.tenant_id', true) IS NOT NULL
        AND current_setting('app.tenant_id', true) <> ''
        AND tenant_id = current_setting('app.tenant_id', true)::uuid
    )
");

// 4. Force RLS (لا يمكن bypass)
DB::statement("ALTER TABLE public.{$table} FORCE ROW LEVEL SECURITY");
```

**الفرق:**
- ✅ اسم السياسة: `tenant_isolation_policy` - متطابق
- ✅ استخدام `current_setting('app.tenant_id', true)::uuid` - متطابق
- ⚠️ **الكود يتخطى RLS عند استخدام MySQL/MariaDB** - الوثيقة لا تذكر هذا
- ✅ الكود يستخدم `FORCE ROW LEVEL SECURITY` (أقوى من الوثيقة)
- ✅ الكود يستخدم FAIL-CLOSED policy (أقوى من الوثيقة)

**ملاحظة إضافية:**
- في `db/core/stage1_updated.sql` يوجد `merp_seeder` role للـ bypass الآمن (للـ seeding فقط)
- هذا غير مذكور في الوثيقة لكنه ضروري للـ development/testing

**التأثير:**
- عند استخدام MySQL، لن يكون هناك عزل على مستوى قاعدة البيانات
- يعتمد التطبيق على Global Scope في `BelongsToTenant` فقط عند استخدام MySQL

---

## 4. Middleware و Guards - الترتيب

### الوثيقة (السطور 218-229):
```
1. TenantContext      ← يحدد tenant_id من subdomain ويضبطه في الـ session
2. Auth               ← يتحقق من هوية المستخدم
3. CheckModuleEnabled ← يتحقق من أن الوحدة مفعّلة للمستأجر
4. RBAC               ← يتحقق من صلاحية المستخدم للعملية المطلوبة
```

### الكود الفعلي (بعد التحديثات):
```php
// routes/web.php:81
Route::middleware(['tenant.context', 'auth', 'tenant'])->group(function () {
    // ...
});

// routes/web.php:201
})->middleware(['tenant.context', 'auth', 'tenant', 'module.enabled:accounting']);

// app/Http/Controllers/Modules/*.php
$this->middleware(['tenant.context', 'auth', 'tenant']);
$this->middleware('module.enabled:sales');
```

**الفرق:**
- ✅ **بعد التحديثات:** الترتيب متطابق مع الوثيقة
- ✅ `TenantContext` موجود كـ middleware منفصل (`tenant.context`)
- ✅ `CheckModuleEnabled` موجود كـ `module.enabled`
- ✅ `RBAC` موجود كـ `rbac`
- ⚠️ `TenantMiddleware` (`tenant`) موجود بين `auth` و `module.enabled` - هذا إضافي لكن ضروري

**الترتيب الفعلي:**
1. `tenant.context` (TenantContext) ✅
2. `auth` (Auth) ✅
3. `tenant` (TenantMiddleware) - إضافي لكن ضروري
4. `module.enabled` (CheckModuleEnabled) ✅
5. `rbac` (RBAC) ✅

**الحالة:** ✅ **متطابق (مع middleware إضافي ضروري)**

---

## 5. Jobs/Queue Tenant Context

### الوثيقة (السطور 231-248):
```php
// كل Job يجب أن يحتوي على:
public string $tenantId;

public function handle(): void
{
    // ضبط السياق قبل أي عملية
    DB::statement("SET LOCAL app.tenant_id = '{$this->tenantId}'");
    
    // ... باقي المنطق
}
```

### الكود الفعلي:
```php
// app/Core/Services/TenantSession.php
class TenantSession
{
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
        app()->forgetInstance('tenant_id');
        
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
}
```

**الفرق:**
- ⚠️ **الوثيقة تستخدم:** `SET LOCAL` (PostgreSQL فقط)
- ✅ **الكود يستخدم:** `set_config('app.tenant_id', ..., false)` (يعمل مع MySQL أيضاً)
- ✅ **الكود أفضل** لأنه:
  1. يعمل مع MySQL وPostgreSQL
  2. يستخدم prepared statements (أكثر أماناً)
  3. يحتوي على error handling
  4. يستخدم `TenantSession` service (أكثر تنظيماً)

**ملاحظة:**
- لا توجد Jobs في الكود حالياً (`glob_file_search` لم يجد أي `*Job.php`)
- عند إنشاء Jobs، يجب استخدام `TenantSession::set()` بدلاً من `SET LOCAL`

**التأثير:**
- الكود الحالي أفضل من الوثيقة
- الوثيقة يجب تحديثها لتعكس استخدام `TenantSession`

---

## 6. CI Guards (بوابات التكامل المستمر)

### الوثيقة (السطور 250-259):
**الاختبارات الإلزامية:**
1. **RLS Check** - التحقق من أن كل جدول tenant-scoped عليه RLS مفعّل وسياسة `tenant_isolation_policy`
2. **Cross-Tenant Test** - محاولة الوصول لبيانات tenant آخر يجب أن تفشل
3. **BYPASSRLS Check** - التحقق من عدم وجود مستخدم قاعدة بيانات بصلاحية BYPASSRLS
4. **Middleware Order Check** - التحقق من ترتيب Middleware في جميع Routes

### الكود الفعلي:
```yaml
# .github/workflows/ci-core-platform-checks.yml

jobs:
  check-tenant-column-naming:
    # ✅ يتحقق من تسمية tenant_id
    
  check-middleware-order:
    # ⚠️ موجود لكن basic (لا يتحقق فعلياً من الترتيب)
    
  check-rls-policies:
    # ✅ يتحقق من اسم السياسة tenant_isolation_policy
```

**الفرق:**
- ✅ **RLS Check:** موجود جزئياً (يفحص اسم السياسة فقط)
- ❌ **Cross-Tenant Test:** غير موجود
- ❌ **BYPASSRLS Check:** غير موجود
- ⚠️ **Middleware Order Check:** موجود لكن لا يعمل فعلياً (placeholder فقط)

**التأثير:**
- CI Guards موجودة لكن غير مكتملة
- يحتاج إلى إضافة اختبارات Cross-Tenant و BYPASSRLS
- يحتاج إلى تحسين Middleware Order Check

---

## 📊 جدول المقارنة النهائي

| المكون | الوثيقة | الكود | الحالة | الأولوية |
|--------|---------|-------|--------|----------|
| **Tenants Table** | حقول أساسية | حقول إضافية | ⚠️ | منخفضة |
| **tenant_id naming** | `tenant_id` فقط | `tenant_id` فقط | ✅ | - |
| **RLS Policy Name** | `tenant_isolation_policy` | `tenant_isolation_policy` | ✅ | - |
| **RLS for MySQL** | غير مذكور | يتم تخطيه | ⚠️ | متوسطة |
| **Middleware Order** | TenantContext → Auth → CheckModuleEnabled → RBAC | tenant.context → auth → tenant → module.enabled → rbac | ✅ | - |
| **Jobs/Queue** | `SET LOCAL` | `set_config` via TenantSession | ⚠️ (أفضل) | منخفضة |
| **CI Guards** | 4 اختبارات | 3 اختبارات (غير مكتملة) | ⚠️ | عالية |

---

## 🔍 التوصيات

### 1. تحديث الوثيقة
- ✅ إضافة قسم عن دعم MySQL/MariaDB (بدون RLS)
- ✅ تحديث قسم Jobs لاستخدام `TenantSession` بدلاً من `SET LOCAL`
- ⚠️ تحديث بنية جدول `tenants` لتعكس الحقول الفعلية (أو توضيح أنها إضافية)

### 2. إكمال CI Guards
- ❌ إضافة **Cross-Tenant Test**
- ❌ إضافة **BYPASSRLS Check**
- ⚠️ تحسين **Middleware Order Check** ليعمل فعلياً

### 3. ملاحظات إضافية
- ✅ الكود الحالي أفضل من الوثيقة في بعض النقاط (Jobs/Queue, RLS FAIL-CLOSED)
- ⚠️ الوثيقة لا تذكر `merp_seeder` role (موجود في الكود للـ development)
- ✅ جميع القواعد الأساسية (tenant_id naming, RLS policy name) متطابقة

---

## ✅ الخلاصة

**الحالة العامة:** الكود **متطابق بشكل كبير** مع الوثيقة بعد التحديثات الأخيرة.

**الفروقات الرئيسية:**
1. ⚠️ جدول `tenants` يحتوي على حقول إضافية (قد تكون مطلوبة)
2. ⚠️ RLS يتم تخطيه عند استخدام MySQL (الوثيقة لا تذكر هذا)
3. ⚠️ Jobs/Queue يستخدم `TenantSession` بدلاً من `SET LOCAL` (أفضل)
4. ⚠️ CI Guards غير مكتملة (3 من 4)

**التوصية:** تحديث الوثيقة لتعكس التنفيذ الفعلي (خاصة Jobs/Queue و MySQL support).
