# دليل تأهيل المطورين لمنصة MERP الأساسية
# MERP Core Platform: Developer Onboarding Guide

**الإصدار / Version:** 1.0  
**الرقم المرجعي / Reference Number:** MERP-DOC-2026-001  
**التاريخ / Date:** 2026-01-22  
**المؤلف / Author:** Abdullah  
**النظام / System:** MERP Core Platform  
**الحالة / Status:** معتمد / Approved

---

# 📖 القسم الأول: النسخة العربية

---

## 1. المقدمة

يوفر هذا المستند دليلاً شاملاً للمطورين لبناء وتوسيع وصيانة الوحدات فوق منصة MERP الأساسية. تُنشئ المنصة الأساسية البنية التحتية الأساسية لتعددية المستأجرين (Multi-Tenancy)، وعزل البيانات، والأمان باستخدام Row-Level Security (RLS) في PostgreSQL.

### المبادئ الأساسية

تقوم منصة MERP الأساسية على ثلاثة مبادئ جوهرية لا يجوز التنازل عنها:

**الأمان أولاً:** يُعتبر RLS الحد الأمني النهائي والفعلي. لا يمكن لأي استعلام تجاوزه، بغض النظر عن كيفية كتابة الكود في طبقة التطبيق. هذا يعني أن حتى لو نسي المطور تطبيق فلتر `tenant_id` في استعلام معين، فإن قاعدة البيانات ستمنع تلقائياً الوصول إلى بيانات المستأجرين الآخرين.

**الاتفاقية على التكوين:** توفر المنصة Traits وMiddleware للتعامل مع المستأجرين تلقائياً. يكفي أن يضيف المطور `use BelongsToTenant` في النموذج، وأن يضع الـ routes داخل مجموعة `tenant` middleware، وسيتم التعامل مع كل شيء آخر بشكل تلقائي.

**تجربة المطور:** تم تصميم المنصة لإخفاء تعقيدات RLS والتعامل مع السياق (Context) عن المطور، مما يجعل تطوير الوحدات أمراً مباشراً وآمناً. يمكن للمطور الكتابة بأسلوب Laravel التقليدي دون الحاجة للقلق حول تسريب البيانات بين المستأجرين.

---

## 2. البدء: إعداد بيئة التطوير

اتبع هذه الخطوات لإعداد بيئة التطوير المحلية الخاصة بك.

### المتطلبات الأساسية

قبل البدء، تأكد من تثبيت الأدوات التالية على جهازك:

- **Docker & Docker Compose:** لتشغيل الحاويات (Containers) التي تحتوي على التطبيق وقاعدة البيانات.
- **Git:** لإدارة الكود المصدري والتعامل مع المستودع.
- **محرر أكواد:** يُنصح باستخدام Cursor أو VS Code مع الإضافات الخاصة بـ Laravel.

### الخطوات التفصيلية

#### الخطوة 1: استنساخ المستودع

قم باستنساخ مستودع المشروع من GitHub إلى جهازك المحلي:

```bash
git clone https://github.com/merpapp/sandbox-quarantine.git
cd sandbox-quarantine
```

#### الخطوة 2: تكوين ملف البيئة

انسخ ملف `.env.example` إلى `.env` وقم بتوليد مفتاح التطبيق:

```bash
cp .env.example .env
php artisan key:generate
```

تأكد من أن إعدادات قاعدة البيانات في ملف `.env` صحيحة. الإعدادات الافتراضية تعمل مع Docker Compose المرفق:

```env
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=merp_db
DB_USERNAME=merp_user
DB_PASSWORD=your_secure_password
```

#### الخطوة 3: بناء وتشغيل حاويات Docker

قم ببناء وتشغيل الحاويات في الخلفية:

```bash
docker-compose up -d --build
```

هذا الأمر سيقوم بتشغيل حاويتين:
- **app:** حاوية Laravel (PHP 8.1 + Nginx)
- **db:** حاوية PostgreSQL 15

#### الخطوة 4: تثبيت الاعتماديات

قم بتثبيت اعتماديات PHP و JavaScript:

```bash
docker-compose exec app composer install
docker-compose exec app npm install
docker-compose exec app npm run dev
```

#### الخطوة 5: تشغيل الترحيلات والبذور

هذا الأمر سيعيد بناء قاعدة البيانات من الصفر ويقوم بتشغيل جميع الـ Seeders، بما في ذلك إنشاء المستأجرين والمستخدمين الأوليين:

