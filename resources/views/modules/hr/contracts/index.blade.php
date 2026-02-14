@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'العقود' : 'Contracts')

@section('content')
<div class="container-fluid py-4">
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="page-header-merp">
        <h2 class="page-title-merp">
            <i class="bi bi-file-earmark-text {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
            {{ app()->getLocale() === 'ar' ? 'عقود التوظيف' : 'Employment Contracts' }}
        </h2>
        <a href="{{ route('modules.hr.contracts.create') }}" class="btn btn-merp">
            <i class="bi bi-plus-circle me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'عقد جديد' : 'New Contract' }}
        </a>
    </div>

    {{-- Filters --}}
    <div class="card-merp-modern mb-4">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</label>
                <select class="form-select">
                    <option>{{ app()->getLocale() === 'ar' ? 'جميع الحالات' : 'All Statuses' }}</option>
                    <option>{{ app()->getLocale() === 'ar' ? 'نشط' : 'Active' }}</option>
                    <option>{{ app()->getLocale() === 'ar' ? 'منتهي' : 'Expired' }}</option>
                    <option>{{ app()->getLocale() === 'ar' ? 'قيد المراجعة' : 'Pending' }}</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'نوع العقد' : 'Contract Type' }}</label>
                <select class="form-select">
                    <option>{{ app()->getLocale() === 'ar' ? 'جميع الأنواع' : 'All Types' }}</option>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button class="btn btn-merp w-100">
                    <i class="bi bi-funnel me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'تصفية' : 'Filter' }}
                </button>
            </div>
        </div>
    </div>

    {{-- Contracts List --}}
    <div class="row g-4">
        @forelse($contracts ?? [] as $contract)
        <div class="col-md-6">
            <div class="card-merp-modern">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h5 class="mb-1" style="color: #1e3a5f; font-weight: 800;">
                            {{ $contract->employee ? ($contract->employee->full_name ?? ($contract->employee->first_name . ' ' . $contract->employee->last_name) ?? 'N/A') : 'N/A' }}
                        </h5>
                        <p class="mb-0 small text-muted">
                            <i class="bi bi-file-earmark me-1"></i>
                            {{ app()->getLocale() === 'ar' ? 'عقد رقم:' : 'Contract #' }} {{ $contract->contract_number ?? $contract->id }}
                        </p>
                    </div>
                    <span class="badge {{ $contract->status === 'active' ? 'bg-success' : ($contract->status === 'expired' ? 'bg-danger' : 'bg-warning') }}">
                        {{ app()->getLocale() === 'ar' ? ($contract->status === 'active' ? 'نشط' : ($contract->status === 'expired' ? 'منتهي' : 'معلق')) : ucfirst($contract->status) }}
                    </span>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <small class="text-muted d-block">{{ app()->getLocale() === 'ar' ? 'تاريخ البدء' : 'Start Date' }}</small>
                        <strong>{{ $contract->start_date ?? 'N/A' }}</strong>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">{{ app()->getLocale() === 'ar' ? 'تاريخ الانتهاء' : 'End Date' }}</small>
                        <strong class="{{ $contract->end_date && \Carbon\Carbon::parse($contract->end_date)->isPast() ? 'text-danger' : '' }}">
                            {{ $contract->end_date ?? 'N/A' }}
                        </strong>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('modules.hr.contracts.show', $contract->id) }}" class="btn btn-merp-outline btn-sm flex-grow-1">
                        <i class="bi bi-eye {{ app()->getLocale() === 'ar' ? 'ms-1' : 'me-1' }}"></i>
                        {{ app()->getLocale() === 'ar' ? 'عرض' : 'View' }}
                    </a>
                    @if($contract->contract_file_path)
                    <a href="{{ route('modules.hr.contracts.download', $contract->id) }}" class="btn btn-merp-outline btn-sm" title="{{ app()->getLocale() === 'ar' ? 'تحميل العقد' : 'Download Contract' }}">
                        <i class="bi bi-download"></i>
                    </a>
                    @else
                    <span class="btn btn-merp-outline btn-sm disabled" title="{{ app()->getLocale() === 'ar' ? 'لا يوجد ملف مرفق' : 'No file attached' }}">
                        <i class="bi bi-download"></i>
                    </span>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card-merp-modern text-center py-5">
                <i class="bi bi-inbox" style="font-size: 4rem; color: #94a3b8;"></i>
                <p class="mt-3 text-muted">
                    {{ app()->getLocale() === 'ar' ? 'لا توجد عقود مسجلة' : 'No contracts found' }}
                </p>
            </div>
        </div>
        @endforelse
    </div>

    @if(isset($contracts) && $contracts->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $contracts->links() }}
    </div>
    @endif
</div>
@endsection




