<?php

namespace App\Services\HR;

use App\Models\HR\Employee;
use App\Models\HR\EmploymentContract;

class GOSICalculatorService
{
    /**
     * حساب اشتراك GOSI للموظف السعودي
     * Employee Contribution: 9.75% (9% pension + 0.75% unemployment)
     * Employer Contribution: 9.75% (9% pension + 0.75% unemployment)
     */
    const SAUDI_EMPLOYEE_PERCENTAGE = 0.0975;
    const SAUDI_EMPLOYER_PERCENTAGE = 0.0975;

    /**
     * حساب اشتراك GOSI للموظف غير السعودي
     * Employee Contribution: 2% (occupational hazards only)
     * Employer Contribution: 2% (occupational hazards only)
     */
    const NON_SAUDI_EMPLOYEE_PERCENTAGE = 0.02;
    const NON_SAUDI_EMPLOYER_PERCENTAGE = 0.02;

    /**
     * الحد الأدنى لراتب GOSI
     */
    const MIN_GOSI_SALARY = 1500;

    /**
     * الحد الأقصى لراتب GOSI
     */
    const MAX_GOSI_SALARY = 45000;

    /**
     * حساب اشتراك GOSI للموظف
     *
     * @param Employee $employee
     * @param float $gosiSalary
     * @return array
     */
    public function calculate(Employee $employee, float $gosiSalary): array
    {
        // التأكد من أن الراتب ضمن الحدود
        $gosiSalary = $this->normalizeSalary($gosiSalary);

        $isSaudi = $employee->is_saudi;

        $employeeContribution = $this->calculateEmployeeContribution($gosiSalary, $isSaudi);
        $employerContribution = $this->calculateEmployerContribution($gosiSalary, $isSaudi);

        return [
            'gosi_salary' => $gosiSalary,
            'employee_contribution' => $employeeContribution,
            'employer_contribution' => $employerContribution,
            'total_contribution' => $employeeContribution + $employerContribution,
            'is_saudi' => $isSaudi,
            'employee_percentage' => $isSaudi ? self::SAUDI_EMPLOYEE_PERCENTAGE * 100 : self::NON_SAUDI_EMPLOYEE_PERCENTAGE * 100,
            'employer_percentage' => $isSaudi ? self::SAUDI_EMPLOYER_PERCENTAGE * 100 : self::NON_SAUDI_EMPLOYER_PERCENTAGE * 100,
        ];
    }

    /**
     * حساب اشتراك الموظف
     */
    public function calculateEmployeeContribution(float $gosiSalary, bool $isSaudi): float
    {
        $percentage = $isSaudi ? self::SAUDI_EMPLOYEE_PERCENTAGE : self::NON_SAUDI_EMPLOYEE_PERCENTAGE;
        return round($gosiSalary * $percentage, 2);
    }

    /**
     * حساب اشتراك صاحب العمل
     */
    public function calculateEmployerContribution(float $gosiSalary, bool $isSaudi): float
    {
        $percentage = $isSaudi ? self::SAUDI_EMPLOYER_PERCENTAGE : self::NON_SAUDI_EMPLOYER_PERCENTAGE;
        return round($gosiSalary * $percentage, 2);
    }

    /**
     * تطبيع الراتب (التأكد من أنه ضمن الحدود)
     */
    public function normalizeSalary(float $salary): float
    {
        if ($salary < self::MIN_GOSI_SALARY) {
            return self::MIN_GOSI_SALARY;
        }

        if ($salary > self::MAX_GOSI_SALARY) {
            return self::MAX_GOSI_SALARY;
        }

        return $salary;
    }

    /**
     * حساب راتب GOSI من العقد
     * عادة: الراتب الأساسي + بدل السكن
     */
    public function calculateGOSISalaryFromContract(EmploymentContract $contract): float
    {
        $gosiSalary = $contract->basic_salary + $contract->housing_allowance;
        return $this->normalizeSalary($gosiSalary);
    }
}







