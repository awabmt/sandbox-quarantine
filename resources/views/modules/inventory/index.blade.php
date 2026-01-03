@extends('layouts.module')

@section('module-title', app()->getLocale() === 'ar' ? 'المخزون' : 'Inventory')
@section('module-color', '#f59e0b')
@section('module-icon', 'bi-box-seam-fill')

@section('module-content')
<div class="row g-4">
    <!-- الإحصائيات -->
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);">
            <div class="stat-icon">
                <i class="bi bi-box-seam"></i>
            </div>
            <div class="stat-info">
                <h3>0</h3>
                <p>{{ app()->getLocale() === 'ar' ? 'إجمالي المنتجات' : 'Total Products' }}</p>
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
                <p>{{ app()->getLocale() === 'ar' ? 'متوفر' : 'In Stock' }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #e94560 0%, #f472b6 100%);">
            <div class="stat-icon">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
            <div class="stat-info">
                <h3>0</h3>
                <p>{{ app()->getLocale() === 'ar' ? 'مخزون منخفض' : 'Low Stock' }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #6366f1 0%, #818cf8 100%);">
            <div class="stat-icon">
                <i class="bi bi-arrow-down-up"></i>
            </div>
            <div class="stat-info">
                <h3>0</h3>
                <p>{{ app()->getLocale() === 'ar' ? 'الحركات اليوم' : 'Today\'s Movements' }}</p>
            </div>
        </div>
    </div>

    <!-- قائمة المنتجات -->
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ app()->getLocale() === 'ar' ? 'قائمة المنتجات' : 'Products List' }}</h5>
                <button class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i>
                    {{ app()->getLocale() === 'ar' ? 'إضافة منتج' : 'Add Product' }}
                </button>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i>
                    {{ app()->getLocale() === 'ar' ? 'لا توجد منتجات حالياً. ابدأ بإضافة منتج جديد.' : 'No products yet. Start by adding a new product.' }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection







