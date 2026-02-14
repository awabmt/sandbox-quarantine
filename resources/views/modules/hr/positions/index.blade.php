@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'المناصب' : 'Positions')

@section('content')
<div class="container-fluid py-4">
    <div class="page-header-merp">
        <h2 class="page-title-merp">
            <i class="bi bi-briefcase {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
            {{ app()->getLocale() === 'ar' ? 'قائمة المناصب' : 'Positions List' }}
        </h2>
        <a href="{{ route('modules.hr.positions.create') }}" class="btn btn-merp">
            <i class="bi bi-plus-circle me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'إضافة منصب جديد' : 'Add New Position' }}
        </a>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        @forelse($positions ?? [] as $position)
        <div class="col-md-6 col-lg-4">
            <div class="card-merp-modern h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.8rem;">
                        <i class="bi bi-briefcase"></i>
                    </div>
                    @if($position->is_active)
                        <span class="badge bg-success">{{ app()->getLocale() === 'ar' ? 'نشط' : 'Active' }}</span>
                    @else
                        <span class="badge bg-secondary">{{ app()->getLocale() === 'ar' ? 'غير نشط' : 'Inactive' }}</span>
                    @endif
                </div>
                
                <h5 class="mb-2" style="color: #1e3a5f; font-weight: 800;">{{ $position->title ?? 'N/A' }}</h5>
                @if($position->department && $position->department->name)
                    <p class="text-muted small mb-2">
                        <i class="bi bi-building me-1"></i>
                        {{ $position->department->name }}
                    </p>
                @endif
                @if(!empty($position->code))
                    <p class="text-muted small mb-2">
                        <i class="bi bi-hash me-1"></i>
                        {{ app()->getLocale() === 'ar' ? 'الكود:' : 'Code:' }} {{ $position->code }}
                    </p>
                @endif
                @if(!empty($position->min_salary) || !empty($position->max_salary))
                    <p class="text-muted small mb-3">
                        <i class="bi bi-currency-dollar me-1"></i>
                        @if(!empty($position->min_salary) && !empty($position->max_salary))
                            {{ number_format((float)$position->min_salary, 2) }} - {{ number_format((float)$position->max_salary, 2) }} {{ app()->getLocale() === 'ar' ? 'ريال' : 'SAR' }}
                        @elseif(!empty($position->min_salary))
                            {{ app()->getLocale() === 'ar' ? 'من' : 'From' }} {{ number_format((float)$position->min_salary, 2) }} {{ app()->getLocale() === 'ar' ? 'ريال' : 'SAR' }}
                        @elseif(!empty($position->max_salary))
                            {{ app()->getLocale() === 'ar' ? 'حتى' : 'Up to' }} {{ number_format((float)$position->max_salary, 2) }} {{ app()->getLocale() === 'ar' ? 'ريال' : 'SAR' }}
                        @endif
                    </p>
                @elseif(!empty($position->description))
                    <p class="text-muted small mb-3">{{ $position->description }}</p>
                @endif
                
                <div class="d-flex gap-2">
                    <a href="{{ route('modules.hr.positions.show', $position->id) }}" class="btn btn-merp-outline btn-sm flex-grow-1">
                        <i class="bi bi-eye {{ app()->getLocale() === 'ar' ? 'ms-1' : 'me-1' }}"></i>
                        {{ app()->getLocale() === 'ar' ? 'عرض' : 'View' }}
                    </a>
                    <a href="{{ route('modules.hr.positions.edit', $position->id) }}" class="btn btn-merp-outline btn-sm" title="{{ app()->getLocale() === 'ar' ? 'تعديل' : 'Edit' }}">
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
                    {{ app()->getLocale() === 'ar' ? 'لا توجد مناصب مسجلة' : 'No positions found' }}
                </p>
                <a href="{{ route('modules.hr.positions.create') }}" class="btn btn-merp mt-3">
                    <i class="bi bi-plus-circle me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'إضافة منصب جديد' : 'Add New Position' }}
                </a>
            </div>
        </div>
        @endforelse
    </div>

    @if(isset($positions) && $positions->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $positions->links() }}
    </div>
    @endif
</div>
@endsection



