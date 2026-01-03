<?php

namespace App\Services\HR;

use App\Models\HR\Attendance;
use App\Models\HR\Employee;
use App\Models\HR\EmploymentContract;
use App\Models\HR\Leave;
use App\Models\HR\Payroll;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PayrollCalculatorService
{
    protected GOSICalculatorService $gosiCalculator;

    public function __construct(GOSICalculatorService $gosiCalculator)
    {
        $this->gosiCalculator = $gosiCalculator;
    }

    /**
     * حساب رواتب جميع الموظفين لشهر معين
     */
    public function calculateForMonth(string $tenantId, int $year, int $month): array
    {
        $employees = Employee::where('tenant_id', $tenantId)
            ->active()
            ->with(['activeContract', 'department', 'position'])
            ->get();

        $results = [];

        foreach ($employees as $employee) {
            try {
                $payroll = $this->calculateForEmployee($employee, $year, $month);
                $results[] = [
                    'success' => true,
                    'employee' => $employee,
                    'payroll' => $payroll,
                ];
            } catch (\Exception $e) {
                $results[] = [
                    'success' => false,
                    'employee' => $employee,
                    'error' => $e->getMessage(),
                ];
            }
        }

        return $results;
    }

    /**
     * حساب راتب موظف واحد
     */
    public function calculateForEmployee(Employee $employee, int $year, int $month): Payroll
    {
        // التحقق من وجود عقد فعال
        $contract = $employee->activeContract;
        if (!$contract) {
            throw new \Exception("لا يوجد عقد فعال للموظف {$employee->full_name}");
        }

        // التحقق من عدم وجود راتب محسوب مسبقاً
        $existingPayroll = Payroll::where('employee_id', $employee->id)
            ->where('year', $year)
            ->where('month', $month)
            ->first();

        if ($existingPayroll && $existingPayroll->status !== 'draft') {
            throw new \Exception("الراتب محسوب مسبقاً لهذا الموظف في هذا الشهر");
        }

        // جمع بيانات الحضور
        $attendanceData = $this->getAttendanceData($employee, $year, $month);

        // حساب المكونات
        $earnings = $this->calculateEarnings($contract, $attendanceData);
        $deductions = $this->calculateDeductions($employee, $contract, $attendanceData);

        // الراتب الإجمالي
        $grossSalary = array_sum($earnings);
        $totalDeductions = array_sum($deductions);
        $netSalary = $grossSalary - $totalDeductions;

        // حساب تاريخ الدفع (آخر يوم عمل في الشهر)
        $paymentDate = Carbon::create($year, $month, 1)->endOfMonth();
        if ($paymentDate->isWeekend()) {
            $paymentDate = $paymentDate->previousWeekday();
        }

        // إنشاء أو تحديث سجل الراتب
        $payrollData = [
            'tenant_id' => $employee->tenant_id,
            'employee_id' => $employee->id,
            'contract_id' => $contract->id,
            'year' => $year,
            'month' => $month,
            'payment_date' => $paymentDate,
            
            // Earnings
            'basic_salary' => $earnings['basic_salary'],
            'housing_allowance' => $earnings['housing_allowance'],
            'transport_allowance' => $earnings['transport_allowance'],
            'food_allowance' => $earnings['food_allowance'],
            'other_allowances' => $earnings['other_allowances'],
            'overtime_amount' => $earnings['overtime_amount'],
            'bonus' => $earnings['bonus'],
            'commission' => $earnings['commission'],
            'gross_salary' => $grossSalary,
            
            // Deductions
            'gosi_employee' => $deductions['gosi_employee'],
            'gosi_employer' => $deductions['gosi_employer'],
            'late_deduction' => $deductions['late_deduction'],
            'absence_deduction' => $deductions['absence_deduction'],
            'loan_deduction' => $deductions['loan_deduction'],
            'other_deductions' => $deductions['other_deductions'],
            'total_deductions' => $totalDeductions,
            
            // Net Salary
            'net_salary' => $netSalary,
            
            // Attendance Summary
            'working_days' => $attendanceData['working_days'],
            'present_days' => $attendanceData['present_days'],
            'absent_days' => $attendanceData['absent_days'],
            'leave_days' => $attendanceData['leave_days'],
            'late_minutes' => $attendanceData['late_minutes'],
            'overtime_hours' => $attendanceData['overtime_hours'],
            
            // Status
            'status' => 'calculated',
            'calculated_at' => now(),
        ];

        if ($existingPayroll) {
            $existingPayroll->update($payrollData);
            return $existingPayroll->fresh();
        }

        return Payroll::create($payrollData);
    }

    /**
     * جمع بيانات الحضور
     */
    protected function getAttendanceData(Employee $employee, int $year, int $month): array
    {
        $startDate = Carbon::create($year, $month, 1);
        $endDate = $startDate->copy()->endOfMonth();

        // عدد أيام العمل في الشهر (excluding weekends)
        $workingDays = $startDate->copy()->diffInDaysFiltered(function ($date) {
            return !$date->isWeekend();
        }, $endDate) + 1;

        // سجلات الحضور
        $attendances = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$startDate, $endDate])
            ->get();

        $presentDays = $attendances->where('status', 'present')->count() + 
                      $attendances->where('status', 'late')->count();
        $absentDays = $attendances->where('status', 'absent')->count();
        $lateMinutes = $attendances->sum('late_minutes');
        $overtimeMinutes = $attendances->where('overtime_approved', 'approved')->sum('overtime_minutes');

        // أيام الإجازات المعتمدة
        $leaves = Leave::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('start_date', [$startDate, $endDate])
                      ->orWhereBetween('end_date', [$startDate, $endDate])
                      ->orWhere(function ($q) use ($startDate, $endDate) {
                          $q->where('start_date', '<=', $startDate)
                            ->where('end_date', '>=', $endDate);
                      });
            })
            ->get();

        $leaveDays = $leaves->sum('days_count');

        return [
            'working_days' => $workingDays,
            'present_days' => $presentDays,
            'absent_days' => $absentDays,
            'leave_days' => $leaveDays,
            'late_minutes' => $lateMinutes,
            'overtime_hours' => round($overtimeMinutes / 60, 2),
        ];
    }

    /**
     * حساب المستحقات
     */
    protected function calculateEarnings(EmploymentContract $contract, array $attendanceData): array
    {
        $workingDays = $attendanceData['working_days'];
        $presentDays = $attendanceData['present_days'];
        $leaveDays = $attendanceData['leave_days'];

        // الراتب المستحق (نسبة من أيام الحضور + الإجازات)
        $paidDays = $presentDays + $leaveDays;
        $salaryRatio = $paidDays / $workingDays;

        $basicSalary = $contract->basic_salary * $salaryRatio;
        $housingAllowance = $contract->housing_allowance * $salaryRatio;
        $transportAllowance = $contract->transport_allowance * $salaryRatio;
        $foodAllowance = $contract->food_allowance * $salaryRatio;
        $otherAllowances = $contract->other_allowances * $salaryRatio;

        // حساب مبلغ الإضافي (Overtime)
        $overtimeAmount = $this->calculateOvertimeAmount($contract, $attendanceData['overtime_hours']);

        return [
            'basic_salary' => round($basicSalary, 2),
            'housing_allowance' => round($housingAllowance, 2),
            'transport_allowance' => round($transportAllowance, 2),
            'food_allowance' => round($foodAllowance, 2),
            'other_allowances' => round($otherAllowances, 2),
            'overtime_amount' => $overtimeAmount,
            'bonus' => 0,
            'commission' => 0,
        ];
    }

    /**
     * حساب مبلغ العمل الإضافي
     */
    protected function calculateOvertimeAmount(EmploymentContract $contract, float $overtimeHours): float
    {
        if ($overtimeHours <= 0) {
            return 0;
        }

        // حساب الأجر بالساعة = (الراتب الأساسي / (أيام العمل * ساعات العمل))
        $monthlyWorkingHours = $contract->working_days_per_week * 4 * $contract->working_hours_per_day;
        $hourlyRate = $contract->basic_salary / $monthlyWorkingHours;

        // ساعة إضافية = 1.5 * أجر الساعة العادية (حسب نظام العمل السعودي)
        $overtimeRate = $hourlyRate * 1.5;

        return round($overtimeHours * $overtimeRate, 2);
    }

    /**
     * حساب الاستقطاعات
     */
    protected function calculateDeductions(Employee $employee, EmploymentContract $contract, array $attendanceData): array
    {
        // حساب GOSI
        $gosiData = $this->gosiCalculator->calculate($employee, $contract->gosi_salary);

        // خصم التأخير (خصم ساعة مقابل كل 3 تأخيرات)
        $lateDeduction = $this->calculateLateDeduction($contract, $attendanceData['late_minutes']);

        // خصم الغياب
        $absenceDeduction = $this->calculateAbsenceDeduction($contract, $attendanceData);

        return [
            'gosi_employee' => $gosiData['employee_contribution'],
            'gosi_employer' => $gosiData['employer_contribution'],
            'late_deduction' => $lateDeduction,
            'absence_deduction' => $absenceDeduction,
            'loan_deduction' => 0,
            'other_deductions' => 0,
        ];
    }

    /**
     * حساب خصم التأخير
     */
    protected function calculateLateDeduction(EmploymentContract $contract, int $lateMinutes): float
    {
        if ($lateMinutes <= 0) {
            return 0;
        }

        // نظام: كل 60 دقيقة تأخير = ساعة عمل تُخصم
        $lateHours = $lateMinutes / 60;

        $monthlyWorkingHours = $contract->working_days_per_week * 4 * $contract->working_hours_per_day;
        $hourlyRate = $contract->basic_salary / $monthlyWorkingHours;

        return round($lateHours * $hourlyRate, 2);
    }

    /**
     * حساب خصم الغياب
     */
    protected function calculateAbsenceDeduction(EmploymentContract $contract, array $attendanceData): float
    {
        $absentDays = $attendanceData['absent_days'];

        if ($absentDays <= 0) {
            return 0;
        }

        // الراتب اليومي
        $dailyRate = $contract->total_salary / $attendanceData['working_days'];

        return round($absentDays * $dailyRate, 2);
    }
}







