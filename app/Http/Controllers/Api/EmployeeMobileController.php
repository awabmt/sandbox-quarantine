<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HR\{Employee, Attendance, Leave, EmploymentContract};
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class EmployeeMobileController extends Controller
{
    /**
     * تسجيل دخول الموظف للتطبيق الجوال
     * كود الشركة + البريد الإلكتروني + كلمة المرور
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'company_code' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => app()->getLocale() === 'ar' ? 'بيانات الدخول غير صحيحة' : 'Invalid credentials',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // البحث عن الشركة بالكود
            $tenant = Tenant::where('company_code', $request->company_code)->first();

            if (!$tenant) {
                return response()->json([
                    'success' => false,
                    'message' => app()->getLocale() === 'ar' ? 'كود الشركة غير صحيح' : 'Invalid company code'
                ], 404);
            }

            // التحقق من أن الشركة نشطة
            if (!$tenant->isActive()) {
                return response()->json([
                    'success' => false,
                    'message' => app()->getLocale() === 'ar' ? 'الحساب معلق أو غير نشط' : 'Account is suspended or inactive'
                ], 403);
            }

            // البحث عن المستخدم بالبريد الإلكتروني والشركة
            $user = User::where('email', $request->email)
                ->where('tenant_id', $tenant->id)
                ->first();

            if (!$user || !Hash::check($request->password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => app()->getLocale() === 'ar' ? 'البريد الإلكتروني أو كلمة المرور غير صحيحة' : 'Invalid email or password'
                ], 401);
            }

            // التحقق من أن المستخدم نشط
            if (!$user->is_active) {
                return response()->json([
                    'success' => false,
                    'message' => app()->getLocale() === 'ar' ? 'حسابك معطل. يرجى التواصل مع المدير.' : 'Your account is disabled. Please contact administrator.'
                ], 403);
            }

            // البحث عن سجل الموظف
            $employee = Employee::where('tenant_id', $tenant->id)
                ->where(function($q) use ($user) {
                    $q->where('user_id', $user->id)
                      ->orWhere('email', $user->email);
                })
                ->first();

            if (!$employee) {
                return response()->json([
                    'success' => false,
                    'message' => app()->getLocale() === 'ar' ? 'لم يتم العثور على سجل موظف مرتبط بهذا الحساب' : 'No employee record found for this account'
                ], 404);
            }

            // إنشاء token
            $token = $user->createToken('mobile-app')->plainTextToken;

            // تحديث آخر تسجيل دخول
            $user->updateLastLogin();

            return response()->json([
                'success' => true,
                'message' => app()->getLocale() === 'ar' ? 'تم تسجيل الدخول بنجاح' : 'Login successful',
                'data' => [
                    'token' => $token,
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                    ],
                    'employee' => [
                        'id' => $employee->id,
                        'employee_number' => $employee->employee_number,
                        'full_name' => $employee->full_name,
                        'department' => $employee->department?->name,
                        'position' => $employee->position?->title,
                    ],
                    'tenant' => [
                        'id' => $tenant->id,
                        'name' => $tenant->name,
                        'company_code' => $tenant->company_code,
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Mobile login error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => app()->getLocale() === 'ar' ? 'حدث خطأ أثناء تسجيل الدخول' : 'An error occurred during login'
            ], 500);
        }
    }

    /**
     * بيانات الموظف الشخصية
     */
    public function profile(Request $request)
    {
        $user = $request->user();
        $tenant = Tenant::find($user->tenant_id);
        
        $employee = Employee::where('tenant_id', $tenant->id)
            ->where(function($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('email', $user->email);
            })
            ->with(['department', 'position', 'manager'])
            ->first();

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => app()->getLocale() === 'ar' ? 'لم يتم العثور على سجل الموظف' : 'Employee record not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'employee' => [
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
                    'department' => [
                        'id' => $employee->department?->id,
                        'name' => $employee->department?->name,
                    ],
                    'position' => [
                        'id' => $employee->position?->id,
                        'title' => $employee->position?->title,
                    ],
                    'manager' => $employee->manager ? [
                        'id' => $employee->manager->id,
                        'name' => $employee->manager->full_name,
                    ] : null,
                    'hire_date' => $employee->hire_date?->format('Y-m-d'),
                    'employment_status' => $employee->employment_status,
                    'employment_type' => $employee->employment_type,
                    'is_active' => $employee->is_active,
                ]
            ]
        ]);
    }

    /**
     * تسجيل الحضور/الانصراف
     */
    public function checkAttendance(Request $request)
    {
        $user = $request->user();
        $tenant = Tenant::find($user->tenant_id);
        
        $employee = Employee::where('tenant_id', $tenant->id)
            ->where(function($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('email', $user->email);
            })
            ->first();

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => app()->getLocale() === 'ar' ? 'لم يتم العثور على سجل الموظف' : 'Employee record not found'
            ], 404);
        }

        if (!$employee->is_active) {
            return response()->json([
                'success' => false,
                'message' => app()->getLocale() === 'ar' ? 'حساب الموظف غير نشط' : 'Employee account is not active'
            ], 403);
        }

        // التحقق من وجود إجازة معتمدة اليوم
        $hasLeaveToday = Leave::where('tenant_id', $tenant->id)
            ->where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->whereDate('start_date', '<=', today())
            ->whereDate('end_date', '>=', today())
            ->exists();

        if ($hasLeaveToday) {
            return response()->json([
                'success' => false,
                'message' => app()->getLocale() === 'ar' 
                    ? 'لديك إجازة معتمدة اليوم، لا يمكنك تسجيل الحضور' 
                    : 'You have an approved leave today, cannot check in'
            ], 400);
        }

        // الحصول على أو إنشاء سجل الحضور لليوم
        $todayAttendance = Attendance::firstOrCreate(
            [
                'tenant_id' => $tenant->id,
                'employee_id' => $employee->id,
                'date' => today(),
            ],
            [
                'scheduled_in' => '09:00:00',
                'scheduled_out' => '17:00:00',
                'status' => 'present',
            ]
        );

        $action = null;
        $message = '';
        $checkTime = now()->format('H:i:s');
        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');

        // إذا تم تسجيل الحضور ولم يتم تسجيل الانصراف
        if ($todayAttendance->check_in && !$todayAttendance->check_out) {
            // تسجيل الانصراف
            $todayAttendance->check_out = $checkTime;
            if ($latitude && $longitude) {
                $todayAttendance->check_out_lat = $latitude;
                $todayAttendance->check_out_lng = $longitude;
            }
            $todayAttendance->save();
            $action = 'check_out';
            $message = app()->getLocale() === 'ar' 
                ? 'تم تسجيل الانصراف بنجاح في ' . $checkTime
                : 'Checked out successfully at ' . $checkTime;
        } elseif (!$todayAttendance->check_in) {
            // تسجيل الحضور
            $todayAttendance->check_in = $checkTime;
            if ($latitude && $longitude) {
                $todayAttendance->check_in_lat = $latitude;
                $todayAttendance->check_in_lng = $longitude;
            }
            
            // التحقق من التأخير
            $scheduledIn = \Carbon\Carbon::parse($todayAttendance->scheduled_in);
            $checkInTime = \Carbon\Carbon::parse($checkTime);
            
            if ($checkInTime->greaterThan($scheduledIn)) {
                $todayAttendance->late_minutes = $scheduledIn->diffInMinutes($checkInTime);
                $todayAttendance->status = 'late';
            } else {
                $todayAttendance->status = 'present';
            }
            
            $todayAttendance->save();
            $action = 'check_in';
            $message = app()->getLocale() === 'ar' 
                ? 'تم تسجيل الحضور بنجاح في ' . $checkTime
                : 'Checked in successfully at ' . $checkTime;
        } else {
            return response()->json([
                'success' => false,
                'message' => app()->getLocale() === 'ar' 
                    ? 'تم تسجيل الحضور والانصراف لهذا اليوم بالفعل' 
                    : 'Already checked in and out for today'
            ], 400);
        }

        $todayAttendance->refresh();

        return response()->json([
            'success' => true,
            'action' => $action,
            'message' => $message,
            'data' => [
                'attendance' => [
                    'check_in' => $todayAttendance->check_in,
                    'check_out' => $todayAttendance->check_out,
                    'status' => $todayAttendance->status,
                    'late_minutes' => $todayAttendance->late_minutes,
                    'working_hours' => $todayAttendance->working_hours,
                ]
            ]
        ]);
    }

    /**
     * سجلات الحضور للموظف
     */
    public function attendanceRecords(Request $request)
    {
        $user = $request->user();
        $tenant = Tenant::find($user->tenant_id);
        
        $employee = Employee::where('tenant_id', $tenant->id)
            ->where(function($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('email', $user->email);
            })
            ->first();

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => app()->getLocale() === 'ar' ? 'لم يتم العثور على سجل الموظف' : 'Employee record not found'
            ], 404);
        }

        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        $records = Attendance::where('tenant_id', $tenant->id)
            ->where('employee_id', $employee->id)
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->orderBy('date', 'desc')
            ->get()
            ->map(function($attendance) {
                return [
                    'date' => $attendance->date->format('Y-m-d'),
                    'check_in' => $attendance->check_in,
                    'check_out' => $attendance->check_out,
                    'status' => $attendance->status,
                    'late_minutes' => $attendance->late_minutes,
                    'working_hours' => $attendance->working_hours,
                    'overtime_minutes' => $attendance->overtime_minutes,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => [
                'month' => $month,
                'year' => $year,
                'records' => $records,
                'summary' => [
                    'total_days' => $records->count(),
                    'present_days' => $records->where('status', 'present')->count(),
                    'late_days' => $records->where('status', 'late')->count(),
                    'absent_days' => $records->where('status', 'absent')->count(),
                    'total_working_hours' => $records->sum('working_hours'),
                ]
            ]
        ]);
    }

    /**
     * رصيد الإجازات
     */
    public function leaveBalance(Request $request)
    {
        $user = $request->user();
        $tenant = Tenant::find($user->tenant_id);
        
        $employee = Employee::where('tenant_id', $tenant->id)
            ->where(function($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('email', $user->email);
            })
            ->first();

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => app()->getLocale() === 'ar' ? 'لم يتم العثور على سجل الموظف' : 'Employee record not found'
            ], 404);
        }

        // حساب رصيد الإجازات (يمكن تحسينه لاحقاً)
        $totalLeaves = Leave::where('tenant_id', $tenant->id)
            ->where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->whereYear('start_date', now()->year)
            ->get()
            ->sum(function($leave) {
                return $leave->start_date->diffInDays($leave->end_date) + 1;
            });

        // رصيد افتراضي (يمكن جعله من إعدادات HR)
        $defaultBalance = 21; // 21 يوم إجازة سنوية
        $usedLeaves = $totalLeaves;
        $remainingBalance = max(0, $defaultBalance - $usedLeaves);

        return response()->json([
            'success' => true,
            'data' => [
                'annual_balance' => $defaultBalance,
                'used_leaves' => $usedLeaves,
                'remaining_balance' => $remainingBalance,
                'year' => now()->year,
            ]
        ]);
    }

    /**
     * طلبات الموظف (الإجازات والطلبات الأخرى)
     */
    public function requests(Request $request)
    {
        $user = $request->user();
        $tenant = Tenant::find($user->tenant_id);
        
        $employee = Employee::where('tenant_id', $tenant->id)
            ->where(function($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('email', $user->email);
            })
            ->first();

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => app()->getLocale() === 'ar' ? 'لم يتم العثور على سجل الموظف' : 'Employee record not found'
            ], 404);
        }

        $leaves = Leave::where('tenant_id', $tenant->id)
            ->where('employee_id', $employee->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($leave) {
                return [
                    'id' => $leave->id,
                    'type' => 'leave',
                    'leave_type' => $leave->leave_type,
                    'start_date' => $leave->start_date->format('Y-m-d'),
                    'end_date' => $leave->end_date->format('Y-m-d'),
                    'days' => $leave->start_date->diffInDays($leave->end_date) + 1,
                    'status' => $leave->status,
                    'reason' => $leave->reason,
                    'created_at' => $leave->created_at->format('Y-m-d H:i'),
                ];
            });

        return response()->json([
            'success' => true,
            'data' => [
                'requests' => $leaves,
            ]
        ]);
    }

    /**
     * إرسال إيميل للموارد البشرية
     */
    public function sendEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => app()->getLocale() === 'ar' ? 'بيانات الرسالة غير صحيحة' : 'Invalid message data',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        $tenant = Tenant::find($user->tenant_id);
        
        $employee = Employee::where('tenant_id', $tenant->id)
            ->where(function($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('email', $user->email);
            })
            ->first();

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => app()->getLocale() === 'ar' ? 'لم يتم العثور على سجل الموظف' : 'Employee record not found'
            ], 404);
        }

        try {
            // TODO: إرسال الإيميل للموارد البشرية
            // يمكن استخدام Laravel Mail هنا
            
            \Log::info('Employee email to HR', [
                'employee_id' => $employee->id,
                'subject' => $request->subject,
                'message' => $request->message,
            ]);

            return response()->json([
                'success' => true,
                'message' => app()->getLocale() === 'ar' 
                    ? 'تم إرسال الرسالة بنجاح' 
                    : 'Message sent successfully'
            ]);
        } catch (\Exception $e) {
            \Log::error('Error sending email: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => app()->getLocale() === 'ar' 
                    ? 'حدث خطأ أثناء إرسال الرسالة' 
                    : 'An error occurred while sending the message'
            ], 500);
        }
    }

    /**
     * بيانات العقد
     */
    public function contract(Request $request)
    {
        $user = $request->user();
        $tenant = Tenant::find($user->tenant_id);
        
        $employee = Employee::where('tenant_id', $tenant->id)
            ->where(function($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('email', $user->email);
            })
            ->first();

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => app()->getLocale() === 'ar' ? 'لم يتم العثور على سجل الموظف' : 'Employee record not found'
            ], 404);
        }

        $contract = EmploymentContract::where('tenant_id', $tenant->id)
            ->where('employee_id', $employee->id)
            ->where('status', 'active')
            ->latest()
            ->first();

        if (!$contract) {
            return response()->json([
                'success' => false,
                'message' => app()->getLocale() === 'ar' ? 'لا يوجد عقد نشط' : 'No active contract found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'contract' => [
                    'id' => $contract->id,
                    'contract_number' => $contract->contract_number,
                    'start_date' => $contract->start_date->format('Y-m-d'),
                    'end_date' => $contract->end_date?->format('Y-m-d'),
                    'salary' => $contract->salary,
                    'currency' => $contract->currency,
                    'employment_type' => $contract->employment_type,
                    'job_title' => $contract->job_title,
                    'department' => $contract->department?->name,
                    'status' => $contract->status,
                    'notes' => $contract->notes,
                ]
            ]
        ]);
    }

    /**
     * تسجيل الخروج
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => app()->getLocale() === 'ar' ? 'تم تسجيل الخروج بنجاح' : 'Logged out successfully'
        ]);
    }
}


