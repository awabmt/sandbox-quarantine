# PR DELIVERABLES – CORE PLATFORM v1.0.1

**PR Title:** `core: finalize runbook v1.0.1 + execution lock`

**Branch:** `feature/core-platform-v1.0.1`  
**Target:** `main`  
**Type:** Core Platform Implementation + Documentation

---

## 📋 Summary

تنفيذ كامل لـ **MERP Core Platform** وفقًا لـ `CORE_PLATFORM_RUNBOOK.md` مع تطبيق **ERRATA v1.0.1** (Execution-Locked Amendments).

**Deviation Count:** 0 against CORE_PLATFORM_RUNBOOK v1.0.1 (post-errata)  
**Errata Applied:** v1.0.1 (functional correctness fixes)

---

## 📦 Deliverables

### 1. Core Platform Code (3 files)

```
app/Core/
├── Http/Middleware/TenantMiddleware.php  (3.7K) ✅
├── Traits/BelongsToTenant.php            (2.2K) ✅
└── Services/TenantSession.php            (1.4K) ✅
```

**Key Features:**
- ✅ API-safe behavior (Web redirect / API JSON 401-403)
- ✅ Defensive RESET handling (try/catch + log warning)
- ✅ Zero DB queries in BelongsToTenant (static cache)
- ✅ Container binding in TenantSession (tenant_id string)
- ✅ Terminable Middleware with literal log statement

### 2. Database Foundation (6 SQL files)

```
db/core/
├── preflight.sql                          (1.1K) ✅
├── stage1.sql                             (4.9K) ✅
├── stage2.sql                             (482B) ✅
├── verify_rls_status.sql                  (493B) ✅
├── verify_fail_closed.sql                 (1.2K) ✅
└── verify_tenant_context_positive.sql     (1.1K) ✅
```

**Key Features:**
- ✅ Idempotent SQL (safe to re-run)
- ✅ Fail-Closed RLS policies
- ✅ Target Tables enforcement (9 tables)
- ✅ Gate checks before RLS enable

### 3. Kernel Update (1 file modified)

```
app/Http/Kernel.php
```

**Change:**
- Updated middleware reference: `App\Core\Http\Middleware\TenantMiddleware`
- Removed old file: `app/Http/Middleware/TenantMiddleware.php`

### 4. Documentation (2 files)

```
CORE_PLATFORM_RUNBOOK.md                   (49K) ✅
CORE_PLATFORM_EXECUTION_REPORT_v1.0.1.md  (8.0K) ✅
```

**Key Sections:**
- ✅ ERRATA v1.0.1 (Execution-Locked Amendments)
- ✅ Hard Rule: TenantSession::set() before DB access
- ✅ Updated Success Definition (10 items)
- ✅ Execution Lock Declaration

---

## 🔒 Execution Lock Status

**v1.0.1 is now the Single Source of Truth**

- ✅ All code matches RUNBOOK v1.0.1 literally
- ✅ All SQL files ready for execution
- ✅ ERRATA v1.0.1 applied and documented
- ✅ Hard Rules enforced (Non-Negotiable)
- ✅ Success Definition updated

**Any further changes require formal Change Request.**

---

## ✅ Verification Checklist

### Code Compliance

- [x] Namespace: `App\Core\Http\Middleware`
- [x] Namespace: `App\Core\Traits`
- [x] Namespace: `App\Core\Services`
- [x] Terminable Middleware implemented
- [x] `set_config()` used (NOT `SET LOCAL`)
- [x] `RESET app.tenant_id` in terminate()
- [x] Defensive try/catch around RESET
- [x] Log statement literal: `[CorePlatform][TenantMiddleware] Tenant context RESET executed`

### API-Safe Behavior (ERRATA v1.0.1)

- [x] Web requests: redirect to login
- [x] API requests: JSON 401/403
- [x] `expectsJson()` check implemented

### BelongsToTenant (ERRATA v1.0.1)

- [x] Static cache implemented
- [x] NO `DB::selectOne()` calls
- [x] NO `current_setting()` via DB
- [x] Resolves from `app('tenant')->id` only
- [x] Resolves from `app('tenant_id')` for Jobs

### TenantSession (ERRATA v1.0.1)

- [x] `app()->instance('tenant_id', $tenantId)` in set()
- [x] `app()->forgetInstance('tenant_id')` in reset()
- [x] Defensive try/catch in reset()
- [x] Binds `tenant_id` (string) NOT `tenant` (object)

### SQL Files

- [x] Idempotent (safe to re-run)
- [x] Target Tables match document (9 tables)
- [x] Fail-Closed policies implemented
- [x] Gate checks before RLS enable

### Documentation

- [x] ERRATA v1.0.1 section complete
- [x] Hard Rule documented
- [x] Success Definition updated (10 items)
- [x] Execution Lock declared

---

## 📝 ERRATA v1.0.1 – Key Points

### 1. API-Safe Behavior
- Web requests → redirect
- API requests → JSON 401/403

