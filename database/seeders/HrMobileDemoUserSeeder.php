<?php

namespace Database\Seeders;

use App\Models\HR\Department;
use App\Models\HR\Employee;
use App\Models\HR\Position;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * مستخدم تجريبي لتسجيل الدخول من تطبيق HR Mobile
 * باستخدام: كود الشركة + البريد الإلكتروني + كلمة المرور
 *
 * بيانات الدخول بعد التشغيل:
 *   كود الشركة: MERP001
 *   البريد: hr_demo@merp.test
 *   كلمة المرور: password
 */
class HrMobileDemoUserSeeder extends Seeder
{
    public const COMPANY_CODE = 'MERP001';
    public const DEMO_EMAIL = 'hr_demo@merp.test';
    public const DEMO_PASSWORD = 'password';

    public function run(): void
    {
        $tenant = Tenant::firstOrCreate(
            ['company_code' => self::COMPANY_CODE],
            [
                'name' => 'شركة تجريبية - تطبيق الموظفين',
                'subdomain' => 'merp001',
                'email' => 'hr-demo-tenant@merp.test',
                'status' => 'active',
            ]
        );

        $user = User::updateOrCreate(
            [
                'email' => self::DEMO_EMAIL,
                'tenant_id' => $tenant->id,
            ],
            [
                'name' => 'موظف تجريبي',
                'password' => Hash::make(self::DEMO_PASSWORD),
                'role' => 'user',
                'is_active' => true,
            ]
        );

        $department = Department::firstOrCreate(
            [
                'tenant_id' => $tenant->id,
                'code' => 'GEN',
            ],
            [
                'name' => 'عام',
                'is_active' => true,
            ]
        );

        $position = Position::firstOrCreate(
            [
                'tenant_id' => $tenant->id,
                'code' => 'EMP',
            ],
            [
                'title' => 'موظف',
                'department_id' => $department->id,
                'is_active' => true,
            ]
        );

        Employee::firstOrCreate(
            [
                'tenant_id' => $tenant->id,
                'email' => self::DEMO_EMAIL,
            ],
            [
                'user_id' => $user->id,
                'employee_number' => 'HRDEMO001',
                'first_name' => 'موظف',
                'last_name' => 'تجريبي',
                'phone' => '+966500000000',
                'national_id' => null,
                'birth_date' => '1990-01-01',
                'gender' => 'male',
                'address' => null,
                'city' => null,
                'department_id' => $department->id,
                'position_id' => $position->id,
                'hire_date' => now()->subYear()->format('Y-m-d'),
                'employment_status' => 'active',
                'employment_type' => 'permanent',
                'is_active' => true,
            ]
        );

        $this->command->info('تم إنشاء مستخدم تجريبي لتطبيق HR Mobile.');
        $this->command->table(
            ['كود الشركة', 'البريد', 'كلمة المرور'],
            [[self::COMPANY_CODE, self::DEMO_EMAIL, self::DEMO_PASSWORD]]
        );
    }
}
