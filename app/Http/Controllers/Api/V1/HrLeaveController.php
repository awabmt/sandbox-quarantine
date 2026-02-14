<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\HR\Leave;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HrLeaveController extends BaseV1Controller
{
    public const LEAVE_TYPES = [
        'annual' => 'Annual Leave',
        'sick' => 'Sick Leave',
        'emergency' => 'Emergency Leave',
        'unpaid' => 'Unpaid Leave',
        'maternity' => 'Maternity Leave',
        'paternity' => 'Paternity Leave',
        'hajj' => 'Hajj Leave',
        'bereavement' => 'Bereavement Leave',
    ];

    /**
     * GET /api/v1/hr/leave/types
     */
    public function types(Request $request): JsonResponse
    {
        $list = [];
        foreach (self::LEAVE_TYPES as $code => $label) {
            $list[] = ['code' => $code, 'name' => $label];
        }
        return response()->json($list);
    }

    /**
     * POST /api/v1/hr/leave/requests
     */
    public function store(Request $request): JsonResponse
    {
        [$tenant, $employee, $error] = $this->requireEmployee($request);
        if ($error) {
            return $error;
        }

        $validator = Validator::make($request->all(), [
            'leave_type' => 'required|string|in:' . implode(',', array_keys(self::LEAVE_TYPES)),
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:2000',
            'attachment_path' => 'nullable|string|max:500',
        ]);
        if ($validator->fails()) {
            return response()->json(['message' => 'Validation failed', 'errors' => $validator->errors()], 422);
        }

        $leave = new Leave();
        $leave->tenant_id = $tenant->id;
        $leave->employee_id = $employee->id;
        $leave->leave_type = $request->leave_type;
        $leave->start_date = $request->start_date;
        $leave->end_date = $request->end_date;
        $leave->reason = $request->reason;
        $leave->attachment_path = $request->attachment_path;
        $leave->status = 'pending';
        $leave->save();
        $leave->refresh();

        return response()->json($this->formatLeave($leave), 201);
    }

    /**
     * GET /api/v1/hr/leave/requests
     */
    public function index(Request $request): JsonResponse
    {
        [$tenant, $employee, $error] = $this->requireEmployee($request);
        if ($error) {
            return $error;
        }

        $leaves = Leave::where('tenant_id', $tenant->id)
            ->where('employee_id', $employee->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(fn ($l) => $this->formatLeave($l));

        return response()->json(['data' => $leaves]);
    }

    /**
     * GET /api/v1/hr/leave/requests/{id}
     */
    public function show(Request $request, string $id): JsonResponse
    {
        [$tenant, $employee, $error] = $this->requireEmployee($request);
        if ($error) {
            return $error;
        }

        $leave = Leave::where('tenant_id', $tenant->id)
            ->where('employee_id', $employee->id)
            ->find($id);

        if (!$leave) {
            return response()->json(['message' => 'Leave request not found.'], 404);
        }

        return response()->json($this->formatLeave($leave));
    }

    /**
     * POST /api/v1/hr/leave/requests/{id}/cancel
     */
    public function cancel(Request $request, string $id): JsonResponse
    {
        [$tenant, $employee, $error] = $this->requireEmployee($request);
        if ($error) {
            return $error;
        }

        $leave = Leave::where('tenant_id', $tenant->id)
            ->where('employee_id', $employee->id)
            ->find($id);

        if (!$leave) {
            return response()->json(['message' => 'Leave request not found.'], 404);
        }

        if (!$leave->cancel()) {
            return response()->json([
                'message' => 'Leave request cannot be cancelled in its current status.',
            ], 400);
        }

        return response()->json($this->formatLeave($leave->fresh()));
    }

    private function formatLeave(Leave $l): array
    {
        return [
            'id' => $l->id,
            'leave_type' => $l->leave_type,
            'start_date' => $l->start_date->format('Y-m-d'),
            'end_date' => $l->end_date->format('Y-m-d'),
            'days_count' => $l->days_count,
            'reason' => $l->reason,
            'attachment_path' => $l->attachment_path,
            'status' => $l->status,
            'approved_by' => $l->approved_by,
            'approved_at' => $l->approved_at?->toIso8601String(),
            'rejection_reason' => $l->rejection_reason,
            'created_at' => $l->created_at->toIso8601String(),
        ];
    }
}
