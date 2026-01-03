# دليل تطوير MERP - نظام Multi-Tenant متقدم

## 🎯 نظرة عامة

تم تطوير MERP ليكون نظام SaaS احترافي حيث:
- **كل حساب = شركة منفصلة تماماً**
- **تسجيل دخول منفصل لكل شركة**
- **صلاحيات محددة لكل مستخدم على مستوى البرامج**

---

## 🏢 آلية عمل Multi-Tenancy

### 1. التسجيل (إنشاء شركة جديدة)
```
المستخدم → التسجيل (register) → إنشاء:
  ├── Tenant (شركة جديدة)
  │   ├── name: اسم الشركة
  │   ├── subdomain: my-company
  │   └── status: active
  └── User (صاحب الحساب)
      ├── role: owner
      └── tenant_id: ربط بالشركة
```

### 2. تسجيل الدخول (Multi-Step)

#### الطريقة 1: تسجيل دخول مباشر
```
/company/login?company=my-company
```

#### الطريقة 2: اختيار الشركة أولاً
```
/login → /company/select → /company/login?company=X
```

### 3. فصل البيانات (Data Isolation)

```php
// في كل استعلام تلقائياً:
WHERE tenant_id = {current_tenant_id}

// مثال:
$invoices = Invoice::all(); // يرجع فواتير الشركة الحالية فقط
```

---

## 👥 نظام الصلاحيات

### الأدوار (Roles)

| الدور | الصلاحيات |
|------|----------|
| **owner** | كل شيء + لا يمكن حذفه |
| **admin** | إدارة مستخدمين + اشتراكات |
| **user** | صلاحيات محددة فقط |

### الصلاحيات على مستوى البرامج

```php
User → UserModule → Package
     ├── permissions: ['read', 'create', 'update', 'delete']
     └── is_active: true/false
```

#### مثال:
```php
// المستخدم "أحمد" له صلاحية:
- برنامج HR: [read, create, update]
- برنامج Accounting: [read]
- باقي البرامج: ممنوع

// المستخدم "محمد" له صلاحية:
- برنامج Inventory: [read, create, update, delete]
- برنامج Sales: [read, create]
```

---

## 🔐 التحقق من الصلاحيات

### في Controller:
```php
// التحقق من الوصول للبرنامج
if (!auth()->user()->canAccessPackage('hr')) {
    abort(403, 'ليس لديك صلاحية');
}

// التحقق من صلاحية محددة
if (!auth()->user()->canPerform('hr', 'create')) {
    abort(403, 'لا يمكنك الإضافة');
}
```

### في Blade:
```blade
@can('access-package', 'hr')
    <button>فتح برنامج الموارد البشرية</button>
@endcan

@if(auth()->user()->canPerform('hr', 'delete'))
    <button>حذف</button>
@endif
```

### في Routes:
```php
Route::middleware([
    'auth',
    'tenant',
    'subscription:hr'
])->group(function() {
    // روابط برنامج HR
});
```

---

## 📊 هيكل قاعدة البيانات

```sql
tenants (الشركات)
├── id
├── name
├── subdomain ← مهم!
└── status

users (المستخدمين)
├── id
├── tenant_id ← ربط بالشركة
├── role (owner/admin/user)
└── is_active

packages (البرامج)
├── id
├── code (hr, accounting, ...)
└── name

subscriptions (اشتراكات الشركات)
├── tenant_id
├── package_id
├── status (active/expired)
└── end_date

user_modules (صلاحيات المستخدمين)
├── user_id
├── package_id
├── permissions ← JSON ['read', 'create', ...]
└── is_active
```

---

## 🚀 تدفق العمل الكامل

### 1. إنشاء شركة جديدة
```
/register
→ إنشاء Tenant + User (owner)
→ توجيه لـ /dashboard
```

### 2. المالك يشترك في باقات
```
/dashboard
→ اختيار باقة (مثلاً HR)
→ /subscriptions/create?package=hr
→ دفع
→ تفعيل الاشتراك
```

### 3. المالك يضيف مستخدمين
```
/users/create
→ اختيار البرامج المسموح بها
→ إنشاء User + UserModule
```

### 4. تعديل صلاحيات المستخدم
```
/users/{user}/permissions
→ تفعيل/تعطيل برامج
→ تحديد الصلاحيات لكل برنامج
```

### 5. المستخدم يسجل الدخول
```
/company/login?company=my-company
→ email + password
→ التحقق: User.tenant_id == Tenant.id
→ تسجيل دخول
→ /dashboard (يرى البرامج المسموح له بها فقط)
```

---

## 🔧 API للتطوير

### التحقق من اشتراك الشركة
```php
$tenant = app('tenant');
$tenant->isSubscribedTo('hr'); // true/false
```

### الحصول على البرامج المفعلة للشركة
```php
$packages = $tenant->activeSubscriptions()
    ->with('package')
    ->get()
    ->pluck('package');
```

### التحقق من صلاحية المستخدم
```php
$user = auth()->user();

// هل له صلاحية الوصول؟
$user->canAccessPackage('hr');

// ما هي صلاحياته؟
$permissions = $user->getModulePermissions('hr');
// ['read', 'create']

// هل يمكنه الحذف؟
$user->canPerform('hr', 'delete');
```

---

## 📝 Routes المهمة

```php
// تسجيل الدخول للشركة
GET  /company/login?company={subdomain}
POST /company/login

// اختيار الشركة
GET  /company/select
POST /company/search

// إدارة المستخدمين
GET  /users                    # قائمة المستخدمين
GET  /users/create             # إضافة مستخدم
GET  /users/{user}/permissions # إدارة الصلاحيات
PUT  /users/{user}/permissions # حفظ الصلاحيات

// الاشتراكات
GET  /subscriptions            # اشتراكات الشركة
GET  /subscriptions/create     # اشتراك جديد

// البرامج
GET  /modules/hr               # برنامج HR (مع التحقق من الاشتراك)
GET  /modules/accounting       # برنامج المحاسبة
```

---

## ⚠️ ملاحظات مهمة

1. **المالك (Owner)**
   - له صلاحية كاملة على كل البرامج المشترك فيها
   - لا يمكن تعديل صلاحياته
   - لا يمكن حذفه

2. **الاشتراكات**
   - الشركة تشترك في الباقات
   - المستخدمين يحصلون على صلاحيات في البرامج المشترك فيها فقط

3. **عزل البيانات**
   - كل شركة بياناتها منفصلة تماماً
   - TenantMiddleware يضمن ذلك تلقائياً

4. **Subdomain**
   - يُنشأ تلقائياً من اسم الشركة
   - مثال: "شركة التقنية" → "shrkt-altqny"
   - فريد لكل شركة

---

## 🎨 واجهات المستخدم

### 1. صفحة تسجيل الدخول للشركة
- تعرض اسم الشركة
- حقول: email + password
- تصميم احترافي بألوان الشركة

### 2. لوحة التحكم
- عرض البرامج المسموح بها فقط
- أيقونة مفعلة/معطلة حسب الاشتراك

### 3. صفحة الصلاحيات
- قائمة البرامج
- تفعيل/تعطيل لكل برنامج
- صلاحيات دقيقة: read, create, update, delete

---

## ✅ التطويرات المستقبلية

- [ ] API للتكامل مع تطبيقات خارجية
- [ ] تقارير الاستخدام لكل مستخدم
- [ ] سجل النشاطات (Audit Log)
- [ ] إشعارات عند انتهاء الاشتراك
- [ ] دعم Single Sign-On (SSO)

---

**صُنع بـ ❤️ باستخدام Laravel + Cursor AI**







