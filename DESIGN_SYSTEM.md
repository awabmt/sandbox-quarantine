# 🎨 MERP Design System - نظام التصميم المتكامل

## نظرة عامة | Overview

هذا هو دليل نظام التصميم الكامل لمنصة MERP، مبني على هوية الشعار الرسمي للمنصة ويوفر تجربة مستخدم عصرية وأنيقة.

---

## 🎨 الألوان الأساسية | Brand Colors

### من الشعار الرسمي

```css
/* Navy Blue - الأزرق الداكن */
--merp-navy: #1e3a5f;
/* الاستخدام: النصوص الرئيسية، العناوين الثانوية */

/* Teal - التركواز */
--merp-teal: #17a2b8;
/* الاستخدام: الأزرار الأساسية، الروابط، التأكيدات */

/* Blue - الأزرق */
--merp-blue: #2563eb;
/* الاستخدام: التدرجات، العناصر التفاعلية */
```

### التدرجات | Gradients

```css
/* التدرج الأساسي */
--merp-gradient: linear-gradient(135deg, #17a2b8 0%, #2563eb 100%);

/* التدرج عند التحويم */
--merp-gradient-hover: linear-gradient(135deg, #1493a6 0%, #1d4fd7 100%);

/* التدرج الخفيف */
--merp-gradient-light: linear-gradient(135deg, rgba(23, 162, 184, 0.1) 0%, rgba(37, 99, 235, 0.1) 100%);

/* التدرج النابض بالحياة */
--merp-gradient-vibrant: linear-gradient(135deg, #17a2b8 0%, #2563eb 50%, #8b5cf6 100%);
```

### الألوان المحايدة | Neutral Colors

```css
--merp-dark: #0f1f2e;         /* الخلفيات الداكنة */
--merp-light: #f8fafc;        /* الخلفيات الفاتحة */
--merp-light-gray: #f1f5f9;   /* الخلفيات الثانوية */
--merp-gray: #94a3b8;         /* النصوص الثانوية */
--merp-dark-gray: #475569;    /* النصوص العادية */
```

### الألوان الدلالية | Semantic Colors

```css
--merp-success: #10b981;      /* النجاح */
--merp-warning: #f59e0b;      /* التحذير */
--merp-danger: #ef4444;       /* الخطأ */
--merp-info: #3b82f6;         /* المعلومات */
```

---

## 🖼️ الظلال | Shadows

```css
--shadow-sm: 0 2px 8px rgba(30, 58, 95, 0.08);
--shadow-md: 0 4px 16px rgba(30, 58, 95, 0.12);
--shadow-lg: 0 8px 32px rgba(30, 58, 95, 0.16);
--shadow-xl: 0 12px 48px rgba(30, 58, 95, 0.2);
--shadow-gradient: 0 8px 32px rgba(23, 162, 184, 0.3);
```

---

## 📐 نصف القطر | Border Radius

```css
--radius-sm: 8px;
--radius-md: 12px;
--radius-lg: 16px;
--radius-xl: 24px;
--radius-full: 9999px;
```

---

## 🎯 المكونات | Components

### 1. الأزرار | Buttons

#### الزر الأساسي | Primary Button

```html
<button class="btn-merp">
    <span>انقر هنا</span>
</button>
```

**المزايا:**
- تدرج لوني جذاب
- تأثير تحويم سلس
- ظل ديناميكي
- انتقال ناعم

#### الزر المحدد | Outline Button

```html
<button class="btn-merp-outline">
    محدد
</button>
```

#### الزر الخفيف | Light Button

```html
<button class="btn-merp-light">
    خفيف
</button>
```

---

### 2. البطاقات | Cards

#### بطاقة أساسية | Basic Card

```html
<div class="card-merp">
    <!-- المحتوى هنا -->
</div>
```

**المزايا:**
- خط علوي متدرج
- ظل ناعم
- تأثير رفع عند التحويم

#### بطاقة متدرجة | Gradient Card

```html
<div class="card-merp-gradient">
    <!-- المحتوى هنا -->
</div>
```

#### بطاقة الإحصائيات | Stats Card

```html
<div class="stat-card-modern">
    <div class="stat-icon-modern">
        <i class="bi bi-people"></i>
    </div>
    <h3 class="stat-value">1,234</h3>
    <p class="stat-label">المستخدمون</p>
</div>
```

