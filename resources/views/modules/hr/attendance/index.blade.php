@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'الحضور' : 'Attendance')

@section('content')
<div class="container-fluid py-4">
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-calendar-check me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'الحضور' : 'Attendance' }} - 
            {{ isset($selectedDate) ? $selectedDate->format('Y-m-d') : today()->format('Y-m-d') }}
        </h2>
        <div class="d-flex gap-2">
            <a href="{{ route('modules.hr.attendance.records') }}" class="btn btn-merp-outline">
                <i class="bi bi-clock-history me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'سجلات الحضور' : 'Attendance Records' }}
            </a>
            <a href="{{ route('modules.hr.attendance.sheets') }}" class="btn btn-merp-outline">
                <i class="bi bi-file-earmark-spreadsheet me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'دفاتر الحضور' : 'Attendance Sheets' }}
            </a>
        </div>
    </div>

    {{-- Date Selector --}}
    <div class="card-merp-modern mb-4">
        <form method="GET" action="{{ route('modules.hr.attendance') }}" class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'التاريخ' : 'Date' }}</label>
                <input type="date" name="date" class="form-control" value="{{ request('date', today()->format('Y-m-d')) }}">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-merp">
                    <i class="bi bi-search me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'بحث' : 'Search' }}
                </button>
            </div>
        </form>
    </div>

    {{-- Statistics Cards --}}
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card-merp-modern text-center">
                <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.8rem; margin: 0 auto 1rem;">
                    <i class="bi bi-people-fill"></i>
                </div>
                <h3 class="mb-1" style="color: #1e3a5f; font-weight: 800;">{{ $attendances->count() ?? 0 }}</h3>
                <p class="text-muted mb-0">{{ app()->getLocale() === 'ar' ? 'حاضر' : 'Present' }}</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-merp-modern text-center">
                <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #F59E0B 0%, #EF4444 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.8rem; margin: 0 auto 1rem;">
                    <i class="bi bi-x-circle-fill"></i>
                </div>
                <h3 class="mb-1" style="color: #1e3a5f; font-weight: 800;">0</h3>
                <p class="text-muted mb-0">{{ app()->getLocale() === 'ar' ? 'غائب' : 'Absent' }}</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-merp-modern text-center">
                <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #8B5CF6 0%, #EC4899 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.8rem; margin: 0 auto 1rem;">
                    <i class="bi bi-clock-fill"></i>
                </div>
                <h3 class="mb-1" style="color: #1e3a5f; font-weight: 800;">0</h3>
                <p class="text-muted mb-0">{{ app()->getLocale() === 'ar' ? 'متأخر' : 'Late' }}</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-merp-modern text-center">
                <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #10B981 0%, #059669 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.8rem; margin: 0 auto 1rem;">
                    <i class="bi bi-calendar-check-fill"></i>
                </div>
                <h3 class="mb-1" style="color: #1e3a5f; font-weight: 800;">0</h3>
                <p class="text-muted mb-0">{{ app()->getLocale() === 'ar' ? 'إجازة' : 'On Leave' }}</p>
            </div>
        </div>
    </div>

    {{-- Attendance List --}}
    <div class="card-merp-modern">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead style="background: linear-gradient(135deg, rgba(23, 162, 184, 0.1) 0%, rgba(37, 99, 235, 0.1) 100%);">
                    <tr>
                        <th style="font-weight: 800; color: #1e3a5f;">#</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الموظف' : 'Employee' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'القسم' : 'Department' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'وقت الدخول' : 'Check In' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'وقت الخروج' : 'Check Out' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'ساعات العمل' : 'Working Hours' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances ?? [] as $attendance)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle" style="width: 35px; height: 35px; font-size: 0.9rem;">
                                    {{ substr($attendance->employee->full_name ?? $attendance->employee->first_name ?? 'N', 0, 1) }}
                                </div>
                                <strong>{{ $attendance->employee->full_name ?? ($attendance->employee->first_name . ' ' . $attendance->employee->last_name) ?? 'N/A' }}</strong>
                            </div>
                        </td>
                        <td>{{ $attendance->employee->department->name ?? 'N/A' }}</td>
                        <td>
                            @if($attendance->check_in)
                                <span class="badge bg-success">
                                    {{ \Carbon\Carbon::parse($attendance->check_in)->format('H:i') }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($attendance->check_out)
                                <span class="badge bg-info">
                                    {{ \Carbon\Carbon::parse($attendance->check_out)->format('H:i') }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($attendance->check_in && $attendance->check_out)
                                @php
                                    $checkIn = \Carbon\Carbon::parse($attendance->check_in);
                                    $checkOut = \Carbon\Carbon::parse($attendance->check_out);
                                    $hours = $checkIn->diffInHours($checkOut);
                                    $minutes = $checkIn->diffInMinutes($checkOut) % 60;
                                @endphp
                                <strong>{{ $hours }}:{{ str_pad($minutes, 2, '0', STR_PAD_LEFT) }} {{ app()->getLocale() === 'ar' ? 'ساعة' : 'hours' }}</strong>
                            @elseif($attendance->working_hours)
                                @php
                                    $hours = floor($attendance->working_hours / 60);
                                    $minutes = $attendance->working_hours % 60;
                                @endphp
                                <strong>{{ $hours }}:{{ str_pad($minutes, 2, '0', STR_PAD_LEFT) }} {{ app()->getLocale() === 'ar' ? 'ساعة' : 'hours' }}</strong>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $attendance->status === 'present' ? 'bg-success' : ($attendance->status === 'absent' ? 'bg-danger' : ($attendance->status === 'late' ? 'bg-warning' : 'bg-secondary')) }}">
                                {{ app()->getLocale() === 'ar' ? ($attendance->status === 'present' ? 'حاضر' : ($attendance->status === 'absent' ? 'غائب' : ($attendance->status === 'late' ? 'متأخر' : 'غير محدد'))) : ucfirst($attendance->status ?? 'N/A') }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: #94a3b8;"></i>
                            <p class="mt-3 text-muted">
                                {{ app()->getLocale() === 'ar' ? 'لا توجد سجلات حضور لهذا اليوم' : 'No attendance records for today' }}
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



