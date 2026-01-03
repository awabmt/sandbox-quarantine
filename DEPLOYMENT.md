# دليل رفع المشروع على الاستضافة

## متطلبات الاستضافة

1. **PHP**: 8.1 أو أحدث
2. **MySQL/MariaDB**: 5.7 أو أحدث
3. **Composer**: أحدث إصدار
4. **Git**: للتنزيل من GitHub
5. **SSL Certificate**: للأمان (HTTPS)

## خطوات الرفع على الاستضافة

### 1. رفع الملفات من GitHub

```bash
# على الخادم، قم بتنزيل المشروع
cd /path/to/your/web/directory
git clone https://github.com/merpsystem/merpsystem.git .

# أو إذا كان المشروع موجود بالفعل
cd /path/to/your/web/directory
git pull origin main
```

### 2. تثبيت التبعيات

```bash
# تثبيت Composer dependencies
composer install --optimize-autoloader --no-dev

# تثبيت npm dependencies (إن وجدت)
npm install
npm run build
```

### 3. إعداد ملف .env

```bash
# نسخ ملف .env.example إلى .env
cp .env.example .env

# إنشاء مفتاح التطبيق
php artisan key:generate
```

### 4. تعديل ملف .env

عدّل الملف `.env` وأضف معلومات قاعدة البيانات والاستضافة:

```env
APP_NAME="MERp System"
APP_ENV=production
APP_KEY=base64:YOUR_GENERATED_KEY
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

### 5. إعداد قاعدة البيانات

```bash
# تشغيل الميجرات
php artisan migrate --force

# إنشاء symbolic link للـ storage
php artisan storage:link
```

### 6. تحسين الأداء

```bash
# تحسين التطبيق للإنتاج
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

### 7. إعداد الصلاحيات

```bash
# التأكد من الصلاحيات الصحيحة
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### 8. إعداد الخادم (Apache/Nginx)

#### Apache (.htaccess موجود في public/.htaccess)

تأكد من أن `DocumentRoot` يشير إلى مجلد `public`:

```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    DocumentRoot /path/to/your/project/public
    
    <Directory /path/to/your/project/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

#### Nginx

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

### 9. إعداد Cron Job

أضف Cron job لتشغيل Laravel Scheduler:

```bash
# تحرير crontab
crontab -e

# أضف السطر التالي (شغّل الأوامر كل دقيقة)
* * * * * cd /path/to/your/project && php artisan schedule:run >> /dev/null 2>&1
```

### 10. إعداد SSL (HTTPS)

استخدم Let's Encrypt للحصول على شهادة SSL مجانية:

```bash
sudo apt-get install certbot python3-certbot-nginx  # لـ Nginx
# أو
sudo apt-get install certbot python3-certbot-apache  # لـ Apache

# الحصول على الشهادة
sudo certbot --nginx -d yourdomain.com
# أو
sudo certbot --apache -d yourdomain.com
```

## بعد الرفع

1. **اختبر التطبيق**: تأكد من أن جميع الصفحات تعمل
2. **تحقق من الأخطاء**: راجع ملفات السجلات في `storage/logs/`
3. **اختبار قاعدة البيانات**: تأكد من أن جميع الجداول موجودة
4. **تحقق من الصلاحيات**: تأكد من أن المستخدمين يمكنهم الوصول

## التحديثات المستقبلية

عند إجراء تغييرات جديدة:

```bash
# على الخادم
cd /path/to/your/project
git pull origin main
composer install --optimize-autoloader --no-dev
php artisan migrate --force
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## ملاحظات مهمة

- **لا ترفع ملف `.env`** إلى GitHub (موجود في .gitignore)
- **احفظ نسخة احتياطية** من قاعدة البيانات قبل التحديث
- **اختبر على بيئة تطوير** قبل الرفع للإنتاج
- **راقب السجلات** للأخطاء

