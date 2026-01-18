#!/bin/bash
# إصلاح نهائي لمشاكل الاستضافة - Hostinger

echo "=== إصلاح نهائي للاستضافة ==="

cd /home/u535041771/domains/merpsyatem.com || exit

# 1. إصلاح TrustProxies - التأكد من الصيغة الصحيحة
echo "1. إصلاح TrustProxies..."
cat > merp/app/Http/Middleware/TrustProxies.php << 'TRUSTPROXIES_EOF'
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
TRUSTPROXIES_EOF

# 2. إصلاح public_html/index.php ليشير لمجلد merp
echo "2. إصلاح index.php في public_html..."
if [ -f public_html/index.php ]; then
    sed -i 's|__DIR__\.'\''/\.\./storage|__DIR__'\''/merp/storage|g' public_html/index.php
    sed -i 's|__DIR__\.'\''/\.\./vendor|__DIR__'\''/merp/vendor|g' public_html/index.php
    sed -i 's|__DIR__\.'\''/\.\./bootstrap|__DIR__'\''/merp/bootstrap|g' public_html/index.php
    echo "✓ تم تحديث المسارات في index.php"
fi

# 3. التأكد من وجود .htaccess الصحيح
echo "3. التحقق من .htaccess..."
if [ ! -f public_html/.htaccess ]; then
    cat > public_html/.htaccess << 'HTACCESS_EOF'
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
HTACCESS_EOF
    echo "✓ تم إنشاء .htaccess"
fi

# 4. تحديث .env
echo "4. تحديث .env..."
cd merp
sed -i 's|^APP_URL=.*|APP_URL=https://merpsyatem.com|' .env
sed -i 's|^APP_DEBUG=.*|APP_DEBUG=false|' .env
sed -i 's|^APP_ENV=.*|APP_ENV=production|' .env

# إضافة إعدادات Session إذا لم تكن موجودة
if ! grep -q "^SESSION_DOMAIN" .env; then
    echo "SESSION_DOMAIN=.merpsyatem.com" >> .env
fi
if ! grep -q "^SESSION_SECURE_COOKIE" .env; then
    echo "SESSION_SECURE_COOKIE=true" >> .env
fi
if ! grep -q "^SESSION_SAME_SITE" .env; then
    echo "SESSION_SAME_SITE=lax" >> .env
fi

# 5. تنظيف جميع الـ caches
echo "5. تنظيف الـ cache..."
php artisan optimize:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
rm -f storage/framework/sessions/*

# 6. إعادة بناء الـ caches
echo "6. إعادة بناء الـ cache..."
php artisan config:cache
php artisan route:cache || true
php artisan view:cache || true

# 7. إعداد الصلاحيات
echo "7. إعداد الصلاحيات..."
chmod -R 775 storage bootstrap/cache
chown -R u535041771:o1008387907 storage bootstrap/cache 2>/dev/null || true

echo ""
echo "=== تم الإصلاح! ==="
echo ""
echo "التحقق من الإعدادات:"
echo "-------------------"
grep -E "APP_URL|APP_ENV|APP_DEBUG|SESSION_DOMAIN" .env | head -5
echo ""
echo "اختبر الموقع الآن:"
echo "curl -I https://merpsyatem.com | head -n 10"









