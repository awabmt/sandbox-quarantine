# 📊 نظرة عامة على نظام MERP

## 🎯 الهدف من النظام

نظام **MERP** هو نظام تخطيط موارد المؤسسات (ERP) متعدد الشركات (Multi-Tenant) يوفر مجموعة من البرامج المتكاملة لإدارة الأعمال.

---

## 🏗️ البنية المعمارية

### **Multi-Tenancy**
- كل شركة (Tenant) لها بياناتها المستقلة
- عزل البيانات عبر PostgreSQL Row-Level Security (RLS)
- كل شركة لها كود فريد (Company Code)

### **Authentication**
- **صفحة دخول رئيسية**: لإدارة الاشتراكات والمستخدمين
- **صفحة دخول الشركة**: للوصول للبرامج (تحتاج كود الشركة)
- Laravel Sanctum للمصادقة

---

## 🔐 نظام الصلاحيات

### **الأدوار (Roles)**
```
Owner (المالك)
├── وصول كامل لجميع البرامج المشتركة
├── إضافة وتعديل المستخدمين
├── إدارة الاشتراكات
└── تعديل إعدادات الشركة

Admin (المدير)
├── وصول للبرامج المحددة له
├── إضافة مستخدمين جدد
└── صلاحيات محدودة في إدارة النظام

User (مستخدم)
├── وصول للبرامج المحددة له فقط
└── صلاحيات محددة (قراءة، إضافة، تعديل، حذف)
```

### **صلاحيات البرامج**
كل مستخدم (غير المالك) يحتاج صلاحيات محددة:
- ✅ **Read**: القراءة والعرض
- ➕ **Create**: الإضافة
- ✏️ **Update**: التعديل
- 🗑️ **Delete**: الحذف

---

## 📦 البرامج المتاحة

| # | البرنامج | Code | الوصف |
|---|---------|------|-------|
| 1 | **الموارد البشرية** | `hr` | إدارة الموظفين، الرواتب، الإجازات |
| 2 | **الحسابات** | `accounting` | المحاسبة المالية، القيود، التقارير |
| 3 | **المخزون** | `inventory` | إدارة المخزون، الحركات، الجرد |
| 4 | **المبيعات** | `sales` | الطلبات، الفواتير، إدارة العملاء |
| 5 | **المشاريع** | `projects` | إدارة المشاريع، المهام، المتابعة |
| 6 | **الصيانة** | `maintenance` | طلبات الصيانة، المتابعة، التقارير |

---

## 🎨 تدفق النظام (System Flow)

```
1. التسجيل (Register)
   ↓
   - إنشاء Tenant جديد
   - توليد Company Code تلقائياً
   - إنشاء Owner User
   ↓
2. تسجيل الدخول (Company Login)
   ↓
   - إدخال Company Code + Email + Password
   ↓
3. Launcher Page
   ↓
   - عرض جميع البرامج
   - التحقق من الاشتراكات
   ↓
4. اختيار البرنامج
   ↓
   ┌─────────────────┐
   │ هل مشترك؟      │
   └────────┬────────┘
            │
      ┌─────┴─────┐
      │           │
     نعم          لا
      │           │
      ↓           ↓
   فتح       صفحة
   البرنامج   الاشتراك
      │
      ↓
5. لوحة تحكم البرنامج
   ↓
   - التحقق من الصلاحيات
   - عرض البيانات الخاصة بالـ Tenant
```

---

## 💾 قاعدة البيانات

### **الجداول الرئيسية**

```sql
tenants
├── id (UUID)
├── name
├── company_code (فريد)
├── phone, address, city
├── tax_number, cr_number
└── timestamps

users
├── id (UUID)
├── tenant_id (FK)
├── name, email, password
├── role (owner/admin/user)
├── phone, job_title
└── timestamps

packages
├── id
├── code (hr, accounting, etc.)
├── name_ar, name_en
├── description_ar, description_en
├── price, duration
└── timestamps

subscriptions
├── id
├── tenant_id (FK)
├── package_id (FK)
├── status
├── start_date, end_date
└── timestamps

user_modules
├── id
├── user_id (FK)
├── package_id (FK)
├── permissions (JSON)
└── timestamps

payments
├── id
├── tenant_id (FK)
├── subscription_id (FK)
├── amount, method, status
└── timestamps
```

---

## 🌍 اللغات والترجمة

### **اللغات المدعومة**
- 🇸🇦 **العربية** (RTL)
- 🇬🇧 **الإنجليزية** (LTR)

### **ملفات الترجمة**
```
resources/lang/
├── ar/
│   └── app.php
└── en/
    └── app.php
```

### **التبديل التلقائي**
- RTL/LTR حسب اللغة
- Bootstrap RTL للعربية
- خط Cairo لكلا اللغتين

---

## 🎨 الواجهات

### **1. الموقع التسويقي**
- **الصفحة الرئيسية**: نصوص تسويقية عن المنصة
- **الباقات**: عرض البرامج المتاحة والأسعار
- **التسجيل**: إنشاء حساب جديد
- **تسجيل الدخول الرئيسي**: لإدارة الاشتراكات

