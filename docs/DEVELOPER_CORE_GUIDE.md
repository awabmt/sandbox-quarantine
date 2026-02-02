# دليل Core Platform للمبرمجين - بناء وحدات جديدة

**الإصدار:** 1.0.0  
**التاريخ:** 2026-01-26  
**الجمهور المستهدف:** مطورو الوحدات (Module Developers)

---

## 📋 جدول المحتويات

1. [نظرة عامة](#نظرة-عامة)
2. [المتطلبات الأساسية](#المتطلبات-الأساسية)
3. [خطوات بناء وحدة جديدة](#خطوات-بناء-وحدة-جديدة)
4. [أمثلة عملية](#أمثلة-عملية)
   - [مثال 1: وحدة إدارة المشاريع](#مثال-1-وحدة-إدارة-المشاريع)
   - [مثال 2: وحدة إدارة العملاء](#مثال-2-وحدة-إدارة-العملاء)
5. [القواعد الإلزامية](#القواعد-الإلزامية)
6. [أفضل الممارسات](#أفضل-الممارسات)
7. [الاختبار والتحقق](#الاختبار-والتحقق)

---

## نظرة عامة

Core Platform هو البنية التحتية الإلزامية لجميع الوحدات في نظام MERP. هذا الدليل يوضح كيفية بناء وحدة جديدة بالكامل مع الالتزام بجميع القواعد والمعايير.

### ما هي الوحدة (Module)؟

الوحدة هي مجموعة من الميزات الوظيفية المترابطة التي تعمل ضمن Core Platform. كل وحدة:
- **معزولة عن الوحدات الأخرى** (لكن يمكنها التفاعل معها)
- **تتبع نفس القواعد** (Multi-tenancy, RLS, Middleware)
- **لها مسارها الخاص** (`/modules/{module_name}`)
- **يمكن تفعيلها/تعطيلها** لكل مستأجر

### الوحدات الموجودة حالياً

| الوحدة | الكود | المسار |
|--------|------|--------|
| الموارد البشرية | `hr` | `/modules/hr` |
| الحسابات | `accounting` | `/modules/accounting` |
| المبيعات | `sales` | `/modules/sales` |
| المخزون | `inventory` | `/modules/inventory` |
| المشاريع | `projects` | `/modules/projects` |
| الصيانة | `maintenance` | `/modules/maintenance` |

---

## المتطلبات الأساسية

قبل البدء، تأكد من:

1. ✅ **Core Platform مثبت ومفعّل**
   - Tenant Management يعمل
   - RLS مفعّل (PostgreSQL) أو BelongsToTenant (MySQL)
   - Middleware مسجل في `Kernel.php`

2. ✅ **فهم Multi-Tenancy**
   - كل جدول يحتوي على `tenant_id`
   - كل Model يستخدم `BelongsToTenant` trait
   - كل Query يتم تصفيته تلقائياً حسب tenant

3. ✅ **فهم Middleware Order**
   ```
   tenant.context → auth → tenant → module.enabled → rbac
   ```

4. ✅ **أدوات التطوير**
   - PHP 8.1+
   - Laravel 10+
   - Composer
   - Git

---

## خطوات بناء وحدة جديدة

### الخطوة 1: التخطيط والتصميم

قبل كتابة أي كود:

1. **حدد اسم الوحدة** (بالإنجليزية، lowercase)
   - مثال: `projects`, `customers`, `inventory`

2. **حدد الجداول المطلوبة**
   - كل جدول يجب أن يحتوي على `tenant_id UUID`
   - استخدم أسماء واضحة: `{module}_{entity}`
   - مثال: `projects_tasks`, `customers_contacts`

3. **حدد العلاقات**
   - بين جداول الوحدة نفسها
   - مع الوحدات الأخرى (إن وجدت)

4. **حدد الصلاحيات المطلوبة**
   - مثال: `projects.view`, `projects.create`, `projects.update`, `projects.delete`

### الخطوة 2: إنشاء Migration

```php
<?php
// database/migrations/YYYY_MM_DD_HHMMSS_create_{module}_{table}_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('{module}_{table}', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id'); // ⚠️ إلزامي
            
            // حقولك هنا
            $table->string('name');
            $table->text('description')->nullable();
            
            $table->timestamps();
            $table->softDeletes(); // اختياري
            
            // Foreign Key
            $table->foreign('tenant_id')
                  ->references('id')
                  ->on('tenants')
                  ->onDelete('cascade');
            
            // Indexes
            $table->index(['tenant_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('{module}_{table}');
    }
};
```

**⚠️ قواعد إلزامية:**
- ✅ `tenant_id` يجب أن يكون `UUID`
- ✅ Foreign Key إلى `tenants.id`
- ✅ Index على `tenant_id` (أو composite index)
- ✅ اسم الجدول: `{module}_{entity}` (lowercase, underscore)

### الخطوة 3: إنشاء Model

```php
<?php
// app/Models/{Module}/{Entity}.php

namespace App\Models\{Module};

use App\Core\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class {Entity} extends Model
{
    use BelongsToTenant, HasUuids, SoftDeletes;

    protected $table = '{module}_{table}';

    protected $fillable = [
        'tenant_id',
        'name',
        'description',
        // ... باقي الحقول
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // العلاقات
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Tenant::class);
    }
}
```

**⚠️ قواعد إلزامية:**
- ✅ **استخدام `BelongsToTenant` trait** (إلزامي - يضيف التصفية التلقائية)
- ✅ استخدام `HasUuids` إذا كان ID من نوع UUID
- ✅ `tenant_id` في `$fillable`
- ✅ Namespace: `App\Models\{Module}`

**⚠️ تحذير مهم:**
بعض Models القديمة قد لا تستخدم `BelongsToTenant` - يجب إضافتها عند التحديث. بدون هذا Trait، لن تعمل التصفية التلقائية وستحتاج إلى إضافة `where('tenant_id', $tenant->id)` يدوياً في كل Query.

### الخطوة 4: إنشاء Controller

```php
<?php
// app/Http/Controllers/Modules/{Module}Controller.php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use App\Models\{Module}\{Entity};
use Illuminate\Http\Request;

class {Module}Controller extends Controller
{
    public function __construct()
    {
        // ⚠️ الترتيب الإلزامي حسب MERP.1.2026.md
        $this->middleware(['tenant.context', 'auth', 'tenant']);
        $this->middleware('module.enabled:{module_code}');
    }

    /**
     * عرض قائمة {Entity}
     */
    public function index(Request $request)
    {
        $tenant = app('tenant');
        $user = auth()->user();
        
        $items = {Entity}::where('tenant_id', $tenant->id)
            ->latest()
            ->paginate(20);
        
        return view('modules.{module}.index', compact('items', 'tenant', 'user'));
    }

    /**
     * عرض نموذج إنشاء جديد
     */
    public function create()
    {
        $tenant = app('tenant');
        return view('modules.{module}.create', compact('tenant'));
    }

    /**
     * حفظ {Entity} جديد
     */
    public function store(Request $request)
    {
        $tenant = app('tenant');
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            // ... باقي القواعد
        ]);
        
        $validated['tenant_id'] = $tenant->id;
        
        {Entity}::create($validated);
        
        return redirect()
            ->route('modules.{module}.index')
            ->with('success', app()->getLocale() === 'ar' 
                ? 'تم الإنشاء بنجاح' 
                : 'Created successfully');
    }

    /**
     * عرض {Entity} محدد
     */
    public function show($id)
    {
        $tenant = app('tenant');
        $item = {Entity}::where('tenant_id', $tenant->id)->findOrFail($id);
        
        return view('modules.{module}.show', compact('item', 'tenant'));
    }

    /**
     * عرض نموذج تعديل
     */
    public function edit($id)
    {
        $tenant = app('tenant');
        $item = {Entity}::where('tenant_id', $tenant->id)->findOrFail($id);
        
        return view('modules.{module}.edit', compact('item', 'tenant'));
    }

    /**
     * تحديث {Entity}
     */
    public function update(Request $request, $id)
    {
        $tenant = app('tenant');
        $item = {Entity}::where('tenant_id', $tenant->id)->findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            // ... باقي القواعد
        ]);
        
        $item->update($validated);
        
        return redirect()
            ->route('modules.{module}.show', $item->id)
            ->with('success', app()->getLocale() === 'ar' 
                ? 'تم التحديث بنجاح' 
                : 'Updated successfully');
    }

    /**
     * حذف {Entity}
     */
    public function destroy($id)
    {
        $tenant = app('tenant');
        $item = {Entity}::where('tenant_id', $tenant->id)->findOrFail($id);
        
        $item->delete();
        
        return redirect()
            ->route('modules.{module}.index')
            ->with('success', app()->getLocale() === 'ar' 
                ? 'تم الحذف بنجاح' 
                : 'Deleted successfully');
    }
}
```

**⚠️ قواعد إلزامية:**
- ✅ Middleware order: `tenant.context → auth → tenant → module.enabled`
- ✅ استخدام `app('tenant')` للحصول على tenant الحالي
- ✅ تصفية جميع Queries بـ `where('tenant_id', $tenant->id)`
- ✅ استخدام `findOrFail` مع تصفية tenant

### الخطوة 5: إضافة Routes

```php
// routes/web.php

// داخل Route::middleware(['tenant.context', 'auth', 'tenant'])->group(function () {

Route::prefix('modules/{module}')->name('modules.{module}.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Modules\{Module}Controller::class, 'index'])->name('index');
    Route::get('/create', [\App\Http\Controllers\Modules\{Module}Controller::class, 'create'])->name('create');
    Route::post('/', [\App\Http\Controllers\Modules\{Module}Controller::class, 'store'])->name('store');
    Route::get('/{id}', [\App\Http\Controllers\Modules\{Module}Controller::class, 'show'])->name('show');
    Route::get('/{id}/edit', [\App\Http\Controllers\Modules\{Module}Controller::class, 'edit'])->name('edit');
    Route::put('/{id}', [\App\Http\Controllers\Modules\{Module}Controller::class, 'update'])->name('update');
    Route::delete('/{id}', [\App\Http\Controllers\Modules\{Module}Controller::class, 'destroy'])->name('destroy');
});

// });
```

**⚠️ قواعد إلزامية:**
- ✅ Prefix: `modules/{module}`
- ✅ Name prefix: `modules.{module}.`
- ✅ داخل middleware group المحمي

### الخطوة 6: إنشاء Views

```blade
{{-- resources/views/modules/{module}/index.blade.php --}}
@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'إدارة {Module}' : '{Module} Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>{{ app()->getLocale() === 'ar' ? 'قائمة {Entity}' : '{Entity} List' }}</h4>
                    <a href="{{ route('modules.{module}.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i>
                        {{ app()->getLocale() === 'ar' ? 'إضافة جديد' : 'Add New' }}
                    </a>
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>{{ app()->getLocale() === 'ar' ? 'الاسم' : 'Name' }}</th>
                                <th>{{ app()->getLocale() === 'ar' ? 'التاريخ' : 'Date' }}</th>
                                <th>{{ app()->getLocale() === 'ar' ? 'الإجراءات' : 'Actions' }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $item)
                                <tr>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->created_at->format('Y-m-d') }}</td>
                                    <td>
                                        <a href="{{ route('modules.{module}.show', $item->id) }}" class="btn btn-sm btn-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('modules.{module}.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('modules.{module}.destroy', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('{{ app()->getLocale() === 'ar' ? 'هل أنت متأكد؟' : 'Are you sure?' }}')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">
                                        {{ app()->getLocale() === 'ar' ? 'لا توجد بيانات' : 'No data available' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    
                    {{ $items->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
```

### الخطوة 7: إضافة الوحدة إلى Launcher

#### 7.1 تحديث LauncherController

```php
// app/Http/Controllers/LauncherController.php

public function index()
{
    $tenant = app('tenant');
    $user = auth()->user();

    // جميع البرامج
    $allModules = [
        // ... الوحدات الموجودة
        [
            'code' => '{module}',
            'name' => app()->getLocale() === 'ar' ? '{Module Name AR}' : '{Module Name EN}',
            'icon' => 'bi-{icon-name}',
            'color' => '#{hex-color}',
        ],
    ];

    // ... باقي الكود
}
```

#### 7.2 تحديث Launcher View (اختياري)

```blade
{{-- resources/views/launcher/index.blade.php --}}

@php
    $moduleRoute = null;
    switch($module['code']) {
        // ... الحالات الموجودة
        case '{module}':
            $moduleRoute = 'modules.{module}.index';
            break;
        default:
            $moduleRoute = 'modules.' . $module['code'] . '.index';
    }
@endphp
```

**ملاحظة:** إذا كان route يتبع النمط القياسي `modules.{module}.index`، لا حاجة لإضافته في switch statement.

### الخطوة 8: إضافة Package (اختياري)

إذا كانت الوحدة تحتاج إلى Package/Subscription:

#### 8.1 إنشاء Migration للـ Package

```php
<?php
// database/migrations/YYYY_MM_DD_HHMMSS_create_{module}_package.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Package;

return new class extends Migration
{
    public function up(): void
    {
        // التحقق من عدم وجود Package بنفس الكود
        if (!Package::where('code', '{module}')->exists()) {
            Package::create([
                'code' => '{module}',
                'name' => '{Module Name AR}',
                'name_en' => '{Module Name EN}',
                'description' => '{Description AR}',
                'description_en' => '{Description EN}',
                'price_monthly' => 0, // أو السعر الفعلي
                'price_yearly' => 0, // أو السعر الفعلي
                'icon' => 'bi-{icon-name}',
                'color' => '#{hex-color}',
                'features' => [
                    'feature1' => 'Feature 1',
                    'feature2' => 'Feature 2',
                ],
                'sort_order' => 10,
                'is_active' => true,
            ]);
        }
    }

    public function down(): void
    {
        Package::where('code', '{module}')->delete();
    }
};
```

#### 8.2 ملاحظات مهمة

- ✅ **الكود:** يجب أن يطابق `module_code` المستخدم في Controller
- ✅ **الاسم:** يجب أن يكون واضحاً ومميزاً
- ✅ **السعر:** يمكن أن يكون `0` للوحدات المجانية
- ✅ **Icon:** استخدم Bootstrap Icons (`bi-*`)
- ✅ **Color:** استخدم hex color code

#### 8.3 التحقق من الاشتراك

الـ Middleware `module.enabled:{module_code}` يتحقق تلقائياً من:
1. وجود اشتراك نشط للـ Package
2. صلاحية المستخدم للوصول للـ Package

**لا حاجة لكتابة كود إضافي للتحقق من الاشتراك.**

---

## أمثلة عملية

### مثال 1: وحدة إدارة المشاريع (Projects)

#### 1.1 Migration

```php
<?php
// database/migrations/2026_01_26_120000_create_projects_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            
            $table->string('name');
            $table->text('description')->nullable();
            $table->enum('status', ['planning', 'in_progress', 'on_hold', 'completed', 'cancelled'])->default('planning');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->decimal('budget', 15, 2)->nullable();
            $table->uuid('manager_id')->nullable(); // User ID
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('tenant_id')
                  ->references('id')
                  ->on('tenants')
                  ->onDelete('cascade');
            
            $table->foreign('manager_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');
            
            $table->index(['tenant_id', 'status']);
            $table->index(['tenant_id', 'start_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
```

#### 1.2 Model

```php
<?php
// app/Models/Projects/Project.php

namespace App\Models\Projects;

use App\Core\Traits\BelongsToTenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use BelongsToTenant, HasUuids, SoftDeletes;

    protected $fillable = [
        'tenant_id',
        'name',
        'description',
        'status',
        'start_date',
        'end_date',
        'budget',
        'manager_id',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'budget' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // العلاقات
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Tenant::class);
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(ProjectTask::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['planning', 'in_progress']);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
}
```

#### 1.3 Controller

```php
<?php
// app/Http/Controllers/Modules/ProjectsController.php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use App\Models\Projects\Project;
use App\Models\User;
use Illuminate\Http\Request;

class ProjectsController extends Controller
{
    public function __construct()
    {
        // حسب المواصفات MERP.1.2026.md
        $this->middleware(['tenant.context', 'auth', 'tenant']);
        $this->middleware('module.enabled:projects');
    }

    public function index(Request $request)
    {
        $tenant = app('tenant');
        $user = auth()->user();
        
        $query = Project::where('tenant_id', $tenant->id);
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        $projects = $query->with('manager')->latest()->paginate(20);
        
        return view('modules.projects.index', compact('projects', 'tenant', 'user'));
    }

    public function create()
    {
        $tenant = app('tenant');
        $managers = User::where('tenant_id', $tenant->id)
            ->whereIn('role', ['owner', 'admin'])
            ->get();
        
        return view('modules.projects.create', compact('tenant', 'managers'));
    }

    public function store(Request $request)
    {
        $tenant = app('tenant');
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:planning,in_progress,on_hold,completed,cancelled',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'budget' => 'nullable|numeric|min:0',
            'manager_id' => 'nullable|exists:users,id',
        ]);
        
        $validated['tenant_id'] = $tenant->id;
        
        Project::create($validated);
        
        return redirect()
            ->route('modules.projects.index')
            ->with('success', app()->getLocale() === 'ar' 
                ? 'تم إنشاء المشروع بنجاح' 
                : 'Project created successfully');
    }

    public function show($id)
    {
        $tenant = app('tenant');
        $project = Project::where('tenant_id', $tenant->id)
            ->with(['manager', 'tasks'])
            ->findOrFail($id);
        
        return view('modules.projects.show', compact('project', 'tenant'));
    }

    public function edit($id)
    {
        $tenant = app('tenant');
        $project = Project::where('tenant_id', $tenant->id)->findOrFail($id);
        $managers = User::where('tenant_id', $tenant->id)
            ->whereIn('role', ['owner', 'admin'])
            ->get();
        
        return view('modules.projects.edit', compact('project', 'tenant', 'managers'));
    }

    public function update(Request $request, $id)
    {
        $tenant = app('tenant');
        $project = Project::where('tenant_id', $tenant->id)->findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:planning,in_progress,on_hold,completed,cancelled',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'budget' => 'nullable|numeric|min:0',
            'manager_id' => 'nullable|exists:users,id',
        ]);
        
        $project->update($validated);
        
        return redirect()
            ->route('modules.projects.show', $project->id)
            ->with('success', app()->getLocale() === 'ar' 
                ? 'تم تحديث المشروع بنجاح' 
                : 'Project updated successfully');
    }

    public function destroy($id)
    {
        $tenant = app('tenant');
        $project = Project::where('tenant_id', $tenant->id)->findOrFail($id);
        
        $project->delete();
        
        return redirect()
            ->route('modules.projects.index')
            ->with('success', app()->getLocale() === 'ar' 
                ? 'تم حذف المشروع بنجاح' 
                : 'Project deleted successfully');
    }
}
```

#### 1.4 Routes

```php
// routes/web.php
// داخل Route::middleware(['tenant.context', 'auth', 'tenant'])->group(function () {

Route::prefix('modules/projects')->name('modules.projects.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Modules\ProjectsController::class, 'index'])->name('index');
    Route::get('/create', [\App\Http\Controllers\Modules\ProjectsController::class, 'create'])->name('create');
    Route::post('/', [\App\Http\Controllers\Modules\ProjectsController::class, 'store'])->name('store');
    Route::get('/{id}', [\App\Http\Controllers\Modules\ProjectsController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [\App\Http\Controllers\Modules\ProjectsController::class, 'edit'])->name('edit');
    Route::put('/{id}', [\App\Http\Controllers\Modules\ProjectsController::class, 'update'])->name('update');
    Route::delete('/{id}', [\App\Http\Controllers\Modules\ProjectsController::class, 'destroy'])->name('destroy');
});

// });
```

---

### مثال 2: وحدة إدارة العملاء (Customers)

#### 2.1 Migration

```php
<?php
// database/migrations/2026_01_26_120001_create_customers_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('tax_number')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->default('SA');
            $table->enum('type', ['individual', 'company'])->default('individual');
            $table->enum('status', ['active', 'inactive', 'blocked'])->default('active');
            $table->decimal('credit_limit', 15, 2)->nullable();
            $table->text('notes')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('tenant_id')
                  ->references('id')
                  ->on('tenants')
                  ->onDelete('cascade');
            
            $table->index(['tenant_id', 'status']);
            $table->index(['tenant_id', 'type']);
            $table->index(['tenant_id', 'email']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
```

#### 2.2 Model

```php
<?php
// app/Models/Customers/Customer.php

namespace App\Models\Customers;

use App\Core\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use BelongsToTenant, HasUuids, SoftDeletes;

    protected $fillable = [
        'tenant_id',
        'name',
        'email',
        'phone',
        'tax_number',
        'address',
        'city',
        'country',
        'type',
        'status',
        'credit_limit',
        'notes',
    ];

    protected $casts = [
        'credit_limit' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // العلاقات
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Tenant::class);
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(CustomerContact::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(\App\Models\Sales\Order::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeCompanies($query)
    {
        return $query->where('type', 'company');
    }

    public function scopeIndividuals($query)
    {
        return $query->where('type', 'individual');
    }
}
```

#### 2.3 Controller

```php
<?php
// app/Http/Controllers/Modules/CustomersController.php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use App\Models\Customers\Customer;
use Illuminate\Http\Request;

class CustomersController extends Controller
{
    public function __construct()
    {
        // حسب المواصفات MERP.1.2026.md
        $this->middleware(['tenant.context', 'auth', 'tenant']);
        $this->middleware('module.enabled:customers');
    }

    public function index(Request $request)
    {
        $tenant = app('tenant');
        $user = auth()->user();
        
        $query = Customer::where('tenant_id', $tenant->id);
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        
        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('tax_number', 'like', "%{$search}%");
            });
        }
        
        $customers = $query->latest()->paginate(20);
        
        return view('modules.customers.index', compact('customers', 'tenant', 'user'));
    }

    public function create()
    {
        $tenant = app('tenant');
        return view('modules.customers.create', compact('tenant'));
    }

    public function store(Request $request)
    {
        $tenant = app('tenant');
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'tax_number' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:2|default:SA',
            'type' => 'required|in:individual,company',
            'status' => 'required|in:active,inactive,blocked',
            'credit_limit' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);
        
        $validated['tenant_id'] = $tenant->id;
        
        Customer::create($validated);
        
        return redirect()
            ->route('modules.customers.index')
            ->with('success', app()->getLocale() === 'ar' 
                ? 'تم إنشاء العميل بنجاح' 
                : 'Customer created successfully');
    }

    public function show($id)
    {
        $tenant = app('tenant');
        $customer = Customer::where('tenant_id', $tenant->id)
            ->with(['contacts', 'orders'])
            ->findOrFail($id);
        
        return view('modules.customers.show', compact('customer', 'tenant'));
    }

    public function edit($id)
    {
        $tenant = app('tenant');
        $customer = Customer::where('tenant_id', $tenant->id)->findOrFail($id);
        
        return view('modules.customers.edit', compact('customer', 'tenant'));
    }

    public function update(Request $request, $id)
    {
        $tenant = app('tenant');
        $customer = Customer::where('tenant_id', $tenant->id)->findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'tax_number' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:2',
            'type' => 'required|in:individual,company',
            'status' => 'required|in:active,inactive,blocked',
            'credit_limit' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);
        
        $customer->update($validated);
        
        return redirect()
            ->route('modules.customers.show', $customer->id)
            ->with('success', app()->getLocale() === 'ar' 
                ? 'تم تحديث العميل بنجاح' 
                : 'Customer updated successfully');
    }

    public function destroy($id)
    {
        $tenant = app('tenant');
        $customer = Customer::where('tenant_id', $tenant->id)->findOrFail($id);
        
        $customer->delete();
        
        return redirect()
            ->route('modules.customers.index')
            ->with('success', app()->getLocale() === 'ar' 
                ? 'تم حذف العميل بنجاح' 
                : 'Customer deleted successfully');
    }
}
```

#### 2.4 Routes

```php
// routes/web.php
// داخل Route::middleware(['tenant.context', 'auth', 'tenant'])->group(function () {

Route::prefix('modules/customers')->name('modules.customers.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Modules\CustomersController::class, 'index'])->name('index');
    Route::get('/create', [\App\Http\Controllers\Modules\CustomersController::class, 'create'])->name('create');
    Route::post('/', [\App\Http\Controllers\Modules\CustomersController::class, 'store'])->name('store');
    Route::get('/{id}', [\App\Http\Controllers\Modules\CustomersController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [\App\Http\Controllers\Modules\CustomersController::class, 'edit'])->name('edit');
    Route::put('/{id}', [\App\Http\Controllers\Modules\CustomersController::class, 'update'])->name('update');
    Route::delete('/{id}', [\App\Http\Controllers\Modules\CustomersController::class, 'destroy'])->name('destroy');
});

// });
```

---

## القواعد الإلزامية

### 1. تسمية tenant_id

**⚠️ قاعدة حاسمة:**
- ✅ **الاسم الوحيد المعتمد:** `tenant_id`
- ❌ **ممنوع:** `tenantId`, `TenantID`, `tenant_id`, أو أي صيغة أخرى
- ❌ **النتيجة:** فشل CI + رفض PR تلقائياً

### 2. Middleware Order

**⚠️ الترتيب الإلزامي (غير قابل للتفاوض):**

```php
$this->middleware(['tenant.context', 'auth', 'tenant']);
$this->middleware('module.enabled:{module_code}');
// RBAC اختياري حسب الحاجة
$this->middleware('rbac:owner,admin');
```

**أي Route يخالف هذا الترتيب → مرفوض تلقائياً**

### 3. Multi-Tenancy في Queries

**⚠️ قاعدة إلزامية:**

```php
// ✅ صحيح
$items = Entity::where('tenant_id', $tenant->id)->get();

// ❌ خطأ - سيُرجع بيانات من جميع tenants
$items = Entity::all();

// ✅ صحيح - BelongsToTenant trait يضيف التصفية تلقائياً
$items = Entity::all(); // إذا كان Model يستخدم BelongsToTenant
```

### 4. RLS (PostgreSQL فقط)

إذا كنت تستخدم PostgreSQL:
- ✅ كل جدول tenant-scoped يجب أن يكون عليه RLS مفعّل
- ✅ اسم السياسة: `tenant_isolation_policy`
- ✅ يتم إضافة RLS تلقائياً عبر Migration

### 5. UUID vs BigInt

- ✅ **ID:** استخدم `UUID` للجداول الجديدة
- ✅ **Foreign Keys:** استخدم `UUID` للربط مع `tenants` و `users`
- ⚠️ **التوافق:** بعض الجداول القديمة تستخدم `BigInt` (للتوافق)

---

## أفضل الممارسات

### 1. استخدام BelongsToTenant Trait

```php
use App\Core\Traits\BelongsToTenant;

class MyModel extends Model
{
    use BelongsToTenant; // ✅ يضيف التصفية التلقائية
}
```

### 2. استخدام Scopes

```php
// في Model
public function scopeActive($query)
{
    return $query->where('status', 'active');
}

// في Controller
$items = Entity::where('tenant_id', $tenant->id)
    ->active()
    ->get();
```

### 3. Validation Rules

```php
$validated = $request->validate([
    'name' => 'required|string|max:255',
    'email' => 'nullable|email|unique:customers,email,NULL,id,tenant_id,' . $tenant->id,
    // ... باقي القواعد
]);
```

### 4. Error Handling

```php
try {
    $item = Entity::where('tenant_id', $tenant->id)->findOrFail($id);
} catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
    return redirect()
        ->route('modules.{module}.index')
        ->with('error', app()->getLocale() === 'ar' 
            ? 'العنصر غير موجود' 
            : 'Item not found');
}
```

### 5. Localization

```php
// دائماً استخدم
app()->getLocale() === 'ar' ? 'النص العربي' : 'English Text'

// أو في Views
{{ app()->getLocale() === 'ar' ? 'النص العربي' : 'English Text' }}
```

---

## الاختبار والتحقق

### 1. التحقق من Multi-Tenancy

```php
// Test: يجب أن لا يرى Tenant A بيانات Tenant B
$tenantA = Tenant::create([...]);
$tenantB = Tenant::create([...]);

$itemA = Entity::create(['tenant_id' => $tenantA->id, ...]);
$itemB = Entity::create(['tenant_id' => $tenantB->id, ...]);

// كـ Tenant A
app()->instance('tenant', $tenantA);
$items = Entity::all();
// يجب أن يحتوي فقط على $itemA
```

### 2. التحقق من Middleware

```php
// Test: يجب أن يرفض الوصول بدون middleware
$response = $this->get('/modules/{module}');
$response->assertRedirect('/login');
```

### 3. التحقق من Module Enablement

```php
// Test: يجب أن يرفض الوصول إذا كانت الوحدة معطلة
$tenant->subscriptions()->where('package_id', $packageId)->delete();
$response = $this->get('/modules/{module}');
$response->assertStatus(403);
```

---

## الخلاصة

هذا الدليل يغطي جميع الخطوات اللازمة لبناء وحدة جديدة في نظام MERP. تذكر:

1. ✅ **اتبع القواعد الإلزامية** (tenant_id, Middleware order, etc.)
2. ✅ **استخدم BelongsToTenant trait** في جميع Models
3. ✅ **اختبر Multi-Tenancy** قبل الـ PR
4. ✅ **راجع الكود** مع Core Platform Team قبل الدمج

**للمساعدة والدعم:**
- 📧 Email: dev@merp.com
- 📖 Documentation: `/docs/MERP.1.2026.md`
- 💬 Slack: #merp-dev

---

---

## 📝 ملخص سريع - خطوات بناء وحدة جديدة

### Checklist

- [ ] **1. التخطيط**
  - [ ] تحديد اسم الوحدة (lowercase)
  - [ ] تحديد الجداول المطلوبة
  - [ ] تحديد العلاقات

- [ ] **2. Database**
  - [ ] إنشاء Migration (مع `tenant_id UUID`)
  - [ ] إضافة Foreign Key إلى `tenants`
  - [ ] إضافة Indexes

- [ ] **3. Models**
  - [ ] إنشاء Model في `app/Models/{Module}/`
  - [ ] استخدام `BelongsToTenant` trait
  - [ ] استخدام `HasUuids` (إذا كان ID من نوع UUID)
  - [ ] إضافة العلاقات

- [ ] **4. Controllers**
  - [ ] إنشاء Controller في `app/Http/Controllers/Modules/`
  - [ ] إضافة Middleware بالترتيب الصحيح
  - [ ] تنفيذ CRUD operations
  - [ ] تصفية جميع Queries بـ `tenant_id`

- [ ] **5. Routes**
  - [ ] إضافة Routes في `routes/web.php`
  - [ ] استخدام Prefix: `modules/{module}`
  - [ ] استخدام Name prefix: `modules.{module}.`

- [ ] **6. Views**
  - [ ] إنشاء Views في `resources/views/modules/{module}/`
  - [ ] دعم Localization (عربي/إنجليزي)

- [ ] **7. Launcher**
  - [ ] إضافة الوحدة إلى `LauncherController`
  - [ ] تحديد Icon و Color

- [ ] **8. Package (اختياري)**
  - [ ] إنشاء Migration للـ Package
  - [ ] تحديد السعر والميزات

- [ ] **9. الاختبار**
  - [ ] اختبار Multi-Tenancy
  - [ ] اختبار Middleware
  - [ ] اختبار Module Enablement

---

## 🚀 مثال سريع - وحدة بسيطة

```php
// 1. Migration
Schema::create('my_module_items', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->uuid('tenant_id');
    $table->string('name');
    $table->timestamps();
    $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
});

// 2. Model
class MyModuleItem extends Model {
    use BelongsToTenant, HasUuids;
    protected $fillable = ['tenant_id', 'name'];
}

// 3. Controller
class MyModuleController extends Controller {
    public function __construct() {
        $this->middleware(['tenant.context', 'auth', 'tenant']);
        $this->middleware('module.enabled:mymodule');
    }
    public function index() {
        $tenant = app('tenant');
        $items = MyModuleItem::where('tenant_id', $tenant->id)->get();
        return view('modules.mymodule.index', compact('items'));
    }
}

// 4. Route
Route::prefix('modules/mymodule')->name('modules.mymodule.')
    ->group(function () {
        Route::get('/', [MyModuleController::class, 'index'])->name('index');
    });
```

---

**آخر تحديث:** 2026-01-26  
**الإصدار:** 1.0.0