```bash
docker-compose exec app php artisan migrate:fresh --seed
```

بعد تشغيل هذا الأمر، سيكون لديك:
- **2 Tenants:** Acme Corporation و Beta Industries
- **2 Users:** مستخدم واحد لكل مستأجر بدور `owner`

#### الخطوة 6: التحقق من التثبيت

قم بتشغيل الاختبارات المدمجة للتأكد من أن المنصة الأساسية و RLS يعملان بشكل صحيح:

```bash
# اختبار 1: سياق المستأجر على مستوى الأوامر (Commands)
docker-compose exec app php artisan test:tenant-context

# اختبار 2: عزل المستأجر على مستوى HTTP
docker-compose exec app php artisan test:http-tenant-isolation
```

يجب أن ترى `✅ ALL TESTS PASSED` لكلا الاختبارين. إذا فشل أي اختبار، راجع قسم **استكشاف الأخطاء وإصلاحها** في نهاية هذا المستند.

---

## 3. هيكلية المنصة الأساسية

تتكون المنصة الأساسية من ثلاثة مكونات رئيسية تعمل معاً لفرض عزل المستأجرين.

| المكون | المسار | المسؤولية |
| :--- | :--- | :--- |
| `TenantMiddleware` | `app/Core/Http/Middleware/` | يضبط ويعيد تعيين سياق المستأجر (`app.tenant_id`) لجميع طلبات HTTP المصادق عليها. |
| `BelongsToTenant` | `app/Core/Traits/` | يطبق تلقائياً Global Scope على النماذج ويضبط `tenant_id` عند الإنشاء. |
| `TenantSession` | `app/Core/Services/` | يضبط ويعيد تعيين سياق المستأجر لسياقات التنفيذ غير HTTP مثل Jobs و Commands. |

### كيف يعمل: دورة حياة الطلب (Request Lifecycle)

لفهم كيفية عمل المنصة الأساسية، دعنا نتتبع دورة حياة طلب API نموذجي:

**الخطوة 1: المصادقة**  
يرسل المستخدم طلب API مع رمز مصادقة (Authentication Token). يقوم middleware `auth:sanctum` بالتحقق من صحة الرمز وتحميل المستخدم المصادق.

**الخطوة 2: تحديد المستأجر**  
يتم تفعيل `TenantMiddleware`. يقوم بما يلي:
- استخراج `tenant_id` من المستخدم المصادق: `auth()->user()->tenant_id`
- ربط كائن `Tenant` بـ Service Container: `app()->instance('tenant', $tenant)`
- ضبط سياق المستأجر في جلسة PostgreSQL: `DB::statement("SELECT set_config('app.tenant_id', ?, false)", [$tenant->id]);`

**الخطوة 3: معالجة الطلب**  
ينتقل الطلب إلى الـ Controller. عندما يتم تنفيذ استعلام Eloquent (مثل `Product::all()`)، يتم تطبيق Global Scope الخاص بـ `BelongsToTenant` تلقائياً.

**الخطوة 4: تطبيق RLS**  
تقوم سياسة RLS في PostgreSQL بفلترة النتائج، وإرجاع الصفوف التي يطابق فيها `tenant_id` قيمة `current_setting('app.tenant_id')` فقط.

**الخطوة 5: إرسال الاستجابة**  
بعد إرسال الاستجابة، يتم استدعاء `TenantMiddleware::terminate()`، والذي يقوم بتشغيل `RESET app.tenant_id`، مما ينظف الجلسة للطلب التالي.

### مثال عملي: استعلام المنتجات

لنفترض أن لديك نموذج `Product` يستخدم `BelongsToTenant`:

```php
// في Controller
public function index()
{
    return Product::all(); // يبدو استعلام بسيط
}
```

ما يحدث خلف الكواليس:

1. يضيف `BelongsToTenant` Global Scope: `WHERE products.tenant_id = ?`
2. يقوم Laravel بتنفيذ: `SELECT * FROM products WHERE tenant_id = '18460714-e6ad-4195-b54e-33187aada06a'`
3. يطبق PostgreSQL RLS: يفلتر الصفوف حيث `tenant_id = current_setting('app.tenant_id')::uuid`
4. حتى لو حاول أحد تعديل الاستعلام لإزالة الشرط، فإن RLS سيمنع الوصول إلى بيانات المستأجرين الآخرين.

---

## 4. كيفية إضافة وحدة جديدة متوافقة مع تعددية المستأجرين

