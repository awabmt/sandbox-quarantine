@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'سجلات الحضور' : 'Attendance Records')

@section('content')
<div class="container-fluid py-4">
    <div class="page-header-merp">
        <h2 class="page-title-merp">
            <i class="bi bi-clock-history {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
            {{ app()->getLocale() === 'ar' ? 'سجلات الحضور' : 'Attendance Records' }}
        </h2>
        <button class="btn btn-merp">
            <i class="bi bi-download me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'تصدير Excel' : 'Export Excel' }}
        </button>
    </div>

    {{-- Filters --}}
    <div class="card-merp-modern mb-4">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'من تاريخ' : 'From Date' }}</label>
                <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'إلى تاريخ' : 'To Date' }}</label>
                <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-merp w-100">
                    <i class="bi bi-search me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'بحث' : 'Search' }}
                </button>
            </div>
        </form>
    </div>

    {{-- Records Table --}}
    <div class="card-merp-modern">
        <div class="table-responsive">
            <table class="table table-merp-modern table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ app()->getLocale() === 'ar' ? 'الموظف' : 'Employee' }}</th>
                        <th>{{ app()->getLocale() === 'ar' ? 'التاريخ' : 'Date' }}</th>
                        <th>{{ app()->getLocale() === 'ar' ? 'وقت الدخول' : 'Check In' }}</th>
                        <th>{{ app()->getLocale() === 'ar' ? 'وقت الخروج' : 'Check Out' }}</th>
                        <th>{{ app()->getLocale() === 'ar' ? 'ساعات العمل' : 'Working Hours' }}</th>
                        <th>{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $record)
                    <tr>
                        <td>{{ $record->id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle" style="width: 35px; height: 35px; font-size: 0.9rem;">
                                    {{ substr($record->employee->name ?? 'N', 0, 1) }}
                                </div>
                                <strong>{{ $record->employee->name ?? 'N/A' }}</strong>
                            </div>
                        </td>
                        <td>{{ $record->date ? \Carbon\Carbon::parse($record->date)->format('Y-m-d') : 'N/A' }}</td>
                        <td>
                            <span class="badge bg-success">
                                {{ $record->check_in_time ?? 'N/A' }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-info">
                                {{ $record->check_out_time ?? 'N/A' }}
                            </span>
                        </td>
                        <td>
                            <strong>{{ $record->working_hours ?? '0' }} {{ app()->getLocale() === 'ar' ? 'ساعة' : 'hours' }}</strong>
                        </td>
                        <td>
                            <span class="badge {{ $record->status === 'present' ? 'bg-success' : ($record->status === 'absent' ? 'bg-danger' : 'bg-warning') }}">
                                {{ app()->getLocale() === 'ar' ? ($record->status === 'present' ? 'حاضر' : ($record->status === 'absent' ? 'غائب' : 'متأخر')) : ucfirst($record->status ?? 'N/A') }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: #94a3b8;"></i>
                            <p class="mt-3 text-muted">
                                {{ app()->getLocale() === 'ar' ? 'لا توجد سجلات حضور' : 'No attendance records found' }}
                            </p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($records->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $records->links() }}
        </div>
        @endif
    </div>
</div>
@endsection




