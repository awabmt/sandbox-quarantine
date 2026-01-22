# دليل البدء السريع – Docker Testing Environment

**PR:** https://github.com/merpapp/sandbox-quarantine/pull/28  
**الحالة:** Draft

---

## الخطوات (على جهازك)

### 1️⃣ سحب الكود

**افتح PowerShell (Windows) أو Terminal (Mac):**

```bash
cd Desktop
git clone https://github.com/merpapp/sandbox-quarantine.git
cd sandbox-quarantine
```

---

### 2️⃣ تشغيل Docker

**تأكد من تشغيل Docker Desktop، ثم:**

```bash
docker-compose up --build
```

**انتظر 5-10 دقائق في المرة الأولى**

---

### 3️⃣ فتح التطبيق

**في المتصفح:**
```
http://localhost:8000
```

---

## الاختبارات السريعة

### اختبار 1: Redirect

```
http://localhost:8000/dashboard
```

**المتوقع:** Redirect إلى `/login`

---

### اختبار 2: API JSON

```bash
curl http://localhost:8000/api/users -H "Accept: application/json"
```

**المتوقع:** JSON 401

---

### اختبار 3: Logs

```bash
docker logs merp_app -f
```

**المتوقع:** `[CorePlatform][TenantMiddleware] Tenant context RESET executed`

---

## الأوامر المفيدة

### إيقاف
```bash
docker-compose down
```

### إعادة التشغيل
```bash
docker-compose restart
```

### مشاهدة Logs
```bash
docker-compose logs -f
```

---

## الدليل الكامل

**للتفاصيل الكاملة، راجع:**
```
README.DOCKER.md
```

---

**END OF QUICK START**
