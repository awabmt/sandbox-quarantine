<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\HR\Employee;
use App\Models\HR\PerformanceCycle;
use App\Models\HR\PerformanceReview;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HrPerformanceController extends BaseV1Controller
{
    /**
     * GET /api/v1/hr/performance/cycles
     */
    public function cycles(Request $request): JsonResponse
    {
        [$tenant, $employee, $error] = $this->requireEmployee($request);
        if ($error) {
            return $error;
        }

        $cycles = PerformanceCycle::where('tenant_id', $tenant->id)
            ->whereIn('status', ['active', 'closed'])
            ->orderBy('end_date', 'desc')
            ->get()
            ->map(fn ($c) => [
                'id' => $c->id,
                'name' => $c->name,
                'start_date' => $c->start_date->format('Y-m-d'),
                'end_date' => $c->end_date->format('Y-m-d'),
                'status' => $c->status,
            ]);

        return response()->json(['data' => $cycles]);
    }

    /**
     * GET /api/v1/hr/performance/reviews/me?cycle_id=...
     */
    public function myReview(Request $request): JsonResponse
    {
        [$tenant, $employee, $error] = $this->requireEmployee($request);
        if ($error) {
            return $error;
        }

        $cycleId = $request->input('cycle_id');
        if (!$cycleId) {
            return response()->json(['message' => 'cycle_id is required.'], 422);
        }

        $cycle = PerformanceCycle::where('tenant_id', $tenant->id)->find($cycleId);
        if (!$cycle) {
            return response()->json(['message' => 'Cycle not found.'], 404);
        }

        $review = PerformanceReview::where('tenant_id', $tenant->id)
            ->where('cycle_id', $cycleId)
            ->where('employee_id', $employee->id)
            ->with('cycle')
            ->first();

        if (!$review) {
            return response()->json([
                'cycle' => [
                    'id' => $cycle->id,
                    'name' => $cycle->name,
                    'start_date' => $cycle->start_date->format('Y-m-d'),
                    'end_date' => $cycle->end_date->format('Y-m-d'),
                ],
                'review' => null,
            ]);
        }

        return response()->json([
            'cycle' => [
                'id' => $review->cycle->id,
                'name' => $review->cycle->name,
                'start_date' => $review->cycle->start_date->format('Y-m-d'),
                'end_date' => $review->cycle->end_date->format('Y-m-d'),
            ],
            'review' => $this->formatReview($review),
        ]);
    }

    /**
     * POST /api/v1/hr/performance/reviews/me/submit
     */
    public function submitMyReview(Request $request): JsonResponse
    {
        [$tenant, $employee, $error] = $this->requireEmployee($request);
        if ($error) {
            return $error;
        }

        $validator = Validator::make($request->all(), [
            'cycle_id' => 'required|uuid',
            'self_score' => 'nullable|numeric|min:0|max:100',
            'self_comment' => 'nullable|string|max:2000',
        ]);
        if ($validator->fails()) {
            return response()->json(['message' => 'Validation failed', 'errors' => $validator->errors()], 422);
        }

        $cycle = PerformanceCycle::where('tenant_id', $tenant->id)->find($request->cycle_id);
        if (!$cycle) {
            return response()->json(['message' => 'Cycle not found.'], 404);
        }
        if ($cycle->status !== 'active') {
            return response()->json(['message' => 'Cycle is not active for submission.'], 400);
        }

        $review = PerformanceReview::firstOrCreate(
            [
                'tenant_id' => $tenant->id,
                'cycle_id' => $cycle->id,
                'employee_id' => $employee->id,
            ],
            [
                'manager_id' => $employee->manager_id,
                'status' => 'draft',
            ]
        );

        if ($review->status !== 'draft') {
            return response()->json(['message' => 'Review already submitted or finalized.'], 400);
        }

        $review->self_score = $request->input('self_score');
        $review->self_comment = $request->input('self_comment');
        $review->status = 'submitted';
        $review->submitted_at = now();
        $review->save();
        $review->refresh();

        return response()->json([
            'message' => 'Review submitted.',
            'review' => $this->formatReview($review),
        ]);
    }

    /**
     * GET /api/v1/hr/performance/reviews/pending (manager)
     */
    public function pendingReviews(Request $request): JsonResponse
    {
        [$tenant, $employee, $error] = $this->requireEmployee($request);
        if ($error) {
            return $error;
        }

        $reviews = PerformanceReview::where('tenant_id', $tenant->id)
            ->where('manager_id', $employee->id)
            ->whereIn('status', ['submitted', 'manager_review'])
            ->with(['employee:id,first_name,last_name,employee_number', 'cycle:id,name'])
            ->orderBy('updated_at', 'desc')
            ->get()
            ->map(fn ($r) => [
                'id' => $r->id,
                'cycle' => ['id' => $r->cycle->id, 'name' => $r->cycle->name],
                'employee' => [
                    'id' => $r->employee->id,
                    'full_name' => $r->employee->full_name,
                    'employee_number' => $r->employee->employee_number,
                ],
                'status' => $r->status,
                'self_score' => $r->self_score,
                'submitted_at' => $r->submitted_at?->toIso8601String(),
            ]);

        return response()->json(['data' => $reviews]);
    }

    /**
     * POST /api/v1/hr/performance/reviews/{id}/score (manager)
     */
    public function scoreReview(Request $request, string $id): JsonResponse
    {
        [$tenant, $employee, $error] = $this->requireEmployee($request);
        if ($error) {
            return $error;
        }

        $validator = Validator::make($request->all(), [
            'manager_score' => 'required|numeric|min:0|max:100',
            'manager_comment' => 'nullable|string|max:2000',
        ]);
        if ($validator->fails()) {
            return response()->json(['message' => 'Validation failed', 'errors' => $validator->errors()], 422);
        }

        $review = PerformanceReview::where('tenant_id', $tenant->id)
            ->where('manager_id', $employee->id)
            ->find($id);

        if (!$review) {
            return response()->json(['message' => 'Review not found.'], 404);
        }
        if (!in_array($review->status, ['submitted', 'manager_review'])) {
            return response()->json(['message' => 'Review cannot be scored in current status.'], 400);
        }

        $review->manager_score = $request->manager_score;
        $review->manager_comment = $request->input('manager_comment');
        $review->status = 'manager_review';
        $review->save();
        $review->refresh();

        return response()->json([
            'message' => 'Score saved.',
            'review' => $this->formatReview($review),
        ]);
    }

    /**
     * POST /api/v1/hr/performance/reviews/{id}/finalize (manager)
     */
    public function finalizeReview(Request $request, string $id): JsonResponse
    {
        [$tenant, $employee, $error] = $this->requireEmployee($request);
        if ($error) {
            return $error;
        }

        $review = PerformanceReview::where('tenant_id', $tenant->id)
            ->where('manager_id', $employee->id)
            ->find($id);

        if (!$review) {
            return response()->json(['message' => 'Review not found.'], 404);
        }
        if ($review->status !== 'manager_review') {
            return response()->json(['message' => 'Review must be scored before finalizing.'], 400);
        }

        $review->final_score = $review->manager_score;
        $review->status = 'finalized';
        $review->finalized_at = now();
        $review->save();
        $review->refresh();

        return response()->json([
            'message' => 'Review finalized.',
            'review' => $this->formatReview($review),
        ]);
    }

    private function formatReview(PerformanceReview $r): array
    {
        return [
            'id' => $r->id,
            'cycle_id' => $r->cycle_id,
            'employee_id' => $r->employee_id,
            'status' => $r->status,
            'self_score' => $r->self_score ? (float) $r->self_score : null,
            'manager_score' => $r->manager_score ? (float) $r->manager_score : null,
            'final_score' => $r->final_score ? (float) $r->final_score : null,
            'self_comment' => $r->self_comment,
            'manager_comment' => $r->manager_comment,
            'submitted_at' => $r->submitted_at?->toIso8601String(),
            'finalized_at' => $r->finalized_at?->toIso8601String(),
        ];
    }
}
