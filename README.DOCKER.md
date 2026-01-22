# دليل اختبار Core Platform v1.0.1 باستخدام Docker

**الحالة:** Draft  
**الهدف:** اختبار Core Platform على مستوى التطبيق (Laravel + PostgreSQL)

---

## المتطلبات

- ✅ Docker Desktop (مثبت ويعمل)
- ✅ Git (لسحب الـ repository)
- ✅ 4GB RAM على الأقل
- ✅ 10GB مساحة فارغة

---

## الخطوة 1: سحب الـ Repository

### 1.1 فتح Terminal/PowerShell

**Windows:**
```
Win + R → اكتب "powershell" → Enter
```

**Mac:**
```
Cmd + Space → اكتب "terminal" → Enter
```

---

### 1.2 سحب الكود

```bash
cd Desktop
git clone https://github.com/merpapp/sandbox-quarantine.git
cd sandbox-quarantine
```

**المتوقع:**
```
Cloning into 'sandbox-quarantine'...
done.
```

---

## الخطوة 2: تشغيل Docker

### 2.1 التأكد من تشغيل Docker Desktop

**افتح Docker Desktop** وتأكد من ظهور:
```
Docker Desktop is running
```

---

### 2.2 بناء وتشغيل الـ Containers

```bash
docker-compose up --build
```

**المتوقع (سيستغرق 5-10 دقائق في المرة الأولى):**
```
🚀 Starting MERP Laravel Application...
⏳ Waiting for PostgreSQL...
✅ PostgreSQL is ready!
📦 Installing Composer dependencies...
📝 Creating .env file...
🔧 Configuring database connection...
🧹 Clearing caches...
🗄️  Running migrations...
✅ MERP Application is ready!
🌐 Access the application at: http://localhost:8000
```

---

### 2.3 التحقق من تشغيل الـ Containers

**افتح terminal جديد:**
```bash
docker ps
```

**المتوقع:**
```
CONTAINER ID   IMAGE              STATUS    PORTS                    NAMES
xxxxx          nginx:alpine       Up        0.0.0.0:8000->80/tcp     merp_web
xxxxx          sandbox_app        Up        9000/tcp                 merp_app
xxxxx          postgres:14        Up        0.0.0.0:5432->5432/tcp   merp_db
```

**✅ إذا رأيت 3 containers:** البيئة جاهزة للاختبار

---

## الخطوة 3: الاختبارات

### الاختبار 1: Web Routes (Redirect Behavior)

#### 3.1 فتح المتصفح

```
http://localhost:8000
```

**المتوقع:**
- ✅ صفحة Laravel تظهر بشكل صحيح
- ✅ لا توجد أخطاء

---

#### 3.2 اختبار Redirect

```
http://localhost:8000/dashboard
```

**المتوقع:**
- ✅ Redirect إلى `/login`

---

#### 3.3 مشاهدة الـ Logs

**في terminal:**
```bash
docker logs merp_app -f
```

**المتوقع عند زيارة أي صفحة:**
```
[CorePlatform][TenantMiddleware] Tenant context RESET executed
```

**✅ إذا ظهر هذا Log:** terminate() يعمل بشكل صحيح

---

### الاختبار 2: API Routes (JSON Responses)

#### 2.1 اختبار Unauthenticated Request

**في terminal:**
```bash
curl -X GET http://localhost:8000/api/users \
  -H "Accept: application/json"
```

**المتوقع:**
```json
{
  "message": "Unauthenticated.",
  "status": 401
}
```

**✅ إذا حصلت على JSON:** API-safe behavior يعمل

---

### الاختبار 3: Jobs/Commands (TenantSession)

#### 3.1 الدخول إلى Laravel Container

```bash
docker exec -it merp_app bash
```

**المتوقع:**
```
root@xxxxx:/var/www/html#
```

---

#### 3.2 إنشاء Test Command

```bash
php artisan make:command TestTenantContext
```

**المتوقع:**
```
Console command created successfully.
```

---

#### 3.3 تعديل الـ Command

**افتح الملف:**
```
app/Console/Commands/TestTenantContext.php
```

**استبدل المحتوى بـ:**
```php
<?php

namespace App\Console\Commands;

use App\Core\Services\TenantSession;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class TestTenantContext extends Command
{
    protected $signature = 'test:tenant-context {tenant_id}';
    protected $description = 'Test TenantSession and BelongsToTenant';

    public function handle()
    {
        $tenantId = $this->argument('tenant_id');
        
        $this->info("Testing Tenant Context for: {$tenantId}");
        
        DB::enableQueryLog();
        
        app(TenantSession::class)->set($tenantId);
        $this->info("✅ TenantSession::set() called");
        
        $users = User::all();
        $this->info("Users count: " . $users->count());
        
        $queries = DB::getQueryLog();
        $currentSettingQueries = collect($queries)->filter(function ($query) {
            return str_contains($query['query'], 'current_setting');
        });
        
        if ($currentSettingQueries->isEmpty()) {
            $this->info("✅ PASS: No current_setting() DB calls");
        } else {
            $this->error("❌ FAIL: Found current_setting() DB calls");
        }
        
        app(TenantSession::class)->reset();
        $this->info("✅ TenantSession::reset() called");
        
        return 0;
    }
}
```

