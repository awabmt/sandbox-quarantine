# أوامر إصلاح المشاكل على السيرفر - نسخ ولصق مباشرة

## 🚀 الحل السريع (انسخ والصق كاملاً)

```bash
cd /home/u535041771/domains/merpsyatem.com && \
cat > merp/app/Http/Middleware/TrustProxies.php << 'EOF'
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
cd merp && \
sed -i 's|^APP_URL=.*|APP_URL=https://merpsyatem.com|' .env && \
sed -i 's|^APP_DEBUG=.*|APP_DEBUG=false|' .env && \
sed -i 's|^APP_ENV=.*|APP_ENV=production|' .env && \
if ! grep -q "^SESSION_DOMAIN" .env; then echo "SESSION_DOMAIN=.merpsyatem.com" >> .env; fi && \
php artisan optimize:clear && \
php artisan config:cache && \
php artisan route:cache && \
chmod -R 775 storage bootstrap/cache && \
echo "✅ تم الإصلاح!" && \
curl -I https://merpsyatem.com | head -n 10
```

## 📝 خطوة بخطوة (إذا الأوامر أعلاه لم تعمل)

### 1. إصلاح TrustProxies

```bash
cd /home/u535041771/domains/merpsyatem.com/merp
nano app/Http/Middleware/TrustProxies.php
```

**اكتب/عدّل الملف بالكامل:**

```php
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
```

**احفظ: Ctrl+O, Enter, Ctrl+X**

### 2. إصلاح public_html/index.php

```bash
cd /home/u535041771/domains/merpsyatem.com/public_html
nano index.php
```

**تأكد أن المسارات تشير لـ merp:**

```php
require __DIR__.'/merp/vendor/autoload.php';
$app = require_once __DIR__.'/merp/bootstrap/app.php';
```

**والـ maintenance:**

```php
if (file_exists($maintenance = __DIR__.'/merp/storage/framework/maintenance.php')) {
```

### 3. تحديث .env

```bash
cd /home/u535041771/domains/merpsyatem.com/merp
nano .env
```

**تأكد من هذه القيم:**

```env
APP_NAME="MERp System"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://merpsyatem.com
SESSION_DOMAIN=.merpsyatem.com
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=lax
```

### 4. تنظيف Cache

```bash
cd /home/u535041771/domains/merpsyatem.com/merp
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 5. اختبار

```bash
curl -I https://merpsyatem.com
```

**يجب أن تحصل على HTTP 200 أو 302 للصفحة الرئيسية (وليس redirect loop)**

## ⚠️ إذا استمرت المشكلة

### تحقق من Document Root

في hPanel:
- Domains → merpsyatem.com → Document Root
- يجب أن يكون: `public_html` (وليس `public_html/merp/public`)

### تحقق من اللوج

```bash
cd /home/u535041771/domains/merpsyatem.com/merp
tail -n 100 storage/logs/laravel.log
```

## 🔧 مشاكل شائعة

### "Could not open input file: artisan"
**الحل:** تأكد أنك داخل مجلد المشروع:
```bash
cd /home/u535041771/domains/merpsyatem.com/merp
pwd  # يجب أن يظهر: .../merp
```

### "Permission denied"
**الحل:**
```bash
chmod -R 775 storage bootstrap/cache
```

### Redirect Loop مستمر
**الحل:** تأكد من TrustProxies و public_html/index.php (الخطوات 1 و 2 أعلاه)