فيما يلي الإجراء القياسي لإنشاء وحدة جديدة (مثال: `Invoices` - الفواتير).

### الخطوة 1: إنشاء النموذج والترحيل (Model & Migration)

#### 1.1 إنشاء الملفات

استخدم Artisan لإنشاء النموذج والترحيل معاً:

```bash
docker-compose exec app php artisan make:model Invoice -m
```

هذا سينشئ:
- `app/Models/Invoice.php` (النموذج)
- `database/migrations/YYYY_MM_DD_HHMMSS_create_invoices_table.php` (الترحيل)

#### 1.2 تعديل الترحيل

افتح ملف الترحيل الجديد في `database/migrations/` وأضف عمود `tenant_id`. **يجب** أن يكون من نوع UUID وأن يحتوي على قيد Foreign Key.

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->uuid('tenant_id'); // إلزامي لجميع الجداول المتعلقة بالمستأجرين
            $table->string('number')->unique();
            $table->decimal('amount', 15, 2);
            $table->date('issue_date');
            $table->enum('status', ['draft', 'sent', 'paid', 'cancelled'])->default('draft');
            $table->timestamps();

            // إلزامي: قيد Foreign Key إلى جدول tenants
            $table->foreign('tenant_id')
                  ->references('id')
                  ->on('tenants')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
```

**ملاحظات مهمة:**
- عمود `tenant_id` **إلزامي** لجميع الجداول التي يجب عزلها حسب المستأجر.
- يجب أن يكون من نوع `uuid` لمطابقة نوع `id` في جدول `tenants`.
- قيد `foreign key` يضمن سلامة البيانات المرجعية ويمنع إنشاء سجلات لمستأجرين غير موجودين.

#### 1.3 تطبيق Trait `BelongsToTenant`

افتح `app/Models/Invoice.php` وأضف الـ Trait:

```php
<?php

namespace App\Models;

use App\Core\Traits\BelongsToTenant; // استيراد الـ Trait
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory, BelongsToTenant; // استخدام الـ Trait

    protected $fillable = [
        'number',
        'amount',
        'issue_date',
        'status',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'amount' => 'decimal:2',
    ];
}
```

بمجرد إضافة `BelongsToTenant`:
- سيتم ضبط `tenant_id` تلقائياً عند إنشاء فاتورة جديدة.
- سيتم تطبيق Global Scope تلقائياً على جميع الاستعلامات، بحيث لا يمكن استرجاع إلا الفواتير التابعة للمستأجر الحالي.

### الخطوة 2: تفعيل RLS للجدول الجديد

من أفضل الممارسات إدارة RLS في ملف ترحيل منفصل لفصل تغييرات المخطط (Schema) عن سياسات الأمان.

#### 2.1 إنشاء ترحيل RLS

```bash
docker-compose exec app php artisan make:migration enable_rls_on_invoices_table
```

#### 2.2 تعديل ترحيل RLS

افتح ملف الترحيل الجديد وأضف الكود التالي:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // تفعيل RLS على الجدول
        DB::statement('ALTER TABLE invoices ENABLE ROW LEVEL SECURITY');
        
        // إنشاء سياسة العزل
        DB::statement("
            CREATE POLICY tenant_isolation_policy ON invoices
            USING (tenant_id = current_setting('app.tenant_id')::uuid)
        ");
        
        // فرض RLS حتى على مالك الجدول
        DB::statement('ALTER TABLE invoices FORCE ROW LEVEL SECURITY');
    }

    public function down(): void
    {
        // إلغاء تفعيل RLS
        DB::statement('ALTER TABLE invoices DISABLE ROW LEVEL SECURITY');
        
        // حذف السياسة
        DB::statement('DROP POLICY IF EXISTS tenant_isolation_policy ON invoices');
    }
};
```

**شرح الأوامر:**

- `ENABLE ROW LEVEL SECURITY`: يفعّل RLS على الجدول.
- `CREATE POLICY`: ينشئ سياسة تسمح فقط بالوصول إلى الصفوف التي يطابق فيها `tenant_id` قيمة `current_setting('app.tenant_id')`.
- `FORCE ROW LEVEL SECURITY`: يفرض RLS حتى على مالك الجدول (`merp_user`)، مما يضمن عدم إمكانية تجاوز السياسة.

### الخطوة 3: إنشاء Controller والـ Routes

#### 3.1 إنشاء Controller

استخدم Artisan لإنشاء API Controller:

