<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\HR\Employee;
use App\Models\Tenant;
use Illuminate\Http\Request;

abstract class BaseV1Controller extends Controller
{
    /**
     * Get current tenant from authenticated user (tenant_id on user).
     */
    protected function tenant(Request $request): ?Tenant
    {
        $user = $request->user();
        if (!$user?->tenant_id) {
            return null;
        }
        return Tenant::find($user->tenant_id);
    }

    /**
     * Get current employee for the authenticated user in current tenant.
     */
    protected function currentEmployee(Request $request): ?Employee
    {
        $tenant = $this->tenant($request);
        if (!$tenant) {
            return null;
        }
        $user = $request->user();
        return Employee::where('tenant_id', $tenant->id)
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)->orWhere('email', $user->email);
            })
            ->first();
    }

    /**
     * Ensure tenant and employee exist; return 404 JSON if not.
     */
    protected function requireEmployee(Request $request): array
    {
        $tenant = $this->tenant($request);
        if (!$tenant) {
            return [null, null, response()->json(['message' => 'Tenant not found.'], 403)];
        }
        $employee = $this->currentEmployee($request);
        if (!$employee) {
            return [null, null, response()->json(['message' => 'Employee record not found.'], 404)];
        }
        return [$tenant, $employee, null];
    }
}
