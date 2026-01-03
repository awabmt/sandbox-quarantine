@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'الهيكل التنظيمي' : 'Organization Chart')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-diagram-3-fill me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'الهيكل التنظيمي' : 'Organization Chart' }}
        </h2>
        <button class="btn btn-merp-outline">
            <i class="bi bi-download me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'تصدير PDF' : 'Export PDF' }}
        </button>
    </div>

    <div class="card-merp-modern">
        <div id="org-chart" class="p-4">
            @forelse($departments as $dept)
            <div class="dept-section mb-5">
                <div class="dept-header mb-3" style="background: linear-gradient(135deg, rgba(23, 162, 184, 0.1) 0%, rgba(37, 99, 235, 0.1) 100%); padding: 20px; border-radius: 12px; border-right: 4px solid #17a2b8;">
                    <h4 class="mb-1" style="color: #1e3a5f; font-weight: 800;">
                        <i class="bi bi-building me-2"></i>
                        {{ $dept->name }}
                    </h4>
                    <p class="mb-0 text-muted small">
                        {{ app()->getLocale() === 'ar' ? 'عدد الموظفين:' : 'Employees:' }} <strong>{{ $dept->employees_count ?? 0 }}</strong>
                    </p>
                </div>

                <div class="row g-3">
                    @forelse($dept->employees ?? [] as $employee)
                    <div class="col-md-3">
                        <div class="employee-card text-center p-3" style="background: white; border: 2px solid rgba(23, 162, 184, 0.1); border-radius: 12px; transition: all 0.3s;">
                            <div class="avatar-circle mx-auto mb-2" style="width: 50px; height: 50px; background: linear-gradient(135deg, #17a2b8 0%, #2563eb 100%);">
                                {{ substr($employee->name ?? 'N', 0, 1) }}
                            </div>
                            <h6 class="mb-1 fw-bold" style="color: #1e3a5f;">{{ $employee->name ?? 'N/A' }}</h6>
                            <p class="mb-0 small text-muted">{{ $employee->position->name ?? 'N/A' }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="col-12">
                        <p class="text-muted text-center py-3">
                            {{ app()->getLocale() === 'ar' ? 'لا يوجد موظفين في هذا القسم' : 'No employees in this department' }}
                        </p>
                    </div>
                    @endforelse
                </div>
            </div>
            @empty
            <div class="text-center py-5">
                <i class="bi bi-diagram-3" style="font-size: 4rem; color: #94a3b8;"></i>
                <p class="mt-3 text-muted">
                    {{ app()->getLocale() === 'ar' ? 'لا توجد أقسام مسجلة' : 'No departments found' }}
                </p>
            </div>
            @endforelse
        </div>
    </div>
</div>

<style>
.employee-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 24px rgba(23, 162, 184, 0.15);
    border-color: #17a2b8 !important;
}
</style>
@endsection




