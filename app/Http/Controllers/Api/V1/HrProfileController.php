<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HrProfileController extends BaseV1Controller
{
    /**
     * GET /api/v1/hr/profile
     * Employee master data for current user in current company.
     */
    public function show(Request $request): JsonResponse
    {
        [$tenant, $employee, $error] = $this->requireEmployee($request);
        if ($error) {
            return $error;
        }

        $employee->load(['department', 'position', 'manager']);

        return response()->json([
            'id' => $employee->id,
            'employee_number' => $employee->employee_number,
            'first_name' => $employee->first_name,
            'last_name' => $employee->last_name,
            'full_name' => $employee->full_name,
            'email' => $employee->email,
            'phone' => $employee->phone,
            'national_id' => $employee->national_id,
            'birth_date' => $employee->birth_date?->format('Y-m-d'),
            'gender' => $employee->gender,
            'nationality' => $employee->nationality,
            'marital_status' => $employee->marital_status,
            'address' => $employee->address,
            'city' => $employee->city,
            'photo_path' => $employee->photo_path,
            'department' => $employee->department ? [
                'id' => $employee->department->id,
                'name' => $employee->department->name,
            ] : null,
            'position' => $employee->position ? [
                'id' => $employee->position->id,
                'title' => $employee->position->title,
            ] : null,
            'manager' => $employee->manager ? [
                'id' => $employee->manager->id,
                'name' => $employee->manager->full_name,
            ] : null,
            'hire_date' => $employee->hire_date?->format('Y-m-d'),
            'employment_status' => $employee->employment_status,
            'employment_type' => $employee->employment_type,
            'is_active' => $employee->is_active,
        ]);
    }
}
