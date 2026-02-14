# MERP HR Mobile App (ESS) – Summary

This document summarizes the **Laravel API v1** and **Flutter HR mobile app** built for MERP Employee Self-Service (ESS) with multi-tenant, company-scoped auth.

---

## Backend (Laravel)

### API base path

All mobile HR endpoints are under **`/api/v1`** (see `routes/api.php`).

### Auth

- **POST `/api/v1/auth/login`** – Company code + email + password. Returns `access_token`, `token_type: Bearer`, `company`, `user`, `employee`, `roles`. Token is company-scoped (one token per company membership).

**مستخدم تجريبي من قاعدة البيانات (كود الشركة + البريد + كلمة المرور):**  
لتسجيل الدخول من تطبيق الموظفين بمستخدم موجود في قاعدة البيانات، شغّل الـ seeder ثم استخدم نفس البيانات في التطبيق:

```bash
php artisan db:seed --class=HrMobileDemoUserSeeder
```

| كود الشركة | البريد | كلمة المرور |
|------------|--------|-------------|
| MERP001    | hr_demo@merp.test | password |
- **GET `/api/v1/auth/memberships?email=...`** – List companies the email belongs to (for pre-login company selection).
- **POST `/api/v1/auth/logout`** – Revoke current token (requires `Authorization: Bearer <token>`).

### Tenant isolation

- Protected routes use middleware: `tenant.context` → `auth:sanctum` → `tenant`.
- Tenant is taken from the authenticated user’s `tenant_id` (no subdomain for API).
- All HR resources are scoped by `tenant_id` in controllers.

### HR endpoints (all require auth)

| Area        | Endpoints |
|------------|-----------|
| Profile    | `GET /hr/profile` |
| Attendance | `POST /hr/attendance/check-in`, `POST /hr/attendance/check-out`, `GET /hr/attendance/today`, `GET /hr/attendance/history` |
| Leave      | `GET /hr/leave/types`, `POST /hr/leave/requests`, `GET /hr/leave/requests`, `GET /hr/leave/requests/{id}`, `POST /hr/leave/requests/{id}/cancel` |
| Approvals  | `GET /hr/approvals/leave`, `POST /hr/approvals/leave/{id}/approve`, `POST /hr/approvals/leave/{id}/reject` |
| Requests   | `GET /hr/requests/types`, `POST /hr/requests`, `GET /hr/requests`, `GET /hr/requests/{id}` |
| Approvals (requests) | `GET /hr/approvals/requests`, `POST /hr/approvals/requests/{id}/approve`, `POST /hr/approvals/requests/{id}/reject` |
| Performance | `GET /hr/performance/cycles`, `GET /hr/performance/reviews/me`, `POST /hr/performance/reviews/me/submit`, `GET /hr/performance/reviews/pending`, `POST /hr/performance/reviews/{id}/score`, `POST /hr/performance/reviews/{id}/finalize` |
| Notifications | `GET /notifications`, `POST /notifications/{id}/read` |

### Geofencing

- Check-in/check-out can be restricted to allowed locations.
- Tenant `settings['attendance_locations']` = array of `{ latitude, longitude, radius_meters }`.
- If not set, any location is allowed.

### Rate limiting

- Login: `api-login` (10/min per IP).
- Attendance check-in/out: `api-attendance` (20/min per user).

### New migrations

- `2026_02_02_100001_create_hr_requests_table.php` – Generic HR requests.
- `2026_02_02_100002_create_hr_performance_tables.php` – Performance cycles and reviews.

### API contract

See **`docs/API_V1_HR_MOBILE_CONTRACT.md`** for full request/response shapes.

---

## Flutter app

### Location

**`merp_hr_app/`** – Flutter project (Dart 3.2+, Flutter 3.2+).

### Stack

- **State:** Riverpod  
- **Networking:** Dio (auth interceptor adds Bearer token)  
- **Storage:** `flutter_secure_storage` for tokens  
- **Routing:** go_router  
- **Localization:** Arabic + English (intl / `AppLocalizations`)  
- **Theme:** MERP brand (Navy, Teal, Blue from BRAND_IDENTITY)

### Structure

- `lib/core/` – theme, network (ApiClient), storage, errors, router, localization  
- `lib/features/` – auth, dashboard, profile, attendance, leave, requests, approvals, performance  

### Setup and run

1. Install Flutter and run from project root:  
   `cd merp_hr_app && flutter pub get`
2. Set API base URL (optional): default is `http://10.0.2.2:8000/api/v1` (Android emulator). Change in `lib/core/network/api_client.dart` or via env if you add it.
3. Run: `flutter run`

### Implemented

- Login (company code + email + password), secure token storage, auth-driven routing  
- Splash → Login or Dashboard based on token  
- Dashboard with quick actions (Check-in/out, New Leave, New Request) and navigation to Profile, Attendance, Leave, Requests, Approvals, Performance  
- Profile, Attendance, Leave (list + create), Requests list, Approvals (tabs), Performance – UI in place; API wiring can be completed per `docs/API_V1_HR_MOBILE_CONTRACT.md`  
- MERP theme, Arabic/English strings, error handling structure  

### Optional next steps

- Wire each feature screen to the v1 API (profile, attendance with GPS, leave CRUD, requests, approvals, performance).  
- Add `geolocator` + `permission_handler` for real check-in/out with location.  
- Add Cairo font assets and enable in `pubspec.yaml` and theme for full MERP typography.  
- Add unit/widget tests and release build configs.

---

## Security

- Tokens only in secure storage; HTTPS in production.  
- Backend: every resource scoped by `company_id` (tenant); no cross-company access.  
- Location requested only for attendance; optional geofence enforced on the server.
