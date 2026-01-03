@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'طلبات الإجازة' : 'Leave Requests')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-calendar-event me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'طلبات الإجازة' : 'Leave Requests' }}
        </h2>
        <a href="{{ route('modules.hr.leaves.create') }}" class="btn btn-merp">
            <i class="bi bi-plus-circle me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'طلب إجازة جديد' : 'New Leave Request' }}
        </a>
    </div>

    {{-- Filters --}}
    <div class="card-merp-modern mb-4">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</label>
                <select name="status" class="form-select">
                    <option value="all" {{ $status === 'all' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'جميع الحالات' : 'All Statuses' }}</option>
                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'معلق' : 'Pending' }}</option>
                    <option value="approved" {{ $status === 'approved' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'موافق عليه' : 'Approved' }}</option>
                    <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'مرفوض' : 'Rejected' }}</option>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-merp w-100">
                    <i class="bi bi-funnel me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'تصفية' : 'Filter' }}
                </button>
            </div>
        </form>
    </div>

    {{-- Leave Requests --}}
    <div class="row g-4">
        @forelse($leaves as $leave)
        <div class="col-md-6">
            <div class="card-merp-modern">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-circle" style="width: 50px; height: 50px;">
                            {{ substr($leave->employee->full_name ?? $leave->employee->first_name ?? 'N', 0, 1) }}
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold" style="color: #1e3a5f;">{{ $leave->employee->full_name ?? ($leave->employee->first_name . ' ' . $leave->employee->last_name) ?? 'N/A' }}</h6>
                            <small class="text-muted">{{ $leave->employee->employee_number ?? '' }}</small>
                        </div>
                    </div>
                    <span class="badge {{ $leave->status === 'approved' ? 'bg-success' : ($leave->status === 'rejected' ? 'bg-danger' : 'bg-warning') }}">
                        {{ app()->getLocale() === 'ar' ? ($leave->status === 'approved' ? 'موافق عليه' : ($leave->status === 'rejected' ? 'مرفوض' : 'معلق')) : ucfirst($leave->status) }}
                    </span>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <small class="text-muted d-block">{{ app()->getLocale() === 'ar' ? 'نوع الإجازة' : 'Leave Type' }}</small>
                        <strong>{{ $leave->type ?? 'N/A' }}</strong>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">{{ app()->getLocale() === 'ar' ? 'عدد الأيام' : 'Days' }}</small>
                        <strong>{{ $leave->days ?? 0 }} {{ app()->getLocale() === 'ar' ? 'يوم' : 'days' }}</strong>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">{{ app()->getLocale() === 'ar' ? 'من تاريخ' : 'From Date' }}</small>
                        <strong>{{ $leave->start_date ?? 'N/A' }}</strong>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">{{ app()->getLocale() === 'ar' ? 'إلى تاريخ' : 'To Date' }}</small>
                        <strong>{{ $leave->end_date ?? 'N/A' }}</strong>
                    </div>
                </div>

                @if($leave->reason)
                <div class="mb-3 p-3 rounded" style="background: rgba(148, 163, 184, 0.05);">
                    <small class="text-muted d-block mb-1">{{ app()->getLocale() === 'ar' ? 'السبب' : 'Reason' }}</small>
                    <p class="mb-0 small">{{ $leave->reason }}</p>
                </div>
                @endif

                @if($leave->status === 'pending')
                <div class="d-flex gap-2">
                    <button class="btn btn-success btn-sm flex-grow-1">
                        <i class="bi bi-check-circle me-1"></i>
                        {{ app()->getLocale() === 'ar' ? 'موافقة' : 'Approve' }}
                    </button>
                    <button class="btn btn-danger btn-sm flex-grow-1">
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
                <p class="mt-3 text-muted">
                    {{ app()->getLocale() === 'ar' ? 'لا توجد طلبات إجازة' : 'No leave requests found' }}
                </p>
            </div>
        </div>
        @endforelse
    </div>

    @if($leaves->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $leaves->links() }}
    </div>
    @endif
</div>
@endsection




