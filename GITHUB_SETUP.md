# دليل إعداد GitHub للمشروع

## خطوات رفع المشروع على GitHub

### 1. إنشاء مستودع جديد على GitHub

1. اذهب إلى [GitHub](https://github.com)
2. اضغط على زر **New** أو **+** في أعلى الصفحة
3. اختر **New repository**
4. أدخل:
   - **Repository name**: `merpsystem` (أو أي اسم تريده)
   - **Description**: "MERp System - Complete ERP Solution"
   - **Visibility**: اختر Private أو Public
   - **لا تختر** Initialize with README (لأن لدينا مشروع موجود)
5. اضغط **Create repository**

### 2. تحديث الـ Remote URL

بعد إنشاء المستودع، ستحصل على URL مثل:
- `https://github.com/USERNAME/merpsystem.git`
- أو `git@github.com:USERNAME/merpsystem.git`

قم بتحديث الـ remote:

```bash
# إذا كان لديك remote موجود
cd C:\xampp\htdocs\merp
git remote set-url origin https://github.com/YOUR_USERNAME/merpsystem.git

# أو أضف remote جديد
git remote add origin https://github.com/YOUR_USERNAME/merpsystem.git

# تحقق من الـ remote
git remote -v
```

### 3. رفع المشروع

```bash
# رفع الفرع الرئيسي
git push -u origin main

# إذا كان اسم الفرع master بدلاً من main
git push -u origin master

# أو إذا ظهرت رسالة خطأ، قم بإنشاء فرع جديد
git branch -M main
git push -u origin main
```

## بديل: رفع يدوي باستخدام GitHub Desktop

1. حمّل [GitHub Desktop](https://desktop.github.com/)
2. افتح GitHub Desktop
3. File → Add Local Repository
4. اختر مجلد المشروع: `C:\xampp\htdocs\merp`
5. اضغط Publish repository
6. اختر الاسم والوصف
7. اضغط Publish

## التأكد من أن .env غير موجود

قبل الرفع، تأكد من أن ملف `.env` غير موجود في المشروع:

```bash
# تحقق من .gitignore
cat .gitignore | grep .env

# إذا لم يكن موجود، أضفه
echo ".env" >> .gitignore
echo ".env.backup" >> .gitignore
echo ".env.production" >> .gitignore
```

## الأوامر الكاملة

```bash
# الانتقال إلى مجلد المشروع
cd C:\xampp\htdocs\merp

# التحقق من الحالة
git status

# إضافة جميع الملفات
git add .

# عمل commit
git commit -m "Add complete accounting module"

# تحديث الـ remote (استبدل YOUR_USERNAME باسمك)
git remote set-url origin https://github.com/YOUR_USERNAME/merpsystem.git

# رفع المشروع
git push -u origin main
```

## المشاكل الشائعة وحلولها

### خطأ: Repository not found
- تأكد من أن المستودع موجود على GitHub
- تحقق من اسم المستخدم وكلمة المرور
- استخدم Personal Access Token بدلاً من كلمة المرور

### خطأ: Authentication failed
```bash
# استخدم Personal Access Token
# 1. اذهب إلى GitHub → Settings → Developer settings → Personal access tokens
# 2. أنشئ token جديد مع صلاحيات repo
# 3. استخدمه ككلمة مرور عند push
```

### خطأ: branch name mismatch
```bash
# إذا كان الفرع اسمه master
git branch -M main
git push -u origin main
```

