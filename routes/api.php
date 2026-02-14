<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EmployeeMobileController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\HrProfileController;
use App\Http\Controllers\Api\V1\HrAttendanceController;
use App\Http\Controllers\Api\V1\HrLeaveController;
use App\Http\Controllers\Api\V1\HrApprovalsController;
use App\Http\Controllers\Api\V1\HrRequestsController;
use App\Http\Controllers\Api\V1\HrPerformanceController;
use App\Http\Controllers\Api\V1\NotificationsController;
use App\Http\Controllers\Api\V1\GeofenceAttendanceController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// ===================================
// API v1 - HR Mobile App (MERP ESS)
// ===================================
Route::prefix('v1')->name('api.v1.')->group(function () {
    // Auth (public)
    Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:api-login')->name('auth.login');
    Route::get('/auth/memberships', [AuthController::class, 'memberships'])->name('auth.memberships');

    // Protected: tenant.context → auth:sanctum → tenant (tenant from user->tenant_id)
    Route::middleware(['tenant.context', 'auth:sanctum', 'tenant'])->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

        // HR Profile
        Route::get('/hr/profile', [HrProfileController::class, 'show'])->name('hr.profile');

        // HR Attendance (throttle for check-in/out)
        Route::get('/hr/attendance/today', [HrAttendanceController::class, 'today'])->name('hr.attendance.today');
        Route::get('/hr/attendance/history', [HrAttendanceController::class, 'history'])->name('hr.attendance.history');
        Route::post('/hr/attendance/check-in', [HrAttendanceController::class, 'checkIn'])->middleware('throttle:api-attendance')->name('hr.attendance.check-in');
        Route::post('/hr/attendance/check-out', [HrAttendanceController::class, 'checkOut'])->middleware('throttle:api-attendance')->name('hr.attendance.check-out');

        // HR Leave
        Route::get('/hr/leave/types', [HrLeaveController::class, 'types'])->name('hr.leave.types');
        Route::post('/hr/leave/requests', [HrLeaveController::class, 'store'])->name('hr.leave.requests.store');
        Route::get('/hr/leave/requests', [HrLeaveController::class, 'index'])->name('hr.leave.requests.index');
        Route::get('/hr/leave/requests/{id}', [HrLeaveController::class, 'show'])->name('hr.leave.requests.show');
        Route::post('/hr/leave/requests/{id}/cancel', [HrLeaveController::class, 'cancel'])->name('hr.leave.requests.cancel');

        // HR Approvals (leave)
        Route::get('/hr/approvals/leave', [HrApprovalsController::class, 'leaveIndex'])->name('hr.approvals.leave.index');
        Route::post('/hr/approvals/leave/{id}/approve', [HrApprovalsController::class, 'leaveApprove'])->name('hr.approvals.leave.approve');
        Route::post('/hr/approvals/leave/{id}/reject', [HrApprovalsController::class, 'leaveReject'])->name('hr.approvals.leave.reject');

        // HR Generic requests
        Route::get('/hr/requests/types', [HrRequestsController::class, 'types'])->name('hr.requests.types');
        Route::post('/hr/requests', [HrRequestsController::class, 'store'])->name('hr.requests.store');
        Route::get('/hr/requests', [HrRequestsController::class, 'index'])->name('hr.requests.index');
        Route::get('/hr/requests/{id}', [HrRequestsController::class, 'show'])->name('hr.requests.show');

        // HR Approvals (generic requests)
        Route::get('/hr/approvals/requests', [HrApprovalsController::class, 'requestsIndex'])->name('hr.approvals.requests.index');
        Route::post('/hr/approvals/requests/{id}/approve', [HrApprovalsController::class, 'requestApprove'])->name('hr.approvals.requests.approve');
        Route::post('/hr/approvals/requests/{id}/reject', [HrApprovalsController::class, 'requestReject'])->name('hr.approvals.requests.reject');

        // HR Performance
        Route::get('/hr/performance/cycles', [HrPerformanceController::class, 'cycles'])->name('hr.performance.cycles');
        Route::get('/hr/performance/reviews/me', [HrPerformanceController::class, 'myReview'])->name('hr.performance.reviews.me');
        Route::post('/hr/performance/reviews/me/submit', [HrPerformanceController::class, 'submitMyReview'])->name('hr.performance.reviews.me.submit');
        Route::get('/hr/performance/reviews/pending', [HrPerformanceController::class, 'pendingReviews'])->name('hr.performance.reviews.pending');
        Route::post('/hr/performance/reviews/{id}/score', [HrPerformanceController::class, 'scoreReview'])->name('hr.performance.reviews.score');
        Route::post('/hr/performance/reviews/{id}/finalize', [HrPerformanceController::class, 'finalizeReview'])->name('hr.performance.reviews.finalize');

        // Notifications
        Route::get('/notifications', [NotificationsController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/{id}/read', [NotificationsController::class, 'markRead'])->name('notifications.read');

        // Geofence attendance (site-based check-in/out with distance validation)
        Route::get('/attendance/site', [GeofenceAttendanceController::class, 'site'])->name('attendance.site');
        Route::get('/attendance/status', [GeofenceAttendanceController::class, 'status'])->name('attendance.status');
        Route::post('/attendance/check-in', [GeofenceAttendanceController::class, 'checkIn'])->middleware('throttle:geofence-attendance')->name('attendance.check-in');
        Route::post('/attendance/check-out', [GeofenceAttendanceController::class, 'checkOut'])->middleware('throttle:geofence-attendance')->name('attendance.check-out');
    });
});

// Protected API routes with tenant isolation
// حسب المواصفات MERP.1.2026.md: TenantContext → Auth → TenantMiddleware
Route::middleware(['tenant.context', 'auth:sanctum', 'tenant'])->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    Route::get('/users', function (Request $request) {
        return \App\Models\User::all();
    });
    
    Route::get('/protected', function (Request $request) {
        return response()->json([
            'message' => 'This is a protected route with tenant isolation',
            'tenant' => app('tenant'),
            'user' => $request->user()
        ]);
    });
});

// ===================================
// Employee Mobile App API
// ===================================
Route::prefix('mobile/employee')->name('api.mobile.employee.')->group(function () {
    // Public routes (no authentication required)
    Route::post('/login', [EmployeeMobileController::class, 'login'])->name('login');
    
    // Protected routes (require authentication + tenant isolation)
    // حسب المواصفات MERP.1.2026.md: TenantContext → Auth → TenantMiddleware
    Route::middleware(['tenant.context', 'auth:sanctum', 'tenant'])->group(function () {
        Route::get('/profile', [EmployeeMobileController::class, 'profile'])->name('profile');
        Route::post('/attendance/check', [EmployeeMobileController::class, 'checkAttendance'])->name('attendance.check');
        Route::get('/attendance/records', [EmployeeMobileController::class, 'attendanceRecords'])->name('attendance.records');
        Route::get('/leave/balance', [EmployeeMobileController::class, 'leaveBalance'])->name('leave.balance');
        Route::get('/requests', [EmployeeMobileController::class, 'requests'])->name('requests');
        Route::post('/email/send', [EmployeeMobileController::class, 'sendEmail'])->name('email.send');
        Route::get('/contract', [EmployeeMobileController::class, 'contract'])->name('contract');
        Route::post('/logout', [EmployeeMobileController::class, 'logout'])->name('logout');
    });
});