### **2. Launcher**
- شعار MERP في الوسط
- عند التمرير: ظهور البرامج بشكل دائري
- بطاقات البرامج ملونة حسب الهوية
- علامات الاشتراك (✓ أو 🔒)

### **3. لوحات التحكم**
- **Dashboard الرئيسي**: إحصائيات الشركة
- **لوحة كل برنامج**: منفصلة بالكامل
- **Profile**: الملف الشخصي
- **Settings**: إعدادات الشركة
- **Users Management**: إدارة المستخدمين (Owner/Admin)

---

## 🔧 التقنيات المستخدمة

### **Backend**
- **Framework**: Laravel 12
- **PHP**: 8.2+
- **Database**: PostgreSQL 15+
- **Authentication**: Laravel Sanctum
- **Localization**: Laravel Lang

### **Frontend**
- **CSS Framework**: Bootstrap 5 (RTL/LTR)
- **Icons**: Bootstrap Icons
- **Fonts**: Cairo (Google Fonts)
- **JavaScript**: Vanilla JS + Bootstrap Bundle

### **DevOps**
- **Server**: Apache/Nginx
- **Development**: XAMPP / Laravel Valet
- **Version Control**: Git

---

## 🚀 المميزات الإضافية

### **✨ تجربة المستخدم**
- تصميم احترافي وعصري
- رسوم متحركة سلسة
- واجهة بديهية وسهلة
- دعم كامل للـ RTL

### **🔐 الأمان**
- Row-Level Security (RLS)
- تشفير كلمات المرور (Bcrypt)
- CSRF Protection
- Sanctum Tokens
- تسجيل الدخول الآمن

### **📊 إدارة الاشتراكات**
- اشتراكات شهرية/سنوية
- تجديد تلقائي
- فواتير إلكترونية
- سجل المدفوعات

### **👥 إدارة المستخدمين**
- إضافة مستخدمين غير محدودة
- صلاحيات دقيقة لكل برنامج
- تفعيل/تعطيل المستخدمين
- إعادة تعيين كلمة المرور

---

## 📱 Responsive Design

النظام متوافق مع جميع الأجهزة:
- 🖥️ **Desktop** (1920x1080+)
- 💻 **Laptop** (1366x768+)
- 📱 **Tablet** (768x1024)
- 📱 **Mobile** (375x667)

---

## 🔄 التحديثات المستقبلية

### **المرحلة القادمة**
- [ ] إشعارات الوقت الفعلي (Real-time)
- [ ] تقارير متقدمة مع رسوم بيانية
- [ ] تكامل ZATCA (الفوترة الإلكترونية)
- [ ] API للتطبيقات الخارجية
- [ ] تطبيق موبايل (iOS/Android)
- [ ] لوحة تحكم الـ Super Admin
- [ ] نظام الإشعارات والتنبيهات
- [ ] تصدير البيانات (Excel, PDF)

---

## 📖 الوثائق

- **IMPLEMENTATION_GUIDE.md**: دليل التنفيذ الكامل
- **LAUNCHER_GUIDE.md**: دليل استخدام Launcher
- **API_DOCUMENTATION.md**: (قريباً) وثائق API

---

## 👨‍💻 فريق التطوير

- **Lead Developer**: MERP Team
- **UI/UX Designer**: MERP Design Team
- **Database Architect**: MERP Backend Team

---

## 📞 الاتصال والدعم

- 🌐 **Website**: https://merp.com
- 📧 **Email**: support@merp.com
- 📱 **Phone**: +966 XX XXX XXXX
- 💬 **Chat**: داخل النظام

---

## 📄 الترخيص

هذا النظام ملكية خاصة (Proprietary) ومحمي بحقوق النشر.

**© 2024 MERP. All rights reserved.**

---

## 🎓 ملاحظات للمطورين

### **كيفية إضافة برنامج جديد**

1. **إنشاء Controller**:
```php
// app/Http/Controllers/Modules/NewModuleController.php
namespace App\Http\Controllers\Modules;

class NewModuleController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'App\Http\Middleware\TenantMiddleware']);
        $this->middleware('App\Http\Middleware\CheckSubscription:new_module');
    }

    public function index()
    {
        return view('modules.new_module.index');
    }
}
```

2. **إضافة Route**:
```php
// routes/web.php
Route::get('/modules/new_module', [NewModuleController::class, 'index'])
    ->name('modules.new_module');
```

3. **إنشاء View**:
```blade
// resources/views/modules/new_module/index.blade.php
@extends('layouts.module')

@section('module-title', 'اسم البرنامج')
@section('module-color', '#لون_البرنامج')
@section('module-icon', 'bi-icon-name')

@section('module-content')
    <!-- محتوى البرنامج -->
@endsection
```

4. **إضافة Package في Seeder**:
```php
Package::create([
    'code' => 'new_module',
    'name_ar' => 'اسم البرنامج',
    'name_en' => 'Module Name',
    // ...
]);
```

5. **تحديث LauncherController**:
إضافة البرنامج في `$allModules` array.

---

**آخر تحديث**: ديسمبر 2024  
**الإصدار**: 1.0.0







