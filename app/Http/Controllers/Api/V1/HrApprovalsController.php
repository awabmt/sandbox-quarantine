<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\HR\Employee;
use App\Models\HR\Leave;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HrApprovalsController extends BaseV1Controller
{
    /**
     * GET /api/v1/hr/approvals/leave
     * Pending leave requests for current user (as manager/HR).
     */
    public function leaveIndex(Request $request): JsonResponse
    {
        [$tenant, $employee, $error] = $this->requireEmployee($request);
        if ($error) {
            return $error;
        }

        $isManager = Employee::where('tenant_id', $tenant->id)
            ->where('manager_id', $employee->id)
            ->exists();
        $isHrByRole = in_array($request->user()?->role ?? '', ['owner', 'admin', 'hr']);
        $isHrByPosition = $this->isHrByPosition($employee);

        if (!$isManager && !$isHrByRole && !$isHrByPosition) {
            return response()->json(['data' => []]);
        }

        $query = Leave::where('tenant_id', $tenant->id)
            ->whereIn('status', ['pending', 'قيد_المراجعة']);

        if (!$isHrByRole && !$isHrByPosition && $isManager) {
            $subordinateIds = Employee::where('tenant_id', $tenant->id)
                ->where('manager_id', $employee->id)
                ->pluck('id');
            $query->whereIn('employee_id', $subordinateIds);
        }

        $leaves = $query->with('employee:id,first_name,last_name,employee_number')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($l) {
                return [
                    'id' => $l->id,
                    'employee' => [
                        'id' => $l->employee->id,
                        'full_name' => $l->employee->full_name,
                        'employee_number' => $l->employee->employee_number,
                    ],
                    'leave_type' => $l->leave_type,
                    'start_date' => $l->start_date->format('Y-m-d'),
                    'end_date' => $l->end_date->format('Y-m-d'),
                    'days_count' => $l->days_count,
                    'reason' => $l->reason,
                    'status' => $l->status,
                    'created_at' => $l->created_at->toIso8601String(),
                ];
            });

        return response()->json(['data' => $leaves]);
    }

    /**
     * POST /api/v1/hr/approvals/leave/{id}/approve
     */
    public function leaveApprove(Request $request, string $id): JsonResponse
    {
        [$tenant, $employee, $error] = $this->requireEmployee($request);
        if ($error) {
            return $error;
        }

        $leave = Leave::where('tenant_id', $tenant->id)->find($id);
        if (!$leave) {
            return response()->json(['message' => 'Leave request not found.'], 404);
        }
        if (!in_array($leave->status, ['pending', 'قيد_المراجعة'], true)) {
            return response()->json(['message' => 'Leave request is not pending.'], 400);
        }

        $canApprove = $this->canApproveLeave($tenant, $employee, $leave, $request->user());
        if (!$canApprove) {
            return response()->json(['message' => 'You are not allowed to approve this leave.'], 403);
        }

        $leave->update([
            'status' => 'approved',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
        ]);

        return response()->json([
            'message' => 'Leave approved.',
            'leave' => [
                'id' => $leave->id,
                'status' => $leave->status,
            ],
        ]);
    }

    /**
     * POST /api/v1/hr/approvals/leave/{id}/reject
     */
    public function leaveReject(Request $request, string $id): JsonResponse
    {
        [$tenant, $employee, $error] = $this->requireEmployee($request);
        if ($error) {
            return $error;
        }

        $validator = Validator::make($request->all(), [
            'rejection_reason' => 'nullable|string|max:1000',
        ]);
        if ($validator->fails()) {
            return response()->json(['message' => 'Validation failed', 'errors' => $validator->errors()], 422);
        }

        $leave = Leave::where('tenant_id', $tenant->id)->find($id);
        if (!$leave) {
            return response()->json(['message' => 'Leave request not found.'], 404);
        }
        if (!in_array($leave->status, ['pending', 'قيد_المراجعة'], true)) {
            return response()->json(['message' => 'Leave request is not pending.'], 400);
        }

        $canApprove = $this->canApproveLeave($tenant, $employee, $leave, $request->user());
        if (!$canApprove) {
            return response()->json(['message' => 'You are not allowed to reject this leave.'], 403);
        }

        $leave->update([
            'status' => 'rejected',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
            'rejection_reason' => $request->input('rejection_reason'),
        ]);

        return response()->json([
            'message' => 'Leave rejected.',
            'leave' => [
                'id' => $leave->id,
                'status' => $leave->status,
            ],
        ]);
    }

    /**
     * GET /api/v1/hr/approvals/requests
     * Pending generic HR requests (for manager/HR).
     */
    public function requestsIndex(Request $request): JsonResponse
    {
        [$tenant, $employee, $error] = $this->requireEmployee($request);
        if ($error) {
            return $error;
        }

        $isManager = Employee::where('tenant_id', $tenant->id)
            ->where('manager_id', $employee->id)
            ->exists();
        $isHrByRole = in_array($request->user()?->role ?? '', ['owner', 'admin', 'hr']);
        $isHrByPosition = $this->isHrByPosition($employee);

        if (!$isManager && !$isHrByRole && !$isHrByPosition) {
            return response()->json(['data' => []]);
        }

        $query = \App\Models\HR\HrRequest::where('tenant_id', $tenant->id)
            ->whereIn('status', ['pending', 'قيد_المراجعة']);
        if (!$isHrByRole && !$isHrByPosition && $isManager) {
            $subordinateIds = Employee::where('tenant_id', $tenant->id)
                ->where('manager_id', $employee->id)
                ->pluck('id');
            $query->whereIn('employee_id', $subordinateIds);
        }

        $items = $query->with('employee:id,first_name,last_name,employee_number')
            ->orderBy('created_at', 'desc')
            ->get()
            ->filter(fn ($r) => $r->relationLoaded('employee') && $r->employee !== null)
            ->values()
            ->map(fn ($r) => [
                'id' => $r->id,
                'request_type' => $r->request_type,
                'employee' => [
                    'id' => $r->employee->id,
                    'full_name' => $r->employee->full_name,
                    'employee_number' => $r->employee->employee_number,
                ],
                'title' => $r->title,
                'body' => $r->body,
                'status' => $r->status,
                'created_at' => $r->created_at->toIso8601String(),
            ]);

        return response()->json(['data' => $items]);
    }

    /**
     * POST /api/v1/hr/approvals/requests/{id}/approve
     */
    public function requestApprove(Request $request, string $id): JsonResponse
    {
        [$tenant, $employee, $error] = $this->requireEmployee($request);
        if ($error) {
            return $error;
        }

        $hrRequest = \App\Models\HR\HrRequest::where('tenant_id', $tenant->id)->find($id);
        if (!$hrRequest) {
            return response()->json(['message' => 'Request not found.'], 404);
        }
        if (!in_array($hrRequest->status, ['pending', 'قيد_المراجعة'], true)) {
            return response()->json(['message' => 'Request is not pending.'], 400);
        }

        $hrRequest->update([
            'status' => 'approved',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
        ]);

        return response()->json([
            'message' => 'Request approved.',
            'request' => ['id' => $hrRequest->id, 'status' => $hrRequest->status],
        ]);
    }

    /**
     * POST /api/v1/hr/approvals/requests/{id}/reject
     */
    public function requestReject(Request $request, string $id): JsonResponse
    {
        [$tenant, $employee, $error] = $this->requireEmployee($request);
        if ($error) {
            return $error;
        }

        $hrRequest = \App\Models\HR\HrRequest::where('tenant_id', $tenant->id)->find($id);
        if (!$hrRequest) {
            return response()->json(['message' => 'Request not found.'], 404);
        }
        if (!in_array($hrRequest->status, ['pending', 'قيد_المراجعة'], true)) {
            return response()->json(['message' => 'Request is not pending.'], 400);
        }

        $hrRequest->update([
            'status' => 'rejected',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
            'rejection_reason' => $request->input('rejection_reason'),
        ]);

        return response()->json([
            'message' => 'Request rejected.',
            'request' => ['id' => $hrRequest->id, 'status' => $hrRequest->status],
        ]);
    }

    private function canApproveLeave($tenant, $employee, Leave $leave, $user): bool
    {
        if (in_array($user->role ?? '', ['owner', 'admin', 'hr'])) {
            return true;
        }
        if ($this->isHrByPosition($employee)) {
            return true;
        }
        $requester = $leave->employee;
        return $requester->manager_id === $employee->id;
    }

    /**
     * Same logic as panel: employee is HR if their position title indicates manager/HR.
     */
    private function isHrByPosition(Employee $employee): bool
    {
        $employee->loadMissing('position');
        $title = strtolower($employee->position?->title ?? '');

        return str_contains($title, 'مدير')
            || str_contains($title, 'manager')
            || str_contains($title, 'hr')
            || str_contains($title, 'موارد بشرية');
    }
}
