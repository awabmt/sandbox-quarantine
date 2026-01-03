@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'التأمينات (GOSI)' : 'GOSI')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-shield-check me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'التأمينات الاجتماعية (GOSI)' : 'GOSI Reports' }}
        </h2>
        <button class="btn btn-merp">
            <i class="bi bi-download me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'تصدير تقرير GOSI' : 'Export GOSI Report' }}
        </button>
    </div>

    <div class="card-merp-modern mb-4">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="text-center p-4" style="background: linear-gradient(135deg, rgba(23, 162, 184, 0.1) 0%, rgba(37, 99, 235, 0.1) 100%); border-radius: 16px;">
                    <h3 class="mb-1" style="color: #17a2b8; font-weight: 900;">{{ $employees->count() }}</h3>
                    <p class="mb-0 text-muted">{{ app()->getLocale() === 'ar' ? 'إجمالي الموظفين' : 'Total Employees' }}</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(16, 185, 129, 0.05) 100%); border-radius: 16px;">
                    <h3 class="mb-1" style="color: #10b981; font-weight: 900;">SAR 0</h3>
                    <p class="mb-0 text-muted">{{ app()->getLocale() === 'ar' ? 'إجمالي المساهمات' : 'Total Contributions' }}</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4" style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.1) 0%, rgba(245, 158, 11, 0.05) 100%); border-radius: 16px;">
                    <h3 class="mb-1" style="color: #f59e0b; font-weight: 900;">9%</h3>
                    <p class="mb-0 text-muted">{{ app()->getLocale() === 'ar' ? 'نسبة المساهمة' : 'Contribution Rate' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card-merp-modern">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead style="background: linear-gradient(135deg, rgba(23, 162, 184, 0.1) 0%, rgba(37, 99, 235, 0.1) 100%);">
                    <tr>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الموظف' : 'Employee' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'رقم التأمين' : 'Insurance Number' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الراتب الأساسي' : 'Basic Salary' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'مساهمة الموظف' : 'Employee Share' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'مساهمة صاحب العمل' : 'Employer Share' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الإجمالي' : 'Total' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $employee)
                    @php
                    $basicSalary = $employee->payrolls->first()->basic_salary ?? 5000;
                    $employeeShare = $basicSalary * 0.09;
                    $employerShare = $basicSalary * 0.11;
                    $total = $employeeShare + $employerShare;
                    @endphp
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle" style="width: 35px; height: 35px; font-size: 0.9rem;">
                                    {{ substr($employee->name ?? 'N', 0, 1) }}
                                </div>
                                <strong>{{ $employee->name ?? 'N/A' }}</strong>
                            </div>
                        </td>
                        <td><code>{{ $employee->gosi_number ?? 'N/A' }}</code></td>
                        <td><strong>SAR {{ number_format($basicSalary, 2) }}</strong></td>
                        <td class="text-danger"><strong>SAR {{ number_format($employeeShare, 2) }}</strong></td>
                        <td class="text-warning"><strong>SAR {{ number_format($employerShare, 2) }}</strong></td>
                        <td class="text-success"><strong>SAR {{ number_format($total, 2) }}</strong></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: #94a3b8;"></i>
                            <p class="mt-3 text-muted">
                                {{ app()->getLocale() === 'ar' ? 'لا يوجد موظفين' : 'No employees found' }}
                            </p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection




