# 🎯 نظام HR Module - MERP

## 📋 نظرة عامة

نظام موارد بشرية متكامل وaحترافي مبني بـ Laravel 12 + PostgreSQL مع دعم Multi-Tenancy كامل.

---

## ✅ الميزات المكتملة

### 1. **البنية التحتية (Database)**
- ✅ 9 جداول رئيسية:
  - `hr_departments` - الإدارات
  - `hr_positions` - المناصب الوظيفية
  - `hr_candidates` - المرشحين
  - `hr_job_offers` - عروض العمل
  - `hr_employees` - الموظفين
  - `hr_employment_contracts` - العقود
  - `hr_attendance` - الحضور
  - `hr_leaves` - الإجازات
  - `hr_payroll` - الرواتب

### 2. **Models & Relationships**
- ✅ 8 Models احترافية مع:
  - Relationships كاملة
  - Accessors & Mutators
  - Scopes مفيدة
  - Business Logic Methods

### 3. **Services Layer (Business Logic)**
- ✅ `GOSICalculatorService`:
  - حساب GOSI للسعوديين (9.75% موظف + 9.75% صاحب عمل)
  - حساب GOSI لغير السعوديين (2% موظف + 2% صاحب عمل)
  - الحد الأدنى: 1,500 ريال
  - الحد الأقصى: 45,000 ريال

- ✅ `PayrollCalculatorService`:
  - حساب الرواتب الشهرية تلقائياً
  - حساب الإضافي (Overtime) × 1.5
  - خصم التأخير
  - خصم الغياب
  - حساب GOSI
  - دمج بيانات الحضور
  - دعم الإجازات المدفوعة

### 4. **Controllers**
- ✅ `HRController` مع endpoints:
  - Dashboard
  - Employees Management
  - Departments Management
  - Attendance Tracking
  - Leave Management
  - Payroll Calculation

---

## 🔄 دورة حياة الموظف (Employee Lifecycle)

```
1. Candidate (مرشح)
   ↓
2. Job Offer (عرض عمل)
   ↓ accept()
3. Employee (موظف)
   ↓
4. Employment Contract (عقد)
   ↓ activate()
5. Probation Period (فترة تجريبية)
   ↓
6. Active Employee (موظف نشط)
   ↓
7. Daily Attendance (حضور يومي)
   ↓
8. Monthly Payroll (راتب شهري)
```

---

## 💰 نظام الرواتب (Payroll System)

### **مكونات الراتب (Salary Components)**:

**المستحقات (Earnings)**:
- Basic Salary (الراتب الأساسي)
- Housing Allowance (بدل سكن)
- Transport Allowance (بدل مواصلات)
- Food Allowance (بدل طعام)
- Other Allowances (بدلات أخرى)
- Overtime Amount (العمل الإضافي)
- Bonus (مكافآت)
- Commission (عمولات)

**الاستقطاعات (Deductions)**:
- GOSI Employee Contribution (اشتراك الموظف)
- Late Deduction (خصم التأخير)
- Absence Deduction (خصم الغياب)
- Loan Deduction (خصم قروض)
- Other Deductions (خصومات أخرى)

### **معادلات الحساب**:

```php
// 1. Gross Salary
$grossSalary = sum(all earnings);

// 2. GOSI Calculations
$gosiSalary = basicSalary + housingAllowance;
$gosiEmployee = gosiSalary × 9.75% (Saudi) OR 2% (Non-Saudi);
$gosiEmployer = gosiSalary × 9.75% (Saudi) OR 2% (Non-Saudi);

// 3. Overtime
$hourlyRate = basicSalary / monthlyWorkingHours;
$overtimeAmount = overtimeHours × (hourlyRate × 1.5);

// 4. Net Salary
$netSalary = grossSalary - totalDeductions;
```

---

## 📊 نظام الحضور (Attendance System)

### **الحقول**:
- Check In / Check Out
- Scheduled In / Scheduled Out
- Working Hours (minutes)
- Late Minutes
- Overtime Minutes
- Early Leave Minutes
- GPS Location (Lat/Lng)

### **الحسابات التلقائية**:
```php
// Auto-calculated on save
- workingHours = checkOut - checkIn
- lateMinutes = checkIn > scheduledIn ? diff : 0
- overtimeMinutes = checkOut > scheduledOut ? diff : 0
- earlyLeaveMinutes = checkOut < scheduledOut ? diff : 0
```

### **الحالات (Status)**:
- `present` - حاضر
- `absent` - غائب
- `late` - متأخر
- `half_day` - نصف يوم
- `leave` - إجازة
- `holiday` - عطلة
- `weekend` - عطلة نهاية أسبوع

---

## 🏖️ نظام الإجازات (Leave System)

### **أنواع الإجازات**:
- `annual` - سنوية (21 يوم)
- `sick` - مرضية (30 يوم)
- `emergency` - طارئة
- `unpaid` - بدون راتب
- `maternity` - أمومة
- `paternity` - أبوة
- `hajj` - حج
- `bereavement` - حداد

### **Approval Workflow**:
```
pending → approved/rejected → (if approved) → mark attendance as 'leave'
```