#### بطاقة البرنامج | Module Card

```html
<div class="module-card-modern">
    <div class="module-icon-modern">
        <i class="bi bi-people-fill"></i>
    </div>
    <h4 class="module-title">الموارد البشرية</h4>
    <p class="module-description">إدارة كاملة للموظفين</p>
</div>
```

---

### 3. القائمة الجانبية | Sidebar

#### العلامة التجارية | Brand

```html
<div class="sidebar-brand-modern">
    <div class="brand-logo-container">
        <div class="brand-icon-modern">
            <div class="brand-icon-grid">
                <div class="brand-icon-grid-item"></div>
                <div class="brand-icon-grid-item"></div>
                <div class="brand-icon-grid-item"></div>
                <div class="brand-icon-grid-item"></div>
            </div>
        </div>
        <span class="brand-text">MERP</span>
    </div>
    <p class="brand-tagline">منصة إدارة الأعمال المتكاملة</p>
</div>
```

#### عناصر القائمة | Menu Items

```html
<a href="#" class="nav-link-modern active">
    <i class="bi bi-speedometer2"></i>
    <span>لوحة التحكم</span>
</a>
```

**المزايا:**
- خط جانبي متدرج عند التنشيط
- تأثير انزلاق عند التحويم
- أيقونات واضحة وكبيرة

---

### 4. شريط التنقل العلوي | Top Navbar

```html
<div class="top-navbar-modern">
    <h1 class="page-title-modern">لوحة التحكم</h1>
    <div class="navbar-actions">
        <button class="action-btn">
            <i class="bi bi-bell"></i>
        </button>
        <div class="user-profile-modern">
            <div class="user-avatar-modern">م.أ</div>
            <div class="user-info">
                <div class="user-name">محمد أحمد</div>
                <div class="user-role">مدير</div>
            </div>
        </div>
    </div>
</div>
```

---

### 5. النماذج | Forms

```html
<div class="form-modern">
    <div class="form-group-modern">
        <label class="form-label-modern">الاسم</label>
        <input type="text" class="form-control-modern" placeholder="أدخل الاسم">
    </div>
</div>
```

---

### 6. الجداول | Tables

```html
<div class="table-modern">
    <table class="table">
        <thead>
            <tr>
                <th>العمود 1</th>
                <th>العمود 2</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>البيانات 1</td>
                <td>البيانات 2</td>
            </tr>
        </tbody>
    </table>
</div>
```

---

### 7. التنبيهات | Alerts

```html
<!-- تنبيه النجاح -->
<div class="alert-modern alert-success-modern">
    <i class="bi bi-check-circle"></i>
    تمت العملية بنجاح
</div>

<!-- تنبيه المعلومات -->
<div class="alert-modern alert-info-modern">
    <i class="bi bi-info-circle"></i>
    معلومة مهمة
</div>

<!-- تنبيه التحذير -->
<div class="alert-modern alert-warning-modern">
    <i class="bi bi-exclamation-triangle"></i>
    انتبه من فضلك
</div>

<!-- تنبيه الخطأ -->
<div class="alert-modern alert-danger-modern">
    <i class="bi bi-x-circle"></i>
    حدث خطأ
</div>
```

---

## 🎭 الرسوم المتحركة | Animations

### الحركات الأساسية

```css
/* التعويم */
@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

/* النبض الناعم */
@keyframes pulse-soft {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.8; transform: scale(1.05); }
}

/* تحريك التدرج */
@keyframes gradient-shift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}
```

### استخدام الحركات

```html
<div class="floating">عنصر عائم</div>
<div class="pulse-soft">عنصر نابض</div>
```

---

## 📱 شاشة التحميل | Loading Screen

تم تصميم شاشة تحميل احترافية مع:

- ✅ شعار متحرك مع شبكة 2×2
- ✅ حلقات دورية متعددة
- ✅ نقاط تحميل متحركة
- ✅ تدرجات وألوان من الهوية
- ✅ نصوص ثنائية اللغة (عربي/إنجليزي)
- ✅ خلفية منقوشة متحركة
- ✅ عناصر هندسية عائمة

---

## 🎨 الأدوات المساعدة | Utilities

### النصوص المتدرجة | Gradient Text

