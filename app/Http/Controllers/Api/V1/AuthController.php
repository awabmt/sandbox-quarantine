<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\HR\Employee;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Login with company_code + email + password.
     * Returns company-scoped token (one token per company membership).
     */
    public function login(Request $request): JsonResponse
    {
        $key = 'login:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 10)) {
            return response()->json([
                'message' => 'Too many login attempts. Please try again later.',
            ], 429);
        }

        $validator = Validator::make($request->all(), [
            'company_code' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            RateLimiter::hit($key);
            return response()->json([
                'message' => 'Invalid credentials',
                'errors' => $validator->errors(),
            ], 422);
        }

        $tenant = Tenant::where('company_code', $request->company_code)->first();

        if (!$tenant) {
            RateLimiter::hit($key);
            return response()->json([
                'message' => 'Invalid company code',
            ], 404);
        }

        if (!$tenant->isActive()) {
            return response()->json([
                'message' => 'Account is suspended or inactive',
            ], 403);
        }

        $user = User::where('email', $request->email)
            ->where('tenant_id', $tenant->id)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            RateLimiter::hit($key);
            return response()->json([
                'message' => 'Invalid email or password',
            ], 401);
        }

        if (!$user->is_active) {
            return response()->json([
                'message' => 'Your account is disabled. Please contact administrator.',
            ], 403);
        }

        $employee = Employee::where('tenant_id', $tenant->id)
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)->orWhere('email', $user->email);
            })
            ->first();

        if (!$employee) {
            return response()->json([
                'message' => 'No employee record found for this account',
            ], 404);
        }

        $user->tokens()->where('name', 'mobile-app-v1')->delete();
        $token = $user->createToken('mobile-app-v1')->plainTextToken;
        $user->updateLastLogin();

        RateLimiter::clear($key);

        $roles = $this->resolveRoles($user, $employee);

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'company' => [
                'id' => $tenant->id,
                'company_code' => $tenant->company_code,
                'name' => $tenant->name,
            ],
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
                'name' => $user->name,
            ],
            'employee' => [
                'id' => $employee->id,
                'employee_number' => $employee->employee_number,
                'full_name' => $employee->full_name,
                'department' => $employee->department?->name,
                'position' => $employee->position?->title,
            ],
            'roles' => $roles,
        ]);
    }

    /**
     * List companies (memberships) for an email (before login).
     * One email can belong to multiple companies.
     */
    public function memberships(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $tenantIds = User::where('email', $request->email)
            ->where('is_active', true)
            ->pluck('tenant_id')
            ->unique();

        $tenants = Tenant::whereIn('id', $tenantIds)
            ->where('status', 'active')
            ->get();

        $memberships = $tenants->map(function (Tenant $t) use ($request) {
            $hasEmployee = Employee::where('tenant_id', $t->id)
                ->where(function ($q) use ($request) {
                    $q->where('email', $request->email);
                })
                ->exists();
            if (!$hasEmployee) {
                $hasEmployee = User::where('tenant_id', $t->id)
                    ->where('email', $request->email)
                    ->exists();
            }
            if (!$hasEmployee) {
                return null;
            }
            return [
                'company_code' => $t->company_code,
                'company_name' => $t->name,
            ];
        })->filter()->values();

        return response()->json($memberships);
    }

    /**
     * Logout: revoke current token.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()?->currentAccessToken()?->delete();
        return response()->json(['message' => 'Logged out successfully']);
    }

    private function resolveRoles(User $user, Employee $employee): array
    {
        $roles = ['employee'];
        if ($user->isAdmin() || $user->isOwner()) {
            $roles[] = 'admin';
        }
        if ($user->role === 'hr' || in_array($user->role, ['owner', 'admin'])) {
            $roles[] = 'hr';
        }
        $subordinates = Employee::where('tenant_id', $employee->tenant_id)
            ->where('manager_id', $employee->id)
            ->count();
        if ($subordinates > 0) {
            $roles[] = 'manager';
        }
        return array_values(array_unique($roles));
    }
}
