@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'عرض العقد' : 'View Contract')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="{{ route('modules.hr.contracts') }}" class="btn btn-merp-outline btn-sm">
            <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }} {{ app()->getLocale() === 'ar' ? 'ms-1' : 'me-1' }}"></i>
            {{ app()->getLocale() === 'ar' ? 'العودة للعقود' : 'Back to Contracts' }}
        </a>
        <div class="d-flex gap-2">
            @if($contract->contract_file_path)
            <a href="{{ route('modules.hr.contracts.download', $contract->id) }}" class="btn btn-merp btn-sm">
                <i class="bi bi-download {{ app()->getLocale() === 'ar' ? 'ms-1' : 'me-1' }}"></i>
                {{ app()->getLocale() === 'ar' ? 'تحميل العقد' : 'Download Contract' }}
            </a>
            @else
            <span class="btn btn-merp-outline btn-sm disabled" title="{{ app()->getLocale() === 'ar' ? 'لا يوجد ملف مرفق' : 'No file attached' }}">
                <i class="bi bi-download {{ app()->getLocale() === 'ar' ? 'ms-1' : 'me-1' }}"></i>
                {{ app()->getLocale() === 'ar' ? 'تحميل العقد' : 'Download Contract' }}
            </span>
            @endif
        </div>
    </div>

    <div class="card-merp-modern mb-4">
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h2 class="page-title-merp mb-1">
                    <i class="bi bi-file-earmark-text {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
                    {{ app()->getLocale() === 'ar' ? 'عقد رقم:' : 'Contract #' }} {{ $contract->contract_number ?? $contract->id }}
                </h2>
                <p class="text-muted mb-0">
                    {{ $contract->employee ? ($contract->employee->full_name ?? ($contract->employee->first_name . ' ' . $contract->employee->last_name)) : 'N/A' }}
                </p>
            </div>
            <span class="badge {{ ($contract->status ?? '') === 'active' ? 'bg-success' : (($contract->status ?? '') === 'expired' ? 'bg-danger' : 'bg-warning') }}">
                {{ app()->getLocale() === 'ar' ? (($contract->status ?? '') === 'active' ? 'نشط' : (($contract->status ?? '') === 'expired' ? 'منتهي' : 'معلق')) : ucfirst($contract->status ?? 'N/A') }}
            </span>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <h6 class="fw-bold mb-2" style="color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'معلومات العقد' : 'Contract Information' }}</h6>
                <table class="table table-sm table-borderless">
                    <tr>
                        <td class="text-muted" style="width: 140px;">{{ app()->getLocale() === 'ar' ? 'نوع العقد' : 'Contract Type' }}</td>
                        <td><strong>{{ $contract->contract_type ?? $contract->type ?? 'N/A' }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">{{ app()->getLocale() === 'ar' ? 'تاريخ البدء' : 'Start Date' }}</td>
                        <td><strong>{{ $contract->start_date ? \Carbon\Carbon::parse($contract->start_date)->format('Y-m-d') : 'N/A' }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">{{ app()->getLocale() === 'ar' ? 'تاريخ الانتهاء' : 'End Date' }}</td>
                        <td><strong class="{{ $contract->end_date && \Carbon\Carbon::parse($contract->end_date)->isPast() ? 'text-danger' : '' }}">{{ $contract->end_date ? \Carbon\Carbon::parse($contract->end_date)->format('Y-m-d') : 'N/A' }}</strong></td>
                    </tr>
                    @if($contract->signed_date)
                    <tr>
                        <td class="text-muted">{{ app()->getLocale() === 'ar' ? 'تاريخ التوقيع' : 'Signed Date' }}</td>
                        <td><strong>{{ \Carbon\Carbon::parse($contract->signed_date)->format('Y-m-d') }}</strong></td>
                    </tr>
                    @endif
                </table>
            </div>
            <div class="col-md-6">
                <h6 class="fw-bold mb-2" style="color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الراتب والمزايا' : 'Salary & Benefits' }}</h6>
                <table class="table table-sm table-borderless">
                    <tr>
                        <td class="text-muted" style="width: 140px;">{{ app()->getLocale() === 'ar' ? 'الراتب الأساسي' : 'Basic Salary' }}</td>
                        <td><strong>{{ number_format((float)($contract->basic_salary ?? 0), 2) }} ر.س</strong></td>
                    </tr>
                    @if(!empty($contract->housing_allowance))
                    <tr>
                        <td class="text-muted">{{ app()->getLocale() === 'ar' ? 'بدل السكن' : 'Housing' }}</td>
                        <td><strong>{{ number_format((float)$contract->housing_allowance, 2) }} ر.س</strong></td>
                    </tr>
                    @endif
                    @if(!empty($contract->transport_allowance))
                    <tr>
                        <td class="text-muted">{{ app()->getLocale() === 'ar' ? 'بدل المواصلات' : 'Transport' }}</td>
                        <td><strong>{{ number_format((float)$contract->transport_allowance, 2) }} ر.س</strong></td>
                    </tr>
                    @endif
                    <tr>
                        <td class="text-muted">{{ app()->getLocale() === 'ar' ? 'إجمالي الراتب' : 'Total Salary' }}</td>
                        <td><strong style="color: #17a2b8;">{{ number_format((float)($contract->total_salary ?? $contract->basic_salary ?? 0), 2) }} ر.س</strong></td>
                    </tr>
                </table>
            </div>
        </div>

        @if($contract->employee)
        <hr class="my-4">
        <h6 class="fw-bold mb-2" style="color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الموظف' : 'Employee' }}</h6>
        <p class="mb-1"><strong>{{ $contract->employee->full_name ?? ($contract->employee->first_name . ' ' . $contract->employee->last_name) }}</strong></p>
        @if($contract->employee->position)
        <p class="text-muted small mb-0">{{ app()->getLocale() === 'ar' ? 'المنصب:' : 'Position:' }} {{ $contract->employee->position->title ?? $contract->employee->position->name ?? 'N/A' }}</p>
        @endif
        @if($contract->employee->department)
        <p class="text-muted small mb-0">{{ app()->getLocale() === 'ar' ? 'القسم:' : 'Department:' }} {{ $contract->employee->department->name ?? 'N/A' }}</p>
        @endif
        @endif

        @if(!empty($contract->terms_conditions))
        <hr class="my-4">
        <h6 class="fw-bold mb-2" style="color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الشروط والأحكام' : 'Terms & Conditions' }}</h6>
        <div class="bg-light rounded p-3"><div class="small">{!! nl2br(e($contract->terms_conditions)) !!}</div></div>
        @endif

        @if(!empty($contract->notes))
        <hr class="my-4">
        <h6 class="fw-bold mb-2" style="color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'ملاحظات' : 'Notes' }}</h6>
        <div class="bg-light rounded p-3"><div class="small">{!! nl2br(e($contract->notes)) !!}</div></div>
        @endif
    </div>
</div>
@endsection
