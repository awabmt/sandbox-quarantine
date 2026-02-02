<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // الخطوة 1: توسيع جميع ENUM ليشمل كلتا القيمتين
        // ============================================
        
        // hr_employees
        DB::statement("ALTER TABLE hr_employees MODIFY COLUMN marital_status ENUM('single', 'married', 'divorced', 'widowed', 'أعزب', 'متزوج', 'مطلق', 'أرمل') DEFAULT 'single'");
        DB::statement("ALTER TABLE hr_employees MODIFY COLUMN employment_status ENUM('active', 'probation', 'resigned', 'terminated', 'retired', 'نشط', 'تجريبي', 'استقال', 'مفصول', 'متقاعد') DEFAULT 'probation'");
        DB::statement("ALTER TABLE hr_employees MODIFY COLUMN employment_type ENUM('permanent', 'temporary', 'contract', 'part_time', 'دائم', 'مؤقت', 'عقد', 'جزئي')");
        DB::statement("ALTER TABLE hr_employees MODIFY COLUMN gender ENUM('male', 'female', 'ذكر', 'أنثى')");
        
        // hr_employment_contracts
        DB::statement("ALTER TABLE hr_employment_contracts MODIFY COLUMN status ENUM('draft', 'active', 'expired', 'terminated', 'renewed', 'مسودة', 'نشط', 'منتهي', 'مفسوخ', 'مجدد') DEFAULT 'draft'");
        DB::statement("ALTER TABLE hr_employment_contracts MODIFY COLUMN contract_type ENUM('permanent', 'temporary', 'contract', 'part_time', 'دائم', 'مؤقت', 'عقد', 'جزئي')");
        
        // hr_leaves
        DB::statement("ALTER TABLE hr_leaves MODIFY COLUMN status ENUM('pending', 'approved', 'rejected', 'cancelled', 'قيد_المراجعة', 'موافق', 'مرفوض', 'ملغى') DEFAULT 'pending'");
        DB::statement("ALTER TABLE hr_leaves MODIFY COLUMN leave_type ENUM('annual', 'sick', 'emergency', 'unpaid', 'maternity', 'paternity', 'hajj', 'bereavement', 'سنوية', 'مرضية', 'طارئة', 'بدون_راتب', 'أمومة', 'أبوة', 'حج', 'وفاة')");
        
        // hr_payroll
        DB::statement("ALTER TABLE hr_payroll MODIFY COLUMN status ENUM('draft', 'calculated', 'approved', 'paid', 'cancelled', 'مسودة', 'محسوب', 'موافق', 'مدفوع', 'ملغى') DEFAULT 'draft'");
        
        // hr_attendance
        DB::statement("ALTER TABLE hr_attendance MODIFY COLUMN status ENUM('present', 'absent', 'late', 'half_day', 'leave', 'holiday', 'weekend', 'حاضر', 'غائب', 'متأخر', 'نصف_يوم', 'إجازة', 'عطلة', 'عطلة_نهاية_الأسبوع') DEFAULT 'present'");
        DB::statement("ALTER TABLE hr_attendance MODIFY COLUMN overtime_approved ENUM('pending', 'approved', 'rejected', 'قيد_المراجعة', 'موافق', 'مرفوض') DEFAULT 'pending'");
        
        // hr_candidates
        DB::statement("ALTER TABLE hr_candidates MODIFY COLUMN status ENUM('new', 'screening', 'interview', 'offer', 'rejected', 'hired', 'جديد', 'فحص', 'مقابلة', 'عرض', 'مرفوض', 'متعاقد') DEFAULT 'new'");
        
        // hr_job_offers
        DB::statement("ALTER TABLE hr_job_offers MODIFY COLUMN status ENUM('draft', 'sent', 'accepted', 'rejected', 'expired', 'مسودة', 'مرسل', 'مقبول', 'مرفوض', 'منتهي') DEFAULT 'draft'");
        
        // Check if contract_type column exists before modifying
        $columns = DB::select("SHOW COLUMNS FROM hr_job_offers LIKE 'contract_type'");
        if (!empty($columns)) {
            DB::statement("ALTER TABLE hr_job_offers MODIFY COLUMN contract_type ENUM('permanent', 'temporary', 'contract', 'part_time', 'دائم', 'مؤقت', 'عقد', 'جزئي')");
        }
        
        // hr_mudad
        DB::statement("ALTER TABLE hr_mudad MODIFY COLUMN status ENUM('pending', 'submitted', 'approved', 'rejected', 'transferred', 'قيد_المراجعة', 'مرسل', 'موافق', 'مرفوض', 'منقول') DEFAULT 'pending'");
        
        // hr_muqeem
        DB::statement("ALTER TABLE hr_muqeem MODIFY COLUMN status ENUM('pending', 'submitted', 'approved', 'rejected', 'completed', 'قيد_المراجعة', 'مرسل', 'موافق', 'مرفوض', 'مكتمل') DEFAULT 'pending'");

        // ============================================
        // 1. hr_employees - الموظفين
        // ============================================
        
        // marital_status
        DB::table('hr_employees')
            ->where('marital_status', 'single')->update(['marital_status' => 'أعزب']);
        DB::table('hr_employees')
            ->where('marital_status', 'married')->update(['marital_status' => 'متزوج']);
        DB::table('hr_employees')
            ->where('marital_status', 'divorced')->update(['marital_status' => 'مطلق']);
        DB::table('hr_employees')
            ->where('marital_status', 'widowed')->update(['marital_status' => 'أرمل']);
        
        // employment_status
        DB::table('hr_employees')
            ->where('employment_status', 'active')->update(['employment_status' => 'نشط']);
        DB::table('hr_employees')
            ->where('employment_status', 'probation')->update(['employment_status' => 'تجريبي']);
        DB::table('hr_employees')
            ->where('employment_status', 'resigned')->update(['employment_status' => 'استقال']);
        DB::table('hr_employees')
            ->where('employment_status', 'terminated')->update(['employment_status' => 'مفصول']);
        DB::table('hr_employees')
            ->where('employment_status', 'retired')->update(['employment_status' => 'متقاعد']);
        
        // employment_type
        DB::table('hr_employees')
            ->where('employment_type', 'permanent')->update(['employment_type' => 'دائم']);
        DB::table('hr_employees')
            ->where('employment_type', 'temporary')->update(['employment_type' => 'مؤقت']);
        DB::table('hr_employees')
            ->where('employment_type', 'contract')->update(['employment_type' => 'عقد']);
        DB::table('hr_employees')
            ->where('employment_type', 'part_time')->update(['employment_type' => 'جزئي']);
        
        // gender
        DB::table('hr_employees')
            ->where('gender', 'male')->update(['gender' => 'ذكر']);
        DB::table('hr_employees')
            ->where('gender', 'female')->update(['gender' => 'أنثى']);
        
        // تغيير ENUMs النهائي (يدعم كلتا اللغتين)
        DB::statement("ALTER TABLE hr_employees MODIFY COLUMN marital_status ENUM('أعزب', 'متزوج', 'مطلق', 'أرمل', 'single', 'married', 'divorced', 'widowed') DEFAULT 'أعزب'");
        DB::statement("ALTER TABLE hr_employees MODIFY COLUMN employment_status ENUM('نشط', 'تجريبي', 'استقال', 'مفصول', 'متقاعد', 'active', 'probation', 'resigned', 'terminated', 'retired') DEFAULT 'تجريبي'");
        DB::statement("ALTER TABLE hr_employees MODIFY COLUMN employment_type ENUM('دائم', 'مؤقت', 'عقد', 'جزئي', 'permanent', 'temporary', 'contract', 'part_time')");
        DB::statement("ALTER TABLE hr_employees MODIFY COLUMN gender ENUM('ذكر', 'أنثى', 'male', 'female')");
        
        // ============================================
        // 2. hr_employment_contracts - العقود
        // ============================================
        
        // status
        DB::table('hr_employment_contracts')
            ->where('status', 'draft')->update(['status' => 'مسودة']);
        DB::table('hr_employment_contracts')
            ->where('status', 'active')->update(['status' => 'نشط']);
        DB::table('hr_employment_contracts')
            ->where('status', 'expired')->update(['status' => 'منتهي']);
        DB::table('hr_employment_contracts')
            ->where('status', 'terminated')->update(['status' => 'مفسوخ']);
        DB::table('hr_employment_contracts')
            ->where('status', 'renewed')->update(['status' => 'مجدد']);
        
        // contract_type
        DB::table('hr_employment_contracts')
            ->where('contract_type', 'permanent')->update(['contract_type' => 'دائم']);
        DB::table('hr_employment_contracts')
            ->where('contract_type', 'temporary')->update(['contract_type' => 'مؤقت']);
        DB::table('hr_employment_contracts')
            ->where('contract_type', 'contract')->update(['contract_type' => 'عقد']);
        DB::table('hr_employment_contracts')
            ->where('contract_type', 'part_time')->update(['contract_type' => 'جزئي']);
        
        DB::statement("ALTER TABLE hr_employment_contracts MODIFY COLUMN status ENUM('مسودة', 'نشط', 'منتهي', 'مفسوخ', 'مجدد', 'draft', 'active', 'expired', 'terminated', 'renewed') DEFAULT 'مسودة'");
        DB::statement("ALTER TABLE hr_employment_contracts MODIFY COLUMN contract_type ENUM('دائم', 'مؤقت', 'عقد', 'جزئي', 'permanent', 'temporary', 'contract', 'part_time')");
        
        // ============================================
        // 3. hr_leaves - الإجازات
        // ============================================
        
        // status
        DB::table('hr_leaves')
            ->where('status', 'pending')->update(['status' => 'قيد_المراجعة']);
        DB::table('hr_leaves')
            ->where('status', 'approved')->update(['status' => 'موافق']);
        DB::table('hr_leaves')
            ->where('status', 'rejected')->update(['status' => 'مرفوض']);
        DB::table('hr_leaves')
            ->where('status', 'cancelled')->update(['status' => 'ملغى']);
        
        // leave_type
        DB::table('hr_leaves')
            ->where('leave_type', 'annual')->update(['leave_type' => 'سنوية']);
        DB::table('hr_leaves')
            ->where('leave_type', 'sick')->update(['leave_type' => 'مرضية']);
        DB::table('hr_leaves')
            ->where('leave_type', 'emergency')->update(['leave_type' => 'طارئة']);
        DB::table('hr_leaves')
            ->where('leave_type', 'unpaid')->update(['leave_type' => 'بدون_راتب']);
        DB::table('hr_leaves')
            ->where('leave_type', 'maternity')->update(['leave_type' => 'أمومة']);
        DB::table('hr_leaves')
            ->where('leave_type', 'paternity')->update(['leave_type' => 'أبوة']);
        DB::table('hr_leaves')
            ->where('leave_type', 'hajj')->update(['leave_type' => 'حج']);
        DB::table('hr_leaves')
            ->where('leave_type', 'bereavement')->update(['leave_type' => 'وفاة']);
        
        DB::statement("ALTER TABLE hr_leaves MODIFY COLUMN status ENUM('قيد_المراجعة', 'موافق', 'مرفوض', 'ملغى', 'pending', 'approved', 'rejected', 'cancelled') DEFAULT 'قيد_المراجعة'");
        DB::statement("ALTER TABLE hr_leaves MODIFY COLUMN leave_type ENUM('سنوية', 'مرضية', 'طارئة', 'بدون_راتب', 'أمومة', 'أبوة', 'حج', 'وفاة', 'annual', 'sick', 'emergency', 'unpaid', 'maternity', 'paternity', 'hajj', 'bereavement')");
        
        // ============================================
        // 4. hr_payroll - الرواتب
        // ============================================
        
        DB::table('hr_payroll')
            ->where('status', 'draft')->update(['status' => 'مسودة']);
        DB::table('hr_payroll')
            ->where('status', 'calculated')->update(['status' => 'محسوب']);
        DB::table('hr_payroll')
            ->where('status', 'approved')->update(['status' => 'موافق']);
        DB::table('hr_payroll')
            ->where('status', 'paid')->update(['status' => 'مدفوع']);
        DB::table('hr_payroll')
            ->where('status', 'cancelled')->update(['status' => 'ملغى']);
        
        DB::statement("ALTER TABLE hr_payroll MODIFY COLUMN status ENUM('مسودة', 'محسوب', 'موافق', 'مدفوع', 'ملغى', 'draft', 'calculated', 'approved', 'paid', 'cancelled') DEFAULT 'مسودة'");
        
        // ============================================
        // 5. hr_attendance - الحضور
        // ============================================
        
        DB::table('hr_attendance')
            ->where('status', 'present')->update(['status' => 'حاضر']);
        DB::table('hr_attendance')
            ->where('status', 'absent')->update(['status' => 'غائب']);
        DB::table('hr_attendance')
            ->where('status', 'late')->update(['status' => 'متأخر']);
        DB::table('hr_attendance')
            ->where('status', 'half_day')->update(['status' => 'نصف_يوم']);
        DB::table('hr_attendance')
            ->where('status', 'leave')->update(['status' => 'إجازة']);
        DB::table('hr_attendance')
            ->where('status', 'holiday')->update(['status' => 'عطلة']);
        DB::table('hr_attendance')
            ->where('status', 'weekend')->update(['status' => 'عطلة_نهاية_الأسبوع']);
        
        DB::table('hr_attendance')
            ->where('overtime_approved', 'pending')->update(['overtime_approved' => 'قيد_المراجعة']);
        DB::table('hr_attendance')
            ->where('overtime_approved', 'approved')->update(['overtime_approved' => 'موافق']);
        DB::table('hr_attendance')
            ->where('overtime_approved', 'rejected')->update(['overtime_approved' => 'مرفوض']);
        
        DB::statement("ALTER TABLE hr_attendance MODIFY COLUMN status ENUM('حاضر', 'غائب', 'متأخر', 'نصف_يوم', 'إجازة', 'عطلة', 'عطلة_نهاية_الأسبوع', 'present', 'absent', 'late', 'half_day', 'leave', 'holiday', 'weekend') DEFAULT 'حاضر'");
        DB::statement("ALTER TABLE hr_attendance MODIFY COLUMN overtime_approved ENUM('قيد_المراجعة', 'موافق', 'مرفوض', 'pending', 'approved', 'rejected') DEFAULT 'قيد_المراجعة'");
        
        // ============================================
        // 6. hr_candidates - المرشحين
        // ============================================
        
        DB::table('hr_candidates')
            ->where('status', 'new')->update(['status' => 'جديد']);
        DB::table('hr_candidates')
            ->where('status', 'screening')->update(['status' => 'فحص']);
        DB::table('hr_candidates')
            ->where('status', 'interview')->update(['status' => 'مقابلة']);
        DB::table('hr_candidates')
            ->where('status', 'offer')->update(['status' => 'عرض']);
        DB::table('hr_candidates')
            ->where('status', 'rejected')->update(['status' => 'مرفوض']);
        DB::table('hr_candidates')
            ->where('status', 'hired')->update(['status' => 'متعاقد']);
        
        DB::statement("ALTER TABLE hr_candidates MODIFY COLUMN status ENUM('جديد', 'فحص', 'مقابلة', 'عرض', 'مرفوض', 'متعاقد', 'new', 'screening', 'interview', 'offer', 'rejected', 'hired') DEFAULT 'جديد'");
        
        // ============================================
        // 7. hr_job_offers - عروض العمل
        // ============================================
        
        DB::table('hr_job_offers')
            ->where('status', 'draft')->update(['status' => 'مسودة']);
        DB::table('hr_job_offers')
            ->where('status', 'sent')->update(['status' => 'مرسل']);
        DB::table('hr_job_offers')
            ->where('status', 'accepted')->update(['status' => 'مقبول']);
        DB::table('hr_job_offers')
            ->where('status', 'rejected')->update(['status' => 'مرفوض']);
        DB::table('hr_job_offers')
            ->where('status', 'expired')->update(['status' => 'منتهي']);
        
        // Check if contract_type column exists before updating
        $columns = DB::select("SHOW COLUMNS FROM hr_job_offers LIKE 'contract_type'");
        if (!empty($columns)) {
            DB::table('hr_job_offers')
                ->where('contract_type', 'permanent')->update(['contract_type' => 'دائم']);
            DB::table('hr_job_offers')
                ->where('contract_type', 'temporary')->update(['contract_type' => 'مؤقت']);
            DB::table('hr_job_offers')
                ->where('contract_type', 'contract')->update(['contract_type' => 'عقد']);
            DB::table('hr_job_offers')
                ->where('contract_type', 'part_time')->update(['contract_type' => 'جزئي']);
            
            DB::statement("ALTER TABLE hr_job_offers MODIFY COLUMN contract_type ENUM('دائم', 'مؤقت', 'عقد', 'جزئي', 'permanent', 'temporary', 'contract', 'part_time')");
        }
        
        DB::statement("ALTER TABLE hr_job_offers MODIFY COLUMN status ENUM('مسودة', 'مرسل', 'مقبول', 'مرفوض', 'منتهي', 'draft', 'sent', 'accepted', 'rejected', 'expired') DEFAULT 'مسودة'");
        
        // ============================================
        // 8. hr_mudad - مدد
        // ============================================
        
        DB::table('hr_mudad')
            ->where('status', 'pending')->update(['status' => 'قيد_المراجعة']);
        DB::table('hr_mudad')
            ->where('status', 'submitted')->update(['status' => 'مرسل']);
        DB::table('hr_mudad')
            ->where('status', 'approved')->update(['status' => 'موافق']);
        DB::table('hr_mudad')
            ->where('status', 'rejected')->update(['status' => 'مرفوض']);
        DB::table('hr_mudad')
            ->where('status', 'transferred')->update(['status' => 'منقول']);
        
        DB::statement("ALTER TABLE hr_mudad MODIFY COLUMN status ENUM('قيد_المراجعة', 'مرسل', 'موافق', 'مرفوض', 'منقول', 'pending', 'submitted', 'approved', 'rejected', 'transferred') DEFAULT 'قيد_المراجعة'");
        
        // ============================================
        // 9. hr_muqeem - مقيم
        // ============================================
        
        DB::table('hr_muqeem')
            ->where('status', 'pending')->update(['status' => 'قيد_المراجعة']);
        DB::table('hr_muqeem')
            ->where('status', 'submitted')->update(['status' => 'مرسل']);
        DB::table('hr_muqeem')
            ->where('status', 'approved')->update(['status' => 'موافق']);
        DB::table('hr_muqeem')
            ->where('status', 'rejected')->update(['status' => 'مرفوض']);
        DB::table('hr_muqeem')
            ->where('status', 'completed')->update(['status' => 'مكتمل']);
        
        DB::statement("ALTER TABLE hr_muqeem MODIFY COLUMN status ENUM('قيد_المراجعة', 'مرسل', 'موافق', 'مرفوض', 'مكتمل') DEFAULT 'قيد_المراجعة'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // عكس التحديثات - إرجاع للقيم الإنجليزية
        
        // hr_employees
        DB::table('hr_employees')->where('marital_status', 'أعزب')->update(['marital_status' => 'single']);
        DB::table('hr_employees')->where('marital_status', 'متزوج')->update(['marital_status' => 'married']);
        DB::table('hr_employees')->where('marital_status', 'مطلق')->update(['marital_status' => 'divorced']);
        DB::table('hr_employees')->where('marital_status', 'أرمل')->update(['marital_status' => 'widowed']);
        
        DB::table('hr_employees')->where('employment_status', 'نشط')->update(['employment_status' => 'active']);
        DB::table('hr_employees')->where('employment_status', 'تجريبي')->update(['employment_status' => 'probation']);
        DB::table('hr_employees')->where('employment_status', 'استقال')->update(['employment_status' => 'resigned']);
        DB::table('hr_employees')->where('employment_status', 'مفصول')->update(['employment_status' => 'terminated']);
        DB::table('hr_employees')->where('employment_status', 'متقاعد')->update(['employment_status' => 'retired']);
        
        DB::table('hr_employees')->where('employment_type', 'دائم')->update(['employment_type' => 'permanent']);
        DB::table('hr_employees')->where('employment_type', 'مؤقت')->update(['employment_type' => 'temporary']);
        DB::table('hr_employees')->where('employment_type', 'عقد')->update(['employment_type' => 'contract']);
        DB::table('hr_employees')->where('employment_type', 'جزئي')->update(['employment_type' => 'part_time']);
        
        DB::table('hr_employees')->where('gender', 'ذكر')->update(['gender' => 'male']);
        DB::table('hr_employees')->where('gender', 'أنثى')->update(['gender' => 'female']);
        
        DB::statement("ALTER TABLE hr_employees MODIFY COLUMN marital_status ENUM('single', 'married', 'divorced', 'widowed') DEFAULT 'single'");
        DB::statement("ALTER TABLE hr_employees MODIFY COLUMN employment_status ENUM('active', 'probation', 'resigned', 'terminated', 'retired') DEFAULT 'probation'");
        DB::statement("ALTER TABLE hr_employees MODIFY COLUMN employment_type ENUM('permanent', 'temporary', 'contract', 'part_time')");
        DB::statement("ALTER TABLE hr_employees MODIFY COLUMN gender ENUM('male', 'female')");
        
        // hr_employment_contracts
        DB::table('hr_employment_contracts')->where('status', 'مسودة')->update(['status' => 'draft']);
        DB::table('hr_employment_contracts')->where('status', 'نشط')->update(['status' => 'active']);
        DB::table('hr_employment_contracts')->where('status', 'منتهي')->update(['status' => 'expired']);
        DB::table('hr_employment_contracts')->where('status', 'مفسوخ')->update(['status' => 'terminated']);
        DB::table('hr_employment_contracts')->where('status', 'مجدد')->update(['status' => 'renewed']);
        
        DB::table('hr_employment_contracts')->where('contract_type', 'دائم')->update(['contract_type' => 'permanent']);
        DB::table('hr_employment_contracts')->where('contract_type', 'مؤقت')->update(['contract_type' => 'temporary']);
        DB::table('hr_employment_contracts')->where('contract_type', 'عقد')->update(['contract_type' => 'contract']);
        DB::table('hr_employment_contracts')->where('contract_type', 'جزئي')->update(['contract_type' => 'part_time']);
        
        DB::statement("ALTER TABLE hr_employment_contracts MODIFY COLUMN status ENUM('draft', 'active', 'expired', 'terminated', 'renewed') DEFAULT 'draft'");
        DB::statement("ALTER TABLE hr_employment_contracts MODIFY COLUMN contract_type ENUM('permanent', 'temporary', 'contract', 'part_time')");
        
        // hr_leaves
        DB::table('hr_leaves')->where('status', 'قيد_المراجعة')->update(['status' => 'pending']);
        DB::table('hr_leaves')->where('status', 'موافق')->update(['status' => 'approved']);
        DB::table('hr_leaves')->where('status', 'مرفوض')->update(['status' => 'rejected']);
        DB::table('hr_leaves')->where('status', 'ملغى')->update(['status' => 'cancelled']);
        
        DB::table('hr_leaves')->where('leave_type', 'سنوية')->update(['leave_type' => 'annual']);
        DB::table('hr_leaves')->where('leave_type', 'مرضية')->update(['leave_type' => 'sick']);
        DB::table('hr_leaves')->where('leave_type', 'طارئة')->update(['leave_type' => 'emergency']);
        DB::table('hr_leaves')->where('leave_type', 'بدون_راتب')->update(['leave_type' => 'unpaid']);
        DB::table('hr_leaves')->where('leave_type', 'أمومة')->update(['leave_type' => 'maternity']);
        DB::table('hr_leaves')->where('leave_type', 'أبوة')->update(['leave_type' => 'paternity']);
        DB::table('hr_leaves')->where('leave_type', 'حج')->update(['leave_type' => 'hajj']);
        DB::table('hr_leaves')->where('leave_type', 'وفاة')->update(['leave_type' => 'bereavement']);
        
        DB::statement("ALTER TABLE hr_leaves MODIFY COLUMN status ENUM('pending', 'approved', 'rejected', 'cancelled') DEFAULT 'pending'");
        DB::statement("ALTER TABLE hr_leaves MODIFY COLUMN leave_type ENUM('annual', 'sick', 'emergency', 'unpaid', 'maternity', 'paternity', 'hajj', 'bereavement')");
        
        // hr_payroll
        DB::table('hr_payroll')->where('status', 'مسودة')->update(['status' => 'draft']);
        DB::table('hr_payroll')->where('status', 'محسوب')->update(['status' => 'calculated']);
        DB::table('hr_payroll')->where('status', 'موافق')->update(['status' => 'approved']);
        DB::table('hr_payroll')->where('status', 'مدفوع')->update(['status' => 'paid']);
        DB::table('hr_payroll')->where('status', 'ملغى')->update(['status' => 'cancelled']);
        
        DB::statement("ALTER TABLE hr_payroll MODIFY COLUMN status ENUM('draft', 'calculated', 'approved', 'paid', 'cancelled') DEFAULT 'draft'");
        
        // hr_attendance
        DB::table('hr_attendance')->where('status', 'حاضر')->update(['status' => 'present']);
        DB::table('hr_attendance')->where('status', 'غائب')->update(['status' => 'absent']);
        DB::table('hr_attendance')->where('status', 'متأخر')->update(['status' => 'late']);
        DB::table('hr_attendance')->where('status', 'نصف_يوم')->update(['status' => 'half_day']);
        DB::table('hr_attendance')->where('status', 'إجازة')->update(['status' => 'leave']);
        DB::table('hr_attendance')->where('status', 'عطلة')->update(['status' => 'holiday']);
        DB::table('hr_attendance')->where('status', 'عطلة_نهاية_الأسبوع')->update(['status' => 'weekend']);
        
        DB::table('hr_attendance')->where('overtime_approved', 'قيد_المراجعة')->update(['overtime_approved' => 'pending']);
        DB::table('hr_attendance')->where('overtime_approved', 'موافق')->update(['overtime_approved' => 'approved']);
        DB::table('hr_attendance')->where('overtime_approved', 'مرفوض')->update(['overtime_approved' => 'rejected']);
        
        DB::statement("ALTER TABLE hr_attendance MODIFY COLUMN status ENUM('present', 'absent', 'late', 'half_day', 'leave', 'holiday', 'weekend') DEFAULT 'present'");
        DB::statement("ALTER TABLE hr_attendance MODIFY COLUMN overtime_approved ENUM('pending', 'approved', 'rejected') DEFAULT 'pending'");
        
        // hr_candidates
        DB::table('hr_candidates')->where('status', 'جديد')->update(['status' => 'new']);
        DB::table('hr_candidates')->where('status', 'فحص')->update(['status' => 'screening']);
        DB::table('hr_candidates')->where('status', 'مقابلة')->update(['status' => 'interview']);
        DB::table('hr_candidates')->where('status', 'عرض')->update(['status' => 'offer']);
        DB::table('hr_candidates')->where('status', 'مرفوض')->update(['status' => 'rejected']);
        DB::table('hr_candidates')->where('status', 'متعاقد')->update(['status' => 'hired']);
        
        DB::statement("ALTER TABLE hr_candidates MODIFY COLUMN status ENUM('new', 'screening', 'interview', 'offer', 'rejected', 'hired') DEFAULT 'new'");
        
        // hr_job_offers
        DB::table('hr_job_offers')->where('status', 'مسودة')->update(['status' => 'draft']);
        DB::table('hr_job_offers')->where('status', 'مرسل')->update(['status' => 'sent']);
        DB::table('hr_job_offers')->where('status', 'مقبول')->update(['status' => 'accepted']);
        DB::table('hr_job_offers')->where('status', 'مرفوض')->update(['status' => 'rejected']);
        DB::table('hr_job_offers')->where('status', 'منتهي')->update(['status' => 'expired']);
        
        // Check if contract_type column exists before updating
        $columns = DB::select("SHOW COLUMNS FROM hr_job_offers LIKE 'contract_type'");
        if (!empty($columns)) {
            DB::table('hr_job_offers')->where('contract_type', 'دائم')->update(['contract_type' => 'permanent']);
            DB::table('hr_job_offers')->where('contract_type', 'مؤقت')->update(['contract_type' => 'temporary']);
            DB::table('hr_job_offers')->where('contract_type', 'عقد')->update(['contract_type' => 'contract']);
            DB::table('hr_job_offers')->where('contract_type', 'جزئي')->update(['contract_type' => 'part_time']);
            
            DB::statement("ALTER TABLE hr_job_offers MODIFY COLUMN contract_type ENUM('permanent', 'temporary', 'contract', 'part_time')");
        }
        
        DB::statement("ALTER TABLE hr_job_offers MODIFY COLUMN status ENUM('draft', 'sent', 'accepted', 'rejected', 'expired') DEFAULT 'draft'");
        
        // hr_mudad
        DB::table('hr_mudad')->where('status', 'قيد_المراجعة')->update(['status' => 'pending']);
        DB::table('hr_mudad')->where('status', 'مرسل')->update(['status' => 'submitted']);
        DB::table('hr_mudad')->where('status', 'موافق')->update(['status' => 'approved']);
        DB::table('hr_mudad')->where('status', 'مرفوض')->update(['status' => 'rejected']);
        DB::table('hr_mudad')->where('status', 'منقول')->update(['status' => 'transferred']);
        
        DB::statement("ALTER TABLE hr_mudad MODIFY COLUMN status ENUM('pending', 'submitted', 'approved', 'rejected', 'transferred') DEFAULT 'pending'");
        
        // hr_muqeem
        DB::table('hr_muqeem')->where('status', 'قيد_المراجعة')->update(['status' => 'pending']);
        DB::table('hr_muqeem')->where('status', 'مرسل')->update(['status' => 'submitted']);
        DB::table('hr_muqeem')->where('status', 'موافق')->update(['status' => 'approved']);
        DB::table('hr_muqeem')->where('status', 'مرفوض')->update(['status' => 'rejected']);
        DB::table('hr_muqeem')->where('status', 'مكتمل')->update(['status' => 'completed']);
        
        DB::statement("ALTER TABLE hr_muqeem MODIFY COLUMN status ENUM('pending', 'submitted', 'approved', 'rejected', 'completed') DEFAULT 'pending'");
    }
};
