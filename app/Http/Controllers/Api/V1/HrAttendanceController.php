<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\HR\Attendance;
use App\Models\HR\Leave;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HrAttendanceController extends BaseV1Controller
{
    /**
     * POST /api/v1/hr/attendance/check-in
     * Request: latitude, longitude, accuracy_meters, source (optional)
     */
    public function checkIn(Request $request): JsonResponse
    {
        [$tenant, $employee, $error] = $this->requireEmployee($request);
        if ($error) {
            return $error;
        }

        $validator = Validator::make($request->all(), [
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'accuracy_meters' => 'nullable|numeric|min:0',
            'source' => 'nullable|string|in:mobile,web',
        ]);
        if ($validator->fails()) {
            return response()->json(['message' => 'Validation failed', 'errors' => $validator->errors()], 422);
        }

        $lat = (float) $request->input('latitude');
        $lng = (float) $request->input('longitude');
        $accuracy = $request->input('accuracy_meters');
        $source = $request->input('source', 'mobile');

        if (!$this->validateGeofence($tenant, $lat, $lng)) {
            return response()->json([
                'message' => 'Check-in is only allowed within company designated locations.',
            ], 403);
        }

        $hasLeaveToday = Leave::where('tenant_id', $tenant->id)
            ->where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->whereDate('start_date', '<=', today())
            ->whereDate('end_date', '>=', today())
            ->exists();

        if ($hasLeaveToday) {
            return response()->json([
                'message' => 'You have an approved leave today, cannot check in.',
            ], 400);
        }

        $today = today();
        $todayAttendance = Attendance::firstOrCreate(
            [
                'tenant_id' => $tenant->id,
                'employee_id' => $employee->id,
                'date' => $today,
            ],
            [
                'scheduled_in' => '09:00:00',
                'scheduled_out' => '17:00:00',
                'status' => 'present',
            ]
        );

        if ($todayAttendance->check_in) {
            return response()->json([
                'message' => 'Already checked in for today. Check out first if you need to leave.',
            ], 400);
        }

        $checkTime = now()->format('H:i:s');
        $todayAttendance->check_in = $checkTime;
        $todayAttendance->check_in_lat = $lat;
        $todayAttendance->check_in_lng = $lng;
        $scheduledIn = Carbon::parse($todayAttendance->scheduled_in);
        $checkInTime = Carbon::parse($checkTime);
        if ($checkInTime->greaterThan($scheduledIn)) {
            $todayAttendance->late_minutes = $scheduledIn->diffInMinutes($checkInTime);
            $todayAttendance->status = 'late';
        } else {
            $todayAttendance->status = 'present';
        }
        $todayAttendance->save();
        $todayAttendance->refresh();

        return response()->json([
            'message' => 'Checked in successfully at ' . $checkTime,
            'attendance' => $this->formatAttendance($todayAttendance),
        ]);
    }

    /**
     * POST /api/v1/hr/attendance/check-out
     */
    public function checkOut(Request $request): JsonResponse
    {
        [$tenant, $employee, $error] = $this->requireEmployee($request);
        if ($error) {
            return $error;
        }

        $validator = Validator::make($request->all(), [
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'accuracy_meters' => 'nullable|numeric|min:0',
            'source' => 'nullable|string|in:mobile,web',
        ]);
        if ($validator->fails()) {
            return response()->json(['message' => 'Validation failed', 'errors' => $validator->errors()], 422);
        }

        $lat = (float) $request->input('latitude');
        $lng = (float) $request->input('longitude');

        if (!$this->validateGeofence($tenant, $lat, $lng)) {
            return response()->json([
                'message' => 'Check-out is only allowed within company designated locations.',
            ], 403);
        }

        $todayAttendance = Attendance::where('tenant_id', $tenant->id)
            ->where('employee_id', $employee->id)
            ->where('date', today())
            ->first();

        if (!$todayAttendance || !$todayAttendance->check_in) {
            return response()->json([
                'message' => 'No check-in found for today. Please check in first.',
            ], 400);
        }

        if ($todayAttendance->check_out) {
            return response()->json([
                'message' => 'Already checked out for today.',
            ], 400);
        }

        $checkTime = now()->format('H:i:s');
        $todayAttendance->check_out = $checkTime;
        $todayAttendance->check_out_lat = $lat;
        $todayAttendance->check_out_lng = $lng;
        $todayAttendance->save();
        $todayAttendance->refresh();

        return response()->json([
            'message' => 'Checked out successfully at ' . $checkTime,
            'attendance' => $this->formatAttendance($todayAttendance),
        ]);
    }

    /**
     * GET /api/v1/hr/attendance/today
     */
    public function today(Request $request): JsonResponse
    {
        [$tenant, $employee, $error] = $this->requireEmployee($request);
        if ($error) {
            return $error;
        }

        $attendance = Attendance::where('tenant_id', $tenant->id)
            ->where('employee_id', $employee->id)
            ->where('date', today())
            ->first();

        return response()->json([
            'date' => today()->format('Y-m-d'),
            'attendance' => $attendance ? $this->formatAttendance($attendance) : null,
        ]);
    }

    /**
     * GET /api/v1/hr/attendance/history?from=YYYY-MM-DD&to=YYYY-MM-DD
     */
    public function history(Request $request): JsonResponse
    {
        [$tenant, $employee, $error] = $this->requireEmployee($request);
        if ($error) {
            return $error;
        }

        $from = $request->input('from', today()->startOfMonth()->format('Y-m-d'));
        $to = $request->input('to', today()->format('Y-m-d'));

        $records = Attendance::where('tenant_id', $tenant->id)
            ->where('employee_id', $employee->id)
            ->whereBetween('date', [$from, $to])
            ->orderBy('date', 'desc')
            ->get()
            ->map(fn ($a) => $this->formatAttendance($a));

        return response()->json([
            'from' => $from,
            'to' => $to,
            'records' => $records,
        ]);
    }

    private function validateGeofence($tenant, float $lat, float $lng): bool
    {
        $locations = $tenant->settings['attendance_locations'] ?? null;
        if (empty($locations) || !is_array($locations)) {
            return true;
        }
        foreach ($locations as $loc) {
            $centerLat = (float) ($loc['latitude'] ?? 0);
            $centerLng = (float) ($loc['longitude'] ?? 0);
            $radiusMeters = (float) ($loc['radius_meters'] ?? 500);
            if ($this->distanceMeters($lat, $lng, $centerLat, $centerLng) <= $radiusMeters) {
                return true;
            }
        }
        return false;
    }

    private function distanceMeters(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }

    private function formatAttendance(Attendance $a): array
    {
        return [
            'id' => $a->id,
            'date' => $a->date->format('Y-m-d'),
            'check_in' => $a->check_in,
            'check_out' => $a->check_out,
            'status' => $a->status,
            'late_minutes' => (int) ($a->late_minutes ?? 0),
            'working_hours' => (float) ($a->working_hours ?? 0),
            'overtime_minutes' => (int) ($a->overtime_minutes ?? 0),
        ];
    }
}
