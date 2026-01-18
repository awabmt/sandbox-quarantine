#!/bin/bash
# حل مشكلة حلقة التحويل (Redirect Loop) على الاستضافة

echo "=== إصلاح مشكلة Redirect Loop ==="

# الانتقال لمجلد المشروع
cd /home/u535041771/domains/merpsyatem.com/merp || exit

echo "1. التحقق من موقع المشروع..."
pwd
echo ""

echo "2. تصحيح إعدادات .env..."
# تحديث APP_URL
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

echo "3. إصلاح TrustProxies..."
if [ -f app/Http/Middleware/TrustProxies.php ]; then
    sed -i "s/protected \$proxies;/protected \$proxies = '*';/" app/Http/Middleware/TrustProxies.php
    echo "✓ تم إصلاح TrustProxies"
else
    echo "✗ ملف TrustProxies.php غير موجود!"
fi

echo "4. التحقق من Document Root..."
echo "تأكد من أن Document Root يشير إلى: $(pwd)/public"
echo ""

echo "5. التحقق من ملف .htaccess في public..."
if [ -f public/.htaccess ]; then
    echo "✓ ملف .htaccess موجود"
else
    echo "✗ ملف .htaccess غير موجود في public/"
fi

echo "6. تنظيف جميع الـ caches..."
php artisan optimize:clear 2>/dev/null || echo "⚠ تعذر تنفيذ artisan"
php artisan config:clear 2>/dev/null || echo "⚠ تعذر تنفيذ artisan"
php artisan route:clear 2>/dev/null || echo "⚠ تعذر تنفيذ artisan"
php artisan view:clear 2>/dev/null || echo "⚠ تعذر تنفيذ artisan"

echo "7. إعادة بناء الـ caches..."
php artisan config:cache 2>/dev/null || echo "⚠ تعذر تنفيذ artisan"
php artisan route:cache 2>/dev/null || echo "⚠ تعذر تنفيذ artisan"

echo "8. إعداد الصلاحيات..."
chmod -R 775 storage bootstrap/cache 2>/dev/null || echo "⚠ تحقق من الصلاحيات يدوياً"
chown -R u535041771:o1008387907 storage bootstrap/cache 2>/dev/null || echo "⚠ تحقق من الصلاحيات يدوياً"

echo "9. حذف جلسات قديمة..."
rm -f storage/framework/sessions/* 2>/dev/null || echo "⚠ لا توجد جلسات للحذف"

echo ""
echo "=== تم الإصلاح! ==="
echo ""
echo "التحقق من الإعدادات:"
echo "-------------------"
grep -E "APP_URL|APP_ENV|APP_DEBUG|SESSION_DOMAIN" .env | head -5
echo ""
echo "اختبر الموقع الآن:"
echo "curl -I https://merpsyatem.com | head -n 5"









