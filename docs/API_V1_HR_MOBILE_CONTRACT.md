# API v1 – HR Mobile App Contract

Base URL: `/api/v1`. All protected routes require `Authorization: Bearer <access_token>` and run with tenant isolation (tenant from token/user).

---

## Auth

### POST /api/v1/auth/login

**Request:**
```json
{
  "company_code": "MERP001",
  "email": "user@example.com",
  "password": "******"
}
```

**Response (200):**
```json
{
  "access_token": "...",
  "token_type": "Bearer",
  "company": { "id": 1, "company_code": "MERP001", "name": "Company A" },
  "user": { "id": 10, "email": "user@example.com", "name": "User Name" },
  "employee": { "id": "...", "employee_number": "EMP001", "full_name": "...", "department": "...", "position": "..." },
  "roles": ["employee", "manager"]
}
```

**Errors:** 401 (invalid credentials), 404 (invalid company code), 422 (validation), 429 (rate limit).

---

### GET /api/v1/auth/memberships?email=user@example.com

**Response (200):** Array of memberships.
```json
[
  { "company_code": "MERP001", "company_name": "Company A" },
  { "company_code": "MERP002", "company_name": "Company B" }
]
```

---

### POST /api/v1/auth/logout

**Headers:** `Authorization: Bearer <token>`

**Response (200):** `{ "message": "Logged out successfully" }`

---

## HR Profile

### GET /api/v1/hr/profile

**Response (200):** Employee master (id, employee_number, first_name, last_name, full_name, email, phone, department, position, manager, hire_date, employment_status, etc.).

---

## Attendance

### POST /api/v1/hr/attendance/check-in

**Request:**
```json
{
  "latitude": 24.7136,
  "longitude": 46.6753,
  "accuracy_meters": 8.5,
  "source": "mobile"
}
```

**Response (200):** `{ "message": "...", "attendance": { "date", "check_in", "check_out", "status", "late_minutes", "working_hours" } }`

**Errors:** 403 (geofence), 400 (already checked in / leave today).

---

### POST /api/v1/hr/attendance/check-out

Same body as check-in. **Errors:** 400 (no check-in today / already checked out).

---

### GET /api/v1/hr/attendance/today

**Response (200):** `{ "date": "YYYY-MM-DD", "attendance": { ... } | null }`

---

### GET /api/v1/hr/attendance/history?from=YYYY-MM-DD&to=YYYY-MM-DD

**Response (200):** `{ "from", "to", "records": [ { "id", "date", "check_in", "check_out", "status", ... } ] }`

---

## Leave

### GET /api/v1/hr/leave/types

**Response (200):** `[ { "code": "annual", "name": "Annual Leave" }, ... ]`

---

### POST /api/v1/hr/leave/requests

**Request:** `{ "leave_type", "start_date", "end_date", "reason", "attachment_path" (optional) }`

**Response (201):** Leave object (id, leave_type, start_date, end_date, days_count, status, ...).

---

### GET /api/v1/hr/leave/requests

**Response (200):** `{ "data": [ leave objects ] }`

---

### GET /api/v1/hr/leave/requests/{id}

**Response (200):** Single leave object.

---

### POST /api/v1/hr/leave/requests/{id}/cancel

**Response (200):** Updated leave object. **Errors:** 400 (cannot cancel in current status).

---

## Approvals (Leave)

### GET /api/v1/hr/approvals/leave

**Response (200):** `{ "data": [ { "id", "employee", "leave_type", "start_date", "end_date", "days_count", "reason", "status", "created_at" } ] }`

---

### POST /api/v1/hr/approvals/leave/{id}/approve

**Response (200):** `{ "message": "Leave approved.", "leave": { "id", "status" } }`

---

### POST /api/v1/hr/approvals/leave/{id}/reject

**Request (optional):** `{ "rejection_reason": "..." }`

**Response (200):** `{ "message": "Leave rejected.", "leave": { "id", "status" } }`

---

## Generic HR Requests

### GET /api/v1/hr/requests/types

**Response (200):** `[ { "code": "permission", "name": "Permission Request" }, ... ]`

---

### POST /api/v1/hr/requests

**Request:** `{ "request_type", "title" (optional), "body", "attachment_path" (optional) }`

**Response (201):** Request object.

---

### GET /api/v1/hr/requests

**Response (200):** `{ "data": [ request objects ] }`

---

### GET /api/v1/hr/requests/{id}

**Response (200):** Single request object.

---

## Approvals (Requests)

### GET /api/v1/hr/approvals/requests

**Response (200):** `{ "data": [ { "id", "request_type", "employee", "title", "body", "status", "created_at" } ] }`

---

### POST /api/v1/hr/approvals/requests/{id}/approve

**Response (200):** `{ "message": "Request approved.", "request": { "id", "status" } }`

---

### POST /api/v1/hr/approvals/requests/{id}/reject

**Request (optional):** `{ "rejection_reason": "..." }`

**Response (200):** `{ "message": "Request rejected.", "request": { "id", "status" } }`

---

## Performance

### GET /api/v1/hr/performance/cycles

**Response (200):** `{ "data": [ { "id", "name", "start_date", "end_date", "status" } ] }`

---

### GET /api/v1/hr/performance/reviews/me?cycle_id=...

**Response (200):** `{ "cycle": { ... }, "review": { "id", "status", "self_score", "manager_score", "final_score", ... } | null }`

---

### POST /api/v1/hr/performance/reviews/me/submit

**Request:** `{ "cycle_id", "self_score" (optional), "self_comment" (optional) }`

**Response (200):** `{ "message": "Review submitted.", "review": { ... } }`

---

### GET /api/v1/hr/performance/reviews/pending (manager)

**Response (200):** `{ "data": [ { "id", "cycle", "employee", "status", "self_score", "submitted_at" } ] }`

---

### POST /api/v1/hr/performance/reviews/{id}/score (manager)

**Request:** `{ "manager_score", "manager_comment" (optional) }`

**Response (200):** `{ "message": "Score saved.", "review": { ... } }`

---

### POST /api/v1/hr/performance/reviews/{id}/finalize (manager)

**Response (200):** `{ "message": "Review finalized.", "review": { ... } }`

---

## Notifications

### GET /api/v1/notifications

**Response (200):** `{ "data": [ { "id", "type", "data", "read_at", "created_at" } ] }`

---

### POST /api/v1/notifications/{id}/read

**Response (200):** `{ "message": "Marked as read." }`

---

## Geofencing

If tenant `settings.attendance_locations` is set (array of `{ latitude, longitude, radius_meters }`), check-in and check-out are allowed only when the device is within one of the radii. Otherwise, any location is allowed.

## Rate limiting

- Login: 10 requests/minute per IP.
- Attendance check-in/check-out: 20 requests/minute per user (or IP when unauthenticated).
