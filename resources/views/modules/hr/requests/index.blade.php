@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'الطلبات' : 'Requests')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-inbox me-2"></i>
            @if($employee)
                {{ app()->getLocale() === 'ar' ? 'طلباتي' : 'My Requests' }}
            @else
                {{ app()->getLocale() === 'ar' ? 'الطلبات المعلقة' : 'Pending Requests' }}
            @endif
        </h2>
        @if($employee)
            <div class="btn-group gap-2">
                <a href="{{ route('modules.hr.leaves.create') }}" class="btn" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none; font-weight: 600; padding: 10px 20px; border-radius: 8px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3); transition: all 0.3s;">
                    <i class="bi bi-plus-circle me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'طلب إجازة' : 'Request Leave' }}
                </a>
                <a href="{{ route('modules.hr.muqeem.create') }}" class="btn" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; border: none; font-weight: 600; padding: 10px 20px; border-radius: 8px; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3); transition: all 0.3s;">
                    <i class="bi bi-passport me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'طلب مقيم' : 'Muqeem Request' }}
                </a>
            </div>
        @endif
    </div>

    {{-- Tabs --}}
    <ul class="nav nav-tabs mb-4" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="leaves-tab" data-bs-toggle="tab" data-bs-target="#leaves" type="button" role="tab">
                <i class="bi bi-calendar-event me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'طلبات الإجازات' : 'Leave Requests' }}
                @if($leaves->count() > 0)
                    <span class="badge bg-danger ms-2">{{ $leaves->count() }}</span>
                @endif
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="muqeem-tab" data-bs-toggle="tab" data-bs-target="#muqeem" type="button" role="tab">
                <i class="bi bi-passport me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'طلبات مقيم' : 'Muqeem Requests' }}
                @if($muqeemRequests->count() > 0)
                    <span class="badge bg-danger ms-2">{{ $muqeemRequests->count() }}</span>
                @endif
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="hr-requests-tab" data-bs-toggle="tab" data-bs-target="#hr-requests" type="button" role="tab">
                <i class="bi bi-card-list me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'طلبات عامة (من التطبيق)' : 'General Requests (App)' }}
                @if(isset($hrRequests) && $hrRequests->count() > 0)
                    <span class="badge bg-danger ms-2">{{ $hrRequests->count() }}</span>
                @endif
            </button>
        </li>
    </ul>

    <div class="tab-content">
        {{-- Leave Requests Tab --}}
        <div class="tab-pane fade show active" id="leaves" role="tabpanel">
            <div class="row g-4">
                @forelse($leaves as $leave)
                <div class="col-md-6 col-lg-4">
                    <div class="card-merp-modern">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-circle" style="width: 50px; height: 50px;">
                                    {{ substr($leave->employee->full_name ?? 'N', 0, 1) }}
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold" style="color: #1e3a5f;">{{ $leave->employee->full_name ?? 'N/A' }}</h6>
                                    <small class="text-muted">{{ $leave->employee->employee_number ?? '' }}</small>
                                </div>
                            </div>
                            @php
                                $statusColors = [
                                    'pending' => 'warning', 'قيد_المراجعة' => 'warning',
                                    'approved' => 'success', 'موافق' => 'success',
                                    'rejected' => 'danger', 'مرفوض' => 'danger',
                                ];
                                $statusLabels = [
                                    'pending' => app()->getLocale() === 'ar' ? 'معلق' : 'Pending',
                                    'قيد_المراجعة' => app()->getLocale() === 'ar' ? 'معلق' : 'Pending',
                                    'approved' => app()->getLocale() === 'ar' ? 'معتمد' : 'Approved',
                                    'موافق' => app()->getLocale() === 'ar' ? 'معتمد' : 'Approved',
                                    'rejected' => app()->getLocale() === 'ar' ? 'مرفوض' : 'Rejected',
                                    'مرفوض' => app()->getLocale() === 'ar' ? 'مرفوض' : 'Rejected',
                                ];
                            @endphp
                            <span class="badge bg-{{ $statusColors[$leave->status] ?? 'secondary' }}">
                                {{ $statusLabels[$leave->status] ?? $leave->status }}
                            </span>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">{{ app()->getLocale() === 'ar' ? 'نوع الإجازة' : 'Leave Type' }}</small>
                            <strong>{{ app()->getLocale() === 'ar' 
                                ? (($leave->leave_type ?? $leave->type) === 'annual' ? 'سنوية' : (($leave->leave_type ?? $leave->type) === 'sick' ? 'مرضية' : (($leave->leave_type ?? $leave->type) === 'emergency' ? 'طارئة' : $leave->leave_type ?? $leave->type ?? '')))
                                : ucfirst($leave->leave_type ?? $leave->type ?? '') }}</strong>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <small class="text-muted d-block">{{ app()->getLocale() === 'ar' ? 'من تاريخ' : 'From' }}</small>
                                <strong>{{ $leave->start_date ? \Carbon\Carbon::parse($leave->start_date)->format('Y-m-d') : 'N/A' }}</strong>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block">{{ app()->getLocale() === 'ar' ? 'إلى تاريخ' : 'To' }}</small>
                                <strong>{{ $leave->end_date ? \Carbon\Carbon::parse($leave->end_date)->format('Y-m-d') : 'N/A' }}</strong>
                            </div>
                        </div>

                        @if($leave->reason)
                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">{{ app()->getLocale() === 'ar' ? 'السبب' : 'Reason' }}</small>
                            <p class="mb-0 small">{{ \Illuminate\Support\Str::limit($leave->reason, 100) }}</p>
                        </div>
                        @endif

                        @if($isHRManager && $leave->status === 'pending')
                        <div class="d-flex gap-2">
                            <form action="{{ route('modules.hr.leaves.approve', $leave->id) }}" method="POST" class="flex-grow-1">
                                @csrf
                                <button type="submit" class="btn btn-sm w-100" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none; font-weight: 600; box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);">
                                    <i class="bi bi-check-circle me-1"></i>
                                    {{ app()->getLocale() === 'ar' ? 'موافقة' : 'Approve' }}
                                </button>
                            </form>
                            <button type="button" class="btn btn-sm flex-grow-1" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; border: none; font-weight: 600; box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $leave->id }}">
                                <i class="bi bi-x-circle me-1"></i>
                                {{ app()->getLocale() === 'ar' ? 'رفض' : 'Reject' }}
                            </button>
                        </div>
                        @endif
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="card-merp-modern text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 4rem; color: #94a3b8;"></i>
                        <p class="mt-3 text-muted fw-bold">
                            {{ app()->getLocale() === 'ar' ? 'لا توجد طلبات إجازة' : 'No leave requests found' }}
                        </p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>

        {{-- Muqeem Requests Tab --}}
        <div class="tab-pane fade" id="muqeem" role="tabpanel">
            <div class="row g-4">
                @forelse($muqeemRequests as $request)
                <div class="col-md-6 col-lg-4">
                    <div class="card-merp-modern">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-circle" style="width: 50px; height: 50px;">
                                    {{ substr($request->employee->full_name ?? 'N', 0, 1) }}
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold" style="color: #1e3a5f;">{{ $request->employee->full_name ?? 'N/A' }}</h6>
                                    <small class="text-muted">{{ $request->employee->employee_number ?? '' }}</small>
                                </div>
                            </div>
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
                                $typeLabels = [
                                    'iqama_renewal' => app()->getLocale() === 'ar' ? 'تجديد الإقامة' : 'Iqama Renewal',
                                    'exit_reentry' => app()->getLocale() === 'ar' ? 'خروج وعودة' : 'Exit & Re-entry',
                                    'final_exit' => app()->getLocale() === 'ar' ? 'خروج نهائي' : 'Final Exit'
                                ];
                            @endphp
                            <span class="badge bg-{{ $statusColors[$request->status] ?? 'secondary' }}">
                                {{ $statusLabels[$request->status] ?? $request->status }}
                            </span>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">{{ app()->getLocale() === 'ar' ? 'نوع الطلب' : 'Request Type' }}</small>
                            <strong>{{ $typeLabels[$request->type] ?? $request->type }}</strong>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">{{ app()->getLocale() === 'ar' ? 'رقم الإقامة' : 'Iqama Number' }}</small>
                            <code>{{ $request->iqama_number }}</code>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">{{ app()->getLocale() === 'ar' ? 'تاريخ الطلب' : 'Request Date' }}</small>
                            <strong>{{ $request->request_date->format('Y-m-d') }}</strong>
                        </div>

                        @if($isHRManager && $request->status === 'pending')
                        <div class="d-flex gap-2">
                            <form action="{{ route('modules.hr.muqeem.approve', $request->id) }}" method="POST" class="flex-grow-1">
                                @csrf
                                <button type="submit" class="btn btn-sm w-100" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none; font-weight: 600; box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);">
                                    <i class="bi bi-check-circle me-1"></i>
                                    {{ app()->getLocale() === 'ar' ? 'موافقة' : 'Approve' }}
                                </button>
                            </form>
                            <button type="button" class="btn btn-sm flex-grow-1" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; border: none; font-weight: 600; box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);" data-bs-toggle="modal" data-bs-target="#rejectMuqeemModal{{ $request->id }}">
                                <i class="bi bi-x-circle me-1"></i>
                                {{ app()->getLocale() === 'ar' ? 'رفض' : 'Reject' }}
                            </button>
                        </div>
                        @elseif($employee && $request->status === 'pending')
                        <div class="d-flex gap-2">
                            <a href="{{ route('modules.hr.muqeem.edit', $request->id) }}" class="btn btn-sm flex-grow-1" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; border: none; font-weight: 600; box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);">
                                <i class="bi bi-eye me-1"></i>
                                {{ app()->getLocale() === 'ar' ? 'عرض' : 'View' }}
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="card-merp-modern text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 4rem; color: #94a3b8;"></i>
                        <p class="mt-3 text-muted fw-bold">
                            {{ app()->getLocale() === 'ar' ? 'لا توجد طلبات مقيم' : 'No muqeem requests found' }}
                        </p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>

        {{-- General HR Requests Tab (from mobile app) --}}
        <div class="tab-pane fade" id="hr-requests" role="tabpanel">
            <div class="row g-4">
                @php
                    $hrRequestTypeLabels = [
                        'permission' => app()->getLocale() === 'ar' ? 'تصريح' : 'Permission',
                        'remote_work' => app()->getLocale() === 'ar' ? 'عمل عن بُعد' : 'Remote Work',
                        'overtime' => app()->getLocale() === 'ar' ? 'إضافي' : 'Overtime',
                        'transfer' => app()->getLocale() === 'ar' ? 'نقل' : 'Transfer',
                        'other' => app()->getLocale() === 'ar' ? 'أخرى' : 'Other',
                    ];
                @endphp
                @forelse(isset($hrRequests) ? $hrRequests : [] as $hrReq)
                <div class="col-md-6 col-lg-4">
                    <div class="card-merp-modern">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-circle" style="width: 50px; height: 50px;">
                                    {{ substr($hrReq->employee->full_name ?? 'N', 0, 1) }}
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold" style="color: #1e3a5f;">{{ $hrReq->employee->full_name ?? 'N/A' }}</h6>
                                    <small class="text-muted">{{ $hrReq->employee->employee_number ?? '' }}</small>
                                </div>
                            </div>
                            @php
                                $statusColors = [
                                    'pending' => 'warning',
                                    'approved' => 'success',
                                    'rejected' => 'danger'
                                ];
                                $statusLabels = [
                                    'pending' => app()->getLocale() === 'ar' ? 'معلق' : 'Pending',
                                    'approved' => app()->getLocale() === 'ar' ? 'معتمد' : 'Approved',
                                    'rejected' => app()->getLocale() === 'ar' ? 'مرفوض' : 'Rejected'
                                ];
                            @endphp
                            <span class="badge bg-{{ $statusColors[$hrReq->status] ?? 'secondary' }}">
                                {{ $statusLabels[$hrReq->status] ?? $hrReq->status }}
                            </span>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">{{ app()->getLocale() === 'ar' ? 'نوع الطلب' : 'Request Type' }}</small>
                            <strong>{{ $hrRequestTypeLabels[$hrReq->request_type] ?? $hrReq->request_type }}</strong>
                        </div>

                        @if($hrReq->title)
                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">{{ app()->getLocale() === 'ar' ? 'العنوان' : 'Title' }}</small>
                            <strong>{{ \Illuminate\Support\Str::limit($hrReq->title, 60) }}</strong>
                        </div>
                        @endif

                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">{{ app()->getLocale() === 'ar' ? 'التفاصيل' : 'Details' }}</small>
                            <p class="mb-0 small">{{ \Illuminate\Support\Str::limit($hrReq->body, 120) }}</p>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">{{ app()->getLocale() === 'ar' ? 'تاريخ الطلب' : 'Request Date' }}</small>
                            <strong>{{ $hrReq->created_at ? $hrReq->created_at->format('Y-m-d H:i') : 'N/A' }}</strong>
                        </div>

                        @if($isHRManager && $hrReq->status === 'pending')
                        <div class="d-flex gap-2">
                            <form action="{{ route('modules.hr.requests.approve', $hrReq->id) }}" method="POST" class="flex-grow-1">
                                @csrf
                                <button type="submit" class="btn btn-sm w-100" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none; font-weight: 600; box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);">
                                    <i class="bi bi-check-circle me-1"></i>
                                    {{ app()->getLocale() === 'ar' ? 'موافقة' : 'Approve' }}
                                </button>
                            </form>
                            <button type="button" class="btn btn-sm flex-grow-1" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; border: none; font-weight: 600; box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);" data-bs-toggle="modal" data-bs-target="#rejectHrRequestModal{{ $hrReq->id }}">
                                <i class="bi bi-x-circle me-1"></i>
                                {{ app()->getLocale() === 'ar' ? 'رفض' : 'Reject' }}
                            </button>
                        </div>
                        @endif
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="card-merp-modern text-center py-5">
                        <i class="bi bi-phone" style="font-size: 4rem; color: #94a3b8;"></i>
                        <p class="mt-3 text-muted fw-bold">
                            {{ app()->getLocale() === 'ar' ? 'لا توجد طلبات عامة من التطبيق' : 'No general requests from the app' }}
                        </p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Reject Leave Modals --}}
    @foreach($leaves as $leave)
        @if($isHRManager && $leave->status === 'pending')
        <div class="modal fade" id="rejectModal{{ $leave->id }}" tabindex="-1" aria-labelledby="rejectModalLabel{{ $leave->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="rejectModalLabel{{ $leave->id }}">
                            {{ app()->getLocale() === 'ar' ? 'رفض طلب الإجازة' : 'Reject Leave Request' }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('modules.hr.leaves.reject', $leave->id) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="rejection_reason{{ $leave->id }}" class="form-label required">
                                    {{ app()->getLocale() === 'ar' ? 'سبب الرفض' : 'Rejection Reason' }}
                                </label>
                                <textarea name="rejection_reason" id="rejection_reason{{ $leave->id }}" 
                                          class="form-control" rows="4" required 
                                          placeholder="{{ app()->getLocale() === 'ar' ? 'أدخل سبب رفض الطلب...' : 'Enter rejection reason...' }}"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                {{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}
                            </button>
                            <button type="submit" class="btn" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; border: none; font-weight: 600;">
                                {{ app()->getLocale() === 'ar' ? 'رفض الطلب' : 'Reject Request' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif
    @endforeach

    {{-- Reject Muqeem Modals --}}
    @foreach($muqeemRequests as $request)
        @if($isHRManager && $request->status === 'pending')
        <div class="modal fade" id="rejectMuqeemModal{{ $request->id }}" tabindex="-1" aria-labelledby="rejectMuqeemModalLabel{{ $request->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="rejectMuqeemModalLabel{{ $request->id }}">
                            {{ app()->getLocale() === 'ar' ? 'رفض طلب مقيم' : 'Reject Muqeem Request' }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('modules.hr.muqeem.reject', $request->id) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="rejection_reason_muqeem{{ $request->id }}" class="form-label required">
                                    {{ app()->getLocale() === 'ar' ? 'سبب الرفض' : 'Rejection Reason' }}
                                </label>
                                <textarea name="rejection_reason" id="rejection_reason_muqeem{{ $request->id }}" 
                                          class="form-control" rows="4" required 
                                          placeholder="{{ app()->getLocale() === 'ar' ? 'أدخل سبب رفض الطلب...' : 'Enter rejection reason...' }}"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                {{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}
                            </button>
                            <button type="submit" class="btn" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; border: none; font-weight: 600;">
                                {{ app()->getLocale() === 'ar' ? 'رفض الطلب' : 'Reject Request' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif
    @endforeach

    {{-- Reject HrRequest (General) Modals --}}
    @if(isset($hrRequests))
    @foreach($hrRequests as $hrReq)
        @if($isHRManager && $hrReq->status === 'pending')
        <div class="modal fade" id="rejectHrRequestModal{{ $hrReq->id }}" tabindex="-1" aria-labelledby="rejectHrRequestModalLabel{{ $hrReq->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="rejectHrRequestModalLabel{{ $hrReq->id }}">
                            {{ app()->getLocale() === 'ar' ? 'رفض الطلب العام' : 'Reject General Request' }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('modules.hr.requests.reject', $hrReq->id) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="rejection_reason_hr{{ $hrReq->id }}" class="form-label required">
                                    {{ app()->getLocale() === 'ar' ? 'سبب الرفض' : 'Rejection Reason' }}
                                </label>
                                <textarea name="rejection_reason" id="rejection_reason_hr{{ $hrReq->id }}"
                                          class="form-control" rows="4" required
                                          placeholder="{{ app()->getLocale() === 'ar' ? 'أدخل سبب رفض الطلب...' : 'Enter rejection reason...' }}"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                {{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}
                            </button>
                            <button type="submit" class="btn" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; border: none; font-weight: 600;">
                                {{ app()->getLocale() === 'ar' ? 'رفض الطلب' : 'Reject Request' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif
    @endforeach
    @endif
</div>
@endsection

@push('styles')
<style>
    .nav-tabs .nav-link {
        border: none;
        border-bottom: 3px solid transparent;
        color: #6b7280;
        font-weight: 600;
    }
    .nav-tabs .nav-link:hover {
        border-bottom-color: #e5e7eb;
        color: #1e3a5f;
    }
    .nav-tabs .nav-link.active {
        border-bottom-color: #00A89C;
        color: #1e3a5f;
        background: transparent;
    }
</style>
@endpush
