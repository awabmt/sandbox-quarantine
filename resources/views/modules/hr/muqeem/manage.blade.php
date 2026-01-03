@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'إدارة مقيم' : 'Muqeem Management')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-gear me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'إدارة مقيم - جميع الطلبات' : 'Muqeem Management - All Requests' }}
        </h2>
        <a href="{{ route('modules.hr.muqeem.create') }}" class="btn" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none; font-weight: 600; padding: 10px 20px; border-radius: 8px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);">
            <i class="bi bi-plus-circle me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'إضافة طلب جديد' : 'Add New Request' }}
        </a>
    </div>

    {{-- Filters --}}
    <div class="card-merp-modern mb-4">
        <form method="GET" action="{{ route('modules.hr.muqeem.manage') }}">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'نوع الطلب' : 'Request Type' }}</label>
                    <select name="type" class="form-select">
                        <option value="all" {{ $type == 'all' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'الكل' : 'All' }}</option>
                        <option value="iqama_renewal" {{ $type == 'iqama_renewal' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'تجديد الإقامة' : 'Iqama Renewal' }}</option>
                        <option value="exit_reentry" {{ $type == 'exit_reentry' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'خروج وعودة' : 'Exit & Re-entry' }}</option>
                        <option value="final_exit" {{ $type == 'final_exit' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'خروج نهائي' : 'Final Exit' }}</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</label>
                    <select name="status" class="form-select">
                        <option value="all" {{ $status == 'all' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'الكل' : 'All' }}</option>
                        <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'قيد الانتظار' : 'Pending' }}</option>
                        <option value="submitted" {{ $status == 'submitted' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'تم الإرسال' : 'Submitted' }}</option>
                        <option value="approved" {{ $status == 'approved' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'معتمد' : 'Approved' }}</option>
                        <option value="rejected" {{ $status == 'rejected' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'مرفوض' : 'Rejected' }}</option>
                        <option value="completed" {{ $status == 'completed' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'مكتمل' : 'Completed' }}</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'الموظف' : 'Employee' }}</label>
                    <select name="employee_id" class="form-select">
                        <option value="all" {{ $employee_id == 'all' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'جميع الموظفين' : 'All Employees' }}</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}" {{ $employee_id == $emp->id ? 'selected' : '' }}>
                                {{ $emp->full_name }} - {{ $emp->employee_number }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn w-100" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; border: none; font-weight: 600; padding: 10px 20px; border-radius: 8px; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);">
                        <i class="bi bi-search me-2"></i>
                        {{ app()->getLocale() === 'ar' ? 'بحث' : 'Search' }}
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Muqeem Requests Table --}}
    <div class="card-merp-modern">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead style="background: linear-gradient(135deg, rgba(23, 162, 184, 0.1) 0%, rgba(37, 99, 235, 0.1) 100%);">
                    <tr>
                        <th style="font-weight: 800; color: #1e3a5f;">#</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الموظف' : 'Employee' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'نوع الطلب' : 'Request Type' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'رقم الإقامة' : 'Iqama Number' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'تاريخ الطلب' : 'Request Date' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'انتهاء الإقامة' : 'Iqama Expiry' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الإجراءات' : 'Actions' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($muqeem as $request)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle" style="width: 35px; height: 35px; font-size: 0.9rem;">
                                    {{ substr($request->employee->full_name ?? 'N', 0, 1) }}
                                </div>
                                <div>
                                    <strong>{{ $request->employee->full_name ?? 'N/A' }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $request->employee->employee_number ?? '' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            @php
                                $typeIcons = [
                                    'iqama_renewal' => ['bi-arrow-repeat', 'info'],
                                    'exit_reentry' => ['bi-arrow-left-right', 'success'],
                                    'final_exit' => ['bi-box-arrow-right', 'danger']
                                ];
                                $typeLabels = [
                                    'iqama_renewal' => app()->getLocale() === 'ar' ? 'تجديد الإقامة' : 'Iqama Renewal',
                                    'exit_reentry' => app()->getLocale() === 'ar' ? 'خروج وعودة' : 'Exit & Re-entry',
                                    'final_exit' => app()->getLocale() === 'ar' ? 'خروج نهائي' : 'Final Exit'
                                ];
                                $icon = $typeIcons[$request->type][0] ?? 'bi-file';
                                $color = $typeIcons[$request->type][1] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $color }}">
                                <i class="bi {{ $icon }} me-1"></i>
                                {{ $typeLabels[$request->type] ?? $request->type }}
                            </span>
                        </td>
                        <td><code>{{ $request->iqama_number }}</code></td>
                        <td>{{ $request->request_date->format('Y-m-d') }}</td>
                        <td>
                            @if($request->iqama_expiry_date)
                                {{ $request->iqama_expiry_date->format('Y-m-d') }}
                                @if($request->iqama_expiry_date->isPast())
                                    <span class="badge bg-danger ms-2">{{ app()->getLocale() === 'ar' ? 'منتهية' : 'Expired' }}</span>
                                @elseif($request->iqama_expiry_date->diffInDays(now()) <= 30)
                                    <span class="badge bg-warning ms-2">{{ app()->getLocale() === 'ar' ? 'قريب' : 'Soon' }}</span>
                                @endif
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @php
                                $statusColors = [
                                    'pending' => 'warning',
                                    'submitted' => 'info',
                                    'approved' => 'success',
                                    'rejected' => 'danger',
                                    'completed' => 'primary'
                                ];
                                $statusLabels = [
                                    'pending' => app()->getLocale() === 'ar' ? 'قيد الانتظار' : 'Pending',
                                    'submitted' => app()->getLocale() === 'ar' ? 'تم الإرسال' : 'Submitted',
                                    'approved' => app()->getLocale() === 'ar' ? 'معتمد' : 'Approved',
                                    'rejected' => app()->getLocale() === 'ar' ? 'مرفوض' : 'Rejected',
                                    'completed' => app()->getLocale() === 'ar' ? 'مكتمل' : 'Completed'
                                ];
                            @endphp
                            <span class="badge bg-{{ $statusColors[$request->status] ?? 'secondary' }}">
                                {{ $statusLabels[$request->status] ?? $request->status }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('modules.hr.muqeem.edit', $request->id) }}" class="btn btn-outline-primary" title="{{ app()->getLocale() === 'ar' ? 'تعديل' : 'Edit' }}">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($request->status === 'pending')
                                    <form action="{{ route('modules.hr.muqeem.submit', $request->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-info" title="{{ app()->getLocale() === 'ar' ? 'إرسال' : 'Submit' }}" onclick="return confirm('{{ app()->getLocale() === 'ar' ? 'هل أنت متأكد من إرسال هذا الطلب؟' : 'Are you sure you want to submit this request?' }}')">
                                            <i class="bi bi-send"></i>
                                        </button>
                                    </form>
                                @endif
                                @if($request->status === 'submitted')
                                    <form action="{{ route('modules.hr.muqeem.approve', $request->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-success" title="{{ app()->getLocale() === 'ar' ? 'موافقة' : 'Approve' }}">
                                            <i class="bi bi-check-circle"></i>
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-outline-danger" title="{{ app()->getLocale() === 'ar' ? 'رفض' : 'Reject' }}" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $request->id }}">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                @endif
                                @if($request->status === 'approved')
                                    <form action="{{ route('modules.hr.muqeem.complete', $request->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-primary" title="{{ app()->getLocale() === 'ar' ? 'إكمال' : 'Complete' }}" onclick="return confirm('{{ app()->getLocale() === 'ar' ? 'هل أنت متأكد من إكمال هذا الطلب؟' : 'Are you sure you want to complete this request?' }}')">
                                            <i class="bi bi-check2-all"></i>
                                        </button>
                                    </form>
                                @endif
                                <form action="{{ route('modules.hr.muqeem.destroy', $request->id) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ app()->getLocale() === 'ar' ? 'هل أنت متأكد من حذف هذا الطلب؟' : 'Are you sure you want to delete this request?' }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="{{ app()->getLocale() === 'ar' ? 'حذف' : 'Delete' }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    
                    {{-- Reject Modal --}}
                    <div class="modal fade" id="rejectModal{{ $request->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="{{ route('modules.hr.muqeem.reject', $request->id) }}" method="POST">
                                    @csrf
                                    <div class="modal-header">
                                        <h5 class="modal-title">{{ app()->getLocale() === 'ar' ? 'رفض الطلب' : 'Reject Request' }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'سبب الرفض' : 'Rejection Reason' }} <span class="text-danger">*</span></label>
                                            <textarea name="rejection_reason" class="form-control" rows="3" required></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}</button>
                                        <button type="submit" class="btn" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; border: none; font-weight: 600;">
                                            {{ app()->getLocale() === 'ar' ? 'رفض' : 'Reject' }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                            <p class="text-muted mt-3">{{ app()->getLocale() === 'ar' ? 'لا توجد طلبات' : 'No requests found' }}</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $muqeem->links() }}
        </div>
    </div>
</div>
@endsection

