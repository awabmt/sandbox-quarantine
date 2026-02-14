<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\Attendance\AttendanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GeofenceAttendanceController extends Controller
{
    public function __construct(
        private AttendanceService $attendanceService,
    ) {}

    /**
     * GET /api/v1/attendance/site
     * Active site config for the user's company.
     */
    public function site(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['ok' => false, 'code' => 'UNAUTHORIZED', 'message' => 'Unauthenticated.'], 401);
        }

        $site = $this->attendanceService->getActiveSiteForUser($user);
        if (!$site) {
            return response()->json([
                'ok' => true,
                'site' => null,
                'message' => 'No active site configured for your company.',
            ]);
        }

        $lat = (float) $site->latitude;
        $lng = (float) $site->longitude;
        $radius = (int) $site->radius_meters;

        // Don't return invalid site: coordinates (0,0) mean "not set" and cause huge distance in app
        if (abs($lat) < 0.0001 && abs($lng) < 0.0001) {
            return response()->json([
                'ok' => true,
                'site' => null,
                'message' => 'Attendance location is not set correctly. Please set it again from the control panel (HR → Settings → Attendance).',
            ]);
        }

        // Ensure minimum radius so app never shows "0 m" and blocks everyone
        if ($radius < 50) {
            $radius = 100;
        }

        return response()->json([
            'ok' => true,
            'site' => [
                'id' => $site->id,
                'name' => $site->name,
                'latitude' => $lat,
                'longitude' => $lng,
                'radius_meters' => $radius,
            ],
        ]);
    }

    /**
     * GET /api/v1/attendance/status
     */
    public function status(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['ok' => false, 'code' => 'UNAUTHORIZED', 'message' => 'Unauthenticated.'], 401);
        }

        $data = $this->attendanceService->getStatus($user);
        return response()->json(array_merge(['ok' => true], $data));
    }

    /**
     * POST /api/v1/attendance/check-in
     */
    public function checkIn(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['ok' => false, 'code' => 'UNAUTHORIZED', 'message' => 'Unauthenticated.'], 401);
        }

        $validator = Validator::make($request->all(), [
            'site_id' => 'required|uuid',
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180',
            'accuracy' => 'nullable|numeric|min:0',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'code' => 'VALIDATION_ERROR',
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $result = $this->attendanceService->checkIn(
            $user,
            $request->input('site_id'),
            (float) $request->input('lat'),
            (float) $request->input('lng'),
            $request->input('accuracy') ? (float) $request->input('accuracy') : null,
            $request->input('device_id'),
            $request->ip()
        );

        if ($result['ok']) {
            return response()->json($result);
        }

        $statusCode = match ($result['code'] ?? '') {
            'OUT_OF_RANGE', 'ALREADY_CHECKED_IN', 'SITE_INVALID', 'NO_TENANT' => 422,
            default => 422,
        };
        return response()->json($result, $statusCode);
    }

    /**
     * POST /api/v1/attendance/check-out
     */
    public function checkOut(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['ok' => false, 'code' => 'UNAUTHORIZED', 'message' => 'Unauthenticated.'], 401);
        }

        $validator = Validator::make($request->all(), [
            'site_id' => 'required|uuid',
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180',
            'accuracy' => 'nullable|numeric|min:0',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'code' => 'VALIDATION_ERROR',
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $result = $this->attendanceService->checkOut(
            $user,
            $request->input('site_id'),
            (float) $request->input('lat'),
            (float) $request->input('lng'),
            $request->input('accuracy') ? (float) $request->input('accuracy') : null,
            $request->input('device_id'),
            $request->ip()
        );

        if ($result['ok']) {
            return response()->json($result);
        }

        $statusCode = match ($result['code'] ?? '') {
            'OUT_OF_RANGE', 'NO_OPEN_ATTENDANCE', 'SITE_INVALID', 'NO_TENANT' => 422,
            default => 422,
        };
        return response()->json($result, $statusCode);
    }
}
