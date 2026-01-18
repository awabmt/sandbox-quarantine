<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EmployeeMobileController;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// ===================================
// Employee Mobile App API
// ===================================
Route::prefix('mobile/employee')->name('api.mobile.employee.')->group(function () {
    // Public routes (no authentication required)
    Route::post('/login', [EmployeeMobileController::class, 'login'])->name('login');
    
    // Protected routes (require authentication)
    Route::middleware('auth:sanctum')->group(function () {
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
