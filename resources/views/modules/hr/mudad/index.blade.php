@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'مدد - نظام حماية الرواتب' : 'Mudad - WPS System')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-shield-check me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'مدد - نظام حماية الرواتب (WPS)' : 'Mudad - Wage Protection System (WPS)' }}
        </h2>
        <a href="{{ route('modules.hr.mudad.create') }}" class="btn btn-merp">
            <i class="bi bi-plus-circle me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'إضافة سجل جديد' : 'Add New Record' }}
        </a>
    </div>

    {{-- Info Card --}}
    <div class="alert alert-info border-0 shadow-sm mb-4">
        <i class="bi bi-info-circle me-2"></i>
        <strong>{{ app()->getLocale() === 'ar' ? 'معلومات:' : 'Info:' }}</strong>
        {{ app()->getLocale() === 'ar' ? 'نظام مدد (WPS) مخصص فقط لتحويل وحماية الرواتب ولا علاقة له بالعقود' : 'Mudad (WPS) system is only for salary transfer and protection, not related to contracts' }}
    </div>

    {{-- Filters --}}
    <div class="card-merp-modern mb-4">
        <form method="GET" action="{{ route('modules.hr.mudad') }}">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'السنة' : 'Year' }}</label>
                    <select name="year" class="form-select">
                        @for($y = now()->year; $y >= now()->year - 2; $y--)
                            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'الشهر' : 'Month' }}</label>
                    <select name="month" class="form-select">
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                                {{ app()->getLocale() === 'ar' ? \Carbon\Carbon::create()->month($m)->locale('ar')->monthName : \Carbon\Carbon::create()->month($m)->locale('en')->monthName }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</label>
                    <select name="status" class="form-select">
                        <option value="all" {{ $status == 'all' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'الكل' : 'All' }}</option>
                        <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'قيد الانتظار' : 'Pending' }}</option>
                        <option value="submitted" {{ $status == 'submitted' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'تم الإرسال' : 'Submitted' }}</option>
                        <option value="approved" {{ $status == 'approved' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'معتمد' : 'Approved' }}</option>
                        <option value="rejected" {{ $status == 'rejected' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'مرفوض' : 'Rejected' }}</option>
                        <option value="transferred" {{ $status == 'transferred' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'تم التحويل' : 'Transferred' }}</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-merp w-100">
                        <i class="bi bi-search me-2"></i>
                        {{ app()->getLocale() === 'ar' ? 'بحث' : 'Search' }}
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Mudad Records Table --}}
    <div class="card-merp-modern">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead style="background: linear-gradient(135deg, rgba(23, 162, 184, 0.1) 0%, rgba(37, 99, 235, 0.1) 100%);">
                    <tr>
                        <th style="font-weight: 800; color: #1e3a5f;">#</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الموظف' : 'Employee' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'تاريخ التحويل' : 'Transfer Date' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'مبلغ الراتب' : 'Salary Amount' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'البنك' : 'Bank' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'رقم الملف' : 'File Number' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</th>
                        <th style="font-weight: 800; color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الإجراءات' : 'Actions' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mudad as $record)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle" style="width: 35px; height: 35px; font-size: 0.9rem;">
                                    {{ substr($record->employee->full_name ?? 'N', 0, 1) }}
                                </div>
                                <div>
                                    <strong>{{ $record->employee->full_name ?? 'N/A' }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $record->employee->employee_number ?? '' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $record->transfer_date->format('Y-m-d') }}</td>
                        <td>
                            <strong class="text-success">{{ number_format($record->salary_amount, 2) }} {{ app()->getLocale() === 'ar' ? 'ريال' : 'SAR' }}</strong>
                        </td>
                        <td>{{ $record->bank_name ?? 'N/A' }}</td>
                        <td><code>{{ $record->wps_file_number ?? '-' }}</code></td>
                        <td>
                            @php
                                $statusColors = [
                                    'pending' => 'warning',
                                    'submitted' => 'info',
                                    'approved' => 'success',
                                    'rejected' => 'danger',
                                    'transferred' => 'primary'
                                ];
                                $statusLabels = [
                                    'pending' => app()->getLocale() === 'ar' ? 'قيد الانتظار' : 'Pending',
                                    'submitted' => app()->getLocale() === 'ar' ? 'تم الإرسال' : 'Submitted',
                                    'approved' => app()->getLocale() === 'ar' ? 'معتمد' : 'Approved',
                                    'rejected' => app()->getLocale() === 'ar' ? 'مرفوض' : 'Rejected',
                                    'transferred' => app()->getLocale() === 'ar' ? 'تم التحويل' : 'Transferred'
                                ];
                            @endphp
                            <span class="badge bg-{{ $statusColors[$record->status] ?? 'secondary' }}">
                                {{ $statusLabels[$record->status] ?? $record->status }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('modules.hr.mudad.edit', $record->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($record->status === 'pending')
                                    <form action="{{ route('modules.hr.mudad.submit', $record->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-info" onclick="return confirm('{{ app()->getLocale() === 'ar' ? 'هل أنت متأكد من إرسال هذا السجل؟' : 'Are you sure you want to submit this record?' }}')">
                                            <i class="bi bi-send"></i>
                                        </button>
                                    </form>
                                @endif
                                @if($record->status === 'submitted')
                                    <form action="{{ route('modules.hr.mudad.approve', $record->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-check-circle"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                            <p class="text-muted mt-3">{{ app()->getLocale() === 'ar' ? 'لا توجد سجلات' : 'No records found' }}</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $mudad->links() }}
        </div>
    </div>
</div>
@endsection