### 2. Defensive RESET
- try/catch around `RESET app.tenant_id`
- Log warning on failure (don't crash)

### 3. Zero DB Queries in BelongsToTenant
- Static cache per request/job
- Resolve from container only
- NO `DB::selectOne()` calls

### 4. Container Binding in TenantSession
- `app()->instance('tenant_id', $tenantId)` in set()
- `app()->forgetInstance('tenant_id')` in reset()
- Enables deterministic resolution in Jobs/Commands

### 5. Hard Rule (Non-Negotiable)
**Any Job or Command MUST call:**
```php
app(TenantSession::class)->set($tenantId);
```
**BEFORE any DB access, Eloquent usage, or Repository/Service that touches DB.**

---

## 🎯 Success Definition (v1.0.1)

| # | المتطلب | الحالة |
|---|---------|--------|
| 1 | Backup موجود وسليم | ⏳ SQL Phase |
| 2 | Stage1 نفذ بدون أخطاء | ⏳ SQL Phase |
| 3 | RLS مفعّل (relrowsecurity = true) | ⏳ SQL Phase |
| 4 | terminate() مثبت بالـ logs | ✅ Code Ready |
| 5 | Stage2 نفذ بدون أخطاء | ⏳ SQL Phase |
| 6 | FORCE RLS مفعّل | ⏳ SQL Phase |
| 7 | لا توجد أخطاء RLS في السجلات | ⏳ Testing |
| 8 | Fail-Closed مثبت | ⏳ Testing |
| **9** | **API-safe behavior مثبت** | ✅ Code Ready |
| **10** | **Job/Command مثبت** | ✅ Code Ready |

**Items 9 & 10 are NEW in v1.0.1 and MANDATORY.**

---

## 📌 Critical Confirmations

### 1. TenantSession Binding Confirmation
✅ **CONFIRMED:** `TenantSession` binds `tenant_id` (string) only, NOT `tenant` (object).

**Evidence:**
```php
// app/Core/Services/TenantSession.php line 16
app()->instance('tenant_id', $tenantId);
```

### 2. Log Statement Confirmation
✅ **CONFIRMED:** Log statement is literal and unchanged.

**Evidence:**
```php
// app/Core/Http/Middleware/TenantMiddleware.php line 75
Log::info('[CorePlatform][TenantMiddleware] Tenant context RESET executed', [
    'tenant_id' => $tenantId ?? null,
    'request_id' => request()?->header('X-Request-Id'),
]);
```

### 3. Success Definition Update Confirmation
✅ **CONFIRMED:** Success Definition includes 2 new items (API-safe behavior + Job/Command).

**Evidence:** See section 10.4 in `CORE_PLATFORM_RUNBOOK.md` line 1040+

---

## 🚀 Next Steps After Merge

1. ✅ Merge this PR to `main`
2. ⏳ Execute SQL Phase (Mandatory Order):
   - Backup
   - preflight.sql
   - stage1.sql
   - verify_rls_status.sql
   - verify_fail_closed.sql
   - verify_tenant_context_positive.sql
   - Test Web/API/Jobs
   - stage2.sql (FORCE RLS)
   - verify_rls_status.sql (confirm FORCE)

---

## 📄 Files Changed

| File | Status | Lines | Type |
|------|--------|-------|------|
| `app/Core/Http/Middleware/TenantMiddleware.php` | Added | 107 | PHP |
| `app/Core/Traits/BelongsToTenant.php` | Added | 67 | PHP |
| `app/Core/Services/TenantSession.php` | Added | 45 | PHP |
| `app/Http/Kernel.php` | Modified | ~5 | PHP |
| `app/Http/Middleware/TenantMiddleware.php` | Deleted | - | PHP |
| `db/core/preflight.sql` | Added | 28 | SQL |
| `db/core/stage1.sql` | Added | 134 | SQL |
| `db/core/stage2.sql` | Added | 12 | SQL |
| `db/core/verify_rls_status.sql` | Added | 14 | SQL |
| `db/core/verify_fail_closed.sql` | Added | 33 | SQL |
| `db/core/verify_tenant_context_positive.sql` | Added | 29 | SQL |
| `CORE_PLATFORM_RUNBOOK.md` | Modified | +250 | Markdown |
| `CORE_PLATFORM_EXECUTION_REPORT_v1.0.1.md` | Added | 260 | Markdown |

**Total:** 13 files changed (10 added, 2 modified, 1 deleted)

---

## 🔐 Execution Contract Compliance

**Deviation Count:** 0 against CORE_PLATFORM_RUNBOOK v1.0.1 (post-errata)  
**Errata Applied:** v1.0.1 (functional correctness fixes)  
**Execution Lock:** 🔒 ACTIVE

**This PR represents literal execution of CORE_PLATFORM_RUNBOOK v1.0.1.**

---

## ✍️ Reviewer Notes

### What to Review

1. **Code matches RUNBOOK v1.0.1 literally**
   - Check namespaces
   - Check API-safe behavior
   - Check defensive RESET
   - Check zero DB queries in BelongsToTenant
   - Check container binding in TenantSession

2. **SQL files are idempotent**
   - Check `CREATE IF NOT EXISTS`
   - Check `DROP IF EXISTS`
   - Check Target Tables list matches document

3. **Documentation is complete**
   - Check ERRATA v1.0.1 section exists
   - Check Hard Rule is documented
   - Check Success Definition has 10 items

### What NOT to Review

- ❌ Performance optimizations (out of scope)
- ❌ Refactoring suggestions (execution-locked)
- ❌ Alternative approaches (contract-bound)

**This is an Execution-Locked implementation. Any changes require formal Change Request.**

---

**END OF DELIVERABLES**
