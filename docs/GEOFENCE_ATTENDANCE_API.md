# Geofence-based Attendance API

Check-in and check-out are allowed only when the user is within the configured radius of an assigned site. Distance is **recalculated on the server** (haversine); the client is not trusted.

## Authentication

All endpoints require `Authorization: Bearer <token>` (Sanctum). The user's `tenant_id` (company) is used for scoping; the user must belong to the company that owns the site.

## Endpoints

### GET /api/v1/attendance/site

Returns the active site configuration for the user's company (MVP: first active site).

**Response (200):**
```json
{
  "ok": true,
  "site": {
    "id": "uuid",
    "name": "Main Office",
    "latitude": 24.7136,
    "longitude": 46.6753,
    "radius_meters": 100
  }
}
```

If no site is configured:
```json
{
  "ok": true,
  "site": null,
  "message": "No active site configured for your company."
}
```

---

### GET /api/v1/attendance/status

Returns current attendance status.

**Response (200):**
```json
{
  "ok": true,
  "is_checked_in": true,
  "attendance_id": "uuid",
  "checkin_at": "2026-02-02T10:00:00.000000Z",
  "checkout_at": null,
  "site_id": "uuid"
}
```

---

### POST /api/v1/attendance/check-in

**Request:**
```json
{
  "site_id": "uuid",
  "lat": 24.7136,
  "lng": 46.6753,
  "accuracy": 12,
  "device_id": "optional-device-id"
}
```

- `site_id`: required (UUID)
- `lat`: required, -90 to 90
- `lng`: required, -180 to 180
- `accuracy`: optional (meters)
- `device_id`: optional

**Success (200):**
```json
{
  "ok": true,
  "attendance_id": "uuid",
  "distance_meters": 50,
  "allowed_radius": 100,
  "message": "Checked in"
}
```

**Out of range (422):**
```json
{
  "ok": false,
  "code": "OUT_OF_RANGE",
  "message": "Out of range",
  "distance_meters": 180,
  "allowed_radius": 100
}
```

**Already checked in (422):**
```json
{
  "ok": false,
  "code": "ALREADY_CHECKED_IN",
  "message": "Already checked in. Check out first."
}
```

**Invalid site (422):**
```json
{
  "ok": false,
  "code": "SITE_INVALID",
  "message": "Site not found or inactive."
}
```

---

### POST /api/v1/attendance/check-out

Same request body as check-in.

**Success (200):** Same shape as check-in (with `message`: "Checked out").

**No open attendance (422):**
```json
{
  "ok": false,
  "code": "NO_OPEN_ATTENDANCE",
  "message": "No open attendance. Check in first."
}
```

**Out of range (422):** Same as check-in.

---

## Rate limit

Check-in and check-out: **30 requests per minute** per user (or IP when unauthenticated).

## Data stored

- `attendances` table: `checkin_at`, `checkout_at`, `checkin_lat`, `checkin_lng`, `checkout_lat`, `checkout_lng`, `checkin_distance_meters`, `checkout_distance_meters`, `status` (open/closed), `device_id`, `ip_address`. All distance and coordinates are set by the server.

## Setup

1. Run migrations: `php artisan migrate`
2. Create at least one `company_sites` row per tenant (company): `tenant_id`, `name`, `latitude`, `longitude`, `radius_meters`, `is_active = true`.
