# MERP Core Platform - RLS Troubleshooting Guide

## 🆘 دليل حل المشاكل الشائعة

---

## 📋 جدول المحتويات

1. [مشاكل RLS Setup](#مشاكل-rls-setup)
2. [مشاكل Seeding](#مشاكل-seeding)
3. [مشاكل Tenant Isolation](#مشاكل-tenant-isolation)
4. [مشاكل Testing](#مشاكل-testing)
5. [مشاكل Performance](#مشاكل-performance)
6. [أدوات التشخيص](#أدوات-التشخيص)

---

## مشاكل RLS Setup

### ❌ Problem: RLS غير مُفعّل على جدول

**الأعراض:**
```bash
php artisan test:rls-status
# Output: users → RLS: ✗
```

**السبب:**
- Migration لم يُشغّل بشكل صحيح
- SQL file لم يُنفّذ

**الحل:**

```bash
# 1. تحقق من Migrations
php artisan migrate:status

# 2. إعادة تشغيل Migrations
php artisan migrate:fresh

# 3. أو تشغيل SQL يدوياً
psql -U postgres -d merp_db < db/core/stage1_updated.sql
```

**التحقق:**
```sql
SELECT 
    relname,
    relrowsecurity as rls_enabled
FROM pg_class 
WHERE relname = 'users';
```

---

### ❌ Problem: FORCE RLS غير مُفعّل

**الأعراض:**
```bash
php artisan test:rls-status
# Output: users → FORCE RLS: ✗
```

**السبب:**
- `stage2.sql` لم يُنفّذ

**الحل:**

```bash
psql -U postgres -d merp_db < db/core/stage2.sql
```

**التحقق:**
```sql
SELECT 
    relname,
    relforcerowsecurity as force_rls
FROM pg_class 
WHERE relname = 'users';
```

---

### ❌ Problem: Policy غير موجود

**الأعراض:**
```sql
SELECT * FROM users;
-- ERROR: no policy found for relation "users"
```

**السبب:**
- Policy لم يُنشأ

**الحل:**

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

**التحقق:**
```sql
SELECT 
    schemaname,
    tablename,
    policyname
FROM pg_policies 
WHERE tablename = 'users';
```

---

## مشاكل Seeding

### ❌ Problem: Seeding يرجع 0 rows

**الأعراض:**
```bash
php artisan db:seed
# Output: Seeded successfully, but no data in database
```

**السبب:**
- RLS يمنع INSERT بدون `app.tenant_id`
- لم تستخدم `merp_seeder` role

**الحل:**

```php
// في DatabaseSeeder.php
use Illuminate\Support\Facades\DB;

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
```

**التحقق:**
```bash
php artisan db:seed
php artisan tinker
>>> User::count(); // يجب أن يرجع عدد > 0
```

---

### ❌ Problem: merp_seeder role غير موجود

**الأعراض:**
```sql
SET ROLE merp_seeder;
-- ERROR: role "merp_seeder" does not exist
```

**السبب:**
- `stage1_updated.sql` لم يُنفّذ

**الحل:**

```bash
psql -U postgres -d merp_db < db/core/stage1_updated.sql
```

**أو يدوياً:**

```sql
-- إنشاء role
CREATE ROLE merp_seeder;

-- منح الصلاحيات
GRANT merp_seeder TO merp_user;
GRANT ALL PRIVILEGES ON ALL TABLES IN SCHEMA public TO merp_seeder;
GRANT ALL PRIVILEGES ON ALL SEQUENCES IN SCHEMA public TO merp_seeder;
```

**التحقق:**
```sql
SELECT rolname FROM pg_roles WHERE rolname = 'merp_seeder';
```

---

### ❌ Problem: RESET ROLE لم يُنفّذ

**الأعراض:**
```php
// بعد seeding
User::all(); // يرجع كل Users من كل Tenants!
```

**السبب:**
- نسيت `RESET ROLE` بعد `SET ROLE merp_seeder`

**الحل:**

```php
// استخدم try/finally دائماً
DB::statement("SET ROLE merp_seeder");

try {
    // Seeding code
} finally {
    DB::statement("RESET ROLE"); // ← مهم!
}
```

**التحقق:**
```sql
SELECT current_user; -- يجب أن يرجع 'merp_user' وليس 'merp_seeder'
```

---

## مشاكل Tenant Isolation

### ❌ Problem: User يرى بيانات من Tenants أخرى

**الأعراض:**
```php
// User من Tenant 1
User::all(); // يرجع users من Tenant 1 و Tenant 2!
```

**الأسباب المحتملة:**

#### 1. RLS غير مُفعّل
```sql
-- التحقق
SELECT relrowsecurity FROM pg_class WHERE relname = 'users';
-- يجب أن يرجع: true
```

**الحل:**
```sql
ALTER TABLE users ENABLE ROW LEVEL SECURITY;
```

#### 2. FORCE RLS غير مُفعّل
```sql
-- التحقق
SELECT relforcerowsecurity FROM pg_class WHERE relname = 'users';
-- يجب أن يرجع: true
```

**الحل:**
```sql
ALTER TABLE users FORCE ROW LEVEL SECURITY;
```

#### 3. TenantMiddleware غير مُفعّل
```php
// في routes/web.php
Route::middleware(['tenant'])->group(function () {
    // Routes
});
```

#### 4. app.tenant_id غير مُعيّن
```php
// في Controller
use App\Services\TenantSession;

public function index()
{
    // تحقق من tenant_id
    dd(TenantSession::get()); // يجب أن يرجع UUID صحيح
    
    return User::all();
}
```

---

### ❌ Problem: لا يمكن الوصول لأي بيانات

**الأعراض:**
```php
User::all(); // → []
```

**الأسباب المحتملة:**

#### 1. app.tenant_id غير مُعيّن
```php
// التحقق
DB::select("SELECT current_setting('app.tenant_id', true)");
// يجب أن يرجع UUID صحيح
```

**الحل:**
```php
use App\Services\TenantSession;

TenantSession::set($tenantId);
```

#### 2. app.tenant_id خاطئ
```php
// التحقق
$tenantId = TenantSession::get();
$tenant = Tenant::find($tenantId);
dd($tenant); // يجب أن يرجع Tenant object
```

#### 3. tenant_id في الجدول NULL
```sql
-- التحقق
SELECT id, name, tenant_id FROM users WHERE tenant_id IS NULL;
```

**الحل:**
```sql
-- تحديث tenant_id
UPDATE users SET tenant_id = '<valid-tenant-uuid>' WHERE tenant_id IS NULL;
```

---

## مشاكل Testing

### ❌ Problem: test:http-tenant-isolation يفشل

**الأعراض:**
```bash
php artisan test:http-tenant-isolation
# ❌ FAILED: User 1 can see User 2's data
```

**الأسباب المحتملة:**

#### 1. RLS غير مُفعّل
```bash
php artisan test:rls-status
# تحقق من أن كل الجداول → RLS: ✓
```

#### 2. Policy خاطئ
```sql
-- التحقق
SELECT policyname, cmd, qual 
FROM pg_policies 
WHERE tablename = 'users';
```

#### 3. TenantMiddleware لا يعمل
```php
// في app/Http/Middleware/TenantMiddleware.php
public function handle($request, Closure $next)
{
    // أضف logging
    \Log::info('TenantMiddleware: ' . TenantSession::get());
    
    return $next($request);
}
```

---

### ❌ Problem: RefreshDatabase لا يعمل مع RLS

**الأعراض:**
```php
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserTest extends TestCase
{
    use RefreshDatabase;
    
    public function test_example()
    {
        // ERROR: cannot insert into table "users"
    }
}
```

**السبب:**
- RLS يمنع INSERT في Testing

**الحل:**

```php
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

class UserTest extends TestCase
{
    use RefreshDatabase;
    
    protected function setUp(): void
    {
        parent::setUp();
        
        // تفعيل merp_seeder role
        DB::statement("SET ROLE merp_seeder");
    }
    
    protected function tearDown(): void
    {
        // إعادة تعيين role
        DB::statement("RESET ROLE");
        
        parent::tearDown();
    }
}
```

---

## مشاكل Performance

### ❌ Problem: Queries بطيئة بعد تفعيل RLS

**الأعراض:**
```sql
EXPLAIN ANALYZE SELECT * FROM users WHERE tenant_id = '<uuid>';
-- Execution Time: 500ms (كان 50ms قبل RLS)
```

**الأسباب المحتملة:**

#### 1. Index على tenant_id غير موجود
```sql
-- التحقق
SELECT indexname FROM pg_indexes WHERE tablename = 'users' AND indexdef LIKE '%tenant_id%';
```

**الحل:**
```sql
CREATE INDEX idx_users_tenant_id ON users(tenant_id);
```

#### 2. Policy معقّد
```sql
-- التحقق
EXPLAIN ANALYZE SELECT * FROM users;
-- ابحث عن "Filter: ..." في Output
```

**الحل:**
- Policy الحالي بسيط (مقارنة UUID فقط)
- إذا كان معقّد، بسّطه

#### 3. Statistics قديمة
```sql
-- التحقق
SELECT last_analyze FROM pg_stat_user_tables WHERE relname = 'users';
```

**الحل:**
```sql
ANALYZE users;
```

---

## أدوات التشخيص

### 1. فحص RLS Status

```sql
SELECT 
    c.relname as table_name,
    CASE WHEN c.relrowsecurity THEN '✓' ELSE '✗' END as rls,
    CASE WHEN c.relforcerowsecurity THEN '✓' ELSE '✗' END as force_rls,
    COUNT(p.policyname) as policies_count
FROM pg_class c
LEFT JOIN pg_policies p ON c.relname = p.tablename
WHERE c.relname IN ('users', 'subscriptions', 'payments', 'hr_departments', 
                    'hr_candidates', 'hr_positions', 'hr_job_offers',
                    'audit_logs', 'attachments')
GROUP BY c.relname, c.relrowsecurity, c.relforcerowsecurity
ORDER BY c.relname;
```

### 2. فحص Policies

```sql
SELECT 
    schemaname,
    tablename,
    policyname,
    cmd,
    qual,
    with_check
FROM pg_policies 
WHERE tablename IN ('users', 'subscriptions', 'payments', 'hr_departments', 
                    'hr_candidates', 'hr_positions', 'hr_job_offers',
                    'audit_logs', 'attachments')
ORDER BY tablename;
```

### 3. فحص Current User & Role

```sql
SELECT 
    current_user as current_user,
    session_user as session_user,
    current_setting('app.tenant_id', true) as tenant_id;
```

### 4. فحص Tenant Data

```sql
-- تفعيل merp_seeder لرؤية كل البيانات
SET ROLE merp_seeder;

SELECT 
    t.name as tenant_name,
    COUNT(u.id) as users_count
FROM tenants t
LEFT JOIN users u ON t.id = u.tenant_id
GROUP BY t.id, t.name
ORDER BY t.name;

RESET ROLE;
```

### 5. فحص Indexes

```sql
SELECT 
    tablename,
    indexname,
    indexdef
FROM pg_indexes 
WHERE tablename IN ('users', 'subscriptions', 'payments', 'hr_departments', 
                    'hr_candidates', 'hr_positions', 'hr_job_offers',
                    'audit_logs', 'attachments')
AND indexdef LIKE '%tenant_id%'
ORDER BY tablename;
```

### 6. Query Performance Analysis

```sql
-- تفعيل tenant context
SET app.tenant_id = '<tenant-uuid>';

-- تحليل Query
EXPLAIN ANALYZE SELECT * FROM users;

-- إعادة تعيين
SET app.tenant_id = '';
```

---

## 🚨 حالات طوارئ

### حالة 1: RLS يمنع كل الوصول

**الأعراض:**
- لا يمكن قراءة أي بيانات
- لا يمكن عمل Seeding
- Application معطّل تماماً

**الحل السريع:**

```sql
-- تعطيل RLS مؤقتاً (فقط للطوارئ!)
ALTER TABLE users DISABLE ROW LEVEL SECURITY;

-- إصلاح المشكلة
-- ...

-- إعادة تفعيل RLS
ALTER TABLE users ENABLE ROW LEVEL SECURITY;
ALTER TABLE users FORCE ROW LEVEL SECURITY;
```

⚠️ **تحذير:** لا تستخدم هذا في Production!

---

### حالة 2: Policy خاطئ

**الأعراض:**
- Tenant isolation لا يعمل
- Users يرون بيانات بعضهم

**الحل السريع:**

```sql
-- حذف Policy القديم
DROP POLICY IF EXISTS tenant_isolation_policy ON users;

-- إنشاء Policy صحيح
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

---

### حالة 3: Database معطّل

**الأعراض:**
- لا يمكن الاتصال بـ Database
- Queries تأخذ وقت طويل جداً

**الحل:**

```bash
# 1. إعادة تشغيل Database
docker-compose restart postgres

# 2. إعادة بناء من الصفر
docker-compose down -v
docker-compose up -d
php artisan migrate:fresh
php artisan db:seed
```

---

## 📞 الحصول على المساعدة

إذا لم تجد الحل هنا:

1. ✅ راجع [Developer Guide](./README_RLS.md)
2. ✅ راجع [Changelog](./CHANGELOG_RLS.md)
3. ✅ شغّل كل أدوات التشخيص أعلاه
4. ✅ افتح Issue في GitHub مع:
   - Output من أدوات التشخيص
   - Steps للتكرار
   - Error messages كاملة
   - Environment details (OS, PHP version, PostgreSQL version)

---

## 🔗 مصادر إضافية

- [PostgreSQL RLS Documentation](https://www.postgresql.org/docs/current/ddl-rowsecurity.html)
- [PostgreSQL Policies](https://www.postgresql.org/docs/current/sql-createpolicy.html)
- [Laravel Database Documentation](https://laravel.com/docs/database)

---

**آخر تحديث:** 23 يناير 2026  
**الإصدار:** 1.1.0