```bash
docker-compose exec app php artisan make:controller Api/InvoiceController --api
```

هذا سينشئ Controller مع الدوال الأساسية: `index`, `store`, `show`, `update`, `destroy`.

#### 3.2 إضافة Routes

افتح `routes/api.php` وأضف الـ routes الجديدة **داخل** مجموعة middleware `tenant`:

```php
// داخل Route::middleware(['auth:sanctum', 'tenant'])->group(...)
Route::apiResource('invoices', App\Http\Controllers\Api\InvoiceController::class);
```

**مهم جداً:** يجب أن تكون جميع routes المتعلقة بالمستأجرين داخل مجموعة `['auth:sanctum', 'tenant']` middleware.

#### 3.3 تطبيق منطق Controller

يمكنك الآن كتابة منطق Controller باستخدام استعلامات Eloquent القياسية. سيتولى `BelongsToTenant` و RLS التعامل مع العزل تلقائياً:

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    /**
     * عرض قائمة الفواتير (للمستأجر الحالي فقط)
     */
    public function index()
    {
        // سيعيد فقط فواتير المستأجر الحالي
        $invoices = Invoice::with('tenant')->paginate(20);
        return response()->json($invoices);
    }

    /**
     * إنشاء فاتورة جديدة
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'number' => 'required|string|unique:invoices,number',
            'amount' => 'required|numeric|min:0',
            'issue_date' => 'required|date',
            'status' => 'in:draft,sent,paid,cancelled',
        ]);

        // سيتم ضبط tenant_id تلقائياً بواسطة BelongsToTenant
        $invoice = Invoice::create($validated);
        
        return response()->json($invoice, 201);
    }

    /**
     * عرض فاتورة محددة
     */
    public function show(Invoice $invoice)
    {
        // Laravel سيطبق Global Scope تلقائياً
        // إذا لم تكن الفاتورة تابعة للمستأجر الحالي، سيتم إرجاع 404
        return response()->json($invoice);
    }

    /**
     * تحديث فاتورة
     */
    public function update(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'amount' => 'numeric|min:0',
            'issue_date' => 'date',
            'status' => 'in:draft,sent,paid,cancelled',
        ]);

        $invoice->update($validated);
        
        return response()->json($invoice);
    }

    /**
     * حذف فاتورة
     */
    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        
        return response()->json(['message' => 'Invoice deleted successfully']);
    }
}
```

### الخطوة 4: تشغيل الترحيلات

أخيراً، قم بتشغيل الترحيلات الجديدة:

```bash
docker-compose exec app php artisan migrate
```

الآن وحدة `invoices` الخاصة بك متكاملة بالكامل مع أمان تعددية المستأجرين في المنصة الأساسية.

---

## 5. أفضل الممارسات والقواعد

### قواعد إلزامية (MUST)

- **يجب دائماً** تضمين عمود `tenant_id` من نوع UUID في الجداول المتعلقة بالمستأجرين.
- **يجب دائماً** استخدام Trait `BelongsToTenant` على النماذج المقابلة.
- **يجب دائماً** وضع routes المصادق عليها داخل مجموعة middleware `tenant`.
- **يجب دائماً** إنشاء سياسة RLS لكل جدول متعلق بالمستأجرين.
- **يجب دائماً** استخدام `FORCE ROW LEVEL SECURITY` لضمان عدم إمكانية تجاوز السياسة.

### قواعد محظورة (NEVER)

- **لا تكتب أبداً** استعلامات تفلتر يدوياً حسب `tenant_id` في منطق التطبيق. دع Global Scope و RLS يتعاملان مع ذلك.
- **لا تمنح أبداً** دور قاعدة البيانات `merp_user` صلاحية `BYPASSRLS`.
- **لا تنشئ أبداً** علاقات Foreign Keys بين جداول تنتمي لمستأجرين مختلفين.
- **لا تضع أبداً** routes متعلقة بالمستأجرين خارج مجموعة middleware `tenant`.

### توصيات (SHOULD)

- **يُنصح** بإنشاء Factory و Seeder لكل نموذج جديد لتسهيل الاختبار.
- **يُنصح** بكتابة اختبارات وحدة (Unit Tests) للتحقق من عزل المستأجرين.
- **يُنصح** باستخدام Soft Deletes (`SoftDeletes` trait) للجداول المهمة.
- **يُنصح** بتوثيق أي استثناءات أو حالات خاصة في الكود.

---

## 6. استكشاف الأخطاء وإصلاحها

### الخطأ: `Command "..." is not defined`

**السبب:** نسيت نسخ ملف أمر أو تحتاج إلى مسح الذاكرة المؤقتة.

**الحل:**
```bash
docker-compose exec app php artisan optimize:clear
```

### الخطأ: `Need at least 1 user per tenant`

**السبب:** لم يقم Seeder بإنشاء مستخدمين.

**الحل:**
```bash
docker-compose exec app php artisan migrate:fresh --seed
```

إذا استمرت المشكلة، تحقق من `database/seeders/DatabaseSeeder.php` وتأكد من أنه ينشئ مستخدمين لكل مستأجر.

### الخطأ: API يعيد جميع البيانات (RLS لا يعمل)

**السبب:** نسيت إضافة middleware `tenant` إلى مجموعة routes في `routes/api.php`.

**الحل:**
تأكد من أن routes موجودة داخل:
```php
Route::middleware(['auth:sanctum', 'tenant'])->group(function () {
    // routes هنا
});
```

### الخطأ: `current_setting('app.tenant_id')` is null

**السبب:** تحاول تنفيذ استعلام من سياق لم يتم فيه تشغيل `TenantMiddleware` أو `TenantSession` (مثل route عام).

**الحل:**
- إذا كان route يتطلب tenant context، ضعه داخل مجموعة middleware `tenant`.
- إذا كان Job أو Command، استخدم `TenantSession`:
  ```php
  app(\App\Core\Services\TenantSession::class)->set($tenantId);
  try {
      // عملياتك هنا
  } finally {
      app(\App\Core\Services\TenantSession::class)->reset();
  }
  ```

### الخطأ: `SQLSTATE[23505]: Unique violation`

**السبب:** محاولة إدراج صف بقيمة مكررة في عمود فريد (مثل `email` أو `domain`).

**الحل:**
- إذا كنت تشغّل `db:seed` مرة أخرى، استخدم `migrate:fresh --seed` لإعادة بناء قاعدة البيانات من الصفر.
- تحقق من أن Seeder يستخدم `firstOrCreate` أو `updateOrCreate` بدلاً من `create`.

---

## 7. الخلاصة

لقد أكملت الآن دليل تأهيل المطورين لمنصة MERP الأساسية. أنت الآن جاهز لبناء وحدات آمنة ومتوافقة مع تعددية المستأجرين.

**الخطوات التالية:**
1. قم بإنشاء وحدتك الأولى باتباع القسم 4.
2. شغّل الاختبارات للتحقق من أن العزل يعمل بشكل صحيح.
3. راجع `CORE_PLATFORM_RUNBOOK.md` لفهم التفاصيل التقنية العميقة.

إذا واجهت أي مشاكل أو كان لديك أسئلة، راجع قسم استكشاف الأخطاء أو تواصل مع الفريق التقني.

---
---

# 📖 Section Two: English Version

---

## 1. Introduction

This document provides a comprehensive guide for developers to build, extend, and maintain modules on top of the MERP Core Platform. The Core Platform establishes the foundational architecture for multi-tenancy, data isolation, and security using PostgreSQL's Row-Level Security (RLS).

### Core Principles

The MERP Core Platform is built on three fundamental principles that must not be compromised:

**Security First:** RLS is the ultimate and actual security boundary. No query can bypass it, regardless of how the code is written in the application layer. This means that even if a developer forgets to apply a `tenant_id` filter in a particular query, the database will automatically prevent access to other tenants' data.

**Convention over Configuration:** The platform provides Traits and Middleware to handle tenancy automatically. It is sufficient for the developer to add `use BelongsToTenant` in the model and place the routes inside the `tenant` middleware group, and everything else will be handled automatically.

**Developer Experience:** The platform is designed to hide the complexities of RLS and context management from the developer, making module development straightforward and secure. Developers can write in traditional Laravel style without worrying about data leakage between tenants.

---

## 2. Getting Started: Environment Setup

Follow these steps to set up your local development environment.

### Prerequisites

Before starting, ensure the following tools are installed on your machine:

- **Docker & Docker Compose:** To run containers containing the application and database.
- **Git:** For source code management and repository interaction.
- **Code Editor:** Cursor or VS Code with Laravel extensions is recommended.

### Detailed Steps

#### Step 1: Clone the Repository

Clone the project repository from GitHub to your local machine:

```bash
git clone https://github.com/merpapp/sandbox-quarantine.git
cd sandbox-quarantine
```

#### Step 2: Configure Environment File

Copy `.env.example` to `.env` and generate the application key:

```bash
cp .env.example .env
php artisan key:generate
```

Ensure the database settings in the `.env` file are correct. The default settings work with the included Docker Compose:

```env
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=merp_db
DB_USERNAME=merp_user
DB_PASSWORD=your_secure_password
```

#### Step 3: Build and Run Docker Containers

Build and run the containers in the background:

```bash
docker-compose up -d --build
```

This command will start two containers:
- **app:** Laravel container (PHP 8.1 + Nginx)
- **db:** PostgreSQL 15 container

#### Step 4: Install Dependencies

Install PHP and JavaScript dependencies:

```bash
docker-compose exec app composer install
docker-compose exec app npm install
docker-compose exec app npm run dev
```

#### Step 5: Run Migrations and Seeders

This command will rebuild the database from scratch and run all seeders, including creating initial tenants and users:

```bash
docker-compose exec app php artisan migrate:fresh --seed
```

After running this command, you will have:
- **2 Tenants:** Acme Corporation and Beta Industries
- **2 Users:** One user per tenant with the `owner` role

#### Step 6: Verify Installation

Run the built-in tests to confirm that the Core Platform and RLS are functioning correctly:

```bash
# Test 1: Command-level tenant context
docker-compose exec app php artisan test:tenant-context

