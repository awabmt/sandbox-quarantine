# MERP Core Platform - Row-Level Security (RLS) Developer Guide

## 📋 جدول المحتويات

1. [نظرة عامة](#نظرة-عامة)
2. [البنية التحتية](#البنية-التحتية)
3. [التثبيت والإعداد](#التثبيت-والإعداد)
4. [الاستخدام](#الاستخدام)
5. [الأمان](#الأمان)
6. [الاختبار](#الاختبار)
7. [أمثلة عملية](#أمثلة-عملية)
8. [الأسئلة الشائعة](#الأسئلة-الشائعة)

---

## نظرة عامة

### ما هو Row-Level Security (RLS)?

**Row-Level Security** هو آلية أمان في PostgreSQL تسمح بتقييد الوصول إلى صفوف معينة في الجدول بناءً على سياسات (Policies) محددة.

### لماذا نستخدم RLS في MERP?

- ✅ **عزل تام بين Tenants** - كل tenant يرى بياناته فقط
- ✅ **أمان على مستوى Database** - حتى لو تم اختراق التطبيق
- ✅ **Fail-closed** - بدون tenant context، لا يمكن الوصول لأي بيانات
- ✅ **Zero Trust** - لا نثق بـ application layer

---

## البنية التحتية

### الجداول المحمية بـ RLS

| الجدول | الوصف | RLS | FORCE RLS |
|--------|-------|-----|-----------|
| `users` | المستخدمون | ✓ | ✓ |
| `subscriptions` | الاشتراكات | ✓ | ✓ |
| `payments` | المدفوعات | ✓ | ✓ |
| `hr_departments` | الأقسام | ✓ | ✓ |
| `hr_positions` | الوظائف | ✓ | ✓ |
| `hr_candidates` | المرشحون | ✓ | ✓ |
| `hr_job_offers` | عروض العمل | ✓ | ✓ |
| `audit_logs` | سجلات التدقيق | ✓ | ✓ |
| `attachments` | المرفقات | ✓ | ✓ |

### الجداول غير المحمية

| الجدول | السبب |
|--------|-------|
| `tenants` | جدول أساسي - لا يحتاج RLS |
| `migrations` | جدول نظام Laravel |
| `failed_jobs` | جدول نظام Laravel |
| `password_reset_tokens` | جدول نظام Laravel |
| `personal_access_tokens` | جدول نظام Laravel |

---

## التثبيت والإعداد

### المتطلبات الأساسية

- ✅ PostgreSQL 14+
- ✅ Laravel 10+
- ✅ PHP 8.1+
- ✅ Composer

### خطوات التثبيت

#### 1. تشغيل Migrations

```bash
php artisan migrate
```

**هذا ينشئ:**
- جدول `tenants`
- جدول `users`
- الجداول الـ 8 الأخرى
- يُفعّل RLS على كل الجداول

#### 2. تشغيل SQL Files (اختياري)

إذا كنت تريد إعداد RLS يدوياً:

```bash
# Stage 1: RLS Setup + merp_seeder role
psql -U postgres -d merp_db < db/core/stage1_updated.sql

# Stage 2: FORCE RLS
psql -U postgres -d merp_db < db/core/stage2.sql
```

#### 3. التحقق من التثبيت

```bash
php artisan test:http-tenant-isolation
```

**النتيجة المتوقعة:**
```
✅ ALL TESTS PASSED - HTTP Tenant Isolation OK
```

---

## الاستخدام

### 1. في HTTP Requests

**TenantMiddleware** يُعيّن `app.tenant_id` تلقائياً:

```php
// في routes/web.php
Route::middleware(['tenant'])->group(function () {
    Route::get('/users', function () {
        // يرجع users من tenant الحالي فقط
        return User::all();
    });
});
```

**لا تحتاج أي كود إضافي!**

### 2. في Artisan Commands

**استخدم `merp_seeder` role:**

```php
use Illuminate\Support\Facades\DB;

class SeedUsersCommand extends Command
{
    public function handle()
    {
        // تفعيل merp_seeder role
        DB::statement("SET ROLE merp_seeder");
        
        try {
            // إنشاء users
            User::create([
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => bcrypt('password'),
                'tenant_id' => $tenantId,
            ]);
            
        } finally {
            // إعادة تعيين role
            DB::statement("RESET ROLE");
        }
    }
}
```

### 3. في Tinker

```php
// تفعيل merp_seeder role
DB::statement("SET ROLE merp_seeder");

// إنشاء tenant
$tenant = App\Models\Tenant::create([
    'name' => 'Acme Corp',
    'slug' => 'acme',
    'domain' => 'acme.local',
]);

// إنشاء user
App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@acme.com',
    'password' => bcrypt('password'),
    'tenant_id' => $tenant->id,
]);

// إعادة تعيين role
DB::statement("RESET ROLE");
```

### 4. في Database Seeders

```php
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        DB::statement("SET ROLE merp_seeder");
        
        try {
            $this->call([
                TenantSeeder::class,
                UserSeeder::class,
            ]);
        } finally {
            DB::statement("RESET ROLE");
        }
    }
}
```

---

## الأمان

### كيف يعمل RLS?

**Policy الحالي:**

```sql
CREATE POLICY tenant_isolation_policy ON users
FOR ALL
USING (
    (current_setting('app.tenant_id', true) IS NOT NULL
     AND current_setting('app.tenant_id', true) <> ''
     AND tenant_id = current_setting('app.tenant_id', true)::uuid)
    OR current_user = 'merp_seeder'
)
WITH CHECK (
    (current_setting('app.tenant_id', true) IS NOT NULL
     AND current_setting('app.tenant_id', true) <> ''
     AND tenant_id = current_setting('app.tenant_id', true)::uuid)
    OR current_user = 'merp_seeder'
);
```

**الشرح:**

1. **USING clause:** يحدد الصفوف التي يمكن قراءتها (SELECT)
2. **WITH CHECK clause:** يحدد الصفوف التي يمكن إدراجها/تحديثها (INSERT/UPDATE)
3. **merp_seeder bypass:** يسمح للـ seeding بالعمل بدون tenant context

### FORCE RLS

**ما هو FORCE RLS?**

```sql
ALTER TABLE users FORCE ROW LEVEL SECURITY;
```

**الفائدة:**
- يمنع حتى **table owner** و **superuser** من bypass RLS
- يضمن أن **الكل** يخضع للـ Policy

### Fail-Closed Design

**ماذا يحدث بدون tenant context?**

```php
// بدون tenant_id
User::all(); // → [] (فارغ)

// مع tenant_id خاطئ
DB::statement("SET app.tenant_id = 'invalid-uuid'");
User::all(); // → [] (فارغ)
```

**النتيجة:** لا يمكن الوصول لأي بيانات بدون tenant صحيح!

---

## الاختبار

### 1. اختبار RLS Status

```bash
php artisan test:rls-status
```

**أو يدوياً:**

```sql
SELECT 
    relname as table_name,
    CASE WHEN relrowsecurity THEN '✓' ELSE '✗' END as rls,
    CASE WHEN relforcerowsecurity THEN '✓' ELSE '✗' END as force_rls
FROM pg_class 
WHERE relname IN ('users', 'subscriptions', 'payments', 'hr_departments', 
                  'hr_candidates', 'hr_positions', 'hr_job_offers',
                  'audit_logs', 'attachments')
ORDER BY relname;
```

### 2. اختبار Tenant Isolation

```bash
php artisan test:http-tenant-isolation
```

**ما يختبره:**
- ✅ User 1 يرى فقط users من Tenant 1
- ✅ User 2 يرى فقط users من Tenant 2
- ✅ RLS مُفعّل على كل الجداول
- ✅ FORCE RLS مُفعّل

### 3. اختبار Fail-Closed

```bash
php artisan test:fail-closed
```

**ما يختبره:**
- ✅ بدون tenant context → لا بيانات
- ✅ مع tenant خاطئ → لا بيانات

---

## أمثلة عملية

### مثال 1: إضافة جدول جديد مع RLS

```php
// Migration
Schema::create('invoices', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->uuid('tenant_id'); // مهم!
    $table->string('invoice_number');
    $table->decimal('amount', 10, 2);
    $table->timestamps();
    
    $table->foreign('tenant_id')
          ->references('id')
          ->on('tenants')
          ->onDelete('restrict');
});
```

**ثم في SQL:**

```sql
-- تفعيل RLS
ALTER TABLE invoices ENABLE ROW LEVEL SECURITY;

-- إنشاء Policy
CREATE POLICY tenant_isolation_policy ON invoices
FOR ALL
USING (
    (current_setting('app.tenant_id', true) IS NOT NULL
     AND current_setting('app.tenant_id', true) <> ''
     AND tenant_id = current_setting('app.tenant_id', true)::uuid)
    OR current_user = 'merp_seeder'
)
WITH CHECK (
    (current_setting('app.tenant_id', true) IS NOT NULL
     AND current_setting('app.tenant_id', true) <> ''
     AND tenant_id = current_setting('app.tenant_id', true)::uuid)
    OR current_user = 'merp_seeder'
);

-- FORCE RLS
ALTER TABLE invoices FORCE ROW LEVEL SECURITY;
```

### مثال 2: Model مع BelongsToTenant

```php
use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use BelongsToTenant;
    
    protected $fillable = [
        'tenant_id',
        'invoice_number',
        'amount',
    ];
    
    protected $casts = [
        'tenant_id' => 'string',
        'amount' => 'decimal:2',
    ];
}
```

**الاستخدام:**

```php
// في Controller
$invoices = Invoice::all(); // يرجع invoices من tenant الحالي فقط
```

### مثال 3: Seeding آمن

```php
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InvoiceSeeder extends Seeder
{
    public function run()
    {
        DB::statement("SET ROLE merp_seeder");
        
        try {
            $tenants = Tenant::all();
            
            foreach ($tenants as $tenant) {
                Invoice::create([
                    'tenant_id' => $tenant->id,
                    'invoice_number' => 'INV-001',
                    'amount' => 1000.00,
                ]);
            }
        } finally {
            DB::statement("RESET ROLE");
        }
    }
}
```

---

## الأسئلة الشائعة

### س: هل يمكنني تعطيل RLS مؤقتاً؟

**ج:** ❌ لا! هذا يُلغي الحماية تماماً.

**البديل:** استخدم `merp_seeder` role.

### س: ماذا لو احتجت قراءة بيانات من كل Tenants؟

**ج:** استخدم `merp_seeder` role:

```php
DB::statement("SET ROLE merp_seeder");
$allUsers = User::all(); // كل Users من كل Tenants
DB::statement("RESET ROLE");
```

### س: هل RLS يؤثر على الأداء؟

**ج:** التأثير **ضئيل جداً** (< 1ms per query) لأن:
- Policy بسيط (مقارنة UUID)
- PostgreSQL يُحسّن Policies تلقائياً
- Indexes على `tenant_id` تُسرّع الاستعلامات

### س: ماذا لو نسيت `RESET ROLE`؟

**ج:** Role يبقى مُفعّل للـ session الحالي فقط. عند إغلاق Connection، يُعاد تعيين Role تلقائياً.

**لكن:** استخدم `try/finally` دائماً لضمان `RESET ROLE`.

### س: هل يمكنني استخدام RLS في Testing?

**ج:** ✅ نعم! استخدم `RefreshDatabase` trait:

```php
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserTest extends TestCase
{
    use RefreshDatabase;
    
    public function test_tenant_isolation()
    {
        $tenant1 = Tenant::factory()->create();
        $tenant2 = Tenant::factory()->create();
        
        // Set tenant context
        TenantSession::set($tenant1->id);
        
        // Test...
    }
}
```

---

## 📚 مصادر إضافية

- [PostgreSQL RLS Documentation](https://www.postgresql.org/docs/current/ddl-rowsecurity.html)
- [MERP Execution Contract](../MERP_1_2026_FINAL_APPROVED.pdf)
- [Troubleshooting Guide](./TROUBLESHOOTING_RLS.md)
- [Changelog](./CHANGELOG_RLS.md)

---

## 🆘 الدعم

إذا واجهت مشاكل:

1. ✅ راجع [Troubleshooting Guide](./TROUBLESHOOTING_RLS.md)
2. ✅ شغّل `php artisan test:http-tenant-isolation`
3. ✅ تحقق من RLS status: `php artisan test:rls-status`
4. ✅ افتح Issue في GitHub

---

**آخر تحديث:** 23 يناير 2026
