@extends('layouts.module')

@section('module-title', app()->getLocale() === 'ar' ? 'الصيانة والمتابعة' : 'Maintenance')
@section('module-color', '#0ea5e9')
@section('module-icon', 'bi-tools')

@section('module-content')
<div class="row g-4">
    <!-- الإحصائيات -->
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #0ea5e9 0%, #38bdf8 100%);">
            <div class="stat-icon">
                <i class="bi bi-tools"></i>
            </div>
            <div class="stat-info">
                <h3>0</h3>
                <p>{{ app()->getLocale() === 'ar' ? 'إجمالي الطلبات' : 'Total Requests' }}</p>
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
                <p>{{ app()->getLocale() === 'ar' ? 'قيد المعالجة' : 'Pending' }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #6366f1 0%, #818cf8 100%);">
            <div class="stat-icon">
                <i class="bi bi-gear"></i>
            </div>
            <div class="stat-info">
                <h3>0</h3>
                <p>{{ app()->getLocale() === 'ar' ? 'جاري العمل' : 'In Progress' }}</p>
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
                <p>{{ app()->getLocale() === 'ar' ? 'مكتمل' : 'Completed' }}</p>
            </div>
        </div>
    </div>

    <!-- قائمة طلبات الصيانة -->
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ app()->getLocale() === 'ar' ? 'طلبات الصيانة' : 'Maintenance Requests' }}</h5>
                <button class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i>
                    {{ app()->getLocale() === 'ar' ? 'طلب جديد' : 'New Request' }}
                </button>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i>
                    {{ app()->getLocale() === 'ar' ? 'لا توجد طلبات صيانة حالياً. ابدأ بإضافة طلب جديد.' : 'No maintenance requests yet. Start by adding a new request.' }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection







