<?php

namespace App\Services\Attendance;

use App\Models\Attendance;
use App\Models\CompanySite;
use App\Models\User;
use App\Services\Geo\GeoDistanceService;
use Illuminate\Support\Facades\DB;

class AttendanceService
{
    public function __construct(
        private GeoDistanceService $geo,
    ) {}

    /**
     * MVP: first active site for the user's tenant.
     */
    public function getActiveSiteForUser(User $user): ?CompanySite
    {
        $tenantId = $user->tenant_id;
        if (!$tenantId) {
            return null;
        }

        return CompanySite::where('tenant_id', $tenantId)
            ->active()
            ->first();
    }

    /**
     * Current status: is checked in, and last open/closed attendance.
     */
    public function getStatus(User $user): array
    {
        $tenantId = $user->tenant_id;
        if (!$tenantId) {
            return [
                'is_checked_in' => false,
                'attendance_id' => null,
                'checkin_at' => null,
                'checkout_at' => null,
                'site_id' => null,
            ];
        }

        $open = Attendance::where('tenant_id', $tenantId)
            ->where('user_id', $user->id)
            ->open()
            ->first();

        if ($open) {
            return [
                'is_checked_in' => true,
                'attendance_id' => $open->id,
                'checkin_at' => $open->checkin_at?->toIso8601String(),
                'checkout_at' => null,
                'site_id' => $open->site_id,
            ];
        }

        $last = Attendance::where('tenant_id', $tenantId)
            ->where('user_id', $user->id)
            ->closed()
            ->latest('checkout_at')
            ->first();

        return [
            'is_checked_in' => false,
            'attendance_id' => $last?->id,
            'checkin_at' => $last?->checkin_at?->toIso8601String(),
            'checkout_at' => $last?->checkout_at?->toIso8601String(),
            'site_id' => $last?->site_id,
        ];
    }

    /**
     * Check-in: validate site, distance, no open attendance; create record.
     */
    public function checkIn(User $user, string $siteId, float $lat, float $lng, ?float $accuracy = null, ?string $deviceId = null, ?string $ipAddress = null): array
    {
        $tenantId = $user->tenant_id;
        if (!$tenantId) {
            return ['ok' => false, 'code' => 'NO_TENANT', 'message' => 'User has no company context.'];
        }

        $site = CompanySite::where('tenant_id', $tenantId)->where('id', $siteId)->active()->first();
        if (!$site) {
            return ['ok' => false, 'code' => 'SITE_INVALID', 'message' => 'Site not found or inactive.'];
        }

        $existingOpen = Attendance::where('tenant_id', $tenantId)
            ->where('user_id', $user->id)
            ->open()
            ->first();
        if ($existingOpen) {
            return ['ok' => false, 'code' => 'ALREADY_CHECKED_IN', 'message' => 'Already checked in. Check out first.'];
        }

        $distanceMeters = (int) round($this->geo->haversineMeters(
            (float) $site->latitude,
            (float) $site->longitude,
            $lat,
            $lng
        ));

        if ($distanceMeters > $site->radius_meters) {
            return [
                'ok' => false,
                'code' => 'OUT_OF_RANGE',
                'message' => 'Out of range',
                'distance_meters' => $distanceMeters,
                'allowed_radius' => $site->radius_meters,
            ];
        }

        return DB::transaction(function () use ($user, $tenantId, $site, $lat, $lng, $distanceMeters, $deviceId, $ipAddress) {
            $attendance = Attendance::create([
                'tenant_id' => $tenantId,
                'user_id' => $user->id,
                'site_id' => $site->id,
                'checkin_at' => now(),
                'checkin_lat' => $lat,
                'checkin_lng' => $lng,
                'checkin_distance_meters' => $distanceMeters,
                'status' => 'open',
                'device_id' => $deviceId,
                'ip_address' => $ipAddress,
            ]);

            return [
                'ok' => true,
                'attendance_id' => $attendance->id,
                'distance_meters' => $distanceMeters,
                'allowed_radius' => $site->radius_meters,
                'message' => 'Checked in',
            ];
        });
    }

    /**
     * Check-out: validate open attendance, site, distance; close record.
     */
    public function checkOut(User $user, string $siteId, float $lat, float $lng, ?float $accuracy = null, ?string $deviceId = null, ?string $ipAddress = null): array
    {
        $tenantId = $user->tenant_id;
        if (!$tenantId) {
            return ['ok' => false, 'code' => 'NO_TENANT', 'message' => 'User has no company context.'];
        }

        $open = Attendance::where('tenant_id', $tenantId)
            ->where('user_id', $user->id)
            ->open()
            ->first();
        if (!$open) {
            return ['ok' => false, 'code' => 'NO_OPEN_ATTENDANCE', 'message' => 'No open attendance. Check in first.'];
        }

        $site = CompanySite::where('tenant_id', $tenantId)->where('id', $siteId)->active()->first();
        if (!$site) {
            return ['ok' => false, 'code' => 'SITE_INVALID', 'message' => 'Site not found or inactive.'];
        }

        $distanceMeters = (int) round($this->geo->haversineMeters(
            (float) $site->latitude,
            (float) $site->longitude,
            $lat,
            $lng
        ));

        if ($distanceMeters > $site->radius_meters) {
            return [
                'ok' => false,
                'code' => 'OUT_OF_RANGE',
                'message' => 'Out of range',
                'distance_meters' => $distanceMeters,
                'allowed_radius' => $site->radius_meters,
            ];
        }

        return DB::transaction(function () use ($open, $lat, $lng, $distanceMeters, $site, $deviceId, $ipAddress) {
            $open->update([
                'checkout_at' => now(),
                'checkout_lat' => $lat,
                'checkout_lng' => $lng,
                'checkout_distance_meters' => $distanceMeters,
                'status' => 'closed',
                'device_id' => $open->device_id ?? $deviceId,
                'ip_address' => $open->ip_address ?? $ipAddress,
            ]);

            return [
                'ok' => true,
                'attendance_id' => $open->id,
                'distance_meters' => $distanceMeters,
                'allowed_radius' => $site->radius_meters,
                'message' => 'Checked out',
            ];
        });
    }
}
