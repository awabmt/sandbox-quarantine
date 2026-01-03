@echo off
REM سكريبت تحضير المشروع للرفع على الاستضافة (Windows)
REM MERP Deployment Preparation Script for Windows

echo 🚀 بدء تحضير المشروع للرفع على الاستضافة...
echo.

REM 1. تنظيف الكاش
echo 📦 تنظيف الكاش...
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan optimize:clear
echo ✅ تم تنظيف الكاش
echo.

REM 2. بناء الأصول
echo 🎨 بناء الأصول (Assets)...
if exist package.json (
    call npm install
    call npm run build
    echo ✅ تم بناء الأصول
) else (
    echo ⚠️  ملف package.json غير موجود، تم تخطي بناء الأصول
)
echo.

REM 3. تحديث Composer
echo 📚 تحديث Composer...
call composer install --no-dev --optimize-autoloader
call composer dump-autoload --optimize --classmap-authoritative
echo ✅ تم تحديث Composer
echo.

REM 4. حذف الملفات غير الضرورية
echo 🗑️  حذف الملفات غير الضرورية...
if exist storage\framework\cache (
    for /f "delims=" %%i in ('dir /b /a-d storage\framework\cache 2^>nul') do del /f /q "storage\framework\cache\%%i" 2>nul
)
if exist storage\framework\sessions (
    for /f "delims=" %%i in ('dir /b /a-d storage\framework\sessions 2^>nul') do del /f /q "storage\framework\sessions\%%i" 2>nul
)
if exist storage\framework\views (
    for /f "delims=" %%i in ('dir /b /a-d storage\framework\views 2^>nul') do del /f /q "storage\framework\views\%%i" 2>nul
)
if exist storage\logs (
    del /f /q storage\logs\*.log 2>nul
)
echo ✅ تم حذف الملفات غير الضرورية
echo.

REM 5. التحقق من الملفات المهمة
echo 🔍 التحقق من الملفات المهمة...
if not exist .env.example (
    echo ❌ تحذير: ملف .env.example غير موجود
)
if not exist public\.htaccess (
    echo ❌ تحذير: ملف public\.htaccess غير موجود
)
if not exist .htaccess (
    echo ⚠️  ملف .htaccess في الجذر غير موجود، سيتم إنشاؤه
)
echo ✅ تم التحقق من الملفات
echo.

REM 6. إنشاء ملف معلومات الإصدار
echo 📝 إنشاء ملف معلومات الإصدار...
(
echo MERP Deployment Information
echo ===========================
echo Date: %date% %time%
php -v | findstr /C:"PHP"
composer --version 2>nul
node --version 2>nul
npm --version 2>nul
echo.
echo Files Prepared:
echo - Cache cleared
echo - Assets built
echo - Composer optimized
echo - Unnecessary files removed
echo.
echo Next Steps:
echo 1. Upload files to server
echo 2. Create .env file on server
echo 3. Run: php artisan key:generate
echo 4. Run: php artisan migrate --force
echo 5. Set permissions: chmod -R 755 storage bootstrap/cache
echo 6. Run: php artisan storage:link
echo 7. Run: php artisan config:cache
echo 8. Run: php artisan route:cache
echo 9. Run: php artisan view:cache
) > DEPLOY_INFO.txt
echo ✅ تم إنشاء ملف DEPLOY_INFO.txt
echo.

REM 7. ملخص
echo ════════════════════════════════════════
echo ✅ تم تحضير المشروع بنجاح!
echo ════════════════════════════════════════
echo.
echo 📋 الخطوات التالية:
echo 1. رفع الملفات إلى الاستضافة
echo 2. إنشاء ملف .env على الاستضافة
echo 3. تشغيل: php artisan key:generate
echo 4. تشغيل: php artisan migrate --force
echo 5. تعيين الصلاحيات: chmod -R 755 storage bootstrap/cache
echo 6. إنشاء رابط التخزين: php artisan storage:link
echo 7. تحسين التطبيق: php artisan config:cache ^&^& php artisan route:cache ^&^& php artisan view:cache
echo.
echo 📖 راجع ملف DEPLOY.md للتعليمات التفصيلية
echo.

pause


