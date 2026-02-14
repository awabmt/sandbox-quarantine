@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'الإدارات' : 'Departments')

@section('content')
<div class="container-fluid py-4">
    <div class="page-header-merp">
        <h2 class="page-title-merp">
            <i class="bi bi-building {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
            {{ app()->getLocale() === 'ar' ? 'قائمة الإدارات' : 'Departments List' }}
        </h2>
        <a href="{{ route('modules.hr.departments.create') }}" class="btn btn-merp">
            <i class="bi bi-plus-circle me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'إضافة قسم جديد' : 'Add New Department' }}
        </a>
    </div>

    <div class="row g-4">
        @forelse($departments as $dept)
        <div class="col-md-6 col-lg-4">
            <div class="card-merp-modern h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #17a2b8 0%, #2563eb 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.8rem;">
                        <i class="bi bi-building"></i>
                    </div>
                    <span class="badge bg-success">{{ $dept->employees_count ?? 0 }} {{ app()->getLocale() === 'ar' ? 'موظف' : 'employees' }}</span>
                </div>
                
                <h5 class="mb-2" style="color: #1e3a5f; font-weight: 800;">{{ $dept->name }}</h5>
                <p class="text-muted small mb-3">{{ $dept->description ?? '' }}</p>
                
                <div class="d-flex gap-2">
                    <a href="{{ route('modules.hr.departments.show', $dept->id) }}" class="btn btn-merp-outline btn-sm flex-grow-1">
                        <i class="bi bi-eye {{ app()->getLocale() === 'ar' ? 'ms-1' : 'me-1' }}"></i>
                        {{ app()->getLocale() === 'ar' ? 'عرض' : 'View' }}
                    </a>
                    <a href="{{ route('modules.hr.departments.edit', $dept->id) }}" class="btn btn-merp-outline btn-sm" title="{{ app()->getLocale() === 'ar' ? 'تعديل' : 'Edit' }}">
                        <i class="bi bi-pencil"></i>
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card-merp-modern text-center py-5">
                <i class="bi bi-inbox" style="font-size: 4rem; color: #94a3b8;"></i>
                <p class="mt-3 text-muted">
                    {{ app()->getLocale() === 'ar' ? 'لا توجد أقسام مسجلة' : 'No departments found' }}
                </p>
            </div>
        </div>
        @endforelse
    </div>

    @if($departments->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $departments->links() }}
    </div>
    @endif
</div>
@endsection




