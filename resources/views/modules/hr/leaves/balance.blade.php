@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'رصيد الإجازات' : 'Leave Balance')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-calendar-check me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'رصيد الإجازات' : 'Leave Balance' }}
        </h2>
        <button class="btn btn-merp-outline">
            <i class="bi bi-download me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'تصدير Excel' : 'Export Excel' }}
        </button>
    </div>

    <div class="card-merp-modern">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead style="background: linear-gradient(135deg, rgba(23, 162, 184, 0.1) 0%, rgba(37, 99, 235, 0.1) 100%);">
                    <tr>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الموظف' : 'Employee' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'إجازة سنوية' : 'Annual Leave' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'إجازة مرضية' : 'Sick Leave' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'إجازة طارئة' : 'Emergency' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'بدون راتب' : 'Unpaid' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الإجمالي المستخدم' : 'Total Used' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $employee)
                    @php
                    $annualUsed = $employee->leaves->where('type', 'annual')->sum('days') ?? 0;
                    $sickUsed = $employee->leaves->where('type', 'sick')->sum('days') ?? 0;
                    $emergencyUsed = $employee->leaves->where('type', 'emergency')->sum('days') ?? 0;
                    $unpaidUsed = $employee->leaves->where('type', 'unpaid')->sum('days') ?? 0;
                    $totalUsed = $annualUsed + $sickUsed + $emergencyUsed + $unpaidUsed;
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
                        <td>
                            <div class="progress mb-1" style="height: 20px;">
                                @php $annualTotal = 30; $annualPercent = ($annualUsed / $annualTotal) * 100; @endphp
                                <div class="progress-bar" style="width: {{ min($annualPercent, 100) }}%; background: linear-gradient(90deg, #17a2b8 0%, #2563eb 100%);">
                                    <small>{{ $annualUsed }}/{{ $annualTotal }}</small>
                                </div>
                            </div>
                            <small class="text-muted">{{ $annualTotal - $annualUsed }} {{ app()->getLocale() === 'ar' ? 'متبقي' : 'remaining' }}</small>
                        </td>
                        <td>
                            <div class="progress mb-1" style="height: 20px;">
                                @php $sickTotal = 10; $sickPercent = ($sickUsed / $sickTotal) * 100; @endphp
                                <div class="progress-bar bg-success" style="width: {{ min($sickPercent, 100) }}%;">
                                    <small>{{ $sickUsed }}/{{ $sickTotal }}</small>
                                </div>
                            </div>
                            <small class="text-muted">{{ $sickTotal - $sickUsed }} {{ app()->getLocale() === 'ar' ? 'متبقي' : 'remaining' }}</small>
                        </td>
                        <td>
                            <div class="progress mb-1" style="height: 20px;">
                                @php $emergencyTotal = 5; $emergencyPercent = ($emergencyUsed / $emergencyTotal) * 100; @endphp
                                <div class="progress-bar bg-warning" style="width: {{ min($emergencyPercent, 100) }}%;">
                                    <small>{{ $emergencyUsed }}/{{ $emergencyTotal }}</small>
                                </div>
                            </div>
                            <small class="text-muted">{{ $emergencyTotal - $emergencyUsed }} {{ app()->getLocale() === 'ar' ? 'متبقي' : 'remaining' }}</small>
                        </td>
                        <td>
                            <div class="progress mb-1" style="height: 20px;">
                                @php $unpaidTotal = 5; $unpaidPercent = ($unpaidUsed / $unpaidTotal) * 100; @endphp
                                <div class="progress-bar bg-danger" style="width: {{ min($unpaidPercent, 100) }}%;">
                                    <small>{{ $unpaidUsed }}/{{ $unpaidTotal }}</small>
                                </div>
                            </div>
                            <small class="text-muted">{{ $unpaidTotal - $unpaidUsed }} {{ app()->getLocale() === 'ar' ? 'متبقي' : 'remaining' }}</small>
                        </td>
                        <td>
                            <strong style="color: #17a2b8;">{{ $totalUsed }} {{ app()->getLocale() === 'ar' ? 'يوم' : 'days' }}</strong>
                        </td>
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




