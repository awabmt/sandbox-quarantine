# دليل رفع المشروع على الاستضافة

## 📋 متطلبات الاستضافة

### الحد الأدنى من المتطلبات:
- **PHP**: 8.1 أو أحدث
- **Composer**: 2.0 أو أحدث
- **قاعدة البيانات**: PostgreSQL 12+ أو MySQL 8.0+
- **مساحة القرص**: 500 MB على الأقل
- **الذاكرة**: 256 MB على الأقل
- **Apache** مع mod_rewrite أو **Nginx**

### ملحقات PHP المطلوبة:
```
- BCMath
- Ctype
- cURL
- DOM
- Fileinfo
- JSON
- Mbstring
- OpenSSL
- PCRE
- PDO
- PDO_PGSQL (أو PDO_MySQL)
- Tokenizer
- XML
```

---

## 🚀 خطوات الرفع على الاستضافة

### 1. تحضير الملفات محلياً

#### أ. تنظيف الملفات المؤقتة:
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan optimize:clear
```

#### ب. بناء الأصول (Assets):
```bash
npm install
npm run build
```

#### ج. التأكد من تحديث Composer:
```bash
composer install --no-dev --optimize-autoloader
```

---

### 2. رفع الملفات إلى الاستضافة

#### الملفات التي يجب رفعها:
```
✅ app/
✅ bootstrap/
✅ config/
✅ database/
✅ public/
✅ resources/
✅ routes/
✅ storage/
✅ vendor/
✅ artisan
✅ composer.json
✅ composer.lock
✅ package.json
✅ .htaccess (في الجذر)
✅ .htaccess (في public/)
```

#### الملفات التي يجب عدم رفعها:
```
❌ .env
❌ .env.backup
❌ node_modules/
❌ .git/
❌ .vscode/
❌ .idea/
❌ tests/
❌ storage/logs/*.log
❌ storage/framework/cache/*
❌ storage/framework/sessions/*
❌ storage/framework/views/*
```

---

### 3. إعدادات الاستضافة

#### أ. إعداد قاعدة البيانات:
1. إنشاء قاعدة بيانات جديدة
2. إنشاء مستخدم قاعدة بيانات
3. منح الصلاحيات الكاملة للمستخدم

#### ب. إعداد ملف `.env` على الاستضافة:
```env
APP_NAME="MERP"
APP_ENV=production
APP_KEY=base64:YOUR_GENERATED_KEY
APP_DEBUG=false
APP_URL=https://yourdomain.com

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

ZATCA_ENABLED=false
ZATCA_ENVIRONMENT=sandbox
```

#### ج. توليد مفتاح التطبيق:
```bash
php artisan key:generate
```

---

### 4. إعدادات المجلدات والصلاحيات

#### أ. صلاحيات المجلدات:
```bash
# على الاستضافة (SSH)
chmod -R 755 storage
chmod -R 755 bootstrap/cache
chmod -R 755 public
```

#### ب. إنشاء رابط رمزي للتخزين:
```bash
php artisan storage:link
```

---

### 5. تشغيل Migrations

```bash
php artisan migrate --force
```

**ملاحظة**: استخدم `--force` في بيئة الإنتاج لتجنب التأكيدات التفاعلية.

---

### 6. تحسين الأداء

#### أ. تحسين التطبيق:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

#### ب. تحسين Autoloader:
```bash
composer dump-autoload --optimize --classmap-authoritative
```

---

### 7. إعدادات Apache (.htaccess)

#### في الجذر (إذا كان public ليس هو الجذر):
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

#### في public/.htaccess (يجب أن يكون موجوداً بالفعل):
```apache
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
```

---

### 8. إعدادات Nginx

إذا كنت تستخدم Nginx، أضف هذا الإعداد:

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /path/to/your/project/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

---

### 9. التحقق من الإعدادات

#### أ. التحقق من الصلاحيات:
```bash
ls -la storage
ls -la bootstrap/cache
```

#### ب. اختبار الاتصال بقاعدة البيانات:
```bash
php artisan tinker
>>> DB::connection()->getPdo();
```

#### ج. التحقق من التطبيق:
- افتح المتصفح وانتقل إلى: `https://yourdomain.com`
- تأكد من أن الصفحة الرئيسية تظهر بشكل صحيح
- جرب تسجيل الدخول

---

## 🔒 الأمان

### 1. إعدادات الأمان الأساسية:
- ✅ `APP_DEBUG=false` في `.env`
- ✅ `APP_ENV=production` في `.env`
- ✅ تأكد من أن `.env` غير قابل للوصول من المتصفح
- ✅ تأكد من أن `storage/` و `bootstrap/cache/` لديهم صلاحيات صحيحة

### 2. حماية الملفات الحساسة:
تأكد من أن `.htaccess` يمنع الوصول إلى:
- `.env`
- `composer.json`
- `package.json`
- `.git/`

---

## 📦 تحديث المشروع لاحقاً

### عند تحديث المشروع:
```bash
# 1. سحب التحديثات
git pull origin main

# 2. تحديث Composer
composer install --no-dev --optimize-autoloader

# 3. بناء الأصول
npm install
npm run build

# 4. تشغيل Migrations
php artisan migrate --force

# 5. تنظيف الكاش
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# 6. إعادة تحسين التطبيق
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 🐛 حل المشاكل الشائعة

### 1. خطأ 500 Internal Server Error:
- تحقق من صلاحيات المجلدات
- تحقق من ملف `.env`
- تحقق من سجلات الأخطاء: `storage/logs/laravel.log`

### 2. خطأ "No application encryption key":
```bash
php artisan key:generate
```

### 3. خطأ في قاعدة البيانات:
- تحقق من بيانات الاتصال في `.env`
- تأكد من أن قاعدة البيانات موجودة
- تأكد من صلاحيات المستخدم

### 4. الصور/الملفات لا تظهر:
```bash
php artisan storage:link
```

### 5. CSS/JS لا يعمل:
- تأكد من بناء الأصول: `npm run build`
- تحقق من أن `public/build/` موجود

---

## 📞 الدعم

إذا واجهت أي مشاكل، تحقق من:
- سجلات Laravel: `storage/logs/laravel.log`
- سجلات الخادم (Apache/Nginx)
- إعدادات PHP: `phpinfo()`

---

## ✅ قائمة التحقق النهائية

- [ ] تم رفع جميع الملفات المطلوبة
- [ ] تم إنشاء ملف `.env` وإعداده
- [ ] تم توليد `APP_KEY`
- [ ] تم إعداد قاعدة البيانات
- [ ] تم تشغيل Migrations
- [ ] تم تعيين صلاحيات المجلدات
- [ ] تم إنشاء رابط التخزين
- [ ] تم بناء الأصول (Assets)
- [ ] تم تحسين التطبيق
- [ ] تم اختبار الموقع
- [ ] تم تعطيل `APP_DEBUG`
- [ ] تم التحقق من الأمان

---

**تاريخ الإنشاء**: {{ date('Y-m-d') }}
**الإصدار**: 1.0


