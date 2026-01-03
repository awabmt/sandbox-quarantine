# رفع سريع على GitHub والاستضافة

## 1️⃣ رفع على GitHub

### أ) إنشاء مستودع جديد على GitHub
1. اذهب إلى https://github.com/new
2. أدخل اسم المستودع: `merpsystem`
3. اختر Private أو Public
4. اضغط **Create repository**

### ب) ربط المشروع المحلي بـ GitHub

```bash
# في PowerShell في مجلد المشروع
cd C:\xampp\htdocs\merp

# تحديث الـ remote (استبدل YOUR_USERNAME)
git remote set-url origin https://github.com/YOUR_USERNAME/merpsystem.git

# أو إذا لم يكن موجود
git remote add origin https://github.com/YOUR_USERNAME/merpsystem.git

# رفع المشروع
git push -u origin main
```

**ملاحظة**: إذا طلب منك اسم المستخدم وكلمة المرور:
- استخدم **Personal Access Token** بدلاً من كلمة المرور
- أنشئ Token من: GitHub → Settings → Developer settings → Personal access tokens → Tokens (classic)

## 2️⃣ رفع على الاستضافة

### أ) رفع الملفات

#### الطريقة 1: عبر Git (الأفضل)

```bash
# على الخادم
cd /home/username/public_html  # أو المسار الصحيح
git clone https://github.com/YOUR_USERNAME/merpsystem.git .

# تثبيت التبعيات
composer install --no-dev --optimize-autoloader

# إعداد .env
cp .env.example .env
nano .env  # عدّل معلومات قاعدة البيانات

# تشغيل الميجرات
php artisan migrate --force

# تحسين الأداء
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

#### الطريقة 2: عبر FTP/cPanel File Manager

1. رفع جميع الملفات عدا:
   - `vendor/` (سيتم تثبيتها لاحقاً)
   - `node_modules/`
   - `.env` (أنشئه يدوياً)

2. على الخادم:
```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize
```

### ب) إعداد قاعدة البيانات

1. أنشئ قاعدة بيانات من cPanel أو phpMyAdmin
2. عدّل `.env`:
```env
DB_DATABASE=your_db_name
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password
```

3. شغّل الميجرات:
```bash
php artisan migrate --force
```

### ج) إعداد المسار (Document Root)

تأكد من أن `DocumentRoot` يشير إلى مجلد `public`:

**cPanel**:
- اذهب إلى Subdomains أو Addon Domains
- غيّر Document Root إلى: `/home/username/public_html/public`

**Apache VirtualHost**:
```apache
DocumentRoot /path/to/public
```

### د) إعداد الصلاحيات

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

## 3️⃣ التحقق من العمل

1. افتح الموقع في المتصفح
2. تحقق من صفحة تسجيل الدخول
3. اختبر الوظائف المختلفة

## 4️⃣ التحديثات المستقبلية

```bash
# على الخادم
git pull origin main
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize
```

## ⚠️ ملاحظات مهمة

- **لا ترفع `.env`** إلى GitHub
- **احتفظ بنسخة احتياطية** من قاعدة البيانات
- **اختبر على بيئة تطوير** أولاً
- **استخدم HTTPS** للإنتاج
