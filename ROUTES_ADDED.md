# 🛣️ Routes المضافة | Added Routes

## 📅 التاريخ: ديسمبر 17، 2024

---

## ✅ Routes الموقع التسويقي (Public)

### 1. صفحة الباقات (Packages)
```php
Route::get('/packages', function () {
    return view('website.packages');
})->name('packages');
```

**الاستخدام:**
- URL: `http://127.0.0.1:8000/packages`
- Route Name: `packages`
- View: `resources/views/website/packages.blade.php`

---

### 2. صفحة من نحن (About)
```php
Route::get('/about', function () {
    return view('website.about');
})->name('about');
```

**الاستخدام:**
- URL: `http://127.0.0.1:8000/about`
- Route Name: `about`
- View: `resources/views/website/about.blade.php`

---

## ✅ Routes نظام الموارد البشرية (HR Module)

### 3. لوحة تحكم HR
```php
Route::get('/hr/dashboard', function () {
    return view('modules.hr.dashboard');
})->name('hr.dashboard');
```

**الاستخدام:**
- URL: `http://127.0.0.1:8000/modules/hr/dashboard`
- Route Name: `modules.hr.dashboard`
- View: `resources/views/modules/hr/dashboard.blade.php`
- Layout: `resources/views/layouts/hr-module.blade.php`

---

## 📝 ملاحظات

### Protected Routes:
- ✅ جميع routes الـ HR محمية بـ middleware `auth`
- ✅ تحتاج تسجيل دخول للوصول

### Public Routes:
- ✅ صفحة الباقات والـ About عامة (Public)
- ✅ لا تحتاج تسجيل دخول

---

## 🔗 جميع Routes الموقع التسويقي

```php
Route::get('/', [WebsiteController::class, 'home'])->name('home');
Route::get('/features', [WebsiteController::class, 'features'])->name('features');
Route::get('/pricing', [WebsiteController::class, 'pricing'])->name('pricing');
Route::get('/packages', function () {
    return view('website.packages');
})->name('packages');
Route::get('/about', function () {
    return view('website.about');
})->name('about');
Route::get('/contact', [WebsiteController::class, 'contact'])->name('contact');
```

---

## 🔗 جميع Routes HR Module

```php
Route::get('/hr', [\App\Http\Controllers\Modules\HRController::class, 'index'])->name('hr');
Route::get('/hr/dashboard', function () {
    return view('modules.hr.dashboard');
})->name('hr.dashboard');
Route::get('/hr/employees', [\App\Http\Controllers\Modules\HRController::class, 'employees'])->name('hr.employees');
Route::get('/hr/departments', [\App\Http\Controllers\Modules\HRController::class, 'departments'])->name('hr.departments');
Route::get('/hr/attendance', [\App\Http\Controllers\Modules\HRController::class, 'attendance'])->name('hr.attendance');
Route::get('/hr/leaves', [\App\Http\Controllers\Modules\HRController::class, 'leaves'])->name('hr.leaves');
Route::get('/hr/payroll', [\App\Http\Controllers\Modules\HRController::class, 'payroll'])->name('hr.payroll');
```

---

## 🎯 الاستخدام في Blade Templates

### في Navbar:
```blade
<a href="{{ route('packages') }}">الباقات</a>
<a href="{{ route('about') }}">من نحن</a>
```

### في HR Sidebar:
```blade
<a href="{{ route('modules.hr.dashboard') }}">لوحة التحكم</a>
```

---

## ✅ الحالة

- ✅ جميع الـ Routes تم إضافتها بنجاح
- ✅ جميع الصفحات جاهزة
- ✅ جاهز للاستخدام

---

**تم بواسطة:** فريق التطوير
**التاريخ:** ديسمبر 17، 2024




