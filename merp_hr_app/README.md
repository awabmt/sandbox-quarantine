# MERP HR Mobile App (Employee Self-Service)

Flutter app for MERP ERP backend. Multi-tenant, company-scoped authentication and strict data isolation.

## Requirements

- Flutter SDK >= 3.2.0
- Dart >= 3.2.0

## Setup

1. **Install Flutter** and ensure `flutter` is in PATH.

2. **إنشاء مجلدات Android و iOS (إذا كانت مفقودة)**  
   If the project has no `android/` or `ios/` folders (e.g. repo didn’t include them), run from the project root:
   ```bash
   flutter create . --platforms=android,ios
   ```
   This adds the platform folders without overwriting your `lib/` code. Then open the project in Android Studio and run on a device/emulator.

3. **Clone / open** the project and install dependencies:

   ```bash
   cd merp_hr_app
   flutter pub get
   ```

4. **Environment** – Create `assets/env/.env` (or use default):

   - `API_BASE_URL`: Laravel API base URL (e.g. `https://your-merp.com/api/v1` or `http://10.0.2.2:8000/api/v1` for Android emulator).

   Default if missing: `http://localhost:8000/api/v1`

4. **Fonts** – Place Cairo font files under `assets/fonts/`:
   - `Cairo-Regular.ttf`
   - `Cairo-Bold.ttf`
   - `Cairo-SemiBold.ttf`  
   Or remove the `fonts` block from `pubspec.yaml` to use system fonts.

5. **شاشة الإقلاع (اختياري)** – عند أول فتح للتطبيق تظهر خلفية بلون الهوية (أزرق غامق). لإظهار شعار MERP على الشاشة الأصلية قبل تحميل Flutter، شغّل مرة واحدة:
   ```bash
   dart run flutter_native_splash:create
   ```
   (يتطلب وجود `assets/images/merp_logo.png`)

6. **Run** (from Android Studio: select device and click Run, or from terminal):

   ```bash
   flutter run
   ```

## Architecture

- **Clean Architecture** + feature modules under `lib/features/`.
- **State**: Riverpod.
- **Networking**: Dio with auth interceptor (Bearer token).
- **Storage**: `flutter_secure_storage` for tokens; `shared_preferences` / Hive for cached data.
- **Routing**: go_router.
- **Localization**: Arabic + English (intl).

## API Base URL

- **Android Emulator** (مع `php artisan serve`): `http://10.0.2.2:8000/api/v1`
- **Android Emulator** (مع XAMPP): `http://10.0.2.2/sandbox-quarantine/public/api/v1` — عدّل اسم المجلد إن لزم. أو في `main.dart` فعّل: `ApiClient.baseUrlOverride = 'http://10.0.2.2/...';`
- **iOS Simulator**: `http://127.0.0.1:8000/api/v1`
- **Physical device**: عنوان جهازك، مثلاً `http://192.168.1.x:8000/api/v1`

إذا ظهر خطأ **404** عند تسجيل الدخول: تأكد أن خادم Laravel يعمل، وأن عنوان API يطابق طريقة التشغيل (مثلاً XAMPP يستخدم المسار مع `/public` وبدون منفذ 8000).

## Backend (Laravel)

Ensure the MERP backend exposes **API v1** routes under `/api/v1` (auth, profile, attendance, leave, requests, approvals, performance, notifications). See project root `MOBILE_APP_API.md` or Laravel `routes/api.php` for contracts.

**تسجيل الدخول بمستخدم من قاعدة البيانات:**  
من مجلد Laravel (المشروع الأب)، شغّل:

```bash
php artisan db:seed --class=HrMobileDemoUserSeeder
```

ثم في التطبيق استخدم:

| كود الشركة | البريد | كلمة المرور |
|------------|--------|-------------|
| MERP001 | hr_demo@merp.test | password |

## Language (اللغة)

- التطبيق يدعم **العربية** و **English**. اللغة تُختار تلقائياً من الجهاز عند أول تشغيل.
- تغيير اللغة: من **الملف الشخصي (Profile)** استخدم مفتاح **اللغة / Language** للتبديل بين العربية والإنجليزية.

## App icon (أيقونة التطبيق)

- لاستخدام شعار MERP كأيقونة للتطبيق: انسخ `merp-logo.png` من مجلد Laravel `public/images/` إلى `merp_hr_app/assets/images/app_icon.png` (الحجم المفضل 1024×1024).
- ثم نفّذ: `dart run flutter_launcher_icons`

## Security

- Tokens stored only in secure storage.
- HTTPS in production.
- Location requested only for attendance check-in/out.