# Test 2: HTTP-level tenant isolation
docker-compose exec app php artisan test:http-tenant-isolation
```

You should see `✅ ALL TESTS PASSED` for both tests. If any test fails, refer to the **Troubleshooting** section at the end of this document.

---

## 3. Core Platform Architecture

The Core Platform consists of three main components that work together to enforce tenant isolation.

| Component | Path | Responsibility |
| :--- | :--- | :--- |
| `TenantMiddleware` | `app/Core/Http/Middleware/` | Sets and resets the tenant context (`app.tenant_id`) for all authenticated HTTP requests. |
| `BelongsToTenant` | `app/Core/Traits/` | Automatically applies a global scope to models and sets `tenant_id` on creation. |
| `TenantSession` | `app/Core/Services/` | Sets and resets the tenant context for non-HTTP execution contexts like Jobs and Commands. |

### How it Works: The Request Lifecycle

To understand how the Core Platform works, let's trace the lifecycle of a typical API request:

**Step 1: Authentication**  
A user sends an API request with an authentication token. The `auth:sanctum` middleware verifies the token and loads the authenticated user.

**Step 2: Tenant Resolution**  
`TenantMiddleware` is triggered. It performs the following:
- Extracts `tenant_id` from the authenticated user: `auth()->user()->tenant_id`
- Binds the `Tenant` object to the Service Container: `app()->instance('tenant', $tenant)`
- Sets the tenant context in the PostgreSQL session: `DB::statement("SELECT set_config('app.tenant_id', ?, false)", [$tenant->id]);`

**Step 3: Request Processing**  
The request proceeds to the Controller. When an Eloquent query is executed (e.g., `Product::all()`), the `BelongsToTenant` Global Scope is automatically applied.

**Step 4: RLS Enforcement**  
PostgreSQL's RLS policy filters the results, returning only rows where `tenant_id` matches the value of `current_setting('app.tenant_id')`.

**Step 5: Response Sent**  
After the response is sent, `TenantMiddleware::terminate()` is called, which runs `RESET app.tenant_id`, cleaning the session for the next request.

### Practical Example: Querying Products

Suppose you have a `Product` model using `BelongsToTenant`:

```php
// In Controller
public function index()
{
    return Product::all(); // Looks like a simple query
}
```

What happens behind the scenes:

1. `BelongsToTenant` adds a Global Scope: `WHERE products.tenant_id = ?`
2. Laravel executes: `SELECT * FROM products WHERE tenant_id = '18460714-e6ad-4195-b54e-33187aada06a'`
3. PostgreSQL applies RLS: Filters rows where `tenant_id = current_setting('app.tenant_id')::uuid`
4. Even if someone tries to modify the query to remove the condition, RLS will prevent access to other tenants' data.

---

## 4. How to Add a New Tenant-Aware Module

Here is the standard procedure for creating a new module (example: `Invoices`).

### Step 1: Create the Model and Migration

#### 1.1 Create Files

Use Artisan to create the model and migration together:

```bash
docker-compose exec app php artisan make:model Invoice -m
```

This will create:
- `app/Models/Invoice.php` (Model)
- `database/migrations/YYYY_MM_DD_HHMMSS_create_invoices_table.php` (Migration)

#### 1.2 Edit the Migration

Open the new migration file in `database/migrations/` and add the `tenant_id` column. It **MUST** be a UUID and have a Foreign Key constraint.

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->uuid('tenant_id'); // Mandatory for all tenant-scoped tables
            $table->string('number')->unique();
            $table->decimal('amount', 15, 2);
            $table->date('issue_date');
            $table->enum('status', ['draft', 'sent', 'paid', 'cancelled'])->default('draft');
            $table->timestamps();

            // Mandatory: Foreign key to tenants table
            $table->foreign('tenant_id')
                  ->references('id')
                  ->on('tenants')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
```

