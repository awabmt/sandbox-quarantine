#!/bin/bash
# إصلاح نهائي لمشكلة Redirect Loop على Hostinger

set -e

echo "=========================================="
echo "  إصلاح Redirect Loop - Hostinger"
echo "=========================================="
echo ""

# الانتقال لمجلد المشروع
PROJECT_DIR="/home/u535041771/domains/merpsyatem.com/merp"
PUBLIC_HTML="/home/u535041771/domains/merpsyatem.com/public_html"

cd "$PROJECT_DIR" || { echo "❌ فشل الانتقال للمجلد: $PROJECT_DIR"; exit 1; }

echo "✓ تم الانتقال للمجلد: $(pwd)"
echo ""

# ========================================
# 1. إصلاح TrustProxies.php
# ========================================
echo "1️⃣  إصلاح TrustProxies.php..."

cat > app/Http/Middleware/TrustProxies.php << 'EOF'
<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Illuminate\Http\Request;

class TrustProxies extends Middleware
{
    /**
     * The trusted proxies for this application.
     *
     * @var array<int, string>|string|null
     */
    protected $proxies = '*'; // Trust all proxies in production

    /**
     * The headers that should be used to detect proxies.
     *
     * @var int
     */
    protected $headers =
        Request::HEADER_X_FORWARDED_FOR |
        Request::HEADER_X_FORWARDED_HOST |
        Request::HEADER_X_FORWARDED_PORT |
        Request::HEADER_X_FORWARDED_PROTO |
        Request::HEADER_X_FORWARDED_AWS_ELB;
}
EOF

echo "   ✓ تم إصلاح TrustProxies.php"
echo ""

# ========================================
# 2. إصلاح .env
# ========================================
echo "2️⃣  تحديث إعدادات .env..."

# تحديث APP_URL
sed -i 's|^APP_URL=.*|APP_URL=https://merpsyatem.com|' .env

# تحديث APP_ENV و APP_DEBUG
sed -i 's|^APP_ENV=.*|APP_ENV=production|' .env
sed -i 's|^APP_DEBUG=.*|APP_DEBUG=false|' .env

# إضافة/تحديث إعدادات Session
if ! grep -q "^SESSION_DOMAIN" .env; then
    echo "SESSION_DOMAIN=.merpsyatem.com" >> .env
else
    sed -i 's|^SESSION_DOMAIN=.*|SESSION_DOMAIN=.merpsyatem.com|' .env
fi

if ! grep -q "^SESSION_SECURE_COOKIE" .env; then
    echo "SESSION_SECURE_COOKIE=true" >> .env
else
    sed -i 's|^SESSION_SECURE_COOKIE=.*|SESSION_SECURE_COOKIE=true|' .env
fi

if ! grep -q "^SESSION_SAME_SITE" .env; then
    echo "SESSION_SAME_SITE=lax" >> .env
else
    sed -i 's|^SESSION_SAME_SITE=.*|SESSION_SAME_SITE=lax|' .env
fi

echo "   ✓ تم تحديث .env"
echo ""

# ========================================
# 3. إصلاح public_html/index.php
# ========================================
echo "3️⃣  إصلاح public_html/index.php..."

if [ -f "$PUBLIC_HTML/index.php" ]; then
    # نسخ index.php من public إلى public_html مع تعديل المسارات
    cat > "$PUBLIC_HTML/index.php" << 'INDEXEOF'
<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| Check If The Application Is Under Maintenance
|--------------------------------------------------------------------------
*/

if (file_exists($maintenance = __DIR__.'/merp/storage/framework/maintenance.php')) {
    require $maintenance;
}

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
*/

require __DIR__.'/merp/vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| Run The Application
|--------------------------------------------------------------------------
*/

$app = require_once __DIR__.'/merp/bootstrap/app.php';

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
INDEXEOF
    echo "   ✓ تم إصلاح public_html/index.php"
else
    echo "   ⚠ ملف public_html/index.php غير موجود - سيتم إنشاؤه"
    cat > "$PUBLIC_HTML/index.php" << 'INDEXEOF'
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

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
INDEXEOF
    echo "   ✓ تم إنشاء public_html/index.php"
fi
echo ""

# ========================================
# 4. التأكد من .htaccess في public_html
# ========================================
echo "4️⃣  التحقق من .htaccess..."

if [ ! -f "$PUBLIC_HTML/.htaccess" ]; then
    cat > "$PUBLIC_HTML/.htaccess" << 'HTACCESSEOF'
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
HTACCESSEOF
    echo "   ✓ تم إنشاء .htaccess"
else
    echo "   ✓ ملف .htaccess موجود"
fi
echo ""

# ========================================
# 5. تنظيف جميع الـ Caches
# ========================================
echo "5️⃣  تنظيف جميع الـ Caches..."

php artisan optimize:clear 2>/dev/null || echo "   ⚠ تعذر تنفيذ optimize:clear"
php artisan config:clear 2>/dev/null || echo "   ⚠ تعذر تنفيذ config:clear"
php artisan route:clear 2>/dev/null || echo "   ⚠ تعذر تنفيذ route:clear"
php artisan view:clear 2>/dev/null || echo "   ⚠ تعذر تنفيذ view:clear"
php artisan cache:clear 2>/dev/null || echo "   ⚠ تعذر تنفيذ cache:clear"

# حذف جلسات قديمة
rm -f storage/framework/sessions/* 2>/dev/null || true

echo "   ✓ تم تنظيف الـ Caches"
echo ""

# ========================================
# 6. إعادة بناء الـ Caches
# ========================================
echo "6️⃣  إعادة بناء الـ Caches..."

php artisan config:cache 2>/dev/null || echo "   ⚠ تعذر تنفيذ config:cache"
php artisan route:cache 2>/dev/null || echo "   ⚠ تعذر تنفيذ route:cache"
php artisan view:cache 2>/dev/null || echo "   ⚠ تعذر تنفيذ view:cache"

echo "   ✓ تم إعادة بناء الـ Caches"
echo ""

# ========================================
# 7. إعداد الصلاحيات
# ========================================
echo "7️⃣  إعداد الصلاحيات..."

chmod -R 775 storage bootstrap/cache 2>/dev/null || true
chown -R u535041771:o1008387907 storage bootstrap/cache 2>/dev/null || true

echo "   ✓ تم إعداد الصلاحيات"
echo ""

# ========================================
# 8. عرض ملخص الإعدادات
# ========================================
echo "=========================================="
echo "  ✅ تم الإصلاح بنجاح!"
echo "=========================================="
echo ""
echo "📋 ملخص الإعدادات:"
echo "-------------------"
echo ""
echo "APP_URL:"
grep "^APP_URL" .env || echo "  ⚠ غير موجود"
echo ""
echo "APP_ENV:"
grep "^APP_ENV" .env || echo "  ⚠ غير موجود"
echo ""
echo "APP_DEBUG:"
grep "^APP_DEBUG" .env || echo "  ⚠ غير موجود"
echo ""
echo "SESSION_DOMAIN:"
grep "^SESSION_DOMAIN" .env || echo "  ⚠ غير موجود"
echo ""
echo "TrustProxies proxies:"
grep "protected \$proxies" app/Http/Middleware/TrustProxies.php || echo "  ⚠ غير موجود"
echo ""
echo "=========================================="
echo ""
echo "🧪 اختبار الموقع:"
echo "curl -I https://merpsyatem.com | head -n 10"
echo ""
echo "إذا استمرت المشكلة، تأكد من:"
echo "1. Document Root في hPanel يشير إلى: public_html"
echo "2. لا يوجد إعدادات Force HTTPS في hPanel تسبب loop"
echo ""








