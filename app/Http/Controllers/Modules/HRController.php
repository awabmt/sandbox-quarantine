<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use App\Models\CompanySite;
use App\Models\HR\{Department, Position, Employee, Candidate, JobOffer, EmploymentContract, Attendance, Leave, Payroll, Mudad, Muqeem, HrRequest};
use App\Models\User;
use App\Services\HR\PayrollCalculatorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class HRController extends Controller
{
    protected PayrollCalculatorService $payrollService;

    public function __construct(PayrollCalculatorService $payrollService)
    {
        // حسب المواصفات MERP.1.2026.md: TenantContext → Auth → TenantMiddleware → CheckModuleEnabled → RBAC
        $this->middleware(['tenant.context', 'auth', 'tenant']);
        $this->middleware('module.enabled:hr');
        $this->payrollService = $payrollService;
    }

    /**
     * Check if user is employee and restrict access to admin-only pages
     * يتحقق من أن المستخدم لديه صلاحية الوصول (مالك، مدير، أو موظف تم إنشاؤه من قبل المالك)
     * الموظف الذي يتم إنشاؤه من قبل المالك يكون مدير موارد بشرية تلقائياً وله صلاحية كاملة
     */
    protected function checkEmployeeAccess()
    {
        $user = auth()->user();
        $tenant = app('tenant');
        
        // المالك والمدير لهم صلاحية كاملة
        if ($user->isOwner() || $user->isAdmin()) {
            return;
        }
        
        // التحقق من أن المستخدم موظف
        $employee = Employee::where('tenant_id', $tenant->id)
            ->where(function($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('email', $user->email);
            })
            ->with('position')
            ->first();
        
        if ($employee) {
            // الموظف الذي له user_id مرتبط (تم إنشاؤه من قبل المالك) يكون مدير موارد بشرية تلقائياً
            // وله صلاحية كاملة في جميع صفحات HR
            if ($employee->user_id) {
                return; // لديه صلاحية الوصول الكاملة كمدير موارد بشرية
            }
            
            // أو التحقق من أن المنصب يحتوي على "مدير" أو "Manager" أو "HR"
            $positionTitle = strtolower($employee->position?->title ?? '');
            $isHRManager = str_contains($positionTitle, 'مدير') || 
                          str_contains($positionTitle, 'manager') ||
                          str_contains($positionTitle, 'hr') ||
                          str_contains($positionTitle, 'موارد بشرية');
            
            if ($isHRManager) {
                return; // لديه صلاحية الوصول
            }
        }
        
        // إذا لم يكن لديه صلاحية
        abort(403, app()->getLocale() === 'ar' 
            ? 'ليس لديك صلاحية للوصول إلى هذه الصفحة. الوصول مخصص لمدير الموارد البشرية فقط.' 
            : 'You do not have permission to access this page. Access is restricted to HR managers only.');
    }
    
    /**
     * التحقق من أن المستخدم مدير موارد بشرية (للاستخدام في methods أخرى)
     */
    protected function isHRManager(): bool
    {
        $user = auth()->user();
        $tenant = app('tenant');
        
        // المالك والمدير هم مديرو موارد بشرية
        if ($user->isOwner() || $user->isAdmin()) {
            return true;
        }
        
        // التحقق من أن المستخدم موظف
        $employee = Employee::where('tenant_id', $tenant->id)
            ->where(function($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('email', $user->email);
            })
            ->with('position')
            ->first();
        
        if ($employee) {
            // الموظف الذي له user_id مرتبط = مدير موارد بشرية
            if ($employee->user_id) {
                return true;
            }
            
            // أو التحقق من المنصب
            $positionTitle = strtolower($employee->position?->title ?? '');
            return str_contains($positionTitle, 'مدير') || 
                   str_contains($positionTitle, 'manager') ||
                   str_contains($positionTitle, 'hr') ||
                   str_contains($positionTitle, 'موارد بشرية');
        }
        
        return false;
    }

    /**
     * HR Dashboard
     * لوحة تحكم الموارد البشرية - متاحة للمالك، المدير، ومدير الموارد البشرية
     */
    public function index()
    {
        try {
            $tenant = app('tenant');
            $user = auth()->user();
            
            if (!$tenant) {
                return redirect()->route('launcher')
                    ->with('error', app()->getLocale() === 'ar' 
                        ? 'حدث خطأ في تحميل البيانات. يرجى المحاولة مرة أخرى.' 
                        : 'Error loading data. Please try again.');
            }
            
            // التحقق من صلاحية الوصول - مدير الموارد البشرية له صلاحية كاملة
            if (!$this->isHRManager()) {
                abort(403, app()->getLocale() === 'ar' 
                    ? 'الوصول مخصص لمدير الموارد البشرية فقط. الموظفون يرجى استخدام التطبيق الجوال.' 
                    : 'Access restricted to HR managers only. Employees please use the mobile app.');
            }

            // إحصائيات مع معالجة الأخطاء
            $stats = [
                'total_employees' => 0,
                'total_departments' => 0,
                'total_positions' => 0,
                'active_contracts' => 0,
                'pending_leaves' => 0,
            ];

            try {
                $stats['total_employees'] = Employee::where('tenant_id', $tenant->id)->active()->count();
            } catch (\Exception $e) {
                \Log::warning('Error counting employees: ' . $e->getMessage());
            }

            try {
                $stats['total_departments'] = Department::where('tenant_id', $tenant->id)->active()->count();
            } catch (\Exception $e) {
                \Log::warning('Error counting departments: ' . $e->getMessage());
            }

            try {
                $stats['total_positions'] = Position::where('tenant_id', $tenant->id)->active()->count();
            } catch (\Exception $e) {
                \Log::warning('Error counting positions: ' . $e->getMessage());
            }

            try {
                $stats['active_contracts'] = EmploymentContract::where('tenant_id', $tenant->id)->active()->count();
            } catch (\Exception $e) {
                \Log::warning('Error counting contracts: ' . $e->getMessage());
            }

            try {
                $stats['pending_leaves'] = Leave::where('tenant_id', $tenant->id)->pending()->count();
            } catch (\Exception $e) {
                \Log::warning('Error counting leaves: ' . $e->getMessage());
            }

            // Get recent positions
            $recent_positions = collect();
            try {
                $recent_positions = Position::where('tenant_id', $tenant->id)
                    ->with('department')
                    ->active()
                    ->latest()
                    ->take(5)
                    ->get();
            } catch (\Exception $e) {
                \Log::warning('Error loading recent positions: ' . $e->getMessage());
            }

            // Get current user's employee record and today's attendance
            $employee = null;
            $todayAttendance = null;
            $hasLeaveToday = false;
            
            try {
                $employee = Employee::where('tenant_id', $tenant->id)
                    ->where('user_id', auth()->id())
                    ->first();
                
                if ($employee) {
                    try {
                        $todayAttendance = Attendance::where('tenant_id', $tenant->id)
                            ->where('employee_id', $employee->id)
                            ->whereDate('date', today())
                            ->first();
                    } catch (\Exception $e) {
                        \Log::warning('Error loading today attendance: ' . $e->getMessage());
                    }
                    
                    try {
                        $hasLeaveToday = Leave::where('tenant_id', $tenant->id)
                            ->where('employee_id', $employee->id)
                            ->whereIn('status', ['approved', 'موافق'])
                            ->whereDate('start_date', '<=', today())
                            ->whereDate('end_date', '>=', today())
                            ->exists();
                    } catch (\Exception $e) {
                        \Log::warning('Error checking leave today: ' . $e->getMessage());
                    }
                }
            } catch (\Exception $e) {
                \Log::warning('Error loading employee: ' . $e->getMessage());
            }

            // Expiring contracts
            $expiringContracts = collect();
            try {
                $expiringContracts = EmploymentContract::where('tenant_id', $tenant->id)
                    ->whereIn('status', ['active', 'نشط', 'Active'])
                    ->whereBetween('end_date', [today()->toDateString(), today()->addDays(60)->toDateString()])
                    ->with('employee')
                    ->orderBy('end_date')
                    ->limit(5)
                    ->get();
            } catch (\Exception $e) {
                \Log::warning('Error loading expiring contracts: ' . $e->getMessage());
            }

            // Pending requests
            $pendingRequests = collect();
            try {
                $pendingRequests = Leave::where('tenant_id', $tenant->id)
                    ->whereIn('status', ['pending', 'قيد_المراجعة'])
                    ->with('employee')
                    ->latest()
                    ->limit(5)
                    ->get();
            } catch (\Exception $e) {
                \Log::warning('Error loading pending requests: ' . $e->getMessage());
            }

            // Recent attendance
            $recentAttendance = collect();
            try {
                $recentAttendance = Attendance::where('tenant_id', $tenant->id)
                    ->where('date', '>=', today()->subDays(30))
                    ->with('employee')
                    ->get();
            } catch (\Exception $e) {
                \Log::warning('Error loading recent attendance: ' . $e->getMessage());
            }

            // Contract statistics
            $contractStats = [
                'active' => 0,
                'expired' => 0,
                'pending' => 0,
                'replaced' => 0,
                'suspended' => 0,
                'draft' => 0,
            ];
            try {
                $contractStats['active'] = EmploymentContract::where('tenant_id', $tenant->id)
                    ->whereIn('status', ['active', 'نشط', 'Active'])
                    ->where(function($q) {
                        $q->whereNull('end_date')
                          ->orWhere('end_date', '>=', today());
                    })
                    ->count();
                $contractStats['expired'] = EmploymentContract::where('tenant_id', $tenant->id)
                    ->where(function($q) {
                        $q->whereIn('status', ['expired', 'منتهي', 'Expired'])
                          ->orWhere(function($q2) {
                              $q2->whereIn('status', ['active', 'نشط', 'Active'])
                                 ->whereNotNull('end_date')
                                 ->where('end_date', '<', today());
                          });
                    })
                    ->count();
                $contractStats['pending'] = EmploymentContract::where('tenant_id', $tenant->id)
                    ->whereIn('status', ['pending', 'قيد_المراجعة', 'Pending'])
                    ->count();
                $contractStats['replaced'] = EmploymentContract::where('tenant_id', $tenant->id)
                    ->whereIn('status', ['replaced', 'مستبدل', 'Replaced'])
                    ->count();
                $contractStats['suspended'] = EmploymentContract::where('tenant_id', $tenant->id)
                    ->whereIn('status', ['suspended', 'موقوف', 'Suspended'])
                    ->count();
                $contractStats['draft'] = EmploymentContract::where('tenant_id', $tenant->id)
                    ->whereIn('status', ['draft', 'مسودة', 'Draft'])
                    ->count();
            } catch (\Exception $e) {
                \Log::warning('Error loading contract stats: ' . $e->getMessage());
            }

            // Payroll summary (last 30 days)
            $payrollSummary = [
                'total_paid' => 0,
                'total_deductions' => 0,
                'net_salary' => 0,
            ];
            try {
                $last30Days = Payroll::where('tenant_id', $tenant->id)
                    ->where('payment_date', '>=', today()->subDays(30))
                    ->whereIn('status', ['paid', 'مدفوع', 'Paid']);
                
                $payrollSummary['total_paid'] = $last30Days->sum('gross_salary') ?? 0;
                $payrollSummary['total_deductions'] = $last30Days->sum('total_deductions') ?? 0;
                $payrollSummary['net_salary'] = $last30Days->sum('net_salary') ?? 0;
            } catch (\Exception $e) {
                \Log::warning('Error loading payroll summary: ' . $e->getMessage());
            }

            // Expiring residencies (Muqeem)
            $expiringResidencies = collect();
            try {
                $expiringResidencies = Muqeem::where('tenant_id', $tenant->id)
                    ->whereNotNull('iqama_expiry_date')
                    ->where('iqama_expiry_date', '>=', today()->toDateString())
                    ->where('iqama_expiry_date', '<=', today()->addDays(60)->toDateString())
                    ->with('employee')
                    ->orderBy('iqama_expiry_date')
                    ->limit(3)
                    ->get();
            } catch (\Exception $e) {
                \Log::warning('Error loading expiring residencies: ' . $e->getMessage());
            }

            // Attendance statistics (last 30 days)
            $attendanceStats = [
                'present' => 0,
                'absent' => 0,
                'leave' => 0,
                'holiday' => 0,
                'total_hours' => 0,
                'total_working_hours' => 0,
            ];
            try {
                $last30DaysAttendance = Attendance::where('tenant_id', $tenant->id)
                    ->where('date', '>=', today()->subDays(30))
                    ->where('date', '<=', today());
                
                $attendanceStats['present'] = $last30DaysAttendance->whereIn('status', ['present', 'حاضر', 'Present'])->count();
                $attendanceStats['absent'] = $last30DaysAttendance->whereIn('status', ['absent', 'غائب', 'Absent'])->count();
                $attendanceStats['leave'] = $last30DaysAttendance->whereIn('status', ['leave', 'إجازة', 'Leave'])->count();
                $attendanceStats['holiday'] = $last30DaysAttendance->whereIn('status', ['holiday', 'عطلة', 'Holiday'])->count();
                
                // Calculate total working hours
                $attendanceStats['total_hours'] = $last30DaysAttendance->sum('working_hours') ?? 0;
                $attendanceStats['total_working_hours'] = ($attendanceStats['present'] * 8 * 60); // Assuming 8 hours per day
            } catch (\Exception $e) {
                \Log::warning('Error loading attendance stats: ' . $e->getMessage());
            }

            // Violations (last 30 days)
            $violations = [
                'total_late_minutes' => 0,
                'late_days' => 0,
                'total_early_leave_minutes' => 0,
                'early_leave_days' => 0,
            ];
            try {
                $last30DaysViolations = Attendance::where('tenant_id', $tenant->id)
                    ->where('date', '>=', today()->subDays(30))
                    ->where('date', '<=', today());
                
                $violations['total_late_minutes'] = $last30DaysViolations->sum('late_minutes') ?? 0;
                $violations['late_days'] = $last30DaysViolations->where('late_minutes', '>', 0)->distinct('date')->count();
                $violations['total_early_leave_minutes'] = $last30DaysViolations->sum('early_leave_minutes') ?? 0;
                $violations['early_leave_days'] = $last30DaysViolations->where('early_leave_minutes', '>', 0)->distinct('date')->count();
            } catch (\Exception $e) {
                \Log::warning('Error loading violations: ' . $e->getMessage());
            }

            // Leave balance (for current employee)
            $leaveBalance = [
                'annual' => ['used' => 0, 'total' => 30, 'percentage' => 0],
                'sick' => ['used' => 0, 'total' => 10, 'percentage' => 0],
                'emergency' => ['used' => 0, 'total' => 5, 'percentage' => 0],
                'unpaid' => ['used' => 0, 'total' => 5, 'percentage' => 0],
            ];
            if ($employee) {
                try {
                    $currentYear = now()->year;
                    $annualLeaves = Leave::where('tenant_id', $tenant->id)
                        ->where('employee_id', $employee->id)
                        ->whereIn('leave_type', ['annual', 'سنوية'])
                        ->whereYear('start_date', $currentYear)
                        ->whereIn('status', ['approved', 'موافق'])
                        ->sum('days_count');
                    $leaveBalance['annual']['used'] = $annualLeaves ?? 0;
                    $leaveBalance['annual']['percentage'] = $leaveBalance['annual']['total'] > 0 
                        ? round(($leaveBalance['annual']['used'] / $leaveBalance['annual']['total']) * 100) 
                        : 0;

                    $sickLeaves = Leave::where('tenant_id', $tenant->id)
                        ->where('employee_id', $employee->id)
                        ->whereIn('leave_type', ['sick', 'مرضية'])
                        ->whereYear('start_date', $currentYear)
                        ->whereIn('status', ['approved', 'موافق'])
                        ->sum('days_count');
                    $leaveBalance['sick']['used'] = $sickLeaves ?? 0;
                    $leaveBalance['sick']['percentage'] = $leaveBalance['sick']['total'] > 0 
                        ? round(($leaveBalance['sick']['used'] / $leaveBalance['sick']['total']) * 100) 
                        : 0;

                    $emergencyLeaves = Leave::where('tenant_id', $tenant->id)
                        ->where('employee_id', $employee->id)
                        ->whereIn('leave_type', ['emergency', 'طارئة'])
                        ->whereYear('start_date', $currentYear)
                        ->whereIn('status', ['approved', 'موافق'])
                        ->sum('days_count');
                    $leaveBalance['emergency']['used'] = $emergencyLeaves ?? 0;
                    $leaveBalance['emergency']['percentage'] = $leaveBalance['emergency']['total'] > 0 
                        ? round(($leaveBalance['emergency']['used'] / $leaveBalance['emergency']['total']) * 100) 
                        : 0;

                    $unpaidLeaves = Leave::where('tenant_id', $tenant->id)
                        ->where('employee_id', $employee->id)
                        ->whereIn('leave_type', ['unpaid', 'بدون_راتب'])
                        ->whereYear('start_date', $currentYear)
                        ->whereIn('status', ['approved', 'موافق'])
                        ->sum('days_count');
                    $leaveBalance['unpaid']['used'] = $unpaidLeaves ?? 0;
                    $leaveBalance['unpaid']['percentage'] = $leaveBalance['unpaid']['total'] > 0 
                        ? round(($leaveBalance['unpaid']['used'] / $leaveBalance['unpaid']['total']) * 100) 
                        : 0;
                } catch (\Exception $e) {
                    \Log::warning('Error loading leave balance: ' . $e->getMessage());
                }
            }

            return view('modules.hr.dashboard', compact(
                'tenant', 'user', 'stats', 'recent_positions', 'expiringContracts', 'pendingRequests', 
                'recentAttendance', 'employee', 'todayAttendance', 'hasLeaveToday',
                'contractStats', 'payrollSummary', 'expiringResidencies', 'attendanceStats', 
                'violations', 'leaveBalance'
            ));
            
        } catch (\Illuminate\Database\QueryException $e) {
            \Log::error('Database error in HR index: ' . $e->getMessage(), [
                'tenant_id' => app('tenant')?->id,
                'user_id' => auth()->id(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('launcher')
                ->with('error', app()->getLocale() === 'ar' 
                    ? 'حدث خطأ في قاعدة البيانات. يرجى المحاولة مرة أخرى أو التواصل مع الدعم الفني.' 
                    : 'Database error occurred. Please try again or contact support.');
                    
        } catch (\Exception $e) {
            \Log::error('Error in HR index: ' . $e->getMessage(), [
                'tenant_id' => app('tenant')?->id,
                'user_id' => auth()->id(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('launcher')
                ->with('error', app()->getLocale() === 'ar' 
                    ? 'حدث خطأ غير متوقع. يرجى المحاولة مرة أخرى.' 
                    : 'An unexpected error occurred. Please try again.');
        }
    }

    /**
     * Employees List
     */
    public function employees(Request $request)
    {
        $this->checkEmployeeAccess(); // الموظفون لا يمكنهم رؤية قائمة الموظفين
        try {
            $tenant = app('tenant');
            
            if (!$tenant) {
                abort(404, 'Tenant not found');
            }
            
            $query = Employee::where('tenant_id', $tenant->id)
                ->with(['department', 'position']);
            
            // Search
            if ($request->filled('search')) {
                $search = $request->get('search');
                $query->where(function($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                      ->orWhere('last_name', 'like', "%{$search}%")
                      ->orWhere('employee_number', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
                });
            }
            
            // Filter by Department
            if ($request->filled('department_id')) {
                $query->where('department_id', $request->get('department_id'));
            }
            
            // Filter by Status
            if ($request->filled('status')) {
                if ($request->get('status') === 'active') {
                    $query->where('is_active', true);
                } elseif ($request->get('status') === 'inactive') {
                    $query->where('is_active', false);
                }
            }
            
            $employees = $query->latest()->paginate(20)->withQueryString();
            
            // Get departments for filter dropdown
            $departments = Department::where('tenant_id', $tenant->id)->active()->get();

            return view('modules.hr.employees.index', compact('employees', 'departments'));
        } catch (\Exception $e) {
            \Log::error('Error loading employees: ' . $e->getMessage());
            $employees = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 20, 1);
            $departments = collect();
            return view('modules.hr.employees.index', compact('employees', 'departments'))
                ->with('error', app()->getLocale() === 'ar' ? 'حدث خطأ في تحميل الموظفين' : 'Error loading employees');
        }
    }

    /**
     * Show Create Employee Form
     */
    public function employeesCreate()
    {
        $tenant = app('tenant');
        $departments = Department::where('tenant_id', $tenant->id)->active()->get();
        $positions = Position::where('tenant_id', $tenant->id)->get();

        return view('modules.hr.employees.create', compact('departments', 'positions'));
    }

    /**
     * Store New Employee
     */
    public function employeesStore(Request $request)
    {
        $tenant = app('tenant');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'employee_number' => [
                'nullable',
                'string',
                'max:50',
                function ($attribute, $value, $fail) use ($tenant) {
                    if (!empty($value)) {
                        $exists = Employee::where('tenant_id', $tenant->id)
                            ->where('employee_number', $value)
                            ->exists();
                        if ($exists) {
                            $fail(app()->getLocale() === 'ar' 
                                ? 'رقم الموظف مستخدم بالفعل' 
                                : 'The employee number has already been taken.');
                        }
                    }
                },
            ],
            'email' => [
                'required',
                'email',
                function ($attribute, $value, $fail) use ($tenant) {
                    $exists = Employee::where('tenant_id', $tenant->id)
                        ->where('email', $value)
                        ->exists();
                    if ($exists) {
                        $fail(app()->getLocale() === 'ar' 
                            ? 'البريد الإلكتروني مستخدم بالفعل' 
                            : 'The email has already been taken.');
                    }
                },
            ],
            'phone' => 'required|string',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female',
            'national_id' => [
                'nullable',
                'string',
                function ($attribute, $value, $fail) use ($tenant) {
                    if (!empty($value)) {
                        $exists = Employee::where('tenant_id', $tenant->id)
                            ->where('national_id', $value)
                            ->exists();
                        if ($exists) {
                            $fail(app()->getLocale() === 'ar' 
                                ? 'رقم الهوية الوطنية مستخدم بالفعل' 
                                : 'The national ID has already been taken.');
                        }
                    }
                },
            ],
            'nationality' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'department_id' => 'required|exists:hr_departments,id',
            'position_id' => 'required|exists:hr_positions,id',
            'hire_date' => 'required|date',
            'basic_salary' => 'required|numeric|min:0',
            'housing_allowance' => 'nullable|numeric|min:0',
            'transportation_allowance' => 'nullable|numeric|min:0',
            'bank_name' => 'nullable|string|max:255',
            'bank_account_number' => 'nullable|string|max:255',
            'iban' => [
                'nullable',
                'string',
                'max:34',
                function ($attribute, $value, $fail) {
                    if (!empty($value)) {
                        // IBAN format validation: SA + 22 digits
                        $value = strtoupper(trim($value));
                        if (!preg_match('/^SA\d{22}$/', $value)) {
                            $fail(app()->getLocale() === 'ar' 
                                ? 'رقم الآيبان غير صحيح. يجب أن يبدأ بـ SA متبوعاً بـ 22 رقم' 
                                : 'Invalid IBAN format. Must start with SA followed by 22 digits.');
                        }
                    }
                },
            ],
            'status' => 'required|in:active,inactive',
        ]);

        // Normalize IBAN if provided
        if (!empty($validated['iban'])) {
            $validated['iban'] = strtoupper(trim($validated['iban']));
        }

        // Split name into first_name and last_name
        $nameParts = explode(' ', $validated['name'], 2);
        $validated['first_name'] = $nameParts[0];
        $validated['last_name'] = $nameParts[1] ?? '';
        
        // Auto-generate employee number only if not provided
        if (empty($validated['employee_number'])) {
            $lastEmployee = Employee::where('tenant_id', $tenant->id)
                ->where('employee_number', 'LIKE', 'EMP%')
                ->orderByRaw("CAST(SUBSTRING(employee_number, 4) AS UNSIGNED) DESC")
                ->first();
            
            if ($lastEmployee && preg_match('/EMP(\d+)/', $lastEmployee->employee_number, $matches)) {
                $nextNumber = intval($matches[1]) + 1;
            } else {
                $nextNumber = 1;
            }
            $validated['employee_number'] = 'EMP' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
        }
        
        // Map status to employment_status
        $validated['employment_status'] = $validated['status'] === 'active' ? 'active' : 'probation';
        $validated['is_active'] = $validated['status'] === 'active';
        $validated['employment_type'] = 'permanent';
        
        // Map date fields
        $validated['birth_date'] = $validated['date_of_birth'];
        unset($validated['date_of_birth'], $validated['name'], $validated['status']);
        
        // Remove national_id if it's empty/null
        if (empty($validated['national_id'])) {
            unset($validated['national_id']);
        }
        
        // Set default nationality if empty/null
        if (empty($validated['nationality'])) {
            $validated['nationality'] = 'SA';
        }
        
        // Remove address if it's empty/null
        if (empty($validated['address'])) {
            unset($validated['address']);
        }
        
        // Set default city if empty/null
        if (empty($validated['city'])) {
            $validated['city'] = 'Riyadh';
        }
        
        $validated['tenant_id'] = $tenant->id;

        Employee::create($validated);

        return redirect()->route('modules.hr.employees')
            ->with('success', app()->getLocale() === 'ar' ? 'تم إضافة الموظف بنجاح' : 'Employee added successfully');
    }

    /**
     * Show Edit Employee Form
     */
    public function employeesEdit($id)
    {
        $tenant = app('tenant');
        $employee = Employee::where('tenant_id', $tenant->id)->findOrFail($id);
        $departments = Department::where('tenant_id', $tenant->id)->active()->get();
        $positions = Position::where('tenant_id', $tenant->id)->get();

        return view('modules.hr.employees.edit', compact('employee', 'departments', 'positions'));
    }

    /**
     * Update Employee
     */
    public function employeesUpdate(Request $request, $id)
    {
        $tenant = app('tenant');
        $employee = Employee::where('tenant_id', $tenant->id)->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'employee_number' => 'required|string|unique:hr_employees,employee_number,' . $id,
            'email' => 'required|email|unique:hr_employees,email,' . $id,
            'phone' => 'required|string',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female',
            'national_id' => 'nullable|string',
            'nationality' => 'nullable|string',
            'address' => 'nullable|string',
            'department_id' => 'required|exists:hr_departments,id',
            'position_id' => 'required|exists:hr_positions,id',
            'hire_date' => 'required|date',
            'basic_salary' => 'required|numeric|min:0',
            'housing_allowance' => 'nullable|numeric|min:0',
            'transportation_allowance' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        // Split name into first_name and last_name
        $nameParts = explode(' ', $validated['name'], 2);
        $validated['first_name'] = $nameParts[0];
        $validated['last_name'] = $nameParts[1] ?? '';
        
        // Map status to employment_status
        $validated['employment_status'] = $validated['status'] === 'active' ? 'active' : 'probation';
        $validated['is_active'] = $validated['status'] === 'active';
        
        // Map date fields
        $validated['birth_date'] = $validated['date_of_birth'];
        unset($validated['date_of_birth'], $validated['name'], $validated['status']);

        $employee->update($validated);

        return redirect()->route('modules.hr.employees')
            ->with('success', app()->getLocale() === 'ar' ? 'تم تحديث الموظف بنجاح' : 'Employee updated successfully');
    }

    /**
     * Departments List
     */
    public function departments()
    {
        $this->checkEmployeeAccess();
        $tenant = app('tenant');
        $departments = Department::where('tenant_id', $tenant->id)
            ->withCount('employees')
            ->latest()
            ->paginate(20);

        return view('modules.hr.departments.index', compact('departments'));
    }

    /**
     * Show Create Department Form
     */
    public function departmentsCreate()
    {
        $tenant = app('tenant');
        $departments = Department::where('tenant_id', $tenant->id)->active()->get();
        $employees = Employee::where('tenant_id', $tenant->id)->active()->get();

        return view('modules.hr.departments.create', compact('departments', 'employees'));
    }

    /**
     * Store New Department
     */
    public function departmentsStore(Request $request)
    {
        $tenant = app('tenant');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => [
                'nullable',
                'string',
                function ($attribute, $value, $fail) use ($tenant) {
                    if ($value && Department::where('tenant_id', $tenant->id)->where('code', $value)->exists()) {
                        $fail(app()->getLocale() === 'ar' ? 'الكود مستخدم بالفعل' : 'Code already exists');
                    }
                },
            ],
            'parent_id' => 'nullable|exists:hr_departments,id',
            'manager_id' => 'nullable|exists:hr_employees,id',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        // Auto-generate code if not provided
        if (empty($validated['code'])) {
            $codePrefix = strtoupper(substr($validated['name'], 0, 3));
            $lastDept = Department::where('tenant_id', $tenant->id)
                ->where('code', 'like', $codePrefix . '%')
                ->orderBy('code', 'desc')
                ->first();
            
            if ($lastDept && preg_match('/' . $codePrefix . '(\d+)/', $lastDept->code, $matches)) {
                $nextNumber = intval($matches[1]) + 1;
            } else {
                $nextNumber = 1;
            }
            $validated['code'] = $codePrefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        }

        $validated['is_active'] = $validated['status'] === 'active';
        unset($validated['status'], $validated['email'], $validated['phone']);
        $validated['tenant_id'] = $tenant->id;

        Department::create($validated);

        return redirect()->route('modules.hr.departments')
            ->with('success', app()->getLocale() === 'ar' ? 'تم إضافة القسم بنجاح' : 'Department added successfully');
    }

    /**
     * Show single department
     */
    public function departmentShow(string $department)
    {
        $this->checkEmployeeAccess();
        $tenant = app('tenant');
        $department = Department::where('tenant_id', $tenant->id)
            ->where('id', $department)
            ->withCount('employees')
            ->with(['manager.position', 'employees' => fn ($q) => $q->where('is_active', true)->with('position'), 'positions'])
            ->firstOrFail();
        return view('modules.hr.departments.show', compact('department'));
    }

    /**
     * Show edit department form
     */
    public function departmentEdit(string $department)
    {
        $tenant = app('tenant');
        $department = Department::where('tenant_id', $tenant->id)
            ->where('id', $department)
            ->with('manager')
            ->firstOrFail();
        $employees = Employee::where('tenant_id', $tenant->id)->where('is_active', true)->get();
        $departments = Department::where('tenant_id', $tenant->id)->where('id', '!=', $department->id)->active()->get();
        return view('modules.hr.departments.edit', compact('department', 'employees', 'departments'));
    }

    /**
     * Update department
     */
    public function departmentUpdate(Request $request, string $department)
    {
        $tenant = app('tenant');
        $department = Department::where('tenant_id', $tenant->id)->where('id', $department)->firstOrFail();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => [
                'nullable',
                'string',
                function ($attribute, $value, $fail) use ($tenant, $department) {
                    if ($value && Department::where('tenant_id', $tenant->id)->where('code', $value)->where('id', '!=', $department->id)->exists()) {
                        $fail(app()->getLocale() === 'ar' ? 'الكود مستخدم بالفعل' : 'Code already exists');
                    }
                },
            ],
            'manager_id' => 'nullable|exists:hr_employees,id',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $department->name = $validated['name'];
        $department->code = $validated['code'] ?? $department->code;
        $department->manager_id = $validated['manager_id'] ?? null;
        $department->description = $validated['description'] ?? null;
        $department->is_active = $validated['status'] === 'active';
        $department->save();

        return redirect()->route('modules.hr.departments.show', $department->id)
            ->with('success', app()->getLocale() === 'ar' ? 'تم تحديث القسم بنجاح' : 'Department updated successfully');
    }

    /**
     * Positions List
     */
    public function positions()
    {
        $this->checkEmployeeAccess();
        try {
            $tenant = app('tenant');
            
            if (!$tenant) {
                abort(404, 'Tenant not found');
            }
            
            $positions = Position::where('tenant_id', $tenant->id)
                ->with(['department' => function($query) {
                    $query->withTrashed(); // Include soft deleted departments
                }])
                ->latest()
                ->paginate(20);

            return view('modules.hr.positions.index', compact('positions'));
        } catch (\Illuminate\Database\QueryException $e) {
            \Log::error('Database error loading positions: ' . $e->getMessage());
            $positions = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 20, 1);
            return view('modules.hr.positions.index', compact('positions'))->with('error', app()->getLocale() === 'ar' ? 'حدث خطأ في قاعدة البيانات' : 'Database error');
        } catch (\Exception $e) {
            \Log::error('Error loading positions: ' . $e->getMessage());
            $positions = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 20, 1);
            return view('modules.hr.positions.index', compact('positions'))->with('error', app()->getLocale() === 'ar' ? 'حدث خطأ في تحميل المناصب' : 'Error loading positions');
        }
    }

    /**
     * Show Create Position Form
     */
    public function positionsCreate()
    {
        $tenant = app('tenant');
        $departments = Department::where('tenant_id', $tenant->id)->active()->get();

        return view('modules.hr.positions.create', compact('departments'));
    }

    /**
     * Store New Position
     */
    public function positionsStore(Request $request)
    {
        $tenant = app('tenant');

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'code' => [
                'nullable',
                'string',
                function ($attribute, $value, $fail) use ($tenant) {
                    if ($value && Position::where('tenant_id', $tenant->id)->where('code', $value)->exists()) {
                        $fail(app()->getLocale() === 'ar' ? 'الكود مستخدم بالفعل' : 'Code already exists');
                    }
                },
            ],
            'department_id' => 'nullable|exists:hr_departments,id',
            'description' => 'nullable|string',
            'min_salary' => 'nullable|numeric|min:0',
            'max_salary' => [
                'nullable',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value && $request->min_salary && $value < $request->min_salary) {
                        $fail(app()->getLocale() === 'ar' ? 'الحد الأقصى للراتب يجب أن يكون أكبر من أو يساوي الحد الأدنى' : 'Maximum salary must be greater than or equal to minimum salary');
                    }
                },
            ],
            'is_active' => 'nullable|boolean',
        ]);

        // Auto-generate code if not provided
        if (empty($validated['code'])) {
            $codePrefix = strtoupper(substr($validated['title'], 0, 3));
            $lastPosition = Position::where('tenant_id', $tenant->id)
                ->where('code', 'like', $codePrefix . '%')
                ->orderBy('code', 'desc')
                ->first();
            
            if ($lastPosition && preg_match('/' . $codePrefix . '(\d+)/', $lastPosition->code, $matches)) {
                $nextNumber = intval($matches[1]) + 1;
            } else {
                $nextNumber = 1;
            }
            $validated['code'] = $codePrefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        }

        // Ensure code is unique for this tenant
        $codeExists = Position::where('tenant_id', $tenant->id)
            ->where('code', $validated['code'])
            ->exists();
        
        if ($codeExists) {
            // If code exists, append a number
            $baseCode = $validated['code'];
            $counter = 1;
            while (Position::where('tenant_id', $tenant->id)->where('code', $validated['code'])->exists()) {
                $validated['code'] = $baseCode . '-' . $counter;
                $counter++;
            }
        }

        $validated['tenant_id'] = $tenant->id;
        $validated['is_active'] = $request->has('is_active') && $request->is_active ? true : false;
        
        // Set department_id to null if empty
        if (empty($validated['department_id'])) {
            $validated['department_id'] = null;
        }

        // Remove any fields not in fillable
        $fillable = ['tenant_id', 'title', 'code', 'department_id', 'description', 'min_salary', 'max_salary', 'is_active'];
        $validated = array_intersect_key($validated, array_flip($fillable));

        Position::create($validated);

        return redirect()->route('modules.hr.positions')
            ->with('success', app()->getLocale() === 'ar' ? 'تم إضافة المنصب بنجاح' : 'Position added successfully');
    }

    /**
     * Show single position
     */
    public function positionShow(string $position)
    {
        $this->checkEmployeeAccess();
        $tenant = app('tenant');
        $position = Position::where('tenant_id', $tenant->id)
            ->where('id', $position)
            ->with(['department', 'employees' => fn ($q) => $q->where('is_active', true)->with('department')])
            ->withCount('employees')
            ->firstOrFail();
        return view('modules.hr.positions.show', compact('position'));
    }

    /**
     * Show edit position form
     */
    public function positionEdit(string $position)
    {
        $tenant = app('tenant');
        $position = Position::where('tenant_id', $tenant->id)->where('id', $position)->with('department')->firstOrFail();
        $departments = Department::where('tenant_id', $tenant->id)->active()->get();
        return view('modules.hr.positions.edit', compact('position', 'departments'));
    }

    /**
     * Update position
     */
    public function positionUpdate(Request $request, string $position)
    {
        $tenant = app('tenant');
        $position = Position::where('tenant_id', $tenant->id)->where('id', $position)->firstOrFail();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'code' => [
                'nullable',
                'string',
                function ($attribute, $value, $fail) use ($tenant, $position) {
                    if ($value && Position::where('tenant_id', $tenant->id)->where('code', $value)->where('id', '!=', $position->id)->exists()) {
                        $fail(app()->getLocale() === 'ar' ? 'الكود مستخدم بالفعل' : 'Code already exists');
                    }
                },
            ],
            'department_id' => 'nullable|exists:hr_departments,id',
            'description' => 'nullable|string',
            'min_salary' => 'nullable|numeric|min:0',
            'max_salary' => [
                'nullable',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value && $request->min_salary && $value < $request->min_salary) {
                        $fail(app()->getLocale() === 'ar' ? 'الحد الأقصى للراتب يجب أن يكون أكبر من أو يساوي الحد الأدنى' : 'Maximum salary must be greater than or equal to minimum salary');
                    }
                },
            ],
            'is_active' => 'nullable|boolean',
        ]);

        $position->title = $validated['title'];
        $position->code = $validated['code'] ?? $position->code;
        $position->department_id = $validated['department_id'] ?? null;
        $position->description = $validated['description'] ?? null;
        $position->min_salary = $validated['min_salary'] ?? null;
        $position->max_salary = $validated['max_salary'] ?? null;
        $position->is_active = $request->boolean('is_active');
        $position->save();

        return redirect()->route('modules.hr.positions.show', $position->id)
            ->with('success', app()->getLocale() === 'ar' ? 'تم تحديث المنصب بنجاح' : 'Position updated successfully');
    }

    /**
     * Attendance
     */
    public function attendance(Request $request)
    {
        try {
            $tenant = app('tenant');
            
            if (!$tenant) {
                abort(404, 'Tenant not found');
            }
            
            $employee = $this->getCurrentEmployee();
            
            // إذا كان المستخدم موظفاً، يعرض سجلاته فقط
            if ($employee) {
                $date = $request->input('date', today()->format('Y-m-d'));
                $selectedDate = \Carbon\Carbon::parse($date);
                
                $attendances = Attendance::where('tenant_id', $tenant->id)
                    ->where('employee_id', $employee->id)
                    ->whereDate('date', $selectedDate)
                    ->with(['employee.department', 'employee.position'])
                    ->latest('check_in')
                    ->get();
                
                // للحصول على جميع سجلات الحضور للموظف
                $allAttendances = Attendance::where('tenant_id', $tenant->id)
                    ->where('employee_id', $employee->id)
                    ->with(['employee.department', 'employee.position'])
                    ->latest('date')
                    ->paginate(30);
                
                return view('modules.hr.attendance.employee', compact('attendances', 'selectedDate', 'employee', 'allAttendances'));
            }
            
            // المدير يرى جميع الحضور
            $date = $request->input('date', today()->format('Y-m-d'));
            $selectedDate = \Carbon\Carbon::parse($date);
            
            $attendances = Attendance::where('tenant_id', $tenant->id)
                ->whereDate('date', $selectedDate)
                ->with(['employee.department', 'employee.position'])
                ->latest('check_in')
                ->get();

            return view('modules.hr.attendance.index', compact('attendances', 'selectedDate'));
        } catch (\Exception $e) {
            \Log::error('Error loading attendance: ' . $e->getMessage());
            $attendances = collect([]);
            return view('modules.hr.attendance.index', compact('attendances'))
                ->with('error', app()->getLocale() === 'ar' ? 'حدث خطأ في تحميل الحضور' : 'Error loading attendance');
        }
    }

    /**
     * Leaves
     */
    public function leaves()
    {
        $tenant = app('tenant');
        
        $leaves = Leave::where('tenant_id', $tenant->id)
            ->with('employee')
            ->latest()
            ->paginate(20);

        return view('modules.hr.leaves.index', compact('leaves'));
    }

    /**
     * Payroll
     */
    public function payroll()
    {
        $this->checkEmployeeAccess();
        $tenant = app('tenant');
        $year = request()->get('year', now()->year);
        $month = request()->get('month', now()->month);
        
        $payrolls = Payroll::where('tenant_id', $tenant->id)
            ->where('year', $year)
            ->where('month', $month)
            ->with('employee')
            ->get();

        return view('modules.hr.payroll.index', compact('payrolls', 'year', 'month'));
    }

    /**
     * Approve Payroll
     */
    public function payrollApprove($id)
    {
        try {
            $this->checkEmployeeAccess();
            $tenant = app('tenant');
            $payroll = Payroll::where('tenant_id', $tenant->id)->findOrFail($id);

            if ($payroll->status !== 'calculated') {
                return back()->with('error', app()->getLocale() === 'ar' 
                    ? 'لا يمكن الموافقة على هذا الراتب. يجب أن يكون في حالة "محسوب"' 
                    : 'Cannot approve this payroll. It must be in "calculated" status.');
            }

            $payroll->approve(auth()->user());

            return back()->with('success', app()->getLocale() === 'ar' ? 'تم الموافقة على الراتب بنجاح' : 'Payroll approved successfully');
        } catch (\Exception $e) {
            \Log::error('Error approving payroll: ' . $e->getMessage());
            return back()->with('error', app()->getLocale() === 'ar' 
                ? 'حدث خطأ أثناء الموافقة على الراتب. يرجى المحاولة مرة أخرى.' 
                : 'An error occurred while approving the payroll. Please try again.');
        }
    }

    /**
     * Pay Payroll
     */
    public function payrollPay(Request $request, $id)
    {
        try {
            $this->checkEmployeeAccess();
            $tenant = app('tenant');
            $payroll = Payroll::where('tenant_id', $tenant->id)->findOrFail($id);

            if ($payroll->status !== 'approved') {
                return back()->with('error', app()->getLocale() === 'ar' 
                    ? 'لا يمكن دفع هذا الراتب. يجب أن يكون في حالة "معتمد"' 
                    : 'Cannot pay this payroll. It must be in "approved" status.');
            }

            $validated = $request->validate([
                'payment_method' => 'required|string|in:bank_transfer,cash,check,other',
                'payment_reference' => 'nullable|string|max:255',
                'notes' => 'nullable|string',
            ]);

            $payroll->pay(
                auth()->user(),
                $validated['payment_method'],
                $validated['payment_reference'] ?? null
            );

            if (!empty($validated['notes'])) {
                $payroll->update(['notes' => $validated['notes']]);
            }

            return back()->with('success', app()->getLocale() === 'ar' ? 'تم تسجيل الدفع بنجاح' : 'Payment recorded successfully');
        } catch (\Exception $e) {
            \Log::error('Error paying payroll: ' . $e->getMessage());
            return back()->with('error', app()->getLocale() === 'ar' 
                ? 'حدث خطأ أثناء تسجيل الدفع. يرجى المحاولة مرة أخرى.' 
                : 'An error occurred while recording the payment. Please try again.');
        }
    }

    /**
     * Calculate Payroll
     */
    public function calculatePayroll(Request $request)
    {
        $tenant = app('tenant');
        $year = $request->input('year', now()->year);
        $month = $request->input('month', now()->month);

        try {
            $results = $this->payrollService->calculateForMonth($tenant->id, $year, $month);
            
            $success = collect($results)->where('success', true)->count();
            $failed = collect($results)->where('success', false)->count();

            return redirect()->route('modules.hr.payroll')
                ->with('success', "تم حساب {$success} رواتب بنجاح. فشل: {$failed}");
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء حساب الرواتب: ' . $e->getMessage());
        }
    }

    /**
     * HR Dashboard (Detailed)
     */
    public function dashboard()
    {
        try {
            $tenant = app('tenant');
            $user = auth()->user();

            // Initialize stats with default values
            $stats = [
                'total_employees' => 0,
                'present_today' => 0,
                'on_leave' => 0,
                'pending_requests' => 0,
                'total_departments' => 0,
                'total_positions' => 0,
                'pending_leaves' => 0,
            ];

            try {
                $stats['total_employees'] = Employee::where('tenant_id', $tenant->id)->active()->count();
            } catch (\Exception $e) {
                Log::error('Error counting employees: ' . $e->getMessage());
            }

            try {
                $stats['present_today'] = Attendance::where('tenant_id', $tenant->id)
                    ->whereDate('date', today()->toDateString())
                    ->count();
            } catch (\Exception $e) {
                Log::error('Error counting attendance: ' . $e->getMessage());
            }

            try {
                // Support both English and Arabic status values
                $stats['on_leave'] = Leave::where('tenant_id', $tenant->id)
                    ->whereIn('status', ['approved', 'موافق'])
                    ->whereBetween('start_date', [today(), today()->addDays(30)])
                    ->count();
            } catch (\Exception $e) {
                Log::error('Error counting on leave: ' . $e->getMessage());
            }

            try {
                // Support both English and Arabic status values
                $stats['pending_requests'] = Leave::where('tenant_id', $tenant->id)
                    ->whereIn('status', ['pending', 'قيد_المراجعة'])
                    ->count();
            } catch (\Exception $e) {
                Log::error('Error counting pending requests: ' . $e->getMessage());
            }

            try {
                $stats['total_departments'] = Department::where('tenant_id', $tenant->id)->active()->count();
            } catch (\Exception $e) {
                Log::error('Error counting departments: ' . $e->getMessage());
            }

            try {
                $stats['total_positions'] = Position::where('tenant_id', $tenant->id)->active()->count();
            } catch (\Exception $e) {
                Log::error('Error counting positions: ' . $e->getMessage());
            }

            try {
                $stats['pending_leaves'] = Leave::where('tenant_id', $tenant->id)
                    ->whereIn('status', ['pending', 'قيد_المراجعة'])
                    ->count();
            } catch (\Exception $e) {
                Log::error('Error counting pending leaves: ' . $e->getMessage());
            }

            // Get recent positions
            $recent_positions = collect([]);
            try {
                $recent_positions = Position::where('tenant_id', $tenant->id)
                    ->with('department')
                    ->active()
                    ->latest()
                    ->take(5)
                    ->get();
            } catch (\Exception $e) {
                Log::error('Error fetching recent positions: ' . $e->getMessage());
            }

            // Expiring contracts
            $expiringContracts = collect([]);
            try {
                $expiringContracts = EmploymentContract::where('tenant_id', $tenant->id)
                    ->whereIn('status', ['active', 'نشط', 'Active'])
                    ->whereBetween('end_date', [today()->toDateString(), today()->addDays(60)->toDateString()])
                    ->with('employee')
                    ->orderBy('end_date')
                    ->limit(5)
                    ->get();
            } catch (\Exception $e) {
                Log::error('Error fetching expiring contracts: ' . $e->getMessage());
            }

            // Pending requests
            $pendingRequests = collect([]);
            try {
                $pendingRequests = Leave::where('tenant_id', $tenant->id)
                    ->whereIn('status', ['pending', 'قيد_المراجعة'])
                    ->with('employee')
                    ->latest()
                    ->limit(5)
                    ->get();
            } catch (\Exception $e) {
                Log::error('Error fetching pending requests: ' . $e->getMessage());
            }

            // Recent attendance
            $recentAttendance = collect([]);
            try {
                $recentAttendance = Attendance::where('tenant_id', $tenant->id)
                    ->where('date', '>=', today()->subDays(30))
                    ->with('employee')
                    ->get();
            } catch (\Exception $e) {
                Log::error('Error fetching recent attendance: ' . $e->getMessage());
            }

            // Get current user's employee record and today's attendance
            $employee = null;
            $todayAttendance = null;
            $hasLeaveToday = false;
            
            try {
                $employee = Employee::where('tenant_id', $tenant->id)
                    ->where('user_id', auth()->id())
                    ->first();
                
                if ($employee) {
                    try {
                        $todayAttendance = Attendance::where('tenant_id', $tenant->id)
                            ->where('employee_id', $employee->id)
                            ->whereDate('date', today())
                            ->first();
                    } catch (\Exception $e) {
                        Log::error('Error fetching today attendance: ' . $e->getMessage());
                    }
                    
                    // Check if employee has approved leave today
                    try {
                        $hasLeaveToday = Leave::where('tenant_id', $tenant->id)
                            ->where('employee_id', $employee->id)
                            ->whereIn('status', ['approved', 'موافق'])
                            ->whereDate('start_date', '<=', today())
                            ->whereDate('end_date', '>=', today())
                            ->exists();
                    } catch (\Exception $e) {
                        Log::error('Error checking leave today: ' . $e->getMessage());
                    }
                }
            } catch (\Exception $e) {
                Log::error('Error fetching employee: ' . $e->getMessage());
            }

            return view('modules.hr.dashboard', compact('tenant', 'user', 'stats', 'recent_positions', 'expiringContracts', 'pendingRequests', 'recentAttendance', 'employee', 'todayAttendance', 'hasLeaveToday'));
        } catch (\Exception $e) {
            Log::error('HR Dashboard Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            
            return redirect()->back()->with('error', app()->getLocale() === 'ar' 
                ? 'حدث خطأ في قاعدة البيانات. يرجى المحاولة مرة أخرى.' 
                : 'A database error occurred. Please try again.');
        }
    }
    
    /**
     * Check In/Out Attendance
     */
    public function checkAttendance(Request $request)
    {
        try {
            $tenant = app('tenant');
            $user = auth()->user();
            
            // Get employee record for current user (by user_id or email)
            $employee = Employee::where('tenant_id', $tenant->id)
                ->where(function($q) use ($user) {
                    $q->where('user_id', $user->id)
                      ->orWhere('email', $user->email);
                })
                ->first();
            
            // If employee found by email but not linked to user, update user_id
            if ($employee && !$employee->user_id) {
                $employee->user_id = $user->id;
                $employee->save();
            }
            
            // If no employee record exists, create one automatically for owner/admin
            if (!$employee) {
                // Only allow auto-creation for owner/admin
                if (!$user->isOwner() && !$user->isAdmin()) {
                    return response()->json([
                        'success' => false,
                        'message' => app()->getLocale() === 'ar' 
                            ? 'لم يتم العثور على سجل الموظف. يرجى التواصل مع المدير لإنشاء سجل موظف لك.' 
                            : 'Employee record not found. Please contact administrator to create your employee record.'
                    ], 404);
                }
                
                // Get or create default department
                $defaultDepartment = Department::where('tenant_id', $tenant->id)
                    ->where(function($q) {
                        $q->where('name', 'like', '%إدارة%')
                          ->orWhere('name', 'like', '%Management%')
                          ->orWhere('name', 'like', '%الإدارة%');
                    })
                    ->active()
                    ->first();
                
                if (!$defaultDepartment) {
                    $defaultDepartment = Department::where('tenant_id', $tenant->id)->active()->first();
                }
                
                if (!$defaultDepartment) {
                    $defaultDepartment = Department::firstOrCreate(
                        [
                            'tenant_id' => $tenant->id,
                            'code' => 'MGT',
                        ],
                        [
                            'name' => app()->getLocale() === 'ar' ? 'الإدارة' : 'Management',
                            'is_active' => true,
                        ]
                    );
                }
                
                $defaultPosition = Position::where('tenant_id', $tenant->id)
                    ->where('department_id', $defaultDepartment->id)
                    ->where(function($q) {
                        $q->where('title', 'like', '%مدير%')
                          ->orWhere('title', 'like', '%Manager%')
                          ->orWhere('title', 'like', '%مالك%')
                          ->orWhere('title', 'like', '%Owner%');
                    })
                    ->active()
                    ->first();
                
                if (!$defaultPosition) {
                    $defaultPosition = Position::where('tenant_id', $tenant->id)
                        ->where('department_id', $defaultDepartment->id)
                        ->active()
                        ->first();
                }
                
                if (!$defaultPosition) {
                    $defaultPosition = Position::firstOrCreate(
                        [
                            'tenant_id' => $tenant->id,
                            'code' => 'MGR',
                        ],
                        [
                            'department_id' => $defaultDepartment->id,
                            'title' => app()->getLocale() === 'ar' ? 'مدير' : 'Manager',
                            'is_active' => true,
                        ]
                    );
                }
                
                // Split user name into first and last name
                $nameParts = explode(' ', $user->name, 2);
                $firstName = $nameParts[0] ?? $user->name;
                $lastName = $nameParts[1] ?? $firstName;
                
                // Generate unique employee number
                $employeeNumber = 'ADMIN-' . str_pad($user->id, 6, '0', STR_PAD_LEFT);
                $counter = 1;
                while (Employee::where('tenant_id', $tenant->id)->where('employee_number', $employeeNumber)->exists()) {
                    $employeeNumber = 'ADMIN-' . str_pad($user->id, 6, '0', STR_PAD_LEFT) . '-' . $counter;
                    $counter++;
                }
                
                // Generate unique national_id
                $nationalId = 'TEMP-' . $user->id . '-' . time();
                while (Employee::where('tenant_id', $tenant->id)->where('national_id', $nationalId)->exists()) {
                    $nationalId = 'TEMP-' . $user->id . '-' . time() . '-' . $counter;
                    $counter++;
                }
                
                // Check if employee with same email already exists
                $existingEmployee = Employee::where('tenant_id', $tenant->id)
                    ->where('email', $user->email)
                    ->first();
                
                if ($existingEmployee) {
                    // Link existing employee to user
                    $existingEmployee->user_id = $user->id;
                    $existingEmployee->save();
                    $employee = $existingEmployee;
                } else {
                    // Auto-create employee record for owner/admin
                    $employee = Employee::create([
                        'tenant_id' => $tenant->id,
                        'user_id' => $user->id,
                        'employee_number' => $employeeNumber,
                        'first_name' => $firstName,
                        'last_name' => $lastName,
                        'email' => $user->email,
                        'phone' => $user->phone ?? '0000000000',
                        'national_id' => $nationalId,
                        'birth_date' => now()->subYears(25)->format('Y-m-d'),
                        'gender' => 'male',
                        'nationality' => 'SA',
                        'marital_status' => 'single',
                        'address' => 'N/A',
                        'city' => 'Riyadh',
                        'department_id' => $defaultDepartment->id,
                        'position_id' => $defaultPosition->id,
                        'hire_date' => now(),
                        'employment_status' => 'active',
                        'employment_type' => 'permanent',
                        'is_active' => true,
                    ]);
                }
            }
            
            // Check if employee is active
            if (!$employee->is_active) {
                return response()->json([
                    'success' => false,
                    'message' => app()->getLocale() === 'ar' 
                        ? 'حساب الموظف غير نشط' 
                        : 'Employee account is not active'
                ], 403);
            }
            
            // Check if employee has approved leave today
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
            
            // Get or create today's attendance record (defaults avoid null in model saving callback)
            $todayAttendance = Attendance::firstOrCreate(
                [
                    'tenant_id' => $tenant->id,
                    'employee_id' => $employee->id,
                    'date' => today()->format('Y-m-d'),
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
            
            // Smart check: if already checked in, do check out
            if ($todayAttendance->check_in && !$todayAttendance->check_out) {
                // Check Out
                $todayAttendance->check_out = $checkTime;
                $todayAttendance->save();
                $action = 'check_out';
                $message = app()->getLocale() === 'ar' 
                    ? 'تم تسجيل الانصراف بنجاح في ' . $checkTime
                    : 'Checked out successfully at ' . $checkTime;
            } elseif (!$todayAttendance->check_in) {
                // Check In
                $todayAttendance->check_in = $checkTime;
                
                // Check if late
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
                // Already checked in and out
                return response()->json([
                    'success' => false,
                    'message' => app()->getLocale() === 'ar' 
                        ? 'تم تسجيل الحضور والانصراف لهذا اليوم بالفعل' 
                        : 'Already checked in and out for today'
                ], 400);
            }
            
            // Reload attendance to get calculated fields
            $todayAttendance->refresh();
            
            return response()->json([
                'success' => true,
                'action' => $action,
                'message' => $message,
                'attendance' => [
                    'check_in' => $todayAttendance->check_in,
                    'check_out' => $todayAttendance->check_out,
                    'status' => $todayAttendance->status,
                    'late_minutes' => $todayAttendance->late_minutes,
                    'working_hours' => $todayAttendance->working_hours,
                ]
            ]);
            
        } catch (\Illuminate\Database\QueryException $e) {
            $sqlState = $e->getCode();
            $message = $e->getMessage();
            \Log::error('Database error checking attendance', [
                'user_id' => auth()->id(),
                'tenant_id' => app('tenant')?->id,
                'message' => $message,
                'sql_state' => $sqlState,
                'trace' => $e->getTraceAsString(),
            ]);
            
            if (str_contains($message, 'Duplicate entry')) {
                return response()->json([
                    'success' => false,
                    'message' => app()->getLocale() === 'ar'
                        ? 'سجل الحضور لهذا اليوم موجود مسبقاً. يرجى تحديث الصفحة.'
                        : 'Attendance for today already exists. Please refresh the page.',
                ], 409);
            }
            if (isset($employee) && str_contains($message, 'hr_attendance') && str_contains($message, 'Duplicate')) {
                $todayAttendance = Attendance::where('tenant_id', app('tenant')->id)
                    ->where('employee_id', $employee->id)
                    ->whereDate('date', today())
                    ->first();
                if ($todayAttendance) {
                    return response()->json([
                        'success' => true,
                        'action' => $todayAttendance->check_out ? 'check_out' : 'check_in',
                        'message' => app()->getLocale() === 'ar' ? 'تم تسجيل الحضور مسبقاً.' : 'Already recorded.',
                        'attendance' => [
                            'check_in' => $todayAttendance->check_in,
                            'check_out' => $todayAttendance->check_out,
                            'status' => $todayAttendance->status,
                            'late_minutes' => $todayAttendance->late_minutes,
                            'working_hours' => $todayAttendance->working_hours,
                        ],
                    ]);
                }
            }
            
            $userMessage = app()->getLocale() === 'ar'
                ? 'حدث خطأ في قاعدة البيانات. يرجى المحاولة مرة أخرى.'
                : 'Database error occurred. Please try again.';
            if (config('app.debug')) {
                $userMessage .= ' ' . (app()->getLocale() === 'ar' ? 'التفاصيل في storage/logs/laravel.log' : 'Details in storage/logs/laravel.log');
            }
            return response()->json(['success' => false, 'message' => $userMessage], 500);
        } catch (\Exception $e) {
            \Log::error('Error checking attendance: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'tenant_id' => app('tenant')?->id,
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => app()->getLocale() === 'ar'
                    ? 'حدث خطأ أثناء تسجيل الحضور: ' . $e->getMessage()
                    : 'An error occurred while checking attendance: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Organization Chart
     */
    public function organizationChart()
    {
        $tenant = app('tenant');
        $departments = Department::where('tenant_id', $tenant->id)
            ->active()
            ->withCount('employees')
            ->with([
                'manager.position',
                'employees' => fn ($q) => $q->where('is_active', true)->with(['position', 'department']),
                'positions' => fn ($q) => $q->where('is_active', true),
            ])
            ->orderBy('name')
            ->get();

        $totalEmployees = Employee::where('tenant_id', $tenant->id)->where('is_active', true)->count();
        $totalPositions = Position::where('tenant_id', $tenant->id)->where('is_active', true)->count();

        return view('modules.hr.organization-chart', compact('departments', 'totalEmployees', 'totalPositions'));
    }

    /**
     * Contracts List
     */
    public function contracts()
    {
        $this->checkEmployeeAccess();
        try {
            $tenant = app('tenant');
            
            if (!$tenant) {
                abort(404, 'Tenant not found');
            }
            
            $contracts = EmploymentContract::where('tenant_id', $tenant->id)
                ->with(['employee.position', 'employee.department'])
                ->latest()
                ->paginate(20);

            return view('modules.hr.contracts.index', compact('contracts'));
        } catch (\Exception $e) {
            \Log::error('Error loading contracts: ' . $e->getMessage());
            $contracts = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 20, 1);
            return view('modules.hr.contracts.index', compact('contracts'))
                ->with('error', app()->getLocale() === 'ar' ? 'حدث خطأ في تحميل العقود' : 'Error loading contracts');
        }
    }

    /**
     * Show Create Contract Form
     */
    public function contractsCreate()
    {
        $tenant = app('tenant');
        // Get all employees (not just active ones) for contract creation
        // Exclude only terminated and resigned employees
        $employees = Employee::where('tenant_id', $tenant->id)
            ->whereNotIn('employment_status', ['مفصول', 'استقال', 'متقاعد'])
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();
        $positions = Position::where('tenant_id', $tenant->id)->with('department')->orderBy('title')->get();

        return view('modules.hr.contracts.create', compact('employees', 'positions'));
    }

    /**
     * Store New Contract
     */
    public function contractsStore(Request $request)
    {
        $tenant = app('tenant');

        $validated = $request->validate([
            'employee_id' => 'required|exists:hr_employees,id',
            'contract_number' => 'nullable|string',
            'type' => 'required|in:permanent,fixed_term,temporary,part_time',
            'position_id' => 'required|exists:hr_positions,id',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'basic_salary' => 'required|numeric|min:0',
            'allowances' => 'nullable|numeric|min:0',
            'status' => 'required|in:draft,active,expired,terminated',
            'terms' => 'nullable|string',
            'notes' => 'nullable|string',
            'contract_file' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        // Auto-generate contract number if not provided
        if (empty($validated['contract_number'])) {
            $lastContract = EmploymentContract::where('tenant_id', $tenant->id)
                ->orderBy('contract_number', 'desc')
                ->first();
            
            if ($lastContract && preg_match('/CNT-(\d+)/', $lastContract->contract_number, $matches)) {
                $nextNumber = intval($matches[1]) + 1;
            } else {
                $nextNumber = 1;
            }
            $validated['contract_number'] = 'CNT-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
        } else {
            // Check uniqueness with tenant
            $exists = EmploymentContract::where('tenant_id', $tenant->id)
                ->where('contract_number', $validated['contract_number'])
                ->exists();
            if ($exists) {
                return back()->withErrors(['contract_number' => app()->getLocale() === 'ar' ? 'رقم العقد مستخدم بالفعل' : 'Contract number already exists'])->withInput();
            }
        }

        $validated['tenant_id'] = $tenant->id;

        if ($request->hasFile('contract_file')) {
            $validated['contract_file_path'] = $request->file('contract_file')->store('contracts', 'public');
        }

        $validated['contract_type'] = $validated['type'] ?? 'permanent';
        $validated['terms_conditions'] = $validated['terms'] ?? null;
        $validated['housing_allowance'] = $validated['allowances'] ?? 0;
        unset($validated['type'], $validated['terms'], $validated['allowances'], $validated['contract_file'], $validated['position_id']);

        EmploymentContract::create($validated);

        return redirect()->route('modules.hr.contracts')
            ->with('success', app()->getLocale() === 'ar' ? 'تم إضافة العقد بنجاح' : 'Contract added successfully');
    }

    /**
     * Show single contract
     */
    public function contractShow(string $contract)
    {
        $this->checkEmployeeAccess();
        $tenant = app('tenant');
        $contract = EmploymentContract::where('tenant_id', $tenant->id)
            ->where('id', $contract)
            ->with(['employee.position', 'employee.department'])
            ->firstOrFail();
        return view('modules.hr.contracts.show', compact('contract'));
    }

    /**
     * Download contract file
     */
    public function contractDownload(string $contract)
    {
        $this->checkEmployeeAccess();
        $tenant = app('tenant');
        $contract = EmploymentContract::where('tenant_id', $tenant->id)
            ->where('id', $contract)
            ->firstOrFail();

        if (empty($contract->contract_file_path)) {
            return redirect()->route('modules.hr.contracts')
                ->with('error', app()->getLocale() === 'ar' ? 'لا يوجد ملف مرفق لهذا العقد' : 'No file attached to this contract');
        }

        $path = 'public/' . $contract->contract_file_path;
        if (!Storage::exists($path)) {
            return redirect()->route('modules.hr.contracts')
                ->with('error', app()->getLocale() === 'ar' ? 'الملف غير موجود' : 'File not found');
        }

        $filename = 'contract-' . ($contract->contract_number ?? $contract->id) . '.' . pathinfo($contract->contract_file_path, PATHINFO_EXTENSION) ?: 'pdf';
        return Storage::download($path, $filename);
    }

    /**
     * Attendance Records
     */
    public function attendanceRecords(Request $request)
    {
        $tenant = app('tenant');
        $startDate = $request->get('start_date', today()->startOfMonth());
        $endDate = $request->get('end_date', today());

        $records = Attendance::where('tenant_id', $tenant->id)
            ->whereBetween('date', [$startDate, $endDate])
            ->with('employee')
            ->latest()
            ->paginate(30);

        return view('modules.hr.attendance.records', compact('records', 'startDate', 'endDate'));
    }

    /**
     * Attendance Sheets
     */
    public function attendanceSheets(Request $request)
    {
        $tenant = app('tenant');
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);

        $employees = Employee::where('tenant_id', $tenant->id)
            ->active()
            ->with(['attendances' => function($query) use ($month, $year) {
                $query->whereMonth('date', $month)->whereYear('date', $year);
            }])
            ->get();

        return view('modules.hr.attendance.sheets', compact('employees', 'month', 'year'));
    }

    /**
     * Working Days
     */
    public function workingDays()
    {
        $tenant = app('tenant');
        // يمكن إضافة جدول working_days لاحقاً
        return view('modules.hr.attendance.days', compact('tenant'));
    }

    /**
     * Attendance Sessions Log
     */
    public function attendanceSessions(Request $request)
    {
        try {
            $tenant = app('tenant');
            
            if (!$tenant) {
                abort(404, 'Tenant not found');
            }
            
            $date = $request->get('date', today()->format('Y-m-d'));
            $selectedDate = \Carbon\Carbon::parse($date);

            $sessions = Attendance::where('tenant_id', $tenant->id)
                ->whereDate('date', $selectedDate)
                ->with(['employee.department', 'employee.position'])
                ->orderBy('check_in', 'desc')
                ->get();

            return view('modules.hr.attendance.sessions', compact('sessions', 'selectedDate'));
        } catch (\Exception $e) {
            \Log::error('Error loading attendance sessions: ' . $e->getMessage());
            $sessions = collect([]);
            return view('modules.hr.attendance.sessions', compact('sessions'))
                ->with('error', app()->getLocale() === 'ar' ? 'حدث خطأ في تحميل جلسات الحضور' : 'Error loading attendance sessions');
        }
    }

    /**
     * Leave Requests
     */
    public function leaveRequests(Request $request)
    {
        $tenant = app('tenant');
        $status = $request->get('status', 'all');

        $query = Leave::where('tenant_id', $tenant->id)
            ->with('employee');

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $leaves = $query->latest()->paginate(20);

        return view('modules.hr.leaves.requests', compact('leaves', 'status'));
    }

    /**
     * Show Create Leave Form
     */
    public function leavesCreate()
    {
        $tenant = app('tenant');
        // Show all active employees; exclude only terminated/resigned (same logic as contracts)
        $employees = Employee::where('tenant_id', $tenant->id)
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('employment_status')
                  ->orWhereNotIn('employment_status', ['مفصول', 'استقال', 'متقاعد']);
            })
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        return view('modules.hr.leaves.create', compact('employees'));
    }

    /**
     * Store New Leave Request
     */
    public function leavesStore(Request $request)
    {
        $tenant = app('tenant');

        $validated = $request->validate([
            'employee_id' => 'required|exists:hr_employees,id',
            'type' => 'required|in:annual,sick,emergency,unpaid,maternity,permission',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
            'notes' => 'nullable|string',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $validated['tenant_id'] = $tenant->id;
        
        // Calculate days
        $start = \Carbon\Carbon::parse($validated['start_date']);
        $end = \Carbon\Carbon::parse($validated['end_date']);
        $validated['days'] = $start->diffInDays($end) + 1;

        Leave::create($validated);

        return redirect()->route('modules.hr.leaves.requests')
            ->with('success', app()->getLocale() === 'ar' ? 'تم إرسال طلب الإجازة بنجاح' : 'Leave request submitted successfully');
    }

    /**
     * Leave Permissions
     */
    public function leavePermissions()
    {
        try {
            $tenant = app('tenant');
            
            if (!$tenant) {
                abort(404, 'Tenant not found');
            }
            
            // Get leaves that are short-term (less than 1 day) - these are typically permissions
            $permissions = Leave::where('tenant_id', $tenant->id)
                ->where('days_count', '<=', 1)
                ->whereIn('leave_type', ['emergency', 'unpaid']) // Common types for permissions
                ->with(['employee.department', 'employee.position'])
                ->latest()
                ->paginate(20);

            return view('modules.hr.leaves.permissions', compact('permissions'));
        } catch (\Exception $e) {
            \Log::error('Error loading leave permissions: ' . $e->getMessage());
            $permissions = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 20, 1);
            return view('modules.hr.leaves.permissions', compact('permissions'))
                ->with('error', app()->getLocale() === 'ar' ? 'حدث خطأ في تحميل أذونات الإجازة' : 'Error loading leave permissions');
        }
    }

    /**
     * Leave Balance
     */
    public function leaveBalance()
    {
        $tenant = app('tenant');
        $employees = Employee::where('tenant_id', $tenant->id)
            ->active()
            ->with(['leaves' => function($query) {
                $query->whereYear('start_date', now()->year);
            }])
            ->get();

        return view('modules.hr.leaves.balance', compact('employees'));
    }

    /**
     * Approve Leave Request
     */
    public function leaveApprove($id)
    {
        try {
            $this->checkEmployeeAccess();
            $tenant = app('tenant');
            $leave = Leave::where('tenant_id', $tenant->id)->findOrFail($id);

            if (!in_array($leave->status, ['pending', 'قيد_المراجعة'], true)) {
                return back()->with('error', app()->getLocale() === 'ar' 
                    ? 'لا يمكن الموافقة على هذا الطلب. يجب أن يكون في حالة "معلق"' 
                    : 'Cannot approve this request. It must be in "pending" status.');
            }

            if (!$leave->approve(auth()->user())) {
                return back()->with('error', app()->getLocale() === 'ar' 
                    ? 'فشلت عملية الموافقة على الطلب.' 
                    : 'Failed to approve the request.');
            }

            return redirect()->route('modules.hr.requests')
                ->withHeaders(['Cache-Control' => 'no-store, no-cache, must-revalidate'])
                ->with('success', app()->getLocale() === 'ar' ? 'تم الموافقة على طلب الإجازة بنجاح' : 'Leave request approved successfully');
        } catch (\Exception $e) {
            \Log::error('Error approving leave: ' . $e->getMessage());
            return back()->with('error', app()->getLocale() === 'ar' 
                ? 'حدث خطأ أثناء الموافقة على طلب الإجازة. يرجى المحاولة مرة أخرى.' 
                : 'An error occurred while approving the leave request. Please try again.');
        }
    }

    /**
     * Reject Leave Request
     */
    public function leaveReject(Request $request, $id)
    {
        try {
            $this->checkEmployeeAccess();
            $tenant = app('tenant');
            $leave = Leave::where('tenant_id', $tenant->id)->findOrFail($id);

            if (!in_array($leave->status, ['pending', 'قيد_المراجعة'], true)) {
                return back()->with('error', app()->getLocale() === 'ar' 
                    ? 'لا يمكن رفض هذا الطلب. يجب أن يكون في حالة "معلق"' 
                    : 'Cannot reject this request. It must be in "pending" status.');
            }

            $validated = $request->validate([
                'rejection_reason' => 'required|string|max:500',
            ]);

            if (!$leave->reject(auth()->user(), $validated['rejection_reason'])) {
                return back()->with('error', app()->getLocale() === 'ar' 
                    ? 'فشلت عملية رفض الطلب.' 
                    : 'Failed to reject the request.');
            }

            return back()->with('success', app()->getLocale() === 'ar' ? 'تم رفض طلب الإجازة' : 'Leave request rejected');
        } catch (\Exception $e) {
            \Log::error('Error rejecting leave: ' . $e->getMessage());
            return back()->withInput()
                ->with('error', app()->getLocale() === 'ar' 
                    ? 'حدث خطأ أثناء رفض طلب الإجازة. يرجى المحاولة مرة أخرى.' 
                    : 'An error occurred while rejecting the leave request. Please try again.');
        }
    }

    /**
     * Shifts Management
     */
    public function shiftsManage()
    {
        $tenant = app('tenant');
        // يمكن إضافة جدول shifts لاحقاً
        return view('modules.hr.shifts.manage', compact('tenant'));
    }

    /**
     * Custom Shifts
     */
    public function shiftsCustom()
    {
        $tenant = app('tenant');
        return view('modules.hr.shifts.custom', compact('tenant'));
    }

    /**
     * Shifts Schedule
     */
    public function shiftsSchedule()
    {
        $tenant = app('tenant');
        return view('modules.hr.shifts.schedule', compact('tenant'));
    }

    /**
     * Payslips
     */
    public function payslips(Request $request)
    {
        $tenant = app('tenant');
        $year = $request->get('year', now()->year);
        $month = $request->get('month', now()->month);

        $payslips = Payroll::where('tenant_id', $tenant->id)
            ->where('year', $year)
            ->where('month', $month)
            ->with('employee')
            ->latest()
            ->paginate(20);

        return view('modules.hr.payslips.index', compact('payslips', 'year', 'month'));
    }

    /**
     * GOSI Reports
     */
    public function gosi()
    {
        $this->checkEmployeeAccess();
        $tenant = app('tenant');
        $employees = Employee::where('tenant_id', $tenant->id)
            ->active()
            ->with('payrolls')
            ->get();

        return view('modules.hr.gosi.index', compact('employees'));
    }

    /**
     * Requests Management - صفحة شاملة لجميع الطلبات
     */
    public function requests()
    {
        try {
            $tenant = app('tenant');
            $user = auth()->user();
            
            // التحقق من أن المستخدم موظف عادي (بدون user_id) وليس مدير موارد بشرية
            $employee = $this->getCurrentEmployee();
            $isHRManager = $this->isHRManager();
            
            // إذا كان موظفاً عادياً (ليس مدير موارد بشرية)، عرض طلباته فقط
            if ($employee && !$isHRManager) {
                // الموظف العادي يرى طلباته فقط
                $leaves = Leave::where('tenant_id', $tenant->id)
                    ->where('employee_id', $employee->id)
                    ->with('employee')
                    ->latest()
                    ->get();
                
                $muqeemRequests = Muqeem::where('tenant_id', $tenant->id)
                    ->where('employee_id', $employee->id)
                    ->with('employee')
                    ->latest()
                    ->get();

                $hrRequests = HrRequest::where('tenant_id', $tenant->id)
                    ->where('employee_id', $employee->id)
                    ->with('employee')
                    ->latest()
                    ->get();
            } else {
                // مدير الموارد البشرية يرى جميع الطلبات المعلقة (إجازات، مقيم، طلبات عامة من التطبيق)
                $leaves = Leave::where('tenant_id', $tenant->id)
                    ->whereIn('status', ['pending', 'قيد_المراجعة'])
                    ->with('employee')
                    ->latest()
                    ->get();
                
                $muqeemRequests = Muqeem::where('tenant_id', $tenant->id)
                    ->where('status', 'pending')
                    ->with('employee')
                    ->latest()
                    ->get();

                $hrRequests = HrRequest::where('tenant_id', $tenant->id)
                    ->where('status', 'pending')
                    ->with('employee')
                    ->latest()
                    ->get();
                
                $employee = null; // لا نعرض employee للمدير
            }

            return view('modules.hr.requests.index', compact('leaves', 'muqeemRequests', 'hrRequests', 'employee', 'isHRManager'));
        } catch (\Exception $e) {
            \Log::error('Error loading requests: ' . $e->getMessage());
            return back()->with('error', app()->getLocale() === 'ar' 
                ? 'حدث خطأ أثناء تحميل الصفحة. يرجى المحاولة مرة أخرى.' 
                : 'An error occurred while loading the page. Please try again.');
        }
    }

    /**
     * Approve general HR request (from mobile app)
     */
    public function hrRequestApprove($id)
    {
        try {
            $this->checkEmployeeAccess();
            $tenant = app('tenant');
            $hrRequest = HrRequest::where('tenant_id', $tenant->id)->findOrFail($id);

            if (!in_array($hrRequest->status, ['pending', 'قيد_المراجعة'], true)) {
                return back()->with('error', app()->getLocale() === 'ar'
                    ? 'لا يمكن الموافقة على هذا الطلب. يجب أن يكون في حالة "معلق"'
                    : 'Cannot approve this request. It must be in "pending" status.');
            }

            $hrRequest->status = 'approved';
            $hrRequest->approved_by = auth()->id();
            $hrRequest->approved_at = now();
            $hrRequest->rejection_reason = null;
        $hrRequest->save();

        return redirect()->route('modules.hr.requests')
            ->withHeaders(['Cache-Control' => 'no-store, no-cache, must-revalidate'])
            ->with('success', app()->getLocale() === 'ar' ? 'تم الموافقة على الطلب بنجاح' : 'Request approved successfully');
        } catch (\Exception $e) {
            \Log::error('Error approving HR request: ' . $e->getMessage());
            return back()->with('error', app()->getLocale() === 'ar'
                ? 'حدث خطأ أثناء الموافقة على الطلب. يرجى المحاولة مرة أخرى.'
                : 'An error occurred while approving the request. Please try again.');
        }
    }

    /**
     * Reject general HR request (from mobile app)
     */
    public function hrRequestReject(Request $request, $id)
    {
        try {
            $this->checkEmployeeAccess();
            $tenant = app('tenant');
            $hrRequest = HrRequest::where('tenant_id', $tenant->id)->findOrFail($id);

            if (!in_array($hrRequest->status, ['pending', 'قيد_المراجعة'], true)) {
                return back()->with('error', app()->getLocale() === 'ar'
                    ? 'لا يمكن رفض هذا الطلب. يجب أن يكون في حالة "معلق"'
                    : 'Cannot reject this request. It must be in "pending" status.');
            }

            $validated = $request->validate([
                'rejection_reason' => 'required|string|max:500',
            ]);

            $hrRequest->status = 'rejected';
            $hrRequest->approved_by = auth()->id();
            $hrRequest->approved_at = now();
        $hrRequest->rejection_reason = $validated['rejection_reason'];
        $hrRequest->save();

        return redirect()->route('modules.hr.requests')
            ->withHeaders(['Cache-Control' => 'no-store, no-cache, must-revalidate'])
            ->with('success', app()->getLocale() === 'ar' ? 'تم رفض الطلب' : 'Request rejected');
        } catch (\Exception $e) {
            \Log::error('Error rejecting HR request: ' . $e->getMessage());
            return back()->withInput()
                ->with('error', app()->getLocale() === 'ar'
                    ? 'حدث خطأ أثناء رفض الطلب. يرجى المحاولة مرة أخرى.'
                    : 'An error occurred while rejecting the request. Please try again.');
        }
    }

    /**
     * Reports
     */
    public function reports()
    {
        $this->checkEmployeeAccess();
        $tenant = app('tenant');
        return view('modules.hr.reports.index', compact('tenant'));
    }

    /**
     * Settings
     */
    public function settings()
    {
        $this->checkEmployeeAccess();
        $tenant = app('tenant');
        return view('modules.hr.settings.index', compact('tenant'));
    }

    /**
     * Attendance Settings
     */
    public function settingsAttendance()
    {
        $this->checkEmployeeAccess();
        $tenant = app('tenant');
        $attendanceSites = CompanySite::where('tenant_id', $tenant->id)->orderBy('is_active', 'desc')->orderBy('created_at')->get();
        return view('modules.hr.settings.attendance', compact('tenant', 'attendanceSites'));
    }

    /**
     * Save attendance site (location for mobile check-in/out).
     * POST from attendance settings.
     */
    public function settingsAttendanceSiteStore(Request $request)
    {
        $this->checkEmployeeAccess();
        $tenant = app('tenant');

        $id = $request->input('id');
        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');
        $googleMapsUrl = trim((string) $request->input('google_maps_url', ''));

        $latitude = $latitude !== null && $latitude !== '' ? $latitude : null;
        $longitude = $longitude !== null && $longitude !== '' ? $longitude : null;

        // If no lat/lng but Google Maps URL provided, parse coordinates from URL
        if ((!$latitude || !$longitude) && $googleMapsUrl !== '') {
            $parsed = $this->parseGoogleMapsUrl($googleMapsUrl);
            if ($parsed) {
                $request->merge([
                    'latitude' => $parsed['lat'],
                    'longitude' => $parsed['lng'],
                ]);
            } else {
                $isShort = $this->isShortMapsLink($googleMapsUrl);
                return back()
                    ->withInput()
                    ->with('error', app()->getLocale() === 'ar'
                        ? ($isShort
                            ? 'لم نتمكن من استخراج الموقع من الرابط القصير (قد يكون الخادم غير قادر على فتح الرابط). جرّب استخدام رابط كامل من Google Maps: من الخريطة اختر الموقع → انقر بزر الماوس الأيمن → "ما هذا المكان؟" ثم انسخ الرابط من شريط العنوان، أو أنشئ رابطاً بصيغة: https://www.google.com/maps?q=خط_العرض,خط_الطول'
                            : 'لم يتم العثور على إحداثيات في الرابط. استخدم رابطاً من Google Maps يحتوي على الموقع (مثال: https://www.google.com/maps?q=24.7136,46.6753) أو انسخ الرابط بعد النقر على الموقع في الخريطة.')
                        : ($isShort
                            ? 'Could not resolve the short link (server may be unable to reach it). Try a full Google Maps URL, or create one like: https://www.google.com/maps?q=latitude,longitude'
                            : 'No coordinates found in the link. Use a Google Maps link that includes the location (e.g. https://www.google.com/maps?q=24.7136,46.6753).'));
            }
        }

        $rules = [
            'name' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius_meters' => 'required|integer|min:10|max:2000',
            'is_active' => 'nullable|boolean',
        ];
        $data = $request->validate($rules, [], [
            'name' => app()->getLocale() === 'ar' ? 'اسم الموقع' : 'Site name',
            'latitude' => app()->getLocale() === 'ar' ? 'خط العرض' : 'Latitude',
            'longitude' => app()->getLocale() === 'ar' ? 'خط الطول' : 'Longitude',
            'radius_meters' => app()->getLocale() === 'ar' ? 'نصف القطر' : 'Radius',
        ]);

        if (abs((float) $data['latitude']) < 0.0001 && abs((float) $data['longitude']) < 0.0001) {
            return back()->withInput()->with('error', app()->getLocale() === 'ar'
                ? 'الإحداثيات غير صالحة (0,0). استخدم رابط Google Maps للموقع الفعلي أو أدخل خط العرض وخط الطول الصحيحين.'
                : 'Invalid coordinates (0,0). Use a Google Maps link for the actual location or enter correct latitude and longitude.');
        }

        if ($id) {
            $site = CompanySite::where('tenant_id', $tenant->id)->find($id);
            if (!$site) {
                return back()->with('error', app()->getLocale() === 'ar' ? 'الموقع غير موجود.' : 'Site not found.');
            }
        } else {
            $site = new CompanySite();
            $site->tenant_id = $tenant->id;
        }

        $site->name = $data['name'];
        $site->latitude = $data['latitude'];
        $site->longitude = $data['longitude'];
        $site->radius_meters = $data['radius_meters'];
        $site->is_active = $request->boolean('is_active');
        $site->save();

        return back()->with('success', app()->getLocale() === 'ar'
            ? 'تم حفظ موقع تسجيل الحضور بنجاح.'
            : 'Attendance site saved successfully.');
    }

    /**
     * Parse latitude and longitude from a Google Maps URL.
     * Supports full URLs (with q= or @lat,lng) and short links (maps.app.goo.gl, goo.gl/maps).
     */
    private function parseGoogleMapsUrl(string $url): ?array
    {
        $url = trim($url);
        if ($url === '') {
            return null;
        }

        $coords = $this->extractCoordinatesFromUrl($url);
        if ($coords) {
            return $coords;
        }

        // Short link (e.g. https://maps.app.goo.gl/... or https://goo.gl/maps/...) – resolve redirect and parse final URL
        if ($this->isShortMapsLink($url)) {
            $finalUrl = $this->resolveMapsShortLink($url);
            if ($finalUrl) {
                return $this->extractCoordinatesFromUrl($finalUrl);
            }
        }

        return null;
    }

    /**
     * Extract lat/lng from a URL string (no redirect).
     */
    private function extractCoordinatesFromUrl(string $url): ?array
    {
        // ?q=24.7136,46.6753 or &q=...
        if (preg_match('/[?&]q=([-\d.]+)[,%2C]+([-\d.]+)/i', $url, $m)) {
            $lat = (float) $m[1];
            $lng = (float) $m[2];
            if ($lat >= -90 && $lat <= 90 && $lng >= -180 && $lng <= 180) {
                return ['lat' => $lat, 'lng' => $lng];
            }
        }
        // /@24.7136,46.6753,17z or place/.../@24.7136,46.6753
        if (preg_match('/@(-?\d+\.?\d*)[,%2C]\s*(-?\d+\.?\d*)/', $url, $m)) {
            $lat = (float) $m[1];
            $lng = (float) $m[2];
            if ($lat >= -90 && $lat <= 90 && $lng >= -180 && $lng <= 180) {
                return ['lat' => $lat, 'lng' => $lng];
            }
        }
        // query=24.7136,46.6753 or query=24.7136%2C46.6753
        if (preg_match('/query=([-\d.]+)(?:%2C|,)([-\d.]+)/i', $url, $m)) {
            $lat = (float) $m[1];
            $lng = (float) $m[2];
            if ($lat >= -90 && $lat <= 90 && $lng >= -180 && $lng <= 180) {
                return ['lat' => $lat, 'lng' => $lng];
            }
        }
        return null;
    }

    private function isShortMapsLink(string $url): bool
    {
        return (bool) preg_match('/^(https?:\/\/)?(maps\.app\.goo\.gl|goo\.gl\/maps)\//i', $url);
    }

    /**
     * Resolve short maps link by following redirects and return the final URL (cURL GET with full browser headers).
     */
    private function resolveMapsShortLink(string $url): ?string
    {
        $ch = curl_init($url);
        if ($ch === false) {
            return null;
        }
        curl_setopt_array($ch, [
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 8,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_ENCODING => '',
            CURLOPT_HTTPHEADER => [
                'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                'Accept-Language: ar,en-US;q=0.9,en;q=0.8',
            ],
        ]);
        curl_exec($ch);
        $effectiveUrl = curl_getinfo($ch, CURLINFO_HTTP_CODE) ? curl_getinfo($ch, CURLINFO_EFFECTIVE_URL) : null;
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($effectiveUrl && $httpCode >= 200 && $httpCode < 400) {
            return $effectiveUrl;
        }

        return null;
    }

    /**
     * Toggle attendance site active state.
     */
    public function settingsAttendanceSiteToggle($id)
    {
        $this->checkEmployeeAccess();
        $tenant = app('tenant');
        $site = CompanySite::where('tenant_id', $tenant->id)->findOrFail($id);
        $site->is_active = !$site->is_active;
        $site->save();
        return back()->with('success', app()->getLocale() === 'ar'
            ? ($site->is_active ? 'تم تفعيل الموقع.' : 'تم إلغاء تفعيل الموقع.')
            : ($site->is_active ? 'Site activated.' : 'Site deactivated.'));
    }

    /**
     * Leave Settings
     */
    public function settingsLeaves()
    {
        $tenant = app('tenant');
        return view('modules.hr.settings.leaves', compact('tenant'));
    }

    /**
     * Payroll Settings
     */
    public function settingsPayroll()
    {
        $tenant = app('tenant');
        return view('modules.hr.settings.payroll', compact('tenant'));
    }

    /**
     * GOSI Settings
     */
    public function settingsGosi()
    {
        $tenant = app('tenant');
        return view('modules.hr.settings.gosi', compact('tenant'));
    }

    /**
     * Show Create Password Form for Employee
     */
    public function employeeCreatePassword($id)
    {
        $tenant = app('tenant');
        $employee = Employee::where('tenant_id', $tenant->id)->findOrFail($id);

        return view('modules.hr.employees.create-password', compact('employee'));
    }

    /**
     * Store Password for Employee
     */
    public function employeeStorePassword(Request $request, $id)
    {
        try {
            $tenant = app('tenant');
            $employee = Employee::where('tenant_id', $tenant->id)->findOrFail($id);

            $validated = $request->validate([
                'password' => 'required|string|min:8|confirmed',
            ], [
                'password.required' => app()->getLocale() === 'ar' ? 'كلمة المرور مطلوبة' : 'Password is required',
                'password.min' => app()->getLocale() === 'ar' ? 'كلمة المرور يجب أن تكون 8 أحرف على الأقل' : 'Password must be at least 8 characters',
                'password.confirmed' => app()->getLocale() === 'ar' ? 'تأكيد كلمة المرور غير متطابق' : 'Password confirmation does not match',
            ]);

            // البحث عن مستخدم موجود أو إنشاء مستخدم جديد
            $user = User::where('email', $employee->email)
                ->where('tenant_id', $tenant->id)
                ->first();

            if (!$user) {
                // إنشاء مستخدم جديد للموظف
                $user = User::create([
                    'name' => $employee->full_name,
                    'email' => $employee->email,
                    'password' => Hash::make($validated['password']),
                    'tenant_id' => $tenant->id,
                    'role' => 'user', // الموظفون يستخدمون role: 'user'
                    'phone' => $employee->phone,
                    'is_active' => true,
                ]);
            } else {
                // تحديث كلمة المرور فقط
                $user->update([
                    'password' => Hash::make($validated['password']),
                ]);
            }

            // ربط الموظف بالمستخدم
            $employee->update([
                'user_id' => $user->id,
            ]);

            return redirect()->route('modules.hr.employees')
                ->with('success', app()->getLocale() === 'ar' 
                    ? 'تم إنشاء/تحديث كلمة المرور بنجاح. يمكن للموظف الآن تسجيل الدخول بكود الشركة: ' . $tenant->company_code 
                    : 'Password created/updated successfully. Employee can now login with company code: ' . $tenant->company_code);
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == 23000) {
                // Duplicate entry error
                return back()->withInput()
                    ->with('error', app()->getLocale() === 'ar' 
                        ? 'البريد الإلكتروني مستخدم بالفعل. سيتم تحديث كلمة المرور فقط.' 
                        : 'Email already exists. Password will be updated only.')
                    ->withErrors(['email' => app()->getLocale() === 'ar' ? 'البريد الإلكتروني مستخدم بالفعل' : 'Email already exists']);
            }
            return back()->withInput()
                ->with('error', app()->getLocale() === 'ar' 
                    ? 'حدث خطأ أثناء إنشاء كلمة المرور. يرجى المحاولة مرة أخرى.' 
                    : 'An error occurred while creating password. Please try again.');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', app()->getLocale() === 'ar' 
                    ? 'حدث خطأ غير متوقع. يرجى المحاولة مرة أخرى.' 
                    : 'An unexpected error occurred. Please try again.');
        }
    }

    /**
     * Check if current user is an employee
     */
    protected function isEmployee(): bool
    {
        $tenant = app('tenant');
        $user = auth()->user();
        
        return Employee::where('tenant_id', $tenant->id)
            ->where('user_id', $user->id)
            ->exists();
    }

    /**
     * Get current user's employee record
     */
    protected function getCurrentEmployee()
    {
        $tenant = app('tenant');
        $user = auth()->user();
        
        return Employee::where('tenant_id', $tenant->id)
            ->where('user_id', $user->id)
            ->first();
    }

    /**
     * Mudad (WPS) - List all salary transfers
     */
    public function mudad(Request $request)
    {
        $this->checkEmployeeAccess();
        $tenant = app('tenant');
        $year = $request->get('year', now()->year);
        $month = $request->get('month', now()->month);
        $status = $request->get('status', 'all');

        $query = Mudad::where('tenant_id', $tenant->id)
            ->with(['employee.department', 'employee.position', 'payroll']);

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($year && $month) {
            $query->whereYear('transfer_date', $year)
                  ->whereMonth('transfer_date', $month);
        }

        $mudad = $query->latest('transfer_date')->paginate(20);

        return view('modules.hr.mudad.index', compact('mudad', 'year', 'month', 'status'));
    }

    /**
     * Show Create Mudad Form
     */
    public function mudadCreate()
    {
        $this->checkEmployeeAccess();
        $tenant = app('tenant');
        $employees = Employee::where('tenant_id', $tenant->id)->active()->get();
        $payrolls = Payroll::where('tenant_id', $tenant->id)
            ->where('status', 'approved')
            ->where('net_salary', '>', 0)
            ->with('employee')
            ->latest()
            ->get();

        return view('modules.hr.mudad.create', compact('employees', 'payrolls'));
    }

    /**
     * Store New Mudad Record
     */
    public function mudadStore(Request $request)
    {
        try {
            $this->checkEmployeeAccess();
            $tenant = app('tenant');

            $validated = $request->validate([
                'employee_id' => 'required|exists:hr_employees,id',
                'payroll_id' => 'nullable|exists:hr_payroll,id',
                'transfer_date' => 'required|date',
                'salary_amount' => 'required|numeric|min:0',
                'bank_name' => 'nullable|string|max:255',
                'bank_account' => 'nullable|string|max:255',
                'iban' => 'nullable|string|max:255',
                'wps_file_number' => 'nullable|string|max:255',
                'notes' => 'nullable|string',
            ]);

            // Get employee bank info if not provided
            $employee = Employee::find($validated['employee_id']);
            if ($employee && empty($validated['bank_name'])) {
                $validated['bank_name'] = $employee->bank_name;
                $validated['bank_account'] = $employee->bank_account_number;
                $validated['iban'] = $employee->iban;
            }

            // Get salary from payroll if payroll_id is provided
            if (!empty($validated['payroll_id'])) {
                $payroll = Payroll::find($validated['payroll_id']);
                if ($payroll) {
                    $validated['salary_amount'] = $payroll->net_salary;
                }
            }

            $validated['tenant_id'] = $tenant->id;
            $validated['status'] = 'pending';

            Mudad::create($validated);

            return redirect()->route('modules.hr.mudad')
                ->with('success', app()->getLocale() === 'ar' ? 'تم إضافة سجل مدد بنجاح' : 'Mudad record added successfully');
        } catch (\Exception $e) {
            \Log::error('Error creating mudad: ' . $e->getMessage());
            return back()->withInput()
                ->with('error', app()->getLocale() === 'ar' 
                    ? 'حدث خطأ أثناء إضافة السجل. يرجى المحاولة مرة أخرى.' 
                    : 'An error occurred while adding the record. Please try again.');
        }
    }

    /**
     * Show Edit Mudad Form
     */
    public function mudadEdit($id)
    {
        try {
            $this->checkEmployeeAccess();
            $tenant = app('tenant');
            $mudad = Mudad::where('tenant_id', $tenant->id)->findOrFail($id);
            $employees = Employee::where('tenant_id', $tenant->id)->active()->get();
            $payrolls = Payroll::where('tenant_id', $tenant->id)
                ->where('status', 'approved')
                ->with('employee')
                ->latest()
                ->get();

            return view('modules.hr.mudad.edit', compact('mudad', 'employees', 'payrolls'));
        } catch (\Exception $e) {
            \Log::error('Error loading mudad edit: ' . $e->getMessage());
            return back()->with('error', app()->getLocale() === 'ar' 
                ? 'حدث خطأ أثناء تحميل الصفحة. يرجى المحاولة مرة أخرى.' 
                : 'An error occurred while loading the page. Please try again.');
        }
    }

    /**
     * Update Mudad Record
     */
    public function mudadUpdate(Request $request, $id)
    {
        try {
            $this->checkEmployeeAccess();
            $tenant = app('tenant');
            $mudad = Mudad::where('tenant_id', $tenant->id)->findOrFail($id);

            $validated = $request->validate([
                'employee_id' => 'required|exists:hr_employees,id',
                'payroll_id' => 'nullable|exists:hr_payroll,id',
                'transfer_date' => 'required|date',
                'salary_amount' => 'required|numeric|min:0',
                'bank_name' => 'nullable|string|max:255',
                'bank_account' => 'nullable|string|max:255',
                'iban' => 'nullable|string|max:255',
                'wps_file_number' => 'nullable|string|max:255',
                'notes' => 'nullable|string',
            ]);

            $mudad->update($validated);

            return redirect()->route('modules.hr.mudad')
                ->with('success', app()->getLocale() === 'ar' ? 'تم تحديث سجل مدد بنجاح' : 'Mudad record updated successfully');
        } catch (\Exception $e) {
            \Log::error('Error updating mudad: ' . $e->getMessage());
            return back()->withInput()
                ->with('error', app()->getLocale() === 'ar' 
                    ? 'حدث خطأ أثناء تحديث السجل. يرجى المحاولة مرة أخرى.' 
                    : 'An error occurred while updating the record. Please try again.');
        }
    }

    /**
     * Submit Mudad to WPS
     */
    public function mudadSubmit($id)
    {
        try {
            $this->checkEmployeeAccess();
            $tenant = app('tenant');
            $mudad = Mudad::where('tenant_id', $tenant->id)->findOrFail($id);

            if ($mudad->status !== 'pending') {
                return back()->with('error', app()->getLocale() === 'ar' ? 'لا يمكن إرسال هذا السجل' : 'Cannot submit this record');
            }

            $mudad->update([
                'status' => 'submitted',
                'submission_date' => now(),
            ]);

            return back()->with('success', app()->getLocale() === 'ar' ? 'تم إرسال السجل إلى نظام مدد بنجاح' : 'Record submitted to Mudad successfully');
        } catch (\Exception $e) {
            \Log::error('Error submitting mudad: ' . $e->getMessage());
            return back()->with('error', app()->getLocale() === 'ar' 
                ? 'حدث خطأ أثناء إرسال السجل. يرجى المحاولة مرة أخرى.' 
                : 'An error occurred while submitting the record. Please try again.');
        }
    }

    /**
     * Approve Mudad
     */
    public function mudadApprove($id)
    {
        try {
            $this->checkEmployeeAccess();
            $tenant = app('tenant');
            $mudad = Mudad::where('tenant_id', $tenant->id)->findOrFail($id);

            $mudad->update([
                'status' => 'approved',
                'approval_date' => now(),
            ]);

            return back()->with('success', app()->getLocale() === 'ar' ? 'تم اعتماد السجل بنجاح' : 'Record approved successfully');
        } catch (\Exception $e) {
            \Log::error('Error approving mudad: ' . $e->getMessage());
            return back()->with('error', app()->getLocale() === 'ar' 
                ? 'حدث خطأ أثناء اعتماد السجل. يرجى المحاولة مرة أخرى.' 
                : 'An error occurred while approving the record. Please try again.');
        }
    }

    /**
     * Reject Mudad
     */
    public function mudadReject(Request $request, $id)
    {
        try {
            $this->checkEmployeeAccess();
            $tenant = app('tenant');
            $mudad = Mudad::where('tenant_id', $tenant->id)->findOrFail($id);

            $validated = $request->validate([
                'rejection_reason' => 'required|string',
            ]);

            $mudad->update([
                'status' => 'rejected',
                'rejection_reason' => $validated['rejection_reason'],
            ]);

            return back()->with('success', app()->getLocale() === 'ar' ? 'تم رفض السجل' : 'Record rejected');
        } catch (\Exception $e) {
            \Log::error('Error rejecting mudad: ' . $e->getMessage());
            return back()->withInput()
                ->with('error', app()->getLocale() === 'ar' 
                    ? 'حدث خطأ أثناء رفض السجل. يرجى المحاولة مرة أخرى.' 
                    : 'An error occurred while rejecting the record. Please try again.');
        }
    }

    /**
     * Muqeem - List all requests
     */
    public function muqeem(Request $request)
    {
        try {
            $tenant = app('tenant');
            $employee = $this->getCurrentEmployee();
            
            // الموظفون يمكنهم رؤية طلباتهم فقط، المديرون يرون الجميع
            $type = $request->get('type', 'all');
            $status = $request->get('status', 'all');

            $query = Muqeem::where('tenant_id', $tenant->id)
                ->with(['employee.department', 'employee.position']);

            if ($employee) {
                // الموظف يرى طلباته فقط
                $query->where('employee_id', $employee->id);
            }

            if ($type !== 'all') {
                $query->where('type', $type);
            }

            if ($status !== 'all') {
                $query->where('status', $status);
            }

            $muqeem = $query->latest('request_date')->paginate(20);

            return view('modules.hr.muqeem.index', compact('muqeem', 'type', 'status'));
        } catch (\Exception $e) {
            \Log::error('Error loading muqeem: ' . $e->getMessage());
            return back()->with('error', app()->getLocale() === 'ar' 
                ? 'حدث خطأ أثناء تحميل الصفحة. يرجى المحاولة مرة أخرى.' 
                : 'An error occurred while loading the page. Please try again.');
        }
    }

    /**
     * Show Create Muqeem Request Form
     */
    public function muqeemCreate()
    {
        try {
            $tenant = app('tenant');
            $employee = $this->getCurrentEmployee();
            
            // إذا كان موظفاً، يستخدم سجله فقط
            if ($employee) {
                $employees = collect([$employee]);
            } else {
                $employees = Employee::where('tenant_id', $tenant->id)->active()->get();
            }

            return view('modules.hr.muqeem.create', compact('employees'));
        } catch (\Exception $e) {
            \Log::error('Error loading muqeem create: ' . $e->getMessage());
            return back()->with('error', app()->getLocale() === 'ar' 
                ? 'حدث خطأ أثناء تحميل الصفحة. يرجى المحاولة مرة أخرى.' 
                : 'An error occurred while loading the page. Please try again.');
        }
    }

    /**
     * Store New Muqeem Request
     */
    public function muqeemStore(Request $request)
    {
        try {
            $tenant = app('tenant');
            $employee = $this->getCurrentEmployee();

            $validated = $request->validate([
                'employee_id' => 'required|exists:hr_employees,id',
                'type' => 'required|in:iqama_renewal,exit_reentry,final_exit',
                'iqama_number' => 'required|string|max:255',
                'iqama_expiry_date' => 'nullable|date',
                'new_expiry_date' => 'nullable|date',
                'request_date' => 'required|date',
                'notes' => 'nullable|string',
                'document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ]);

            // إذا كان موظفاً، التأكد من أنه يضيف طلباً لنفسه فقط
            // المديرون يمكنهم إضافة طلبات لأي موظف
            if ($employee && $validated['employee_id'] != $employee->id) {
                return back()->withInput()
                    ->with('error', app()->getLocale() === 'ar' 
                        ? 'لا يمكنك إضافة طلب لموظف آخر' 
                        : 'You cannot add a request for another employee');
            }

            $validated['tenant_id'] = $tenant->id;
            $validated['status'] = Muqeem::STATUS_PENDING;

            if ($request->hasFile('document')) {
                $validated['document_path'] = $request->file('document')->store('muqeem', 'public');
            }

            Muqeem::create($validated);

            return redirect()->route('modules.hr.muqeem')
                ->with('success', app()->getLocale() === 'ar' ? 'تم إضافة الطلب بنجاح' : 'Request added successfully');
        } catch (\Exception $e) {
            \Log::error('Error creating muqeem: ' . $e->getMessage());
            return back()->withInput()
                ->with('error', app()->getLocale() === 'ar' 
                    ? 'حدث خطأ أثناء إضافة الطلب. يرجى المحاولة مرة أخرى.' 
                    : 'An error occurred while adding the request. Please try again.');
        }
    }

    /**
     * Show Edit Muqeem Form
     */
    public function muqeemEdit($id)
    {
        try {
            $tenant = app('tenant');
            $employee = $this->getCurrentEmployee();
            $muqeem = Muqeem::where('tenant_id', $tenant->id)->findOrFail($id);
            
            // إذا كان موظفاً، التأكد من أنه يعدل طلبه فقط
            if ($employee && $muqeem->employee_id != $employee->id) {
                return back()->with('error', app()->getLocale() === 'ar' 
                    ? 'لا يمكنك تعديل طلب موظف آخر' 
                    : 'You cannot edit another employee\'s request');
            }
            
            if ($employee) {
                $employees = collect([$employee]);
            } else {
                $employees = Employee::where('tenant_id', $tenant->id)->active()->get();
            }

            return view('modules.hr.muqeem.edit', compact('muqeem', 'employees'));
        } catch (\Exception $e) {
            \Log::error('Error loading muqeem edit: ' . $e->getMessage());
            return back()->with('error', app()->getLocale() === 'ar' 
                ? 'حدث خطأ أثناء تحميل الصفحة. يرجى المحاولة مرة أخرى.' 
                : 'An error occurred while loading the page. Please try again.');
        }
    }

    /**
     * Update Muqeem Request
     */
    public function muqeemUpdate(Request $request, $id)
    {
        try {
            $tenant = app('tenant');
            $employee = $this->getCurrentEmployee();
            $muqeem = Muqeem::where('tenant_id', $tenant->id)->findOrFail($id);

            // إذا كان موظفاً، التأكد من أنه يعدل طلبه فقط
            if ($employee && $muqeem->employee_id != $employee->id) {
                return back()->with('error', app()->getLocale() === 'ar' 
                    ? 'لا يمكنك تعديل طلب موظف آخر' 
                    : 'You cannot edit another employee\'s request');
            }

            $validated = $request->validate([
                'employee_id' => 'required|exists:hr_employees,id',
                'type' => 'required|in:iqama_renewal,exit_reentry,final_exit',
                'iqama_number' => 'required|string|max:255',
                'iqama_expiry_date' => 'nullable|date',
                'new_expiry_date' => 'nullable|date',
                'request_date' => 'required|date',
                'notes' => 'nullable|string',
                'document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ]);

            if ($request->hasFile('document')) {
                $validated['document_path'] = $request->file('document')->store('muqeem', 'public');
            }

            $muqeem->update($validated);

            return redirect()->route('modules.hr.muqeem')
                ->with('success', app()->getLocale() === 'ar' ? 'تم تحديث الطلب بنجاح' : 'Request updated successfully');
        } catch (\Exception $e) {
            \Log::error('Error updating muqeem: ' . $e->getMessage());
            return back()->withInput()
                ->with('error', app()->getLocale() === 'ar' 
                    ? 'حدث خطأ أثناء تحديث الطلب. يرجى المحاولة مرة أخرى.' 
                    : 'An error occurred while updating the request. Please try again.');
        }
    }

    /**
     * Muqeem - Iqama Renewal List
     */
    public function muqeemIqamaRenewal()
    {
        try {
            $tenant = app('tenant');
            $employee = $this->getCurrentEmployee();
            
            $query = Muqeem::where('tenant_id', $tenant->id)
                ->where('type', Muqeem::TYPE_IQAMA_RENEWAL)
                ->with(['employee.department', 'employee.position']);
            
            if ($employee) {
                $query->where('employee_id', $employee->id);
            }
            
            $muqeem = $query->latest('request_date')->paginate(20);

            return view('modules.hr.muqeem.iqama-renewal', compact('muqeem'));
        } catch (\Exception $e) {
            \Log::error('Error loading muqeem iqama renewal: ' . $e->getMessage());
            return back()->with('error', app()->getLocale() === 'ar' 
                ? 'حدث خطأ أثناء تحميل الصفحة. يرجى المحاولة مرة أخرى.' 
                : 'An error occurred while loading the page. Please try again.');
        }
    }

    /**
     * Muqeem - Exit Re-entry List
     */
    public function muqeemExitReentry()
    {
        try {
            $tenant = app('tenant');
            $employee = $this->getCurrentEmployee();
            
            $query = Muqeem::where('tenant_id', $tenant->id)
                ->where('type', Muqeem::TYPE_EXIT_REENTRY)
                ->with(['employee.department', 'employee.position']);
            
            if ($employee) {
                $query->where('employee_id', $employee->id);
            }
            
            $muqeem = $query->latest('request_date')->paginate(20);

            return view('modules.hr.muqeem.exit-reentry', compact('muqeem'));
        } catch (\Exception $e) {
            \Log::error('Error loading muqeem exit reentry: ' . $e->getMessage());
            return back()->with('error', app()->getLocale() === 'ar' 
                ? 'حدث خطأ أثناء تحميل الصفحة. يرجى المحاولة مرة أخرى.' 
                : 'An error occurred while loading the page. Please try again.');
        }
    }

    /**
     * Muqeem - Final Exit List
     */
    public function muqeemFinalExit()
    {
        try {
            $tenant = app('tenant');
            $employee = $this->getCurrentEmployee();
            
            $query = Muqeem::where('tenant_id', $tenant->id)
                ->where('type', Muqeem::TYPE_FINAL_EXIT)
                ->with(['employee.department', 'employee.position']);
            
            if ($employee) {
                $query->where('employee_id', $employee->id);
            }
            
            $muqeem = $query->latest('request_date')->paginate(20);

            return view('modules.hr.muqeem.final-exit', compact('muqeem'));
        } catch (\Exception $e) {
            \Log::error('Error loading muqeem final exit: ' . $e->getMessage());
            return back()->with('error', app()->getLocale() === 'ar' 
                ? 'حدث خطأ أثناء تحميل الصفحة. يرجى المحاولة مرة أخرى.' 
                : 'An error occurred while loading the page. Please try again.');
        }
    }

    /**
     * Submit Muqeem Request
     */
    public function muqeemSubmit($id)
    {
        try {
            $tenant = app('tenant');
            $employee = $this->getCurrentEmployee();
            $muqeem = Muqeem::where('tenant_id', $tenant->id)->findOrFail($id);

            // إذا كان موظفاً، التأكد من أنه يرسل طلبه فقط
            if ($employee && $muqeem->employee_id != $employee->id) {
                return back()->with('error', app()->getLocale() === 'ar' 
                    ? 'لا يمكنك إرسال طلب موظف آخر' 
                    : 'You cannot submit another employee\'s request');
            }

            if ($muqeem->status !== Muqeem::STATUS_PENDING) {
                return back()->with('error', app()->getLocale() === 'ar' ? 'لا يمكن إرسال هذا الطلب' : 'Cannot submit this request');
            }

            $muqeem->update([
                'status' => Muqeem::STATUS_SUBMITTED,
                'submission_date' => now(),
            ]);

            return back()->with('success', app()->getLocale() === 'ar' ? 'تم إرسال الطلب إلى مقيم بنجاح' : 'Request submitted to Muqeem successfully');
        } catch (\Exception $e) {
            \Log::error('Error submitting muqeem: ' . $e->getMessage());
            return back()->with('error', app()->getLocale() === 'ar' 
                ? 'حدث خطأ أثناء إرسال الطلب. يرجى المحاولة مرة أخرى.' 
                : 'An error occurred while submitting the request. Please try again.');
        }
    }

    /**
     * Approve Muqeem Request
     */
    public function muqeemApprove($id)
    {
        try {
            $this->checkEmployeeAccess();
            $tenant = app('tenant');
            $muqeem = Muqeem::where('tenant_id', $tenant->id)->findOrFail($id);

            $muqeem->update([
                'status' => Muqeem::STATUS_APPROVED,
                'approval_date' => now(),
            ]);

            return back()->with('success', app()->getLocale() === 'ar' ? 'تم اعتماد الطلب بنجاح' : 'Request approved successfully');
        } catch (\Exception $e) {
            \Log::error('Error approving muqeem: ' . $e->getMessage());
            return back()->with('error', app()->getLocale() === 'ar' 
                ? 'حدث خطأ أثناء اعتماد الطلب. يرجى المحاولة مرة أخرى.' 
                : 'An error occurred while approving the request. Please try again.');
        }
    }

    /**
     * Reject Muqeem Request
     */
    public function muqeemReject(Request $request, $id)
    {
        try {
            $this->checkEmployeeAccess();
            $tenant = app('tenant');
            $muqeem = Muqeem::where('tenant_id', $tenant->id)->findOrFail($id);

            $validated = $request->validate([
                'rejection_reason' => 'required|string',
            ]);

            $muqeem->update([
                'status' => Muqeem::STATUS_REJECTED,
                'rejection_reason' => $validated['rejection_reason'],
            ]);

            return back()->with('success', app()->getLocale() === 'ar' ? 'تم رفض الطلب' : 'Request rejected');
        } catch (\Exception $e) {
            \Log::error('Error rejecting muqeem: ' . $e->getMessage());
            return back()->withInput()
                ->with('error', app()->getLocale() === 'ar' 
                    ? 'حدث خطأ أثناء رفض الطلب. يرجى المحاولة مرة أخرى.' 
                    : 'An error occurred while rejecting the request. Please try again.');
        }
    }

    /**
     * Muqeem Management - صفحة إدارية لإدارة جميع طلبات مقيم
     */
    public function muqeemManage(Request $request)
    {
        try {
            $this->checkEmployeeAccess(); // للمديرين فقط
            $tenant = app('tenant');
            $type = $request->get('type', 'all');
            $status = $request->get('status', 'all');
            $employee_id = $request->get('employee_id', 'all');

        $query = Muqeem::where('tenant_id', $tenant->id)
            ->with(['employee.department', 'employee.position']);

        if ($type !== 'all') {
            $query->where('type', $type);
        }

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($employee_id !== 'all') {
            $query->where('employee_id', $employee_id);
        }

        $muqeem = $query->latest('request_date')->paginate(20);
        
        // للحصول على قائمة الموظفين للفلترة
        $employees = Employee::where('tenant_id', $tenant->id)->active()->get();

        return view('modules.hr.muqeem.manage', compact('muqeem', 'type', 'status', 'employee_id', 'employees'));
        } catch (\Exception $e) {
            \Log::error('Error loading muqeem manage: ' . $e->getMessage());
            return back()->with('error', app()->getLocale() === 'ar' 
                ? 'حدث خطأ أثناء تحميل الصفحة. يرجى المحاولة مرة أخرى.' 
                : 'An error occurred while loading the page. Please try again.');
        }
    }

    /**
     * Delete Muqeem Request
     */
    public function muqeemDestroy($id)
    {
        try {
            $this->checkEmployeeAccess();
            $tenant = app('tenant');
            $muqeem = Muqeem::where('tenant_id', $tenant->id)->findOrFail($id);
            
            $muqeem->delete();

            return back()->with('success', app()->getLocale() === 'ar' ? 'تم حذف الطلب بنجاح' : 'Request deleted successfully');
        } catch (\Exception $e) {
            \Log::error('Error deleting muqeem: ' . $e->getMessage());
            return back()->with('error', app()->getLocale() === 'ar' 
                ? 'حدث خطأ أثناء حذف الطلب. يرجى المحاولة مرة أخرى.' 
                : 'An error occurred while deleting the request. Please try again.');
        }
    }

    /**
     * Complete Muqeem Request
     */
    public function muqeemComplete($id)
    {
        try {
            $this->checkEmployeeAccess();
            $tenant = app('tenant');
            $muqeem = Muqeem::where('tenant_id', $tenant->id)->findOrFail($id);

            $muqeem->update([
                'status' => Muqeem::STATUS_COMPLETED,
            ]);

            return back()->with('success', app()->getLocale() === 'ar' ? 'تم إكمال الطلب بنجاح' : 'Request completed successfully');
        } catch (\Exception $e) {
            \Log::error('Error completing muqeem: ' . $e->getMessage());
            return back()->with('error', app()->getLocale() === 'ar' 
                ? 'حدث خطأ أثناء إكمال الطلب. يرجى المحاولة مرة أخرى.' 
                : 'An error occurred while completing the request. Please try again.');
        }
    }
}
