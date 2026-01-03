@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'سجل الجلسات' : 'Session Logs')

@section('content')
<div class="container-fluid py-4">
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-clock-history me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'سجل جلسات الحضور' : 'Attendance Session Logs' }}
        </h2>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex gap-2">
                <input type="date" name="date" class="form-control" value="{{ isset($selectedDate) ? $selectedDate->format('Y-m-d') : today()->format('Y-m-d') }}" style="width: 200px;">
                <button type="submit" class="btn btn-merp-outline">
                    <i class="bi bi-search me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'بحث' : 'Search' }}
                </button>
            </form>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card-merp-modern text-center">
                <div class="module-icon-modern mx-auto mb-2" style="background: linear-gradient(135deg, #10b981 0%, #34d399 100%); color: white; width: 50px; height: 50px; font-size: 1.5rem;">
                    <i class="bi bi-check-circle"></i>
                </div>
                <h3 class="mb-0" style="color: #10b981; font-weight: 900;">{{ $sessions->where('status', 'present')->count() }}</h3>
                <p class="mb-0 small text-muted">{{ app()->getLocale() === 'ar' ? 'حاضر' : 'Present' }}</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-merp-modern text-center">
                <div class="module-icon-modern mx-auto mb-2" style="background: linear-gradient(135deg, #ef4444 0%, #f87171 100%); color: white; width: 50px; height: 50px; font-size: 1.5rem;">
                    <i class="bi bi-x-circle"></i>
                </div>
                <h3 class="mb-0" style="color: #ef4444; font-weight: 900;">{{ $sessions->where('status', 'absent')->count() }}</h3>
                <p class="mb-0 small text-muted">{{ app()->getLocale() === 'ar' ? 'غائب' : 'Absent' }}</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-merp-modern text-center">
                <div class="module-icon-modern mx-auto mb-2" style="background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%); color: white; width: 50px; height: 50px; font-size: 1.5rem;">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <h3 class="mb-0" style="color: #f59e0b; font-weight: 900;">{{ $sessions->where('status', 'late')->count() }}</h3>
                <p class="mb-0 small text-muted">{{ app()->getLocale() === 'ar' ? 'متأخر' : 'Late' }}</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-merp-modern text-center">
                <div class="module-icon-modern mx-auto mb-2" style="background: linear-gradient(135deg, #17a2b8 0%, #2563eb 100%); color: white; width: 50px; height: 50px; font-size: 1.5rem;">
                    <i class="bi bi-people"></i>
                </div>
                <h3 class="mb-0" style="color: #17a2b8; font-weight: 900;">{{ $sessions->count() }}</h3>
                <p class="mb-0 small text-muted">{{ app()->getLocale() === 'ar' ? 'إجمالي' : 'Total' }}</p>
            </div>
        </div>
    </div>

    <div class="card-merp-modern">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead style="background: linear-gradient(135deg, rgba(23, 162, 184, 0.1) 0%, rgba(37, 99, 235, 0.1) 100%);">
                    <tr>
                        <th style="font-weight: 800; color: #1e3a5f;">#</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الموظف' : 'Employee' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'وقت الدخول' : 'Check In' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'وقت الخروج' : 'Check Out' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'المدة' : 'Duration' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sessions ?? [] as $session)
                    <tr>
                        <td>{{ $session->id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle" style="width: 35px; height: 35px; font-size: 0.9rem;">
                                    {{ substr($session->employee->full_name ?? $session->employee->first_name ?? 'N', 0, 1) }}
                                </div>
                                <strong>{{ $session->employee->full_name ?? ($session->employee->first_name . ' ' . $session->employee->last_name) ?? 'N/A' }}</strong>
                            </div>
                        </td>
                        <td>
                            @if($session->check_in)
                                <span class="badge bg-success">
                                    {{ \Carbon\Carbon::parse($session->check_in)->format('H:i') }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($session->check_out)
                                <span class="badge bg-info">
                                    {{ \Carbon\Carbon::parse($session->check_out)->format('H:i') }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($session->check_in && $session->check_out)
                                @php
                                    $checkIn = \Carbon\Carbon::parse($session->check_in);
                                    $checkOut = \Carbon\Carbon::parse($session->check_out);
                                    $hours = $checkIn->diffInHours($checkOut);
                                    $minutes = $checkIn->diffInMinutes($checkOut) % 60;
                                @endphp
                                <strong>{{ $hours }}:{{ str_pad($minutes, 2, '0', STR_PAD_LEFT) }} {{ app()->getLocale() === 'ar' ? 'ساعة' : 'hours' }}</strong>
                            @elseif($session->working_hours)
                                @php
                                    $hours = floor($session->working_hours / 60);
                                    $minutes = $session->working_hours % 60;
                                @endphp
                                <strong>{{ $hours }}:{{ str_pad($minutes, 2, '0', STR_PAD_LEFT) }} {{ app()->getLocale() === 'ar' ? 'ساعة' : 'hours' }}</strong>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $session->status === 'present' ? 'bg-success' : ($session->status === 'absent' ? 'bg-danger' : 'bg-warning') }}">
                                {{ app()->getLocale() === 'ar' ? ($session->status === 'present' ? 'حاضر' : ($session->status === 'absent' ? 'غائب' : 'متأخر')) : ucfirst($session->status ?? 'N/A') }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: #94a3b8;"></i>
                            <p class="mt-3 text-muted">
                                {{ app()->getLocale() === 'ar' ? 'لا توجد جلسات لهذا اليوم' : 'No sessions for this date' }}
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




