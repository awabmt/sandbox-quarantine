# تقرير المقارنة: الوثيقة (MERP.1.2026.md) vs الكود الفعلي

## 📋 ملخص التنفيذ

تم إنشاء هذا التقرير لمقارنة المواصفات في الوثيقة مع التنفيذ الفعلي في الكود.

---

## ✅ النقاط المتطابقة

### 1. اسم عمود Tenant
- **الوثيقة:** يجب استخدام `tenant_id` حصرياً
- **الكود:** ✅ يستخدم `tenant_id` في جميع الجداول والمigrations
- **الحالة:** متطابق تماماً

### 2. جدول Tenants
- **الوثيقة:** يحتوي على `subdomain` كحقل unique
- **الكود:** ✅ يحتوي على `subdomain` كحقل unique
- **الحالة:** متطابق

### 3. RLS Policies
- **الوثيقة:** اسم السياسة الإلزامي: `tenant_isolation_policy`
- **الكود:** ✅ يستخدم `tenant_isolation_policy` في جميع الجداول
- **الحالة:** متطابق

### 4. set_config Usage
- **الوثيقة:** يجب استخدام `set_config('app.tenant_id', ..., false)` وليس `SET LOCAL`
- **الكود:** ✅ يستخدم `set_config('app.tenant_id', ?, false)` في TenantMiddleware و TenantSession
- **الحالة:** متطابق

### 5. RESET في terminate()
- **الوثيقة:** يجب استخدام `RESET app.tenant_id` في terminate()
- **الكود:** ✅ يستخدم `RESET app.tenant_id` في TenantMiddleware::terminate()
- **الحالة:** متطابق

### 6. BelongsToTenant Trait
- **الوثيقة:** يجب حل tenant_id من container فقط (بدون DB queries)
- **الكود:** ✅ يحل tenant_id من container فقط (app('tenant')->id أو app('tenant_id'))
- **الحالة:** متطابق

---

## ⚠️ الاختلافات والتناقضات

### 1. RLS - دعم MySQL/MariaDB

**الوثيقة:**
- RLS هو ميزة PostgreSQL فقط
- لا توجد إشارة لدعم MySQL/MariaDB

**الكود:**
```php
// database/migrations/2024_01_01_000010_enable_rls_on_core_tables.php
if (DB::getDriverName() !== 'pgsql') {
    \Log::info('[CorePlatform][RLS] Skipping RLS setup - not using PostgreSQL');
    return;
}
```

**الفرق:**
- الكود يتخطى RLS عند استخدام MySQL/MariaDB
- الوثيقة لا تذكر هذا السيناريو

**التأثير:**
- ⚠️ عند استخدام MySQL، لن يكون هناك عزل على مستوى قاعدة البيانات
- يعتمد التطبيق على Global Scope في BelongsToTenant فقط

---

### 2. ترتيب Middleware

**الوثيقة (السطر 220-227):**
```
1. TenantContext      ← يحدد tenant_id من subdomain ويضبطه في الـ session
2. Auth               ← يتحقق من هوية المستخدم
3. CheckModuleEnabled ← يتحقق من أن الوحدة مفعّلة للمستأجر
4. RBAC               ← يتحقق من صلاحية المستخدم للعملية المطلوبة
```

**الكود الفعلي:**
```php
// routes/web.php:81
Route::middleware(['auth', 'tenant'])->group(function () {
    // ...
});

// routes/web.php:200
})->middleware(['auth', 'tenant', 'App\Http\Middleware\CheckSubscription:accounting']);
```

**الفرق:**
1. ❌ لا يوجد `TenantContext` منفصل - تم دمجه في `TenantMiddleware`
2. ⚠️ الترتيب: `auth` قبل `tenant` (الوثيقة تقول TenantContext قبل Auth)
3. ⚠️ `CheckModuleEnabled` موجود كـ `CheckSubscription` لكن ليس في كل routes
4. ⚠️ `RBAC` موجود كـ `CheckRole` لكن ليس في كل routes

**التأثير:**
- الترتيب الحالي: Auth → Tenant → CheckSubscription → CheckRole
- الوثيقة تطلب: TenantContext → Auth → CheckModuleEnabled → RBAC

---

### 3. Jobs/Queue Tenant Context

**الوثيقة (السطر 235-246):**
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

**الكود الفعلي:**
```php
// app/Core/Services/TenantSession.php
public function set(string $tenantId): void
{
    app()->instance('tenant_id', $tenantId);
    
    if (config('database.default') === 'pgsql') {
        DB::statement("SELECT set_config('app.tenant_id', ?, false)", [$tenantId]);
    }
}
```

**الفرق:**
1. ❌ الوثيقة تطلب `SET LOCAL` لكن الكود يستخدم `set_config`
2. ✅ الكود يستخدم `TenantSession` service (أفضل من الوثيقة)
3. ⚠️ لا توجد أمثلة Jobs في الكود لمعرفة كيفية الاستخدام الفعلي

**التأثير:**
- الكود أفضل من الوثيقة (استخدام TenantSession أفضل)
- لكن الوثيقة تحتاج تحديث

---

### 4. CI Guards (بوابات التكامل المستمر)

**الوثيقة (السطر 250-259):**
```
الاختبارات الإلزامية في CI:
- RLS Check
- Cross-Tenant Test
- BYPASSRLS Check
- Middleware Order Check
```

