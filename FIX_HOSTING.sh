#!/bin/bash
# سكريبت إصلاح المشاكل الشائعة على الاستضافة

echo "=== إصلاح إعدادات الاستضافة ==="

# الانتقال لمجلد المشروع
cd /home/u535041771/domains/merpsyatem.com/merp || exit

echo "1. إصلاح TrustProxies..."
sed -i "s/protected \$proxies;/protected \$proxies = '*';/" app/Http/Middleware/TrustProxies.php

echo "2. تحديث .env..."
sed -i 's#^APP_URL=.*#APP_URL=https://merpsyatem.com#' .env
sed -i 's#^APP_DEBUG=.*#APP_DEBUG=false#' .env
sed -i 's#^APP_ENV=.*#APP_ENV=production#' .env

echo "3. تنظيف الـ cache..."
php artisan optimize:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

echo "4. إعادة تحسين الأداء..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "5. إعداد الصلاحيات..."
chmod -R 775 storage bootstrap/cache
chown -R u535041771:o1008387907 storage bootstrap/cache

echo "6. حذف جلسات قديمة..."
rm -f storage/framework/sessions/*

echo "=== تم الإصلاح! ==="
echo "اختبر الموقع: curl -I https://merpsyatem.com"

