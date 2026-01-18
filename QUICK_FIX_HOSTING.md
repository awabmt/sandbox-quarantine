# الحل السريع لمشاكل الاستضافة

## 🔴 المشكلة: Redirect Loop (حلقة تحويل)

### الأعراض:
```
HTTP/2 302
location: https://merpsyatem.com
```

### الحل السريع:

```bash
# 1. الانتقال للمجلد الصحيح
cd /home/u535041771/domains/merpsyatem.com/merp

# 2. تصحيح APP_URL (⚠️ مهم جداً!)
sed -i 's|^APP_URL=.*|APP_URL=https://merpsyatem.com|' .env

# 3. إصلاح TrustProxies
sed -i "s/protected \$proxies;/protected \$proxies = '*';/" app/Http/Middleware/TrustProxies.php

# 4. إضافة إعدادات Session
if ! grep -q "^SESSION_DOMAIN" .env; then
    echo "SESSION_DOMAIN=.merpsyatem.com" >> .env
fi
echo "SESSION_SECURE_COOKIE=true" >> .env
echo "SESSION_SAME_SITE=lax" >> .env

# 5. تنظيف Cache
php artisan optimize:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# 6. إعادة بناء Cache
php artisan config:cache
php artisan route:cache

# 7. اختبار
curl -I https://merpsyatem.com
```

## 🔴 المشكلة: Document Root غير صحيح

### الحل:
في cPanel:
1. اذهب إلى **Domains** → **Manage**
2. غيّر **Document Root** إلى:
   ```
   /home/u535041771/domains/merpsyatem.com/public_html/public
   ```
   
أو أنشئ symbolic link:
```bash
cd /home/u535041771/domains/merpsyatem.com
rm -rf public_html
ln -s merp/public public_html
```

## ✅ التحقق من الإعدادات الصحيحة

```bash
cd /home/u535041771/domains/merpsyatem.com/merp

# تحقق من .env
grep -E "APP_URL|APP_ENV|APP_DEBUG|SESSION_DOMAIN" .env

# يجب أن يكون:
# APP_URL=https://merpsyatem.com
# APP_ENV=production
# APP_DEBUG=false
# SESSION_DOMAIN=.merpsyatem.com

# تحقق من TrustProxies
grep "protected \$proxies" app/Http/Middleware/TrustProxies.php
# يجب أن يكون: protected $proxies = '*';

# تحقق من .htaccess
ls -la public/.htaccess
# يجب أن يكون الملف موجوداً
```

## 📋 سكريبت الإصلاح الكامل

انسخ والصق في SSH:

```bash
cd /home/u535041771/domains/merpsyatem.com/merp && \
sed -i 's|^APP_URL=.*|APP_URL=https://merpsyatem.com|' .env && \
sed -i 's|^APP_DEBUG=.*|APP_DEBUG=false|' .env && \
sed -i 's|^APP_ENV=.*|APP_ENV=production|' .env && \
sed -i "s/protected \$proxies;/protected \$proxies = '*';/" app/Http/Middleware/TrustProxies.php && \
if ! grep -q "^SESSION_DOMAIN" .env; then echo "SESSION_DOMAIN=.merpsyatem.com" >> .env; fi && \
if ! grep -q "^SESSION_SECURE_COOKIE" .env; then echo "SESSION_SECURE_COOKIE=true" >> .env; fi && \
php artisan optimize:clear && \
php artisan config:cache && \
php artisan route:cache && \
chmod -R 775 storage bootstrap/cache && \
echo "✅ تم الإصلاح!" && \
curl -I https://merpsyatem.com | head -n 3
```

## 🔍 استكشاف الأخطاء

إذا استمرت المشكلة:

```bash
# 1. تحقق من السجلات
tail -f storage/logs/laravel.log

# 2. تفعيل وضع التطوير مؤقتاً
sed -i 's/APP_DEBUG=false/APP_DEBUG=true/' .env
php artisan config:clear

# 3. تحقق من Routes
php artisan route:list | grep "^GET.*/"

# 4. تحقق من Middleware
php artisan route:list | head -20
```

## 📞 المشاكل الشائعة

### المشكلة: "Could not open input file: artisan"
**الحل:** تأكد أنك في المجلد الصحيح:
```bash
cd /home/u535041771/domains/merpsyatem.com/merp
pwd  # يجب أن يظهر: /home/u535041771/domains/merpsyatem.com/merp
```

### المشكلة: "Route not found"
**الحل:**
```bash
php artisan route:clear
php artisan route:cache
php artisan optimize:clear
```

### المشكلة: "Permission denied"
**الحل:**
```bash
chmod -R 775 storage bootstrap/cache
chown -R u535041771:o1008387907 storage bootstrap/cache
```