---

#### 3.4 الحصول على Tenant ID

**في Laravel container:**
```bash
php artisan tinker
```

```php
\App\Models\Tenant::first()->id
# انسخ الـ UUID الذي يظهر
exit
```

---

#### 3.5 تنفيذ الـ Command

```bash
php artisan test:tenant-context "UUID_من_الخطوة_السابقة"
```

**المتوقع:**
```
Testing Tenant Context for: 9d5e8c7a-1234-5678-90ab-cdef12345678
✅ TenantSession::set() called
Users count: 2
✅ PASS: No current_setting() DB calls
✅ TenantSession::reset() called
```

**✅ إذا رأيت "PASS":** BelongsToTenant يعمل بدون DB queries

---

### الاختبار 4: Performance Check

#### 4.1 إنشاء Test Route

**افتح:**
```
routes/web.php
```

**أضف في النهاية:**
```php
Route::get('/test-performance', function () {
    DB::enableQueryLog();
    
    $users = \App\Models\User::all();
    $subscriptions = \App\Models\Subscription::all();
    $payments = \App\Models\Payment::all();
    
    $queries = DB::getQueryLog();
    
    $currentSettingQueries = collect($queries)->filter(function ($query) {
        return str_contains($query['query'], 'current_setting');
    });
    
    return [
        'total_queries' => count($queries),
        'current_setting_queries' => $currentSettingQueries->count(),
        'status' => $currentSettingQueries->isEmpty() ? 'PASS' : 'FAIL',
    ];
});
```

---

#### 4.2 زيارة الـ Route

**في المتصفح:**
```
http://localhost:8000/test-performance
```

**المتوقع:**
```json
{
  "total_queries": 3,
  "current_setting_queries": 0,
  "status": "PASS"
}
```

**✅ إذا كان `status = PASS`:** Static cache يعمل بشكل صحيح

---

## الخطوة 4: إيقاف البيئة

### 4.1 إيقاف الـ Containers

```bash
docker-compose down
```

**المتوقع:**
```
Stopping merp_web ... done
Stopping merp_app ... done
Stopping merp_db  ... done
Removing merp_web ... done
Removing merp_app ... done
Removing merp_db  ... done
```

---

### 4.2 حذف البيانات (اختياري)

**إذا أردت البدء من الصفر:**
```bash
docker-compose down -v
```

**⚠️ تحذير:** سيحذف جميع البيانات في قاعدة البيانات

---

## ملخص النتائج

| الاختبار | الحالة | الملاحظات |
|----------|--------|-----------|
| **1. Web Routes** | ⏳ | Redirect to /login |
| **2. API Routes** | ⏳ | JSON 401/403 |
| **3. terminate() Log** | ⏳ | Log في docker logs |
| **4. Jobs/Commands** | ⏳ | TenantSession يعمل |
| **5. Performance** | ⏳ | Zero current_setting() |

**بعد اكتمال جميع الاختبارات، ضع ✅ بدلاً من ⏳**

---

## استكشاف الأخطاء

### مشكلة: Port 8000 مستخدم

**الحل:**
```bash
# Windows
netstat -ano | findstr :8000
taskkill /PID <PID_NUMBER> /F

# Mac/Linux
lsof -ti:8000 | xargs kill -9
```

---

### مشكلة: Database connection refused

**الحل:**
```bash
# أعد تشغيل الـ containers
docker-compose down
docker-compose up
```

---

### مشكلة: Composer dependencies error

**الحل:**
```bash
# احذف vendor وأعد التثبيت
docker exec -it merp_app bash
rm -rf vendor
composer install
exit
```

---

## الأوامر المفيدة

### مشاهدة Logs

```bash
# جميع الـ containers
docker-compose logs -f

# Container معين
docker logs merp_app -f
docker logs merp_db -f
docker logs merp_web -f
```

---

### الدخول إلى Containers

```bash
# Laravel
docker exec -it merp_app bash

# PostgreSQL
docker exec -it merp_db psql -U merp_user -d merp_db
```

---

### إعادة بناء الـ Images

```bash
docker-compose build --no-cache
docker-compose up
```

---

## الخطوات التالية

بعد اكتمال جميع الاختبارات:

1. ✅ توثيق النتائج
2. ✅ تحديث Success Definition في RUNBOOK
3. ✅ إغلاق Core Platform Phase
4. ✅ الانتقال إلى تطوير الـ Modules

---

**END OF GUIDE**