**Important Notes:**
- The `tenant_id` column is **mandatory** for all tables that must be isolated by tenant.
- It must be of type `uuid` to match the `id` type in the `tenants` table.
- The `foreign key` constraint ensures referential integrity and prevents creating records for non-existent tenants.

#### 1.3 Apply the `BelongsToTenant` Trait

Open `app/Models/Invoice.php` and add the Trait:

```php
<?php

namespace App\Models;

use App\Core\Traits\BelongsToTenant; // Import the Trait
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory, BelongsToTenant; // Use the Trait

    protected $fillable = [
        'number',
        'amount',
        'issue_date',
        'status',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'amount' => 'decimal:2',
    ];
}
```

Once `BelongsToTenant` is added:
- `tenant_id` will be automatically set when creating a new invoice.
- A Global Scope will be automatically applied to all queries, so only invoices belonging to the current tenant can be retrieved.

### Step 2: Enable RLS for the New Table

It's best practice to manage RLS in a separate migration file to separate schema changes from security policies.

#### 2.1 Create RLS Migration

```bash
docker-compose exec app php artisan make:migration enable_rls_on_invoices_table
```

#### 2.2 Edit RLS Migration

Open the new migration file and add the following code:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Enable RLS on the table
        DB::statement('ALTER TABLE invoices ENABLE ROW LEVEL SECURITY');
        
        // Create isolation policy
        DB::statement("
            CREATE POLICY tenant_isolation_policy ON invoices
            USING (tenant_id = current_setting('app.tenant_id')::uuid)
        ");
        
        // Force RLS even on table owner
        DB::statement('ALTER TABLE invoices FORCE ROW LEVEL SECURITY');
    }

    public function down(): void
    {
        // Disable RLS
        DB::statement('ALTER TABLE invoices DISABLE ROW LEVEL SECURITY');
        
        // Drop policy
        DB::statement('DROP POLICY IF EXISTS tenant_isolation_policy ON invoices');
    }
};
```

**Command Explanation:**

- `ENABLE ROW LEVEL SECURITY`: Enables RLS on the table.
- `CREATE POLICY`: Creates a policy that only allows access to rows where `tenant_id` matches the value of `current_setting('app.tenant_id')`.
- `FORCE ROW LEVEL SECURITY`: Forces RLS even on the table owner (`merp_user`), ensuring the policy cannot be bypassed.

### Step 3: Create Controller and Routes

#### 3.1 Create Controller

Use Artisan to create an API Controller:

```bash
docker-compose exec app php artisan make:controller Api/InvoiceController --api
```

This will create a Controller with the basic functions: `index`, `store`, `show`, `update`, `destroy`.

#### 3.2 Add Routes

Open `routes/api.php` and add the new routes **inside** the `tenant` middleware group:

```php
// Inside Route::middleware(['auth:sanctum', 'tenant'])->group(...)
Route::apiResource('invoices', App\Http\Controllers\Api\InvoiceController::class);
```

**Very Important:** All tenant-related routes must be inside the `['auth:sanctum', 'tenant']` middleware group.

#### 3.3 Implement Controller Logic

You can now write Controller logic using standard Eloquent queries. `BelongsToTenant` and RLS will handle isolation automatically:

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    /**
     * Display list of invoices (current tenant only)
     */
    public function index()
    {
        // Will only return invoices for the current tenant
        $invoices = Invoice::with('tenant')->paginate(20);
        return response()->json($invoices);
    }

    /**
     * Create a new invoice
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'number' => 'required|string|unique:invoices,number',
            'amount' => 'required|numeric|min:0',
            'issue_date' => 'required|date',
            'status' => 'in:draft,sent,paid,cancelled',
        ]);

        // tenant_id will be set automatically by BelongsToTenant
        $invoice = Invoice::create($validated);
        
        return response()->json($invoice, 201);
    }

    /**
     * Display a specific invoice
     */
    public function show(Invoice $invoice)
    {
        // Laravel will apply Global Scope automatically
        // If the invoice doesn't belong to the current tenant, 404 will be returned
        return response()->json($invoice);
    }

    /**
     * Update an invoice
     */
    public function update(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'amount' => 'numeric|min:0',
            'issue_date' => 'date',
            'status' => 'in:draft,sent,paid,cancelled',
        ]);

        $invoice->update($validated);
        
        return response()->json($invoice);
    }

    /**
     * Delete an invoice
     */
    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        
        return response()->json(['message' => 'Invoice deleted successfully']);
    }
}
```