**الكود:**
- ❌ لا يوجد ملفات CI (.github/workflows/)
- ❌ لا توجد اختبارات تلقائية للتحقق من RLS
- ❌ لا توجد اختبارات Cross-Tenant
- ❌ لا توجد اختبارات BYPASSRLS
- ❌ لا توجد اختبارات Middleware Order

**التأثير:**
- ⚠️ لا توجد حماية تلقائية ضد مخالفات المواصفات
- ⚠️ PRs قد تمر بدون التحقق من القواعد الإلزامية

---

### 5. جدول Tenants - حقول إضافية

**الوثيقة (السطر 161-170):**
```sql
CREATE TABLE tenants (
    id UUID PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    subdomain VARCHAR(100) UNIQUE NOT NULL,
    settings JSONB DEFAULT '{}',
    is_active BOOLEAN NOT NULL DEFAULT true,
    created_at TIMESTAMPTZ,
    updated_at TIMESTAMPTZ
);
```

**الكود الفعلي:**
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
$table->string('cr_number')->nullable();   // ⚠️ إضافي
$table->string('logo')->nullable();         // ⚠️ إضافي
$table->enum('status', [...])->default('pending'); // ⚠️ مختلف عن is_active
$table->json('settings')->nullable();
$table->timestamps();
$table->softDeletes();                      // ⚠️ إضافي
```

**الفرق:**
- الكود يحتوي على حقول إضافية كثيرة غير موجودة في الوثيقة
- `is_active` في الوثيقة مقابل `status` enum في الكود

**التأثير:**
- ⚠️ الوثيقة لا تعكس البنية الفعلية للجدول

---

### 6. TenantContext vs TenantMiddleware

**الوثيقة:**
- تذكر `TenantContext` كـ middleware منفصل يحدد tenant_id من subdomain

**الكود:**
- لا يوجد `TenantContext` middleware
- `TenantMiddleware` يحدد tenant_id من `auth()->user()->tenant_id` (ليس من subdomain)

**الفرق:**
- ❌ الوثيقة تذكر middleware غير موجود
- ⚠️ آلية مختلفة تماماً (من user بدلاً من subdomain)

---

## 📊 جدول المقارنة السريع

| المكون | الوثيقة | الكود | الحالة |
|--------|---------|-------|--------|
| **tenant_id naming** | `tenant_id` فقط | `tenant_id` فقط | ✅ متطابق |
| **RLS Policy Name** | `tenant_isolation_policy` | `tenant_isolation_policy` | ✅ متطابق |
| **set_config Usage** | `set_config('app.tenant_id', ..., false)` | `set_config('app.tenant_id', ?, false)` | ✅ متطابق |
| **RESET in terminate()** | `RESET app.tenant_id` | `RESET app.tenant_id` | ✅ متطابق |
| **BelongsToTenant** | حل من container فقط | حل من container فقط | ✅ متطابق |
| **RLS for MySQL** | غير مذكور | يتم تخطيه | ⚠️ اختلاف |
| **Middleware Order** | TenantContext → Auth → CheckModuleEnabled → RBAC | auth → tenant → CheckSubscription → CheckRole | ⚠️ اختلاف |
| **Jobs/Queue** | `SET LOCAL` | `set_config` via TenantSession | ⚠️ اختلاف (الكود أفضل) |
| **CI Guards** | مطلوب | غير موجود | ❌ مفقود |
| **Tenants Table** | حقول أساسية فقط | حقول إضافية كثيرة | ⚠️ اختلاف |
| **TenantContext** | middleware منفصل | غير موجود (مدمج في TenantMiddleware) | ❌ مفقود |

---

## 🔍 التوصيات

### 1. تحديث الوثيقة
- إضافة قسم عن دعم MySQL/MariaDB (بدون RLS)
- تحديث ترتيب Middleware ليعكس الكود الفعلي
- تحديث قسم Jobs لاستخدام TenantSession بدلاً من SET LOCAL
- تحديث بنية جدول tenants لتعكس الحقول الفعلية

### 2. إضافة CI Guards
- إنشاء GitHub Actions workflows
- إضافة اختبارات RLS
- إضافة اختبارات Cross-Tenant
- إضافة اختبارات Middleware Order

### 3. توحيد المصطلحات
- توضيح أن TenantContext = TenantMiddleware
- توضيح أن CheckModuleEnabled = CheckSubscription
- توضيح أن RBAC = CheckRole

---

## 📝 ملاحظات إضافية

1. **الكود أفضل من الوثيقة في:**
   - استخدام TenantSession service للـ Jobs
   - استخدام set_config بدلاً من SET LOCAL
   - دعم MySQL/MariaDB (حتى بدون RLS)

2. **الوثيقة أفضل من الكود في:**
   - توثيق CI Guards (غير موجودة في الكود)
   - توثيق ترتيب Middleware المثالي

3. **مفقود في كليهما:**
   - أمثلة Jobs فعلية
   - اختبارات CI فعلية
   - توثيق كامل لـ CheckSubscription و CheckRole

---

**تاريخ التقرير:** 2026-01-26  
**المقارنة:** MERP.1.2026.md (السطور 130-262) vs الكود الفعلي
