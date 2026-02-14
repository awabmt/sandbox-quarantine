@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'طلب إجازة جديد' : 'New Leave Request')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-calendar-plus-fill me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'طلب إجازة جديد' : 'New Leave Request' }}
        </h2>
        <p class="text-muted">{{ app()->getLocale() === 'ar' ? 'املأ نموذج طلب الإجازة' : 'Fill in the leave request form' }}</p>
    </div>

    <form action="{{ route('modules.hr.leaves.store') }}" method="POST">
        @csrf
        
        {{-- Leave Information --}}
        <div class="card-merp-modern mb-4">
            <h5 class="section-title-modern mb-4">
                <i class="bi bi-info-circle me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'معلومات الإجازة' : 'Leave Information' }}
            </h5>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold required">
                        {{ app()->getLocale() === 'ar' ? 'الموظف' : 'Employee' }}
                    </label>
                    <select name="employee_id" class="form-select @error('employee_id') is-invalid @enderror" required>
                        <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الموظف' : 'Select Employee' }}</option>
                        @foreach($employees ?? [] as $employee)
                        <option value="{{ $employee->id }}" {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                            {{ $employee->full_name ?? ($employee->first_name . ' ' . $employee->last_name) }}{{ $employee->employee_number ? ' - ' . $employee->employee_number : '' }}
                        </option>
                        @endforeach
                    </select>
                    @error('employee_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold required">
                        {{ app()->getLocale() === 'ar' ? 'نوع الإجازة' : 'Leave Type' }}
                    </label>
                    <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                        <option value="">{{ app()->getLocale() === 'ar' ? 'اختر النوع' : 'Select Type' }}</option>
                        <option value="annual" {{ old('type') == 'annual' ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'ar' ? 'إجازة سنوية' : 'Annual Leave' }}
                        </option>
                        <option value="sick" {{ old('type') == 'sick' ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'ar' ? 'إجازة مرضية' : 'Sick Leave' }}
                        </option>
                        <option value="emergency" {{ old('type') == 'emergency' ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'ar' ? 'إجازة طارئة' : 'Emergency Leave' }}
                        </option>
                        <option value="unpaid" {{ old('type') == 'unpaid' ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'ar' ? 'إجازة بدون راتب' : 'Unpaid Leave' }}
                        </option>
                        <option value="maternity" {{ old('type') == 'maternity' ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'ar' ? 'إجازة أمومة' : 'Maternity Leave' }}
                        </option>
                        <option value="permission" {{ old('type') == 'permission' ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'ar' ? 'إذن خروج' : 'Permission' }}
                        </option>
                    </select>
                    @error('type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold required">
                        {{ app()->getLocale() === 'ar' ? 'تاريخ البداية' : 'Start Date' }}
                    </label>
                    <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror" 
                           value="{{ old('start_date') }}" required>
                    @error('start_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold required">
                        {{ app()->getLocale() === 'ar' ? 'تاريخ النهاية' : 'End Date' }}
                    </label>
                    <input type="date" name="end_date" class="form-control @error('end_date') is-invalid @enderror" 
                           value="{{ old('end_date') }}" required>
                    @error('end_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        {{ app()->getLocale() === 'ar' ? 'عدد الأيام' : 'Number of Days' }}
                    </label>
                    <input type="number" name="days" class="form-control @error('days') is-invalid @enderror" 
                           value="{{ old('days', 1) }}" min="1" readonly>
                    @error('days')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'سيتم الحساب تلقائياً' : 'Will be calculated automatically' }}</small>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold required">
                        {{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}
                    </label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="pending" {{ old('status', 'pending') == 'pending' ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'ar' ? 'قيد الانتظار' : 'Pending' }}
                        </option>
                        <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'ar' ? 'موافق عليها' : 'Approved' }}
                        </option>
                        <option value="rejected" {{ old('status') == 'rejected' ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'ar' ? 'مرفوضة' : 'Rejected' }}
                        </option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold required">
                        {{ app()->getLocale() === 'ar' ? 'السبب' : 'Reason' }}
                    </label>
                    <textarea name="reason" rows="4" class="form-control @error('reason') is-invalid @enderror" required>{{ old('reason') }}</textarea>
                    @error('reason')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">
                        {{ app()->getLocale() === 'ar' ? 'ملاحظات' : 'Notes' }}
                    </label>
                    <textarea name="notes" rows="2" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Leave Balance Info (if available) --}}
        <div class="card-merp-modern mb-4" style="background: linear-gradient(135deg, rgba(23, 162, 184, 0.05) 0%, rgba(37, 99, 235, 0.05) 100%);">
            <div class="d-flex align-items-start gap-3">
                <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #17a2b8 0%, #2563eb 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem;">
                    <i class="bi bi-info-circle"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="fw-bold mb-2" style="color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'رصيد الإجازات' : 'Leave Balance' }}</h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="text-center">
                                <h4 class="mb-0 fw-bold" style="color: #10b981;">21</h4>
                                <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'متبقي' : 'Remaining' }}</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <h4 class="mb-0 fw-bold" style="color: #f59e0b;">9</h4>
                                <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'مستخدم' : 'Used' }}</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <h4 class="mb-0 fw-bold" style="color: #6366f1;">30</h4>
                                <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'الإجمالي' : 'Total' }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="d-flex gap-3 justify-content-end">
            <a href="{{ route('modules.hr.leaves.requests') }}" class="btn btn-secondary px-4">
                <i class="bi bi-x-circle me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}
            </a>
            <button type="submit" class="btn btn-merp px-4">
                <i class="bi bi-check-circle me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'إرسال الطلب' : 'Submit Request' }}
            </button>
        </div>
    </form>
</div>

<style>
.required::after {
    content: " *";
    color: #ef4444;
}

.section-title-modern {
    color: #1e3a5f;
    font-weight: 800;
    font-size: 1.25rem;
    padding-bottom: 15px;
    border-bottom: 2px solid #f0f0f0;
}
</style>

<script>
// Calculate days automatically
document.addEventListener('DOMContentLoaded', function() {
    const startDate = document.querySelector('input[name="start_date"]');
    const endDate = document.querySelector('input[name="end_date"]');
    const daysInput = document.querySelector('input[name="days"]');

    function calculateDays() {
        if (startDate.value && endDate.value) {
            const start = new Date(startDate.value);
            const end = new Date(endDate.value);
            const diffTime = Math.abs(end - start);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
            daysInput.value = diffDays > 0 ? diffDays : 1;
        }
    }

    startDate.addEventListener('change', calculateDays);
    endDate.addEventListener('change', calculateDays);
});
</script>
@endsection




