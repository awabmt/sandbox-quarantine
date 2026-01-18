# 🚀 دليل البدء السريع - MERP

## تشغيل السيرفر

```bash
cd C:\xampp\htdocs\merp
php artisan serve
```

## الوصول للتطبيق

### ✅ المنفذ الصحيح: `8000`
- ✅ `http://127.0.0.1:8000/` - الصفحة الرئيسية
- ✅ `http://127.0.0.1:8000/test` - مسار الاختبار
- ✅ `http://127.0.0.1:8000/login` - تسجيل الدخول

### ❌ المنفذ الخطأ: `800`
- ❌ `http://127.0.0.1:800/` - لن يعمل!

## حل المشاكل الشائعة

### 1. ERR_CONNECTION_REFUSED
**السبب:** السيرفر متوقف أو المنفذ خاطئ

**الحل:**
```bash
# تأكد من أن السيرفر يعمل
php artisan serve

# تأكد من استخدام المنفذ 8000 وليس 800
```

### 2. ERR_TOO_MANY_REDIRECTS
**السبب:** مشكلة في الـ routes أو middleware

**الحل:**
```bash
# امسح الـ caches
php artisan route:clear
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# امسح cookies المتصفح
# أو استخدم نافذة Incognito/Private
```

### 3. Database Error
**السبب:** جدول غير موجود في قاعدة البيانات

**الحل:**
```bash
# شغّل الـ migrations
php artisan migrate

# أو أنشئ الجداول المطلوبة يدوياً
```

## التحقق من حالة السيرفر

```bash
# في Windows PowerShell
netstat -ano | findstr :8000

# إذا ظهر LISTENING، السيرفر يعمل ✅
```

## نصائح مهمة

1. ✅ استخدم دائماً المنفذ `8000` مع `php artisan serve`
2. ✅ امسح cookies إذا واجهت مشاكل في إعادة التوجيه
3. ✅ استخدم نافذة Incognito/Private للاختبار
4. ✅ تحقق من الـ logs في `storage/logs/laravel.log`


