@extends('layouts.module')

@section('module-title', app()->getLocale() === 'ar' ? 'المبيعات' : 'Sales')
@section('module-color', '#e94560')
@section('module-icon', 'bi-cart-fill')

@section('module-content')
<div class="row g-4">
    <!-- الإحصائيات -->
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #e94560 0%, #f472b6 100%);">
            <div class="stat-icon">
                <i class="bi bi-cart-check"></i>
            </div>
            <div class="stat-info">
                <h3>0</h3>
                <p>{{ app()->getLocale() === 'ar' ? 'إجمالي الطلبات' : 'Total Orders' }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #10b981 0%, #34d399 100%);">
            <div class="stat-icon">
                <i class="bi bi-cash-coin"></i>
            </div>
            <div class="stat-info">
                <h3>0 ر.س</h3>
                <p>{{ app()->getLocale() === 'ar' ? 'المبيعات اليوم' : 'Today\'s Sales' }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #6366f1 0%, #818cf8 100%);">
            <div class="stat-icon">
                <i class="bi bi-people"></i>
            </div>
            <div class="stat-info">
                <h3>0</h3>
                <p>{{ app()->getLocale() === 'ar' ? 'العملاء' : 'Customers' }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);">
            <div class="stat-icon">
                <i class="bi bi-receipt"></i>
            </div>
            <div class="stat-info">
                <h3>0</h3>
                <p>{{ app()->getLocale() === 'ar' ? 'الفواتير' : 'Invoices' }}</p>
            </div>
        </div>
    </div>

    <!-- آخر الطلبات -->
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ app()->getLocale() === 'ar' ? 'آخر الطلبات' : 'Recent Orders' }}</h5>
                <button class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i>
                    {{ app()->getLocale() === 'ar' ? 'طلب جديد' : 'New Order' }}
                </button>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i>
                    {{ app()->getLocale() === 'ar' ? 'لا توجد طلبات حالياً. ابدأ بإضافة طلب جديد.' : 'No orders yet. Start by adding a new order.' }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection







