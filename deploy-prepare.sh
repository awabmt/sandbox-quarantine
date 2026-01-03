#!/bin/bash

# سكريبت تحضير المشروع للرفع على الاستضافة
# MERP Deployment Preparation Script

echo "🚀 بدء تحضير المشروع للرفع على الاستضافة..."
echo ""

# الألوان للرسائل
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

# 1. تنظيف الكاش
echo -e "${YELLOW}📦 تنظيف الكاش...${NC}"
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan optimize:clear
echo -e "${GREEN}✅ تم تنظيف الكاش${NC}"
echo ""

# 2. بناء الأصول
echo -e "${YELLOW}🎨 بناء الأصول (Assets)...${NC}"
if [ -f "package.json" ]; then
    npm install
    npm run build
    echo -e "${GREEN}✅ تم بناء الأصول${NC}"
else
    echo -e "${YELLOW}⚠️  ملف package.json غير موجود، تم تخطي بناء الأصول${NC}"
fi
echo ""

# 3. تحديث Composer
echo -e "${YELLOW}📚 تحديث Composer...${NC}"
composer install --no-dev --optimize-autoloader
composer dump-autoload --optimize --classmap-authoritative
echo -e "${GREEN}✅ تم تحديث Composer${NC}"
echo ""

# 4. حذف الملفات غير الضرورية
echo -e "${YELLOW}🗑️  حذف الملفات غير الضرورية...${NC}"

# حذف ملفات الكاش
find storage/framework/cache -type f -not -name '.gitignore' -delete 2>/dev/null
find storage/framework/sessions -type f -not -name '.gitignore' -delete 2>/dev/null
find storage/framework/views -type f -not -name '.gitignore' -delete 2>/dev/null

# حذف ملفات السجلات
find storage/logs -name "*.log" -type f -delete 2>/dev/null

echo -e "${GREEN}✅ تم حذف الملفات غير الضرورية${NC}"
echo ""

# 5. التحقق من الملفات المهمة
echo -e "${YELLOW}🔍 التحقق من الملفات المهمة...${NC}"

if [ ! -f ".env.example" ]; then
    echo -e "${RED}❌ تحذير: ملف .env.example غير موجود${NC}"
fi

if [ ! -f "public/.htaccess" ]; then
    echo -e "${RED}❌ تحذير: ملف public/.htaccess غير موجود${NC}"
fi

if [ ! -f ".htaccess" ]; then
    echo -e "${YELLOW}⚠️  ملف .htaccess في الجذر غير موجود، سيتم إنشاؤه${NC}"
fi

echo -e "${GREEN}✅ تم التحقق من الملفات${NC}"
echo ""

# 6. إنشاء ملف معلومات الإصدار
echo -e "${YELLOW}📝 إنشاء ملف معلومات الإصدار...${NC}"
cat > DEPLOY_INFO.txt << EOF
MERP Deployment Information
===========================
Date: $(date '+%Y-%m-%d %H:%M:%S')
PHP Version: $(php -v | head -n 1)
Composer Version: $(composer --version 2>/dev/null | head -n 1 || echo "Not installed")
Node Version: $(node --version 2>/dev/null || echo "Not installed")
NPM Version: $(npm --version 2>/dev/null || echo "Not installed")

Files Prepared:
- Cache cleared
- Assets built
- Composer optimized
- Unnecessary files removed

Next Steps:
1. Upload files to server
2. Create .env file on server
3. Run: php artisan key:generate
4. Run: php artisan migrate --force
5. Set permissions: chmod -R 755 storage bootstrap/cache
6. Run: php artisan storage:link
7. Run: php artisan config:cache
8. Run: php artisan route:cache
9. Run: php artisan view:cache
EOF
echo -e "${GREEN}✅ تم إنشاء ملف DEPLOY_INFO.txt${NC}"
echo ""

# 7. ملخص
echo -e "${GREEN}════════════════════════════════════════${NC}"
echo -e "${GREEN}✅ تم تحضير المشروع بنجاح!${NC}"
echo -e "${GREEN}════════════════════════════════════════${NC}"
echo ""
echo "📋 الخطوات التالية:"
echo "1. رفع الملفات إلى الاستضافة"
echo "2. إنشاء ملف .env على الاستضافة"
echo "3. تشغيل: php artisan key:generate"
echo "4. تشغيل: php artisan migrate --force"
echo "5. تعيين الصلاحيات: chmod -R 755 storage bootstrap/cache"
echo "6. إنشاء رابط التخزين: php artisan storage:link"
echo "7. تحسين التطبيق: php artisan config:cache && php artisan route:cache && php artisan view:cache"
echo ""
echo "📖 راجع ملف DEPLOY.md للتعليمات التفصيلية"
echo ""


