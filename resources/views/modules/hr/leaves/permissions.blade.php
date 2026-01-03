@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'أذونات الإجازة' : 'Leave Permissions')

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
            <i class="bi bi-file-check me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'أذونات الإجازة' : 'Leave Permissions' }}
        </h2>
        <button class="btn btn-merp">
            <i class="bi bi-plus-circle me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'إذن جديد' : 'New Permission' }}
        </button>
    </div>

    <div class="card-merp-modern">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead style="background: linear-gradient(135deg, rgba(23, 162, 184, 0.1) 0%, rgba(37, 99, 235, 0.1) 100%);">
                    <tr>
                        <th style="font-weight: 800; color: #1e3a5f;">#</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الموظف' : 'Employee' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'تاريخ الإذن' : 'Permission Date' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'من الوقت' : 'From Time' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'إلى الوقت' : 'To Time' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الساعات' : 'Hours' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'السبب' : 'Reason' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($permissions ?? [] as $permission)
                    <tr>
                        <td>{{ $permission->id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle" style="width: 35px; height: 35px; font-size: 0.9rem;">
                                    {{ substr($permission->employee->full_name ?? $permission->employee->first_name ?? 'N', 0, 1) }}
                                </div>
                                <strong>{{ $permission->employee->full_name ?? ($permission->employee->first_name . ' ' . $permission->employee->last_name) ?? 'N/A' }}</strong>
                            </div>
                        </td>
                        <td>{{ $permission->start_date ? $permission->start_date->format('Y-m-d') : 'N/A' }}</td>
                        <td><span class="badge bg-info">{{ $permission->start_date ? $permission->start_date->format('H:i') : 'N/A' }}</span></td>
                        <td><span class="badge bg-info">{{ $permission->end_date ? $permission->end_date->format('H:i') : 'N/A' }}</span></td>
                        <td><strong>{{ $permission->days_count ?? 0 }} {{ app()->getLocale() === 'ar' ? 'يوم' : 'day(s)' }}</strong></td>
                        <td>{{ \Illuminate\Support\Str::limit($permission->reason ?? 'N/A', 30) }}</td>
                        <td>
                            <span class="badge {{ $permission->status === 'approved' ? 'bg-success' : 'bg-warning' }}">
                                {{ app()->getLocale() === 'ar' ? ($permission->status === 'approved' ? 'موافق عليه' : 'معلق') : ucfirst($permission->status ?? 'pending') }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: #94a3b8;"></i>
                            <p class="mt-3 text-muted">
                                {{ app()->getLocale() === 'ar' ? 'لا توجد أذونات' : 'No permissions found' }}
                            </p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(isset($permissions) && $permissions->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $permissions->links() }}
        </div>
        @endif
    </div>
</div>
@endsection




