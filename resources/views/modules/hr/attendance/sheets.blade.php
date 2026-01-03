@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'دفاتر الحضور' : 'Attendance Sheets')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-file-earmark-spreadsheet me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'دفاتر الحضور' : 'Attendance Sheets' }}
        </h2>
        <button class="btn btn-merp">
            <i class="bi bi-download me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'تصدير' : 'Export' }}
        </button>
    </div>

    {{-- Month Selector --}}
    <div class="card-merp-modern mb-4">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'الشهر' : 'Month' }}</label>
                <select name="month" class="form-select">
                    @for($i = 1; $i <= 12; $i++)
                    <option value="{{ $i }}" {{ $month == $i ? 'selected' : '' }}>
                        {{ app()->getLocale() === 'ar' ? \Carbon\Carbon::create(null, $i, 1)->locale('ar')->translatedFormat('F') : \Carbon\Carbon::create(null, $i, 1)->format('F') }}
                    </option>
                    @endfor
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'السنة' : 'Year' }}</label>
                <select name="year" class="form-select">
                    @for($y = now()->year; $y >= now()->year - 5; $y--)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-merp w-100">
                    <i class="bi bi-search me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'عرض' : 'View' }}
                </button>
            </div>
        </form>
    </div>

    {{-- Attendance Sheet --}}
    <div class="card-merp-modern">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead style="background: linear-gradient(135deg, rgba(23, 162, 184, 0.1) 0%, rgba(37, 99, 235, 0.1) 100%);">
                    <tr>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الموظف' : 'Employee' }}</th>
                        @for($d = 1; $d <= \Carbon\Carbon::create($year, $month, 1)->daysInMonth; $d++)
                        <th class="text-center" style="font-weight: 700; font-size: 0.85rem;">{{ $d }}</th>
                        @endfor
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الإجمالي' : 'Total' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $employee)
                    <tr>
                        <td>
                            <strong>{{ $employee->name ?? 'N/A' }}</strong><br>
                            <small class="text-muted">{{ $employee->employee_number ?? '' }}</small>
                        </td>
                        @php
                        $totalPresent = 0;
                        @endphp
                        @for($d = 1; $d <= \Carbon\Carbon::create($year, $month, 1)->daysInMonth; $d++)
                        @php
                        $date = \Carbon\Carbon::create($year, $month, $d);
                        $attendance = $employee->attendances->firstWhere('date', $date->format('Y-m-d'));
                        if($attendance && $attendance->status === 'present') $totalPresent++;
                        @endphp
                        <td class="text-center">
                            @if($attendance)
                            @if($attendance->status === 'present')
                            <span class="badge bg-success" title="{{ $attendance->check_in_time ?? '' }}">✓</span>
                            @elseif($attendance->status === 'absent')
                            <span class="badge bg-danger">✗</span>
                            @elseif($attendance->status === 'late')
                            <span class="badge bg-warning">L</span>
                            @endif
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                        @endfor
                        <td class="text-center">
                            <strong>{{ $totalPresent }}</strong> / {{ \Carbon\Carbon::create($year, $month, 1)->daysInMonth }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ \Carbon\Carbon::create($year, $month, 1)->daysInMonth + 2 }}" class="text-center py-5">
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




