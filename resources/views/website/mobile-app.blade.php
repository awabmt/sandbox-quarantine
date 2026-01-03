@extends('layouts.app')

@section('title', 'MERP HR Mobile App')

@section('content')
<div class="container py-5">
    <div class="row mb-5">
        <div class="col-12 text-center">
            <div class="mb-4">
                <i class="bi bi-phone" style="font-size: 4rem; color: var(--merp-teal);"></i>
            </div>
            <h1 class="display-4 fw-bold mb-3">{{ $appInfo['name'] ?? 'MERP HR Mobile' }}</h1>
            <p class="lead text-muted">{{ $appInfo['description'] ?? 'تطبيق موبايل شامل لإدارة الموارد البشرية' }}</p>
            <div class="badge bg-primary fs-6 px-3 py-2">الإصدار {{ $appInfo['version'] ?? '1.0.0' }}</div>
        </div>
    </div>

    <!-- App Preview Section -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="mb-4 text-center">
                <i class="bi bi-eye text-primary me-2"></i>
                معاينة التطبيق
            </h2>
            <div class="d-flex justify-content-center">
                <div class="phone-container" style="max-width: 375px; background: #000; border-radius: 30px; padding: 10px; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
                    <div class="phone-screen" style="background: #F1F5F9; border-radius: 25px; overflow: hidden; height: 812px; position: relative;">
                        <!-- App Bar -->
                        <div class="app-bar" style="background: #2B5BA4; color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center;">
                            <h5 style="margin: 0; font-weight: 700;">MERP HR</h5>
                            <div>
                                <i class="bi bi-qr-code-scan me-2"></i>
                                <i class="bi bi-person"></i>
                            </div>
                        </div>
                        
                        <!-- Screen Content -->
                        <div class="screen-content" id="screenContent" style="padding: 20px; height: calc(100% - 130px); overflow-y: auto;">
                            <!-- Dashboard Screen -->
                            <div id="dashboardScreen">
                                <div class="welcome-card" style="background: white; border-radius: 12px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar" style="width: 60px; height: 60px; border-radius: 50%; background: #2B5BA4; color: white; display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: bold;">م</div>
                                        <div>
                                            <div class="text-muted small">مرحباً</div>
                                            <div class="fw-bold">محمد أحمد</div>
                                            <div class="text-muted small">موظف - قسم الموارد البشرية</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="screen-title" style="font-size: 20px; font-weight: 700; margin-bottom: 20px; color: #2B5BA4;">إجراءات سريعة</div>
                                
                                <div class="row g-3 mb-4">
                                    <div class="col-6">
                                        <div class="quick-action" style="background: white; border-radius: 12px; padding: 20px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: transform 0.2s; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                                            <i class="bi bi-qr-code-scan" style="font-size: 32px; color: #2B5BA4; margin-bottom: 10px;"></i>
                                            <div class="fw-semibold">مسح الباركود</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="quick-action" style="background: white; border-radius: 12px; padding: 20px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: transform 0.2s; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                                            <i class="bi bi-calendar-plus" style="font-size: 32px; color: #1BB5A4; margin-bottom: 10px;"></i>
                                            <div class="fw-semibold">طلب إجازة</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="quick-action" style="background: white; border-radius: 12px; padding: 20px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: transform 0.2s; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                                            <i class="bi bi-wallet2" style="font-size: 32px; color: #FF9800; margin-bottom: 10px;"></i>
                                            <div class="fw-semibold">الرواتب</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="quick-action" style="background: white; border-radius: 12px; padding: 20px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: transform 0.2s; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                                            <i class="bi bi-clock-history" style="font-size: 32px; color: #4CAF50; margin-bottom: 10px;"></i>
                                            <div class="fw-semibold">الحضور</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="screen-title" style="font-size: 20px; font-weight: 700; margin-bottom: 20px; color: #2B5BA4;">إحصائيات سريعة</div>
                                
                                <div class="row g-3">
                                    <div class="col-6">
                                        <div class="stat-card" style="background: white; border-radius: 12px; padding: 15px; margin-bottom: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                            <div class="stat-value" style="font-size: 24px; font-weight: bold; color: #2B5BA4;">21</div>
                                            <div class="stat-label" style="font-size: 12px; color: #64748B;">رصيد الإجازات</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="stat-card" style="background: white; border-radius: 12px; padding: 15px; margin-bottom: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                            <div class="stat-value" style="font-size: 24px; font-weight: bold; color: #2B5BA4;">95%</div>
                                            <div class="stat-label" style="font-size: 12px; color: #64748B;">نسبة الحضور</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Attendance Screen -->
                            <div id="attendanceScreen" style="display: none;">
                                <div class="screen-title" style="font-size: 20px; font-weight: 700; margin-bottom: 20px; color: #2B5BA4;">حضور اليوم</div>
                                <div class="stat-card" style="background: white; border-radius: 12px; padding: 15px; margin-bottom: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <div class="text-muted small">وقت الدخول</div>
                                            <div class="fw-bold">08:15 ص</div>
                                        </div>
                                        <div class="text-end">
                                            <div class="text-muted small">وقت الخروج</div>
                                            <div class="fw-bold">-</div>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="badge-status badge-success" style="padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600; background: #d4edda; color: #155724;">حاضر</span>
                                    </div>
                                </div>
                                
                                <div class="screen-title" style="font-size: 20px; font-weight: 700; margin-bottom: 20px; color: #2B5BA4;">ملخص الشهر</div>
                                <div class="row g-3 mb-4">
                                    <div class="col-4">
                                        <div class="stat-card text-center" style="background: white; border-radius: 12px; padding: 15px; margin-bottom: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                            <div class="stat-value" style="font-size: 24px; font-weight: bold; color: #2B5BA4;">22</div>
                                            <div class="stat-label" style="font-size: 12px; color: #64748B;">حاضر</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="stat-card text-center" style="background: white; border-radius: 12px; padding: 15px; margin-bottom: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                            <div class="stat-value" style="font-size: 24px; font-weight: bold; color: #2B5BA4;">1</div>
                                            <div class="stat-label" style="font-size: 12px; color: #64748B;">غائب</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="stat-card text-center" style="background: white; border-radius: 12px; padding: 15px; margin-bottom: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                            <div class="stat-value" style="font-size: 24px; font-weight: bold; color: #2B5BA4;">176</div>
                                            <div class="stat-label" style="font-size: 12px; color: #64748B;">ساعة</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="screen-title" style="font-size: 20px; font-weight: 700; margin-bottom: 20px; color: #2B5BA4;">سجل الحضور</div>
                                <div class="list-item" style="background: white; border-radius: 8px; padding: 15px; margin-bottom: 10px; display: flex; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                                    <div class="list-item-icon" style="width: 40px; height: 40px; border-radius: 50%; background: #2B5BA4; color: white; display: flex; align-items: center; justify-content: center; margin-left: 15px;">
                                        <i class="bi bi-check-circle"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold">2024-12-10</div>
                                        <div class="text-muted small">دخول: 08:15 | خروج: 17:30</div>
                                    </div>
                                    <span class="badge-status badge-success" style="padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600; background: #d4edda; color: #155724;">حاضر</span>
                                </div>
                            </div>
                            
                            <!-- Payroll Screen -->
                            <div id="payrollScreen" style="display: none;">
                                <div class="screen-title" style="font-size: 20px; font-weight: 700; margin-bottom: 20px; color: #2B5BA4;">ملخص الرواتب</div>
                                <div class="row g-3 mb-4">
                                    <div class="col-6">
                                        <div class="stat-card" style="background: white; border-radius: 12px; padding: 15px; margin-bottom: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                            <div class="stat-value" style="font-size: 24px; font-weight: bold; color: #2B5BA4;">45,000</div>
                                            <div class="stat-label" style="font-size: 12px; color: #64748B;">إجمالي الراتب</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="stat-card" style="background: white; border-radius: 12px; padding: 15px; margin-bottom: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                            <div class="stat-value" style="font-size: 24px; font-weight: bold; color: #2B5BA4;">42,500</div>
                                            <div class="stat-label" style="font-size: 12px; color: #64748B;">صافي الراتب</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="screen-title" style="font-size: 20px; font-weight: 700; margin-bottom: 20px; color: #2B5BA4;">سجل الرواتب</div>
                                <div class="list-item" style="background: white; border-radius: 8px; padding: 15px; margin-bottom: 10px; display: flex; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                                    <div class="list-item-icon" style="width: 40px; height: 40px; border-radius: 50%; background: #2B5BA4; color: white; display: flex; align-items: center; justify-content: center; margin-left: 15px;">
                                        <i class="bi bi-wallet2"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold">نوفمبر 2024</div>
                                        <div class="text-muted small">الراتب الأساسي: 40,000 | صافي: 42,500</div>
                                    </div>
                                    <span class="badge-status badge-success" style="padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600; background: #d4edda; color: #155724;">موافق</span>
                                </div>
                            </div>
                            
                            <!-- Leaves Screen -->
                            <div id="leavesScreen" style="display: none;">
                                <div class="screen-title" style="font-size: 20px; font-weight: 700; margin-bottom: 20px; color: #2B5BA4;">رصيد الإجازات</div>
                                <div class="row g-3 mb-4">
                                    <div class="col-4">
                                        <div class="stat-card text-center" style="background: white; border-radius: 12px; padding: 15px; margin-bottom: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                            <div class="stat-value" style="font-size: 24px; font-weight: bold; color: #2B5BA4;">21</div>
                                            <div class="stat-label" style="font-size: 12px; color: #64748B;">سنوية</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="stat-card text-center" style="background: white; border-radius: 12px; padding: 15px; margin-bottom: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                            <div class="stat-value" style="font-size: 24px; font-weight: bold; color: #2B5BA4;">30</div>
                                            <div class="stat-label" style="font-size: 12px; color: #64748B;">مرضية</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="stat-card text-center" style="background: white; border-radius: 12px; padding: 15px; margin-bottom: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                            <div class="stat-value" style="font-size: 24px; font-weight: bold; color: #2B5BA4;">5</div>
                                            <div class="stat-label" style="font-size: 12px; color: #64748B;">طارئة</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <button class="btn btn-primary w-100 mb-4" style="background: #2B5BA4; border: none;">
                                    <i class="bi bi-plus-circle me-2"></i>طلب إجازة
                                </button>
                                
                                <div class="screen-title" style="font-size: 20px; font-weight: 700; margin-bottom: 20px; color: #2B5BA4;">سجل الإجازات</div>
                                <div class="list-item" style="background: white; border-radius: 8px; padding: 15px; margin-bottom: 10px; display: flex; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                                    <div class="list-item-icon" style="width: 40px; height: 40px; border-radius: 50%; background: #2B5BA4; color: white; display: flex; align-items: center; justify-content: center; margin-left: 15px;">
                                        <i class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold">إجازة سنوية</div>
                                        <div class="text-muted small">من: 2024-12-15 | إلى: 2024-12-20</div>
                                    </div>
                                    <span class="badge-status badge-warning" style="padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600; background: #fff3cd; color: #856404;">معلق</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Bottom Navigation -->
                        <div class="bottom-nav" style="position: absolute; bottom: 0; left: 0; right: 0; background: white; border-top: 1px solid #e0e0e0; display: flex; justify-content: space-around; padding: 10px 0;">
                            <div class="nav-item active" onclick="showScreen('dashboard')" style="text-align: center; color: #2B5BA4; cursor: pointer;">
                                <i class="bi bi-speedometer2" style="font-size: 24px; display: block; margin-bottom: 5px;"></i>
                                <span style="font-size: 12px;">الرئيسية</span>
                            </div>
                            <div class="nav-item" onclick="showScreen('attendance')" style="text-align: center; color: #64748B; cursor: pointer;">
                                <i class="bi bi-clock-history" style="font-size: 24px; display: block; margin-bottom: 5px;"></i>
                                <span style="font-size: 12px;">الحضور</span>
                            </div>
                            <div class="nav-item" onclick="showScreen('payroll')" style="text-align: center; color: #64748B; cursor: pointer;">
                                <i class="bi bi-wallet2" style="font-size: 24px; display: block; margin-bottom: 5px;"></i>
                                <span style="font-size: 12px;">الرواتب</span>
                            </div>
                            <div class="nav-item" onclick="showScreen('leaves')" style="text-align: center; color: #64748B; cursor: pointer;">
                                <i class="bi bi-calendar-check" style="font-size: 24px; display: block; margin-bottom: 5px;"></i>
                                <span style="font-size: 12px;">الإجازات</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- App Info -->
    <div class="row mb-5">
        <div class="col-md-6 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="bi bi-info-circle text-primary me-2"></i>
                        معلومات التطبيق
                    </h5>
                    <hr>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <strong>الاسم:</strong> {{ $appInfo['name'] ?? 'MERP HR Mobile' }}
                        </li>
                        <li class="mb-2">
                            <strong>الإصدار:</strong> {{ $appInfo['version'] ?? '1.0.0' }}
                        </li>
                        <li class="mb-2">
                            <strong>المنصة:</strong> {{ $appInfo['platform'] ?? 'Android & iOS' }}
                        </li>
                        <li class="mb-2">
                            <strong>المسار:</strong> <code>{{ $appInfo['location'] ?? '/mobile_app' }}</code>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="bi bi-palette text-primary me-2"></i>
                        الألوان والهوية البصرية
                    </h5>
                    <hr>
                    <div class="row g-3">
                        @php
                            $colors = $colors ?? [
                                'Primary' => '#2B5BA4',
                                'Secondary' => '#1BB5A4',
                                'Success' => '#10B981',
                                'Warning' => '#F59E0B',
                                'Danger' => '#EF4444'
                            ];
                        @endphp
                        @foreach($colors as $name => $color)
                        <div class="col-6">
                            <div class="d-flex align-items-center gap-2">
                                <div style="width: 30px; height: 30px; background-color: {{ $color }}; border-radius: 4px; border: 1px solid #ddd;"></div>
                                <div>
                                    <div class="fw-semibold">{{ $name }}</div>
                                    <small class="text-muted">{{ $color }}</small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <hr>
                    <div class="mt-3">
                        <strong>الخط:</strong> Cairo
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="mb-4">
                <i class="bi bi-star-fill text-warning me-2"></i>
                المميزات الرئيسية
            </h2>
            <div class="row g-4">
                @php
                    $features = $features ?? [
                        [
                            'icon' => 'qr-code-scan',
                            'title' => 'مسح الباركود',
                            'items' => ['تسجيل الحضور', 'تسجيل الخروج', 'مسح سريع']
                        ],
                        [
                            'icon' => 'calendar-check',
                            'title' => 'إدارة الإجازات',
                            'items' => ['طلب إجازة', 'متابعة الطلبات', 'رصيد الإجازات']
                        ],
                        [
                            'icon' => 'wallet2',
                            'title' => 'الرواتب',
                            'items' => ['عرض الرواتب', 'سجل الرواتب', 'تفاصيل الراتب']
                        ],
                        [
                            'icon' => 'clock-history',
                            'title' => 'الحضور',
                            'items' => ['تسجيل الحضور', 'سجل الحضور', 'إحصائيات']
                        ]
                    ];
                @endphp
                @foreach($features as $feature)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <div class="mb-3">
                                <i class="bi bi-{{ $feature['icon'] }}" style="font-size: 2rem; color: var(--merp-teal);"></i>
                            </div>
                            <h5 class="card-title">{{ $feature['title'] }}</h5>
                            <ul class="list-unstyled mb-0">
                                @foreach($feature['items'] as $item)
                                <li class="mb-2">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    {{ $item }}
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-primary">
                <div class="card-body text-center">
                    <h4 class="mb-4">روابط سريعة</h4>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="{{ route('mobile-app-preview') }}" class="btn btn-outline-primary">
                            <i class="bi bi-eye me-2"></i>معاينة التطبيق
                        </a>
                        <a href="{{ route('home') }}" class="btn btn-outline-primary">
                            <i class="bi bi-house me-2"></i>الصفحة الرئيسية
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
    }
    code {
        background-color: #f8f9fa;
        padding: 2px 6px;
        border-radius: 4px;
        font-size: 0.9em;
    }
    .phone-container {
        transition: transform 0.3s;
    }
    .phone-container:hover {
        transform: scale(1.02);
    }
</style>

<script>
    function showScreen(screen) {
        // Hide all screens
        document.getElementById('dashboardScreen').style.display = 'none';
        document.getElementById('attendanceScreen').style.display = 'none';
        document.getElementById('payrollScreen').style.display = 'none';
        document.getElementById('leavesScreen').style.display = 'none';
        
        // Show selected screen
        document.getElementById(screen + 'Screen').style.display = 'block';
        
        // Update nav items
        document.querySelectorAll('.nav-item').forEach(item => {
            item.classList.remove('active');
            item.style.color = '#64748B';
        });
        
        event.target.closest('.nav-item').classList.add('active');
        event.target.closest('.nav-item').style.color = '#2B5BA4';
    }
</script>
@endsection


