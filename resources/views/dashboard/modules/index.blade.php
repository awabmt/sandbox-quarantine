@extends('layouts.dashboard')

@section('title', $module['name'])
@section('page-title', $module['name'])

@section('content')
<!-- Module Header -->
<div class="card border-0 mb-4" style="background: {{ $module['color'] }}; border-radius: 20px;">
    <div class="card-body p-4">
        <div class="row align-items-center">
            <div class="col-auto">
                <div class="rounded-circle d-flex align-items-center justify-content-center" 
                     style="width: 70px; height: 70px; background: rgba(255,255,255,0.2);">
                    <i class="bi {{ $module['icon'] }} text-white" style="font-size: 2rem;"></i>
                </div>
            </div>
            <div class="col">
                <h3 class="text-white fw-bold mb-1">{{ $module['name'] }}</h3>
                <p class="text-white-50 mb-0">{{ $module['description'] }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Module Content -->
<div class="row g-4">
    <!-- Quick Stats -->
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
                    <i class="bi bi-graph-up"></i>
                </div>
                <div class="ms-3">
                    <h3 class="fw-bold mb-0">0</h3>
                    <span class="text-muted">إجمالي السجلات</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="stat-icon" style="background: rgba(99, 102, 241, 0.1); color: #6366f1;">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div class="ms-3">
                    <h3 class="fw-bold mb-0">0</h3>
                    <span class="text-muted">هذا الشهر</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="stat-icon" style="background: rgba(240, 165, 0, 0.1); color: #f0a500;">
                    <i class="bi bi-lightning"></i>
                </div>
                <div class="ms-3">
                    <h3 class="fw-bold mb-0">0</h3>
                    <span class="text-muted">قيد المعالجة</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Module Actions -->
<div class="card border-0 mt-4" style="border-radius: 20px;">
    <div class="card-body p-5 text-center">
        <div class="mb-4">
            <i class="bi bi-rocket-takeoff text-muted" style="font-size: 4rem;"></i>
        </div>
        <h4 class="fw-bold mb-3">مرحباً ببرنامج {{ $module['name'] }}</h4>
        <p class="text-muted mb-4">
            هذه لوحة تحكم {{ $module['name'] }}. يمكنك من هنا إدارة جميع العمليات المتعلقة بهذا البرنامج.
            <br>
            <small>سيتم إضافة المزيد من الميزات قريباً...</small>
        </p>
        
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <button class="btn btn-merp" disabled>
                <i class="bi bi-plus-lg me-2"></i>
                إضافة جديد
            </button>
            <button class="btn btn-merp-outline" disabled>
                <i class="bi bi-download me-2"></i>
                تصدير البيانات
            </button>
            <button class="btn btn-outline-secondary" disabled>
                <i class="bi bi-gear me-2"></i>
                الإعدادات
            </button>
        </div>
    </div>
</div>

<!-- Module Features (Coming Soon) -->
<div class="row g-4 mt-2">
    @php
        $features = [
            'hr' => ['إدارة الموظفين', 'الرواتب والحضور', 'طلبات الإجازات', 'تقييم الأداء'],
            'accounting' => ['دفتر اليومية', 'الفواتير', 'التقارير المالية', 'الضرائب'],
            'inventory' => ['إدارة المنتجات', 'المخازن', 'الجرد', 'التنبيهات'],
            'sales' => ['العملاء', 'عروض الأسعار', 'الطلبات', 'التقارير'],
            'projects' => ['المشاريع', 'المهام', 'الفرق', 'التتبع'],
            'maintenance' => ['طلبات الصيانة', 'الجدولة', 'التقارير', 'الأصول'],
        ];
        $moduleFeatures = $features[$module['code']] ?? [];
    @endphp
    
    @foreach($moduleFeatures as $feature)
        <div class="col-md-3">
            <div class="card border-0 h-100" style="border-radius: 16px;">
                <div class="card-body text-center py-4">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 50px; height: 50px; background: rgba(148, 163, 184, 0.1);">
                        <i class="bi bi-hourglass-split text-secondary"></i>
                    </div>
                    <h6 class="fw-bold text-secondary mb-0">{{ $feature }}</h6>
                    <small class="text-muted">قريباً</small>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection









