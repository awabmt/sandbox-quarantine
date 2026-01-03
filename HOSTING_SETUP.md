# إعداد المشروع على الاستضافة (Hostinger)

## ⚠️ مشكلة حلقة التحويل (Redirect Loop) - الحل السريع

إذا كنت تواجه حلقة تحويل (HTTP 302 redirect loop):

```bash
cd /home/u535041771/domains/merpsyatem.com/merp
chmod +x FIX_REDIRECT_LOOP.sh
./FIX_REDIRECT_LOOP.sh
```

أو نفذ الأوامر يدوياً:

```bash
cd /home/u535041771/domains/merpsyatem.com/merp

# 1. تصحيح APP_URL
sed -i 's|^APP_URL=.*|APP_URL=https://merpsyatem.com|' .env

# 2. إصلاح TrustProxies
sed -i "s/protected \$proxies;/protected \$proxies = '*';/" app/Http/Middleware/TrustProxies.php

# 3. تنظيف cache
php artisan optimize:clear
php artisan config:cache
php artisan route:cache

# 4. اختبار
curl -I https://merpsyatem.com
```

## المشاكل الشائعة وحلولها

### 1. حلقة التحويل (Redirect Loop)

**الحل:**

```bash
# على الخادم، عدّل ملف TrustProxies
cd /home/u535041771/domains/merpsyatem.com/merp
nano app/Http/Middleware/TrustProxies.php
```

غيّر السطر:
```php
protected $proxies;
```
إلى:
```php
protected $proxies = '*'; // Trust all proxies in production
```

ثم:
```bash
php artisan config:clear
php artisan cache:clear
php artisan optimize:clear
```

### 2. Document Root يجب أن يشير إلى مجلد `public`

**في cPanel:**
1. اذهب إلى **Subdomains** أو **Addon Domains**
2. غيّر **Document Root** إلى: `/home/u535041771/domains/merpsyatem.com/public_html/public`
3. أو أنشئ symbolic link:
```bash
cd /home/u535041771/domains/merpsyatem.com
rm -rf public_html
ln -s merp/public public_html
```

### 3. إعداد ملف .env للاستضافة

```bash
cd /home/u535041771/domains/merpsyatem.com/merp
nano .env
```

تأكد من:
```env
APP_NAME="MERp System"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://merpsyatem.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password

SESSION_DOMAIN=.merpsyatem.com
SESSION_DRIVER=database
```

### 4. الأوامر الكاملة للإعداد

```bash
# الانتقال للمجلد
cd /home/u535041771/domains/merpsyatem.com/merp

# إعداد .env
cp .env.example .env
nano .env  # عدّل المعلومات

# تثبيت التبعيات
composer install --no-dev --optimize-autoloader

# إنشاء مفتاح التطبيق
php artisan key:generate

# تشغيل الميجرات
php artisan migrate --force

# إنشاء symbolic link للـ storage
php artisan storage:link

# إعداد الصلاحيات
chmod -R 775 storage bootstrap/cache
chown -R u535041771:o1008387907 storage bootstrap/cache

# تحسين الأداء
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 5. إصلاح TrustProxies

```bash
cd /home/u535041771/domains/merpsyatem.com/merp
cat > app/Http/Middleware/TrustProxies.php << 'EOF'
<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Illuminate\Http\Request;

class TrustProxies extends Middleware
{
    protected $proxies = '*';

    protected $headers =
        Request::HEADER_X_FORWARDED_FOR |
        Request::HEADER_X_FORWARDED_HOST |
        Request::HEADER_X_FORWARDED_PORT |
        Request::HEADER_X_FORWARDED_PROTO |
        Request::HEADER_X_FORWARDED_AWS_ELB;
}
EOF

php artisan config:clear
php artisan cache:clear
php artisan optimize:clear
```

### 6. التحقق من .htaccess

تأكد من وجود ملف `.htaccess` في `public/.htaccess`:

```bash
ls -la public/.htaccess
```

إذا لم يكن موجوداً:
```bash
cat > public/.htaccess << 'EOF'
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
EOF
```

### 7. اختبار الموقع

```bash
# اختبار الوصول
curl -I https://merpsyatem.com

# يجب أن تحصل على HTTP 200 وليس 302
```

## الأوامر السريعة (Copy & Paste)

```bash
cd /home/u535041771/domains/merpsyatem.com/merp && \
sed -i "s/protected \$proxies;/protected \$proxies = '*';/" app/Http/Middleware/TrustProxies.php && \
php artisan optimize:clear && \
php artisan config:cache && \
php artisan route:cache && \
chmod -R 775 storage bootstrap/cache
```

## استكشاف الأخطاء

إذا استمرت المشكلة:

```bash
# تفعيل وضع التطوير مؤقتاً
sed -i 's/APP_DEBUG=false/APP_DEBUG=true/' .env
php artisan config:clear

# تحقق من السجلات
tail -f storage/logs/laravel.log

# اختبر الوصول
curl -v https://merpsyatem.com 2>&1 | grep -i "location\|302\|200"
```

