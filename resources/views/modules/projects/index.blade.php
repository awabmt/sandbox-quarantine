@extends('layouts.module')

@section('module-title', app()->getLocale() === 'ar' ? 'المشاريع' : 'Projects')
@section('module-color', '#8b5cf6')
@section('module-icon', 'bi-kanban-fill')

@section('module-content')
<div class="row g-4">
    <!-- الإحصائيات -->
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #8b5cf6 0%, #a78bfa 100%);">
            <div class="stat-icon">
                <i class="bi bi-kanban"></i>
            </div>
            <div class="stat-info">
                <h3>0</h3>
                <p>{{ app()->getLocale() === 'ar' ? 'إجمالي المشاريع' : 'Total Projects' }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #10b981 0%, #34d399 100%);">
            <div class="stat-icon">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="stat-info">
                <h3>0</h3>
                <p>{{ app()->getLocale() === 'ar' ? 'نشط' : 'Active' }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);">
            <div class="stat-icon">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <div class="stat-info">
                <h3>0</h3>
                <p>{{ app()->getLocale() === 'ar' ? 'قيد التنفيذ' : 'In Progress' }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #e94560 0%, #f472b6 100%);">
            <div class="stat-icon">
                <i class="bi bi-clipboard-check"></i>
            </div>
            <div class="stat-info">
                <h3>0</h3>
                <p>{{ app()->getLocale() === 'ar' ? 'مكتمل' : 'Completed' }}</p>
            </div>
        </div>
    </div>

    <!-- قائمة المشاريع -->
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ app()->getLocale() === 'ar' ? 'قائمة المشاريع' : 'Projects List' }}</h5>
                <button class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i>
                    {{ app()->getLocale() === 'ar' ? 'مشروع جديد' : 'New Project' }}
                </button>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i>
                    {{ app()->getLocale() === 'ar' ? 'لا توجد مشاريع حالياً. ابدأ بإضافة مشروع جديد.' : 'No projects yet. Start by adding a new project.' }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection







