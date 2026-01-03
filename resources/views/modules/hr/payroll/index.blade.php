@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'إدارة الرواتب' : 'Payroll Management')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-cash-stack me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'إدارة الرواتب' : 'Payroll Management' }}
        </h2>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex gap-2">
                <select name="month" class="form-select" style="width: 150px;" onchange="this.form.submit()">
                    @for($i = 1; $i <= 12; $i++)
                    <option value="{{ $i }}" {{ $month == $i ? 'selected' : '' }}>
                        {{ app()->getLocale() === 'ar' ? \Carbon\Carbon::create(null, $i, 1)->locale('ar')->translatedFormat('F') : \Carbon\Carbon::create(null, $i, 1)->format('F') }}
                    </option>
                    @endfor
                </select>
                <select name="year" class="form-select" style="width: 100px;" onchange="this.form.submit()">
                    @for($y = now()->year; $y >= now()->year - 5; $y--)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </form>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card-merp-modern" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(5, 150, 105, 0.1) 100%); border-left: 4px solid #10b981;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted d-block mb-1">{{ app()->getLocale() === 'ar' ? 'إجمالي الرواتب' : 'Total Payroll' }}</small>
                        <h4 class="mb-0" style="color: #10b981; font-weight: 800;">
                            SAR {{ number_format($payrolls->sum('gross_salary') ?? 0, 2) }}
                        </h4>
                    </div>
                    <i class="bi bi-cash-coin" style="font-size: 2.5rem; color: rgba(16, 185, 129, 0.3);"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-merp-modern" style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(37, 99, 235, 0.1) 100%); border-left: 4px solid #3b82f6;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted d-block mb-1">{{ app()->getLocale() === 'ar' ? 'إجمالي الخصومات' : 'Total Deductions' }}</small>
                        <h4 class="mb-0" style="color: #3b82f6; font-weight: 800;">
                            SAR {{ number_format($payrolls->sum('total_deductions') ?? 0, 2) }}
                        </h4>
                    </div>
                    <i class="bi bi-dash-circle" style="font-size: 2.5rem; color: rgba(59, 130, 246, 0.3);"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-merp-modern" style="background: linear-gradient(135deg, rgba(139, 92, 246, 0.1) 0%, rgba(124, 58, 237, 0.1) 100%); border-left: 4px solid #8b5cf6;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted d-block mb-1">{{ app()->getLocale() === 'ar' ? 'صافي الرواتب' : 'Net Payroll' }}</small>
                        <h4 class="mb-0" style="color: #8b5cf6; font-weight: 800;">
                            SAR {{ number_format($payrolls->sum('net_salary') ?? 0, 2) }}
                        </h4>
                    </div>
                    <i class="bi bi-wallet2" style="font-size: 2.5rem; color: rgba(139, 92, 246, 0.3);"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-merp-modern" style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.1) 0%, rgba(217, 119, 6, 0.1) 100%); border-left: 4px solid #f59e0b;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted d-block mb-1">{{ app()->getLocale() === 'ar' ? 'عدد الموظفين' : 'Employees Count' }}</small>
                        <h4 class="mb-0" style="color: #f59e0b; font-weight: 800;">
                            {{ $payrolls->count() }}
                        </h4>
                    </div>
                    <i class="bi bi-people" style="font-size: 2.5rem; color: rgba(245, 158, 11, 0.3);"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Payroll Table --}}
    <div class="card-merp-modern">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead style="background: linear-gradient(135deg, rgba(23, 162, 184, 0.1) 0%, rgba(37, 99, 235, 0.1) 100%);">
                    <tr>
                        <th style="font-weight: 800; color: #1e3a5f;">#</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الموظف' : 'Employee' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الأجر الأساسي' : 'Basic Salary' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'البدلات' : 'Allowances' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'إجمالي الدخل' : 'Gross Salary' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الخصومات' : 'Deductions' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'صافي الراتب' : 'Net Salary' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الإجراءات' : 'Actions' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payrolls as $payroll)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle" style="width: 35px; height: 35px; font-size: 0.9rem;">
                                    {{ substr($payroll->employee->full_name ?? 'N', 0, 1) }}
                                </div>
                                <div>
                                    <strong>{{ $payroll->employee->full_name ?? 'N/A' }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $payroll->employee->employee_number ?? '' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <strong style="color: #17a2b8;">SAR {{ number_format($payroll->basic_salary ?? 0, 2) }}</strong>
                        </td>
                        <td>
                            @php
                                $totalAllowances = ($payroll->housing_allowance ?? 0) + 
                                                  ($payroll->transport_allowance ?? 0) + 
                                                  ($payroll->food_allowance ?? 0) + 
                                                  ($payroll->other_allowances ?? 0) + 
                                                  ($payroll->overtime_amount ?? 0) + 
                                                  ($payroll->bonus ?? 0) + 
                                                  ($payroll->commission ?? 0);
                            @endphp
                            <strong>SAR {{ number_format($totalAllowances, 2) }}</strong>
                        </td>
                        <td>
                            <strong style="color: #10b981;">SAR {{ number_format($payroll->gross_salary ?? 0, 2) }}</strong>
                        </td>
                        <td>
                            <strong class="text-danger">SAR {{ number_format($payroll->total_deductions ?? 0, 2) }}</strong>
                        </td>
                        <td>
                            <strong style="color: #8b5cf6; font-size: 1.1rem;">SAR {{ number_format($payroll->net_salary ?? 0, 2) }}</strong>
                        </td>
                        <td>
                            @php
                                $statusColors = [
                                    'calculated' => 'info',
                                    'approved' => 'success',
                                    'paid' => 'primary',
                                    'cancelled' => 'danger'
                                ];
                                $statusLabels = [
                                    'calculated' => app()->getLocale() === 'ar' ? 'محسوب' : 'Calculated',
                                    'approved' => app()->getLocale() === 'ar' ? 'معتمد' : 'Approved',
                                    'paid' => app()->getLocale() === 'ar' ? 'مدفوع' : 'Paid',
                                    'cancelled' => app()->getLocale() === 'ar' ? 'ملغي' : 'Cancelled'
                                ];
                            @endphp
                            <span class="badge bg-{{ $statusColors[$payroll->status] ?? 'secondary' }}">
                                {{ $statusLabels[$payroll->status] ?? $payroll->status }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-primary" title="{{ app()->getLocale() === 'ar' ? 'عرض التفاصيل' : 'View Details' }}" data-bs-toggle="modal" data-bs-target="#detailsModal{{ $payroll->id }}">
                                    <i class="bi bi-eye"></i>
                                </button>
                                @if($payroll->status === 'calculated')
                                    <form action="{{ route('modules.hr.payroll.approve', $payroll->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-success" title="{{ app()->getLocale() === 'ar' ? 'موافقة' : 'Approve' }}" onclick="return confirm('{{ app()->getLocale() === 'ar' ? 'هل أنت متأكد من الموافقة على هذا الراتب؟' : 'Are you sure you want to approve this payroll?' }}')">
                                            <i class="bi bi-check-circle"></i>
                                        </button>
                                    </form>
                                @endif
                                @if($payroll->status === 'approved')
                                    <button type="button" class="btn btn-outline-primary" title="{{ app()->getLocale() === 'ar' ? 'دفع' : 'Pay' }}" data-bs-toggle="modal" data-bs-target="#payModal{{ $payroll->id }}">
                                        <i class="bi bi-cash"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>

                    {{-- Details Modal --}}
                    <div class="modal fade" id="detailsModal{{ $payroll->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">{{ app()->getLocale() === 'ar' ? 'تفاصيل الراتب' : 'Payroll Details' }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <strong>{{ app()->getLocale() === 'ar' ? 'الموظف:' : 'Employee:' }}</strong>
                                            <p>{{ $payroll->employee->full_name ?? 'N/A' }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <strong>{{ app()->getLocale() === 'ar' ? 'الشهر:' : 'Month:' }}</strong>
                                            <p>{{ \Carbon\Carbon::create($payroll->year, $payroll->month, 1)->locale(app()->getLocale())->translatedFormat('F Y') }}</p>
                                        </div>
                                        
                                        <div class="col-12">
                                            <hr>
                                            <h6 class="text-success">{{ app()->getLocale() === 'ar' ? 'الإيرادات' : 'Income' }}</h6>
                                        </div>
                                        <div class="col-md-4">
                                            <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'الأجر الأساسي' : 'Basic Salary' }}</small>
                                            <p class="mb-0"><strong>SAR {{ number_format($payroll->basic_salary ?? 0, 2) }}</strong></p>
                                        </div>
                                        <div class="col-md-4">
                                            <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'بدل السكن' : 'Housing Allowance' }}</small>
                                            <p class="mb-0"><strong>SAR {{ number_format($payroll->housing_allowance ?? 0, 2) }}</strong></p>
                                        </div>
                                        <div class="col-md-4">
                                            <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'بدل المواصلات' : 'Transport Allowance' }}</small>
                                            <p class="mb-0"><strong>SAR {{ number_format($payroll->transport_allowance ?? 0, 2) }}</strong></p>
                                        </div>
                                        <div class="col-md-4">
                                            <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'بدل الطعام' : 'Food Allowance' }}</small>
                                            <p class="mb-0"><strong>SAR {{ number_format($payroll->food_allowance ?? 0, 2) }}</strong></p>
                                        </div>
                                        <div class="col-md-4">
                                            <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'بدلات أخرى' : 'Other Allowances' }}</small>
                                            <p class="mb-0"><strong>SAR {{ number_format($payroll->other_allowances ?? 0, 2) }}</strong></p>
                                        </div>
                                        <div class="col-md-4">
                                            <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'ساعات إضافية' : 'Overtime' }}</small>
                                            <p class="mb-0"><strong>SAR {{ number_format($payroll->overtime_amount ?? 0, 2) }}</strong></p>
                                        </div>
                                        <div class="col-md-4">
                                            <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'مكافأة' : 'Bonus' }}</small>
                                            <p class="mb-0"><strong>SAR {{ number_format($payroll->bonus ?? 0, 2) }}</strong></p>
                                        </div>
                                        <div class="col-md-4">
                                            <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'عمولة' : 'Commission' }}</small>
                                            <p class="mb-0"><strong>SAR {{ number_format($payroll->commission ?? 0, 2) }}</strong></p>
                                        </div>
                                        <div class="col-md-4">
                                            <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'إجمالي الدخل' : 'Gross Salary' }}</small>
                                            <p class="mb-0"><strong class="text-success">SAR {{ number_format($payroll->gross_salary ?? 0, 2) }}</strong></p>
                                        </div>

                                        <div class="col-12">
                                            <hr>
                                            <h6 class="text-danger">{{ app()->getLocale() === 'ar' ? 'الخصومات' : 'Deductions' }}</h6>
                                        </div>
                                        <div class="col-md-4">
                                            <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'GOSI موظف' : 'GOSI Employee' }}</small>
                                            <p class="mb-0"><strong>SAR {{ number_format($payroll->gosi_employee ?? 0, 2) }}</strong></p>
                                        </div>
                                        <div class="col-md-4">
                                            <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'خصم التأخير' : 'Late Deduction' }}</small>
                                            <p class="mb-0"><strong>SAR {{ number_format($payroll->late_deduction ?? 0, 2) }}</strong></p>
                                        </div>
                                        <div class="col-md-4">
                                            <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'خصم الغياب' : 'Absence Deduction' }}</small>
                                            <p class="mb-0"><strong>SAR {{ number_format($payroll->absence_deduction ?? 0, 2) }}</strong></p>
                                        </div>
                                        <div class="col-md-4">
                                            <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'خصم القرض' : 'Loan Deduction' }}</small>
                                            <p class="mb-0"><strong>SAR {{ number_format($payroll->loan_deduction ?? 0, 2) }}</strong></p>
                                        </div>
                                        <div class="col-md-4">
                                            <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'خصومات أخرى' : 'Other Deductions' }}</small>
                                            <p class="mb-0"><strong>SAR {{ number_format($payroll->other_deductions ?? 0, 2) }}</strong></p>
                                        </div>
                                        <div class="col-md-4">
                                            <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'إجمالي الخصومات' : 'Total Deductions' }}</small>
                                            <p class="mb-0"><strong class="text-danger">SAR {{ number_format($payroll->total_deductions ?? 0, 2) }}</strong></p>
                                        </div>

                                        <div class="col-12">
                                            <hr>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <h6 class="mb-0">{{ app()->getLocale() === 'ar' ? 'صافي الراتب' : 'Net Salary' }}</h6>
                                                <h4 class="mb-0" style="color: #8b5cf6; font-weight: 800;">SAR {{ number_format($payroll->net_salary ?? 0, 2) }}</h4>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <hr>
                                            <h6>{{ app()->getLocale() === 'ar' ? 'معلومات الحضور' : 'Attendance Info' }}</h6>
                                        </div>
                                        <div class="col-md-3">
                                            <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'أيام العمل' : 'Working Days' }}</small>
                                            <p class="mb-0"><strong>{{ $payroll->working_days ?? 0 }}</strong></p>
                                        </div>
                                        <div class="col-md-3">
                                            <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'أيام الحضور' : 'Present Days' }}</small>
                                            <p class="mb-0"><strong class="text-success">{{ $payroll->present_days ?? 0 }}</strong></p>
                                        </div>
                                        <div class="col-md-3">
                                            <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'أيام الغياب' : 'Absent Days' }}</small>
                                            <p class="mb-0"><strong class="text-danger">{{ $payroll->absent_days ?? 0 }}</strong></p>
                                        </div>
                                        <div class="col-md-3">
                                            <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'أيام الإجازة' : 'Leave Days' }}</small>
                                            <p class="mb-0"><strong class="text-info">{{ $payroll->leave_days ?? 0 }}</strong></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ app()->getLocale() === 'ar' ? 'إغلاق' : 'Close' }}</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Pay Modal --}}
                    <div class="modal fade" id="payModal{{ $payroll->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="{{ route('modules.hr.payroll.pay', $payroll->id) }}" method="POST">
                                    @csrf
                                    <div class="modal-header">
                                        <h5 class="modal-title">{{ app()->getLocale() === 'ar' ? 'تسجيل الدفع' : 'Record Payment' }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'طريقة الدفع' : 'Payment Method' }} <span class="text-danger">*</span></label>
                                            <select name="payment_method" class="form-select" required>
                                                <option value="bank_transfer">{{ app()->getLocale() === 'ar' ? 'تحويل بنكي' : 'Bank Transfer' }}</option>
                                                <option value="cash">{{ app()->getLocale() === 'ar' ? 'نقدي' : 'Cash' }}</option>
                                                <option value="check">{{ app()->getLocale() === 'ar' ? 'شيك' : 'Check' }}</option>
                                                <option value="other">{{ app()->getLocale() === 'ar' ? 'أخرى' : 'Other' }}</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'رقم المرجع' : 'Reference Number' }}</label>
                                            <input type="text" name="payment_reference" class="form-control" placeholder="{{ app()->getLocale() === 'ar' ? 'رقم المرجع (اختياري)' : 'Reference Number (Optional)' }}">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'ملاحظات' : 'Notes' }}</label>
                                            <textarea name="notes" class="form-control" rows="3" placeholder="{{ app()->getLocale() === 'ar' ? 'ملاحظات إضافية (اختياري)' : 'Additional Notes (Optional)' }}"></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}</button>
                                        <button type="submit" class="btn" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none; font-weight: 600;">
                                            {{ app()->getLocale() === 'ar' ? 'تسجيل الدفع' : 'Record Payment' }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                            <p class="text-muted mt-3">{{ app()->getLocale() === 'ar' ? 'لا توجد رواتب لهذا الشهر' : 'No payroll records found for this month' }}</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