### Step 4: Run Migrations

Finally, run the new migrations:

```bash
docker-compose exec app php artisan migrate
```

Your `invoices` module is now fully integrated with the Core Platform's multi-tenant security.

---

## 5. Best Practices & Rules

### Mandatory Rules (MUST)

- **MUST always** include a `tenant_id` UUID column in tenant-scoped tables.
- **MUST always** use the `BelongsToTenant` Trait on corresponding models.
- **MUST always** place authenticated routes inside the `tenant` middleware group.
- **MUST always** create an RLS policy for each tenant-scoped table.
- **MUST always** use `FORCE ROW LEVEL SECURITY` to ensure the policy cannot be bypassed.

### Prohibited Rules (NEVER)

- **NEVER** write queries that manually filter by `tenant_id` in application logic. Let Global Scope and RLS handle it.
- **NEVER** grant the `merp_user` database role `BYPASSRLS` privileges.
- **NEVER** create Foreign Key relationships between tables belonging to different tenants.
- **NEVER** place tenant-related routes outside the `tenant` middleware group.

### Recommendations (SHOULD)

- **SHOULD** create a Factory and Seeder for each new model to facilitate testing.
- **SHOULD** write Unit Tests to verify tenant isolation.
- **SHOULD** use Soft Deletes (`SoftDeletes` trait) for important tables.
- **SHOULD** document any exceptions or special cases in the code.

