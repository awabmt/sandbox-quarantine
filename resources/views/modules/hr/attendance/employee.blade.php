@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'سجل الحضور والانصراف' : 'Attendance Record')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-clock-history me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'سجل الحضور والانصراف' : 'Attendance Record' }}
        </h2>
    </div>

    {{-- Today's Attendance Card --}}
    <div class="card-merp-modern mb-4">
        <div class="card-body">
            <h5 class="mb-4" style="color: #1e3a5f; font-weight: 700;">
                <i class="bi bi-calendar-check me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'حضور اليوم' : "Today's Attendance" }}
            </h5>
            
            @if($attendances->count() > 0)
                @foreach($attendances as $attendance)
                <div class="row g-3">
                    <div class="col-md-3">
                        <small class="text-muted d-block mb-1">{{ app()->getLocale() === 'ar' ? 'تاريخ' : 'Date' }}</small>
                        <strong>{{ $attendance->date->format('Y-m-d') }}</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted d-block mb-1">{{ app()->getLocale() === 'ar' ? 'وقت الحضور' : 'Check In' }}</small>
                        <strong class="text-success">{{ $attendance->check_in ?? '-' }}</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted d-block mb-1">{{ app()->getLocale() === 'ar' ? 'وقت الانصراف' : 'Check Out' }}</small>
                        <strong class="text-danger">{{ $attendance->check_out ?? '-' }}</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted d-block mb-1">{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</small>
                        @php
                            $statusColors = [
                                'present' => 'success',
                                'late' => 'warning',
                                'absent' => 'danger'
                            ];
                            $statusLabels = [
                                'present' => app()->getLocale() === 'ar' ? 'حاضر' : 'Present',
                                'late' => app()->getLocale() === 'ar' ? 'متأخر' : 'Late',
                                'absent' => app()->getLocale() === 'ar' ? 'غائب' : 'Absent'
                            ];
                        @endphp
                        <span class="badge bg-{{ $statusColors[$attendance->status] ?? 'secondary' }}">
                            {{ $statusLabels[$attendance->status] ?? $attendance->status }}
                        </span>
                    </div>
                </div>
                @endforeach
            @else
                <div class="text-center py-4">
                    <i class="bi bi-clock" style="font-size: 3rem; color: #94a3b8;"></i>
                    <p class="mt-3 text-muted">
                        {{ app()->getLocale() === 'ar' ? 'لم يتم تسجيل الحضور لهذا اليوم' : 'No attendance recorded for today' }}
                    </p>
                </div>
            @endif
        </div>
    </div>

    {{-- All Attendance Records --}}
    <div class="card-merp-modern">
        <div class="card-header bg-transparent border-0 pb-3">
            <h5 style="color: #1e3a5f; font-weight: 700;">
                <i class="bi bi-list-ul me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'سجل الحضور الكامل' : 'Full Attendance Record' }}
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead style="background: linear-gradient(135deg, rgba(23, 162, 184, 0.1) 0%, rgba(37, 99, 235, 0.1) 100%);">
                        <tr>
                            <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'التاريخ' : 'Date' }}</th>
                            <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الحضور' : 'Check In' }}</th>
                            <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الانصراف' : 'Check Out' }}</th>
                            <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'ساعات العمل' : 'Working Hours' }}</th>
                            <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($allAttendances as $attendance)
                        <tr>
                            <td>{{ $attendance->date->format('Y-m-d') }}</td>
                            <td>
                                @if($attendance->check_in)
                                    <span class="text-success fw-bold">{{ $attendance->check_in }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($attendance->check_out)
                                    <span class="text-danger fw-bold">{{ $attendance->check_out }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($attendance->working_hours)
                                    <strong>{{ $attendance->working_hours }}</strong>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $statusColors = [
                                        'present' => 'success',
                                        'late' => 'warning',
                                        'absent' => 'danger'
                                    ];
                                    $statusLabels = [
                                        'present' => app()->getLocale() === 'ar' ? 'حاضر' : 'Present',
                                        'late' => app()->getLocale() === 'ar' ? 'متأخر' : 'Late',
                                        'absent' => app()->getLocale() === 'ar' ? 'غائب' : 'Absent'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $statusColors[$attendance->status] ?? 'secondary' }}">
                                    {{ $statusLabels[$attendance->status] ?? $attendance->status }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-inbox" style="font-size: 3rem; color: #94a3b8;"></i>
                                <p class="mt-3 text-muted">{{ app()->getLocale() === 'ar' ? 'لا توجد سجلات حضور' : 'No attendance records found' }}</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($allAttendances->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $allAttendances->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