---

## 🔐 الأمان (Security)

### **Multi-Tenancy**:
- كل جدول يحتوي على `tenant_id`
- Middleware: `TenantMiddleware`
- عزل كامل بين الشركات

### **Authorization**:
- Subscription Check: `CheckSubscription:hr`
- Role-Based Access Control
- Permission per Module

---

## 📁 هيكل الملفات

```
app/
├── Models/HR/
│   ├── Department.php
│   ├── Position.php
│   ├── Candidate.php
│   ├── JobOffer.php
│   ├── Employee.php
│   ├── EmploymentContract.php
│   ├── Attendance.php
│   ├── Leave.php
│   └── Payroll.php
│
├── Services/HR/
│   ├── GOSICalculatorService.php
│   └── PayrollCalculatorService.php
│
└── Http/Controllers/Modules/
    └── HRController.php

database/migrations/
└── 2024_12_16_000001-09_create_hr_*.php

resources/views/modules/hr/
└── index.blade.php (dashboard)
```

---

## 🚀 الاستخدام (Usage)

### **1. حساب راتب موظف واحد**:
```php
use App\Services\HR\PayrollCalculatorService;

$service = app(PayrollCalculatorService::class);
$payroll = $service->calculateForEmployee($employee, 2024, 12);
```

### **2. حساب رواتب جميع الموظفين**:
```php
$results = $service->calculateForMonth($tenantId, 2024, 12);
```

### **3. حساب GOSI**:
```php
use App\Services\HR\GOSICalculatorService;

$gosi = app(GOSICalculatorService::class);
$calculation = $gosi->calculate($employee, $gosiSalary);
```

### **4. تسجيل حضور**:
```php
$attendance = Attendance::create([
    'tenant_id' => $tenantId,
    'employee_id' => $employeeId,
    'date' => today(),
]);

$attendance->checkIn(lat: 24.7136, lng: 46.6753);
// ... later
$attendance->checkOut(lat: 24.7136, lng: 46.6753);
```

### **5. طلب إجازة**:
```php
$leave = Leave::create([
    'employee_id' => $employeeId,
    'leave_type' => 'annual',
    'start_date' => '2024-12-20',
    'end_date' => '2024-12-25',
    'reason' => 'عطلة شخصية',
]);

// Approve
$leave->approve(auth()->user());
```

---

## 🎯 Routes

```php
GET  /modules/hr                    → Dashboard
GET  /modules/hr/employees          → Employees List
GET  /modules/hr/departments        → Departments List
GET  /modules/hr/attendance         → Attendance Today
GET  /modules/hr/leaves             → Leaves List
GET  /modules/hr/payroll            → Payroll List
POST /modules/hr/payroll/calculate  → Calculate Payroll
```

---

## 📊 Database Schema Overview

```sql
-- Core Tables
hr_departments (id, tenant_id, name, code, manager_id)
hr_positions (id, tenant_id, title, code, department_id, min_salary, max_salary)
hr_employees (id, tenant_id, employee_number, user_id, department_id, position_id, ...)

-- Recruitment
hr_candidates (id, tenant_id, first_name, last_name, email, position_applied_id, status)
hr_job_offers (id, tenant_id, candidate_id, position_id, offered_salary, status)

-- Employment
hr_employment_contracts (id, tenant_id, employee_id, contract_number, basic_salary, ...)

-- Operations
hr_attendance (id, tenant_id, employee_id, date, check_in, check_out, ...)
hr_leaves (id, tenant_id, employee_id, leave_type, start_date, end_date, status)
hr_payroll (id, tenant_id, employee_id, contract_id, year, month, gross_salary, net_salary, ...)
```

---

## 🔮 التوسعات المستقبلية

### **Phase 2**:
- [ ] Performance Reviews (تقييم أداء)
- [ ] Training Management (إدارة التدريب)
- [ ] Document Management (إدارة مستندات)
- [ ] Employee Self-Service Portal
- [ ] Biometric Integration

### **Phase 3**:
- [ ] MUDAD Integration (نظام مدد)
- [ ] Advanced Reports & Analytics
- [ ] Mobile App (Flutter)
- [ ] AI-powered Insights
- [ ] Recruitment ATS

---

## 🎓 Best Practices

### **1. Always Use Services**:
❌ Bad:
```php
$payroll = Payroll::create([...]);
```

✅ Good:
```php
$payroll = $payrollService->calculateForEmployee($employee, $year, $month);
```

### **2. Transaction for Critical Operations**:
```php
DB::transaction(function () use ($employee, $offer) {
    $offer->accept();
    $employee->update(['employment_status' => 'probation']);
    $contract = EmploymentContract::create([...]);
});
```

### **3. Validation**:
```php
// Always validate before calculations
if (!$employee->hasActiveContract()) {
    throw new \Exception('No active contract');
}
```

---

## 📞 الدعم

للأسئلة أو المساعدة:
- 📖 راجع هذا الملف
- 💬 تواصل مع فريق التطوير

---

**تم بحمد الله ✨**

© 2024 MERP Team. All rights reserved.







