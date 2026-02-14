<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\HR\HrRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HrRequestsController extends BaseV1Controller
{
    public const REQUEST_TYPES = [
        'permission' => 'Permission Request',
        'remote_work' => 'Remote Work Request',
        'overtime' => 'Overtime Request',
        'transfer' => 'Transfer Request',
        'other' => 'Other Request',
    ];

    /**
     * GET /api/v1/hr/requests/types
     */
    public function types(Request $request): JsonResponse
    {
        $list = [];
        foreach (self::REQUEST_TYPES as $code => $label) {
            $list[] = ['code' => $code, 'name' => $label];
        }
        return response()->json($list);
    }

    /**
     * POST /api/v1/hr/requests
     */
    public function store(Request $request): JsonResponse
    {
        [$tenant, $employee, $error] = $this->requireEmployee($request);
        if ($error) {
            return $error;
        }

        $validator = Validator::make($request->all(), [
            'request_type' => 'required|string|in:' . implode(',', array_keys(self::REQUEST_TYPES)),
            'title' => 'nullable|string|max:255',
            'body' => 'required|string|max:5000',
            'attachment_path' => 'nullable|string|max:500',
        ]);
        if ($validator->fails()) {
            return response()->json(['message' => 'Validation failed', 'errors' => $validator->errors()], 422);
        }

        $hrRequest = new HrRequest();
        $hrRequest->tenant_id = $tenant->id;
        $hrRequest->employee_id = $employee->id;
        $hrRequest->request_type = $request->request_type;
        $hrRequest->title = $request->title ?? self::REQUEST_TYPES[$request->request_type] ?? 'Request';
        $hrRequest->body = $request->body;
        $hrRequest->attachment_path = $request->attachment_path;
        $hrRequest->status = 'pending';
        $hrRequest->save();
        $hrRequest->refresh();

        return response()->json($this->formatRequest($hrRequest), 201);
    }

    /**
     * GET /api/v1/hr/requests
     */
    public function index(Request $request): JsonResponse
    {
        [$tenant, $employee, $error] = $this->requireEmployee($request);
        if ($error) {
            return $error;
        }

        $items = HrRequest::where('tenant_id', $tenant->id)
            ->where('employee_id', $employee->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(fn ($r) => $this->formatRequest($r));

        return response()->json(['data' => $items]);
    }

    /**
     * GET /api/v1/hr/requests/{id}
     */
    public function show(Request $request, string $id): JsonResponse
    {
        [$tenant, $employee, $error] = $this->requireEmployee($request);
        if ($error) {
            return $error;
        }

        $hrRequest = HrRequest::where('tenant_id', $tenant->id)
            ->where('employee_id', $employee->id)
            ->find($id);

        if (!$hrRequest) {
            return response()->json(['message' => 'Request not found.'], 404);
        }

        return response()->json($this->formatRequest($hrRequest));
    }

    private function formatRequest(HrRequest $r): array
    {
        return [
            'id' => $r->id,
            'request_type' => $r->request_type,
            'title' => $r->title,
            'body' => $r->body,
            'attachment_path' => $r->attachment_path,
            'status' => $r->status,
            'approved_by' => $r->approved_by,
            'approved_at' => $r->approved_at?->toIso8601String(),
            'rejection_reason' => $r->rejection_reason,
            'created_at' => $r->created_at->toIso8601String(),
        ];
    }
}