---

## 6. Troubleshooting

### Error: `Command "..." is not defined`

**Cause:** You forgot to copy a command file or need to clear the cache.

**Solution:**
```bash
docker-compose exec app php artisan optimize:clear
```

### Error: `Need at least 1 user per tenant`

**Cause:** The Seeder did not create users.

**Solution:**
```bash
docker-compose exec app php artisan migrate:fresh --seed
```

If the problem persists, check `database/seeders/DatabaseSeeder.php` and ensure it creates users for each tenant.

### Error: API returns all data (RLS not working)

**Cause:** You forgot to add the `tenant` middleware to the route group in `routes/api.php`.

**Solution:**
Ensure routes are inside:
```php
Route::middleware(['auth:sanctum', 'tenant'])->group(function () {
    // routes here
});
```

### Error: `current_setting('app.tenant_id')` is null

**Cause:** You are trying to execute a query from a context where `TenantMiddleware` or `TenantSession` has not run (e.g., a public route).

**Solution:**
- If the route requires tenant context, place it inside the `tenant` middleware group.
- If it's a Job or Command, use `TenantSession`:
  ```php
  app(\App\Core\Services\TenantSession::class)->set($tenantId);
  try {
      // your operations here
  } finally {
      app(\App\Core\Services\TenantSession::class)->reset();
  }
  ```

### Error: `SQLSTATE[23505]: Unique violation`

**Cause:** Attempting to insert a row with a duplicate value in a unique column (e.g., `email` or `domain`).

**Solution:**
- If running `db:seed` again, use `migrate:fresh --seed` to rebuild the database from scratch.
- Verify that the Seeder uses `firstOrCreate` or `updateOrCreate` instead of `create`.

---

## 7. Conclusion

You have now completed the Developer Onboarding Guide for the MERP Core Platform. You are now ready to build secure, multi-tenant-compliant modules.

**Next Steps:**
1. Create your first module by following Section 4.
2. Run tests to verify that isolation is working correctly.
3. Review `CORE_PLATFORM_RUNBOOK.md` to understand deep technical details.

If you encounter any issues or have questions, refer to the Troubleshooting section or contact the technical team.

---

**End of Document**