```html
<h1 class="gradient-text">عنوان متدرج</h1>
```

### التأثير الزجاجي | Glass Effect

```html
<div class="glass-effect">محتوى بتأثير زجاجي</div>
```

### الحدود المتدرجة | Gradient Border

```html
<div class="gradient-border">عنصر بحدود متدرجة</div>
```

---

## 📐 المبادئ التوجيهية | Guidelines

### 1. التسلسل البصري

- استخدم `--merp-navy` للعناوين الرئيسية
- استخدم `--merp-teal` للعناصر التفاعلية
- استخدم `--merp-blue` للتأكيدات الثانوية

### 2. التباعد | Spacing

- التباعد الأساسي: `20px`, `25px`, `30px`
- الهوامش: مضاعفات 5 (`5px`, `10px`, `15px`, `20px`)
- الحشو: مضاعفات 4 (`12px`, `16px`, `20px`, `24px`)

### 3. الخطوط | Typography

- العائلة: `Cairo, sans-serif`
- الأحجام:
  - عنوان رئيسي: `2.5rem - 4rem`
  - عنوان فرعي: `1.5rem - 2rem`
  - نص عادي: `0.95rem - 1.1rem`
  - نص صغير: `0.75rem - 0.85rem`

### 4. الأوزان | Font Weights

- `300`: خفيف
- `400-500`: عادي
- `600-700`: متوسط
- `800-900`: ثقيل

---

## 🌐 دعم اللغات | Multilingual Support

النظام يدعم بالكامل:
- ✅ العربية (RTL)
- ✅ الإنجليزية (LTR)

مع تحويل تلقائي لـ:
- الاتجاهات
- الهوامش والحشوات
- محاذاة النصوص
- موضع العناصر

---

## 📦 الملفات | Files Structure

```
public/
├── css/
│   ├── merp-brand.css       # نظام الألوان والأنماط الأساسية
│   ├── merp-modern.css      # المكونات الحديثة والمتقدمة
│   └── scrollbar.css        # أنماط شريط التمرير
├── js/
│   └── merp-loader.js       # شاشة التحميل
└── images/
    └── merp-logo.png        # الشعار الرسمي
```

---

## 🎯 أفضل الممارسات | Best Practices

1. **الاتساق**: استخدم المتغيرات CSS دائماً
2. **الأداء**: استخدم `will-change` للعناصر المتحركة
3. **الوصولية**: احرص على التباين الكافي للنصوص
4. **الاستجابة**: اختبر على جميع أحجام الشاشات
5. **التحميل**: استخدم شاشة التحميل للعمليات الطويلة

---

## 🚀 التطبيق | Implementation

### في Blade Templates

```blade
{{-- استخدام الألوان --}}
<div style="background: var(--merp-gradient);">

{{-- استخدام المكونات --}}
<button class="btn-merp">{{ __('app.submit') }}</button>

{{-- استخدام البطاقات --}}
<div class="card-merp-gradient">
    <h3 class="text-merp-navy">{{ $title }}</h3>
</div>
```

---

## 📞 الدعم | Support

للأسئلة أو الاقتراحات حول نظام التصميم، يرجى التواصل مع فريق التطوير.

---

**آخر تحديث:** ديسمبر 2024
**الإصدار:** 2.0
**الحالة:** ✅ جاهز للإنتاج

---

## 🎨 معرض الأمثلة | Examples Gallery

### مثال 1: صفحة Dashboard

```html
<div class="row g-4">
    <div class="col-md-3">
        <div class="stat-card-modern">
            <div class="stat-icon-modern" style="color: var(--merp-teal);">
                <i class="bi bi-people"></i>
            </div>
            <h3 class="stat-value">1,234</h3>
            <p class="stat-label">المستخدمون</p>
        </div>
    </div>
</div>
```

### مثال 2: قائمة الـ Launcher

```html
<div class="launcher-container">
    <div class="logo-circle">
        <div class="logo-inner">
            <div class="logo-grid">
                <div class="logo-grid-item"></div>
                <div class="logo-grid-item"></div>
                <div class="logo-grid-item"></div>
                <div class="logo-grid-item"></div>
            </div>
        </div>
    </div>
</div>
```

---

**نظام MERP - تطوير مستمر نحو التميز** 🚀




