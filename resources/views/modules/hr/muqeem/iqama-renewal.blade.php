@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'تجديد الإقامات' : 'Iqama Renewal')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-arrow-repeat me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'تجديد الإقامات' : 'Iqama Renewal' }}
        </h2>
        <a href="{{ route('modules.hr.muqeem') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'رجوع' : 'Back' }}
        </a>
    </div>

    <div class="card-merp-modern">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead style="background: linear-gradient(135deg, rgba(23, 162, 184, 0.1) 0%, rgba(37, 99, 235, 0.1) 100%);">
                    <tr>
                        <th style="font-weight: 800; color: #1e3a5f;">#</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الموظف' : 'Employee' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'رقم الإقامة' : 'Iqama Number' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'انتهاء الإقامة الحالية' : 'Current Expiry' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'انتهاء الإقامة الجديدة' : 'New Expiry' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'تاريخ الطلب' : 'Request Date' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الإجراءات' : 'Actions' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($muqeem as $request)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle" style="width: 35px; height: 35px; font-size: 0.9rem;">
                                    {{ substr($request->employee->full_name ?? 'N', 0, 1) }}
                                </div>
                                <div>
                                    <strong>{{ $request->employee->full_name ?? 'N/A' }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $request->employee->employee_number ?? '' }}</small>
                                </div>
                            </div>
                        </td>
                        <td><code>{{ $request->iqama_number }}</code></td>
                        <td>
                            @if($request->iqama_expiry_date)
                                {{ $request->iqama_expiry_date->format('Y-m-d') }}
                                @if($request->iqama_expiry_date->isPast())
                                    <span class="badge bg-danger ms-2">{{ app()->getLocale() === 'ar' ? 'منتهية' : 'Expired' }}</span>
                                @endif
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @if($request->new_expiry_date)
                                {{ $request->new_expiry_date->format('Y-m-d') }}
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $request->request_date->format('Y-m-d') }}</td>
                        <td>
                            @php
                                $statusColors = [
                                    'pending' => 'warning',
                                    'submitted' => 'info',
                                    'approved' => 'success',
                                    'rejected' => 'danger',
                                    'completed' => 'primary'
                                ];
                                $statusLabels = [
                                    'pending' => app()->getLocale() === 'ar' ? 'قيد الانتظار' : 'Pending',
                                    'submitted' => app()->getLocale() === 'ar' ? 'تم الإرسال' : 'Submitted',
                                    'approved' => app()->getLocale() === 'ar' ? 'معتمد' : 'Approved',
                                    'rejected' => app()->getLocale() === 'ar' ? 'مرفوض' : 'Rejected',
                                    'completed' => app()->getLocale() === 'ar' ? 'مكتمل' : 'Completed'
                                ];
                            @endphp
                            <span class="badge bg-{{ $statusColors[$request->status] ?? 'secondary' }}">
                                {{ $statusLabels[$request->status] ?? $request->status }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('modules.hr.muqeem.edit', $request->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                            <p class="text-muted mt-3">{{ app()->getLocale() === 'ar' ? 'لا توجد طلبات تجديد إقامة' : 'No iqama renewal requests found' }}</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $muqeem->links() }}
        </div>
    </div>
</div>
@endsection

