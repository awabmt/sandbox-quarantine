# 🔧 حل سريع لمشكلة Redirect Loop على Hostinger

## ⚠️ المشكلة
```
ERR_TOO_MANY_REDIRECTS
This page isn't working
merpsyatem.com redirected you too many times.
```

## ✅ الحل السريع - خطوة واحدة

انسخ والصق هذا الأمر **كاملاً** على السيرفر (SSH):

```bash
cd /home/u535041771/domains/merpsyatem.com/merp && \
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
sed -i 's|^APP_URL=.*|APP_URL=https://merpsyatem.com|' .env && \
sed -i 's|^APP_DEBUG=.*|APP_DEBUG=false|' .env && \
if ! grep -q "^SESSION_DOMAIN" .env; then echo "SESSION_DOMAIN=.merpsyatem.com" >> .env; fi && \
if ! grep -q "^SESSION_SECURE_COOKIE" .env; then echo "SESSION_SECURE_COOKIE=true" >> .env; fi && \
cat > ../public_html/index.php << 'INDEXEOF'
<?php
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
define('LARAVEL_START', microtime(true));
if (file_exists($maintenance = __DIR__.'/merp/storage/framework/maintenance.php')) {
    require $maintenance;
}
require __DIR__.'/merp/vendor/autoload.php';
$app = require_once __DIR__.'/merp/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$response = $kernel->handle($request = Request::capture())->send();
$kernel->terminate($request, $response);
INDEXEOF
php artisan optimize:clear && \
php artisan config:cache && \
php artisan route:cache && \
chmod -R 775 storage bootstrap/cache && \
echo "✅ تم الإصلاح! جرب الموقع الآن" && \
curl -I https://merpsyatem.com | head -n 5
```

## 📋 أو استخدام السكريبت

```bash
cd /home/u535041771/domains/merpsyatem.com/merp
chmod +x FIX_HOSTINGER_REDIRECT_LOOP.sh
./FIX_HOSTINGER_REDIRECT_LOOP.sh
```

## 🔍 التحقق من الإصلاح

بعد تنفيذ الأوامر:

1. **افتح الموقع في متصفح Incognito:**
   ```
   https://merpsyatem.com
   ```

2. **تحقق من اللوج:**
   ```bash
   tail -n 50 storage/logs/laravel.log
   ```

3. **اختبر بـ curl:**
   ```bash
   curl -I https://merpsyatem.com
   ```
   يجب أن تحصل على `HTTP/2 200` أو `HTTP/2 302` (وليس loop)

## 🛠️ إذا استمرت المشكلة

### 1. تحقق من Document Root في hPanel:
- **الموقع:** hPanel → Domains → merpsyatem.com
- **Document Root:** يجب أن يكون `public_html` (وليس `public_html/public`)

### 2. تحقق من Force HTTPS:
- في hPanel، تأكد أن **Force HTTPS** غير مفعّل (أو أن الإعدادات لا تتعارض)
- Hostinger أحياناً يضيف redirect في .htaccess تلقائياً

### 3. تحقق من .htaccess:
```bash
cd /home/u535041771/domains/merpsyatem.com/public_html
cat .htaccess
```
يجب ألا يحتوي على قواعد HTTPS redirect مكررة

### 4. تحقق من إعدادات .env:
```bash
cd /home/u535041771/domains/merpsyatem.com/merp
grep -E "APP_URL|APP_ENV|APP_DEBUG|SESSION" .env
```

يجب أن تكون:
```
APP_URL=https://merpsyatem.com
APP_ENV=production
APP_DEBUG=false
SESSION_DOMAIN=.merpsyatem.com
SESSION_SECURE_COOKIE=true
```

## 📝 ملاحظات مهمة

1. **لا تستخدم `HEADER_X_FORWARDED_ALL`** - هذا الثابت غير موجود في Laravel 10
2. **Document Root يجب أن يكون `public_html`** - لأننا عدّلنا `index.php` ليشير لـ `merp/`
3. **نظف الكاش بعد كل تعديل** - `php artisan optimize:clear`

## ✅ بعد الإصلاح

إذا اشتغل الموقع، تأكد من:
- ✅ عملت `git pull` على السيرفر
- ✅ جميع الملفات محدثة
- ✅ قاعدة البيانات متصلة
- ✅ الصلاحيات صحيحة








