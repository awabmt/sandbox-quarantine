@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'قسائم الرواتب' : 'Payslips')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-receipt me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'قسائم الرواتب' : 'Payslips' }}
        </h2>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex gap-2">
                <select name="month" class="form-select" style="width: 150px;">
                    @for($i = 1; $i <= 12; $i++)
                    <option value="{{ $i }}" {{ $month == $i ? 'selected' : '' }}>
                        {{ app()->getLocale() === 'ar' ? \Carbon\Carbon::create(null, $i, 1)->locale('ar')->translatedFormat('F') : \Carbon\Carbon::create(null, $i, 1)->format('F') }}
                    </option>
                    @endfor
                </select>
                <select name="year" class="form-select" style="width: 100px;">
                    @for($y = now()->year; $y >= now()->year - 5; $y--)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
                <button type="submit" class="btn btn-merp-outline">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>
    </div>

    <div class="row g-4">
        @forelse($payslips as $payslip)
        <div class="col-md-6">
            <div class="card-merp-modern">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h5 class="mb-1" style="color: #1e3a5f; font-weight: 800;">
                            {{ $payslip->employee->name ?? 'N/A' }}
                        </h5>
                        <p class="mb-0 small text-muted">
                            {{ app()->getLocale() === 'ar' ? 'قسيمة رقم:' : 'Payslip #' }} {{ $payslip->id }}
                        </p>
                    </div>
                    <span class="badge bg-success">{{ app()->getLocale() === 'ar' ? 'مدفوعة' : 'Paid' }}</span>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <small class="text-muted d-block">{{ app()->getLocale() === 'ar' ? 'الأجر الأساسي' : 'Basic Salary' }}</small>
                        <strong style="color: #17a2b8;">SAR {{ number_format($payslip->basic_salary ?? 0, 2) }}</strong>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">{{ app()->getLocale() === 'ar' ? 'البدلات' : 'Allowances' }}</small>
                        <strong>SAR {{ number_format($payslip->allowances ?? 0, 2) }}</strong>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">{{ app()->getLocale() === 'ar' ? 'الخصومات' : 'Deductions' }}</small>
                        <strong class="text-danger">SAR {{ number_format($payslip->deductions ?? 0, 2) }}</strong>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">{{ app()->getLocale() === 'ar' ? 'صافي الراتب' : 'Net Salary' }}</small>
                        <strong class="text-success">SAR {{ number_format($payslip->net_salary ?? 0, 2) }}</strong>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-merp-outline btn-sm flex-grow-1">
                        <i class="bi bi-eye me-1"></i>
                        {{ app()->getLocale() === 'ar' ? 'عرض' : 'View' }}
                    </button>
                    <button class="btn btn-merp-outline btn-sm">
                        <i class="bi bi-download"></i>
                    </button>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card-merp-modern text-center py-5">
                <i class="bi bi-inbox" style="font-size: 4rem; color: #94a3b8;"></i>
                <p class="mt-3 text-muted">
                    {{ app()->getLocale() === 'ar' ? 'لا توجد قسائم رواتب' : 'No payslips found' }}
                </p>
            </div>
        </div>
        @endforelse
    </div>

    @if($payslips->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $payslips->links() }}
    </div>
    @endif
</div>
@endsection




