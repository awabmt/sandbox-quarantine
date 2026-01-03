<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MERP HR Mobile - معاينة</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/merp-brand.css') }}" rel="stylesheet">
    <style>
        * {
            font-family: 'Cairo', sans-serif;
        }
        body {
            background: linear-gradient(135deg, #2B5BA4 0%, #1BB5A4 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .phone-container {
            max-width: 375px;
            margin: 0 auto;
            background: #000;
            border-radius: 30px;
            padding: 10px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .phone-screen {
            background: #F1F5F9;
            border-radius: 25px;
            overflow: hidden;
            height: 812px;
            position: relative;
        }
        .app-bar {
            background: #2B5BA4;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .app-bar h5 {
            margin: 0;
            font-weight: 700;
        }
        .screen-content {
            padding: 20px;
            height: calc(100% - 60px);
            overflow-y: auto;
        }
        .welcome-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #2B5BA4;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
        }
        .quick-action {
            background: white;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.2s;
            cursor: pointer;
        }
        .quick-action:hover {
            transform: translateY(-5px);
        }
        .quick-action i {
            font-size: 32px;
            color: #2B5BA4;
            margin-bottom: 10px;
        }
        .bottom-nav {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            border-top: 1px solid #e0e0e0;
            display: flex;
            justify-content: space-around;
            padding: 10px 0;
        }
        .nav-item {
            text-align: center;
            color: #64748B;
            cursor: pointer;
            transition: color 0.2s;
        }
        .nav-item.active {
            color: #2B5BA4;
        }
        .nav-item i {
            font-size: 24px;
            display: block;
            margin-bottom: 5px;
        }
        .nav-item span {
            font-size: 12px;
        }
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .stat-value {
            font-size: 24px;
            font-weight: bold;
            color: #2B5BA4;
        }
        .stat-label {
            font-size: 12px;
            color: #64748B;
        }
        .list-item {
            background: white;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .list-item-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #2B5BA4;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: 15px;
        }
        .badge-status {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-success {
            background: #d4edda;
            color: #155724;
        }
        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }
        .badge-danger {
            background: #f8d7da;
            color: #721c24;
        }
        .screen-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #2B5BA4;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="text-center text-white mb-4">
            <h2>معاينة تطبيق MERP HR Mobile</h2>
            <p class="mb-0">يمكنك التنقل بين الشاشات المختلفة</p>
        </div>
        
        <div class="phone-container">
            <div class="phone-screen">
                <!-- App Bar -->
                <div class="app-bar">
                    <h5>MERP HR</h5>
                    <div>
                        <i class="bi bi-qr-code-scan me-2"></i>
                        <i class="bi bi-person"></i>
                    </div>
                </div>
                
                <!-- Screen Content -->
                <div class="screen-content" id="screenContent">
                    <!-- Dashboard Screen -->
                    <div id="dashboardScreen">
                        <div class="welcome-card">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar">م</div>
                                <div>
                                    <div class="text-muted small">مرحباً</div>
                                    <div class="fw-bold">محمد أحمد</div>
                                    <div class="text-muted small">موظف - قسم الموارد البشرية</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="screen-title">إجراءات سريعة</div>
                        
                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <div class="quick-action">
                                    <i class="bi bi-qr-code-scan"></i>
                                    <div class="fw-semibold">مسح الباركود</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="quick-action">
                                    <i class="bi bi-calendar-plus"></i>
                                    <div class="fw-semibold">طلب إجازة</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="quick-action">
                                    <i class="bi bi-wallet2"></i>
                                    <div class="fw-semibold">الرواتب</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="quick-action">
                                    <i class="bi bi-clock-history"></i>
                                    <div class="fw-semibold">الحضور</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="screen-title">إحصائيات سريعة</div>
                        
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="stat-card">
                                    <div class="stat-value">21</div>
                                    <div class="stat-label">رصيد الإجازات</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-card">
                                    <div class="stat-value">95%</div>
                                    <div class="stat-label">نسبة الحضور</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Attendance Screen -->
                    <div id="attendanceScreen" style="display: none;">
                        <div class="screen-title">حضور اليوم</div>
                        <div class="stat-card">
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
                                <span class="badge-status badge-success">حاضر</span>
                            </div>
                        </div>
                        
                        <div class="screen-title">ملخص الشهر</div>
                        <div class="row g-3 mb-4">
                            <div class="col-4">
                                <div class="stat-card text-center">
                                    <div class="stat-value">22</div>
                                    <div class="stat-label">حاضر</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="stat-card text-center">
                                    <div class="stat-value">1</div>
                                    <div class="stat-label">غائب</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="stat-card text-center">
                                    <div class="stat-value">176</div>
                                    <div class="stat-label">ساعة</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="screen-title">سجل الحضور</div>
                        <div class="list-item">
                            <div class="list-item-icon">
                                <i class="bi bi-check-circle"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">2024-12-10</div>
                                <div class="text-muted small">دخول: 08:15 | خروج: 17:30</div>
                            </div>
                            <span class="badge-status badge-success">حاضر</span>
                        </div>
                        <div class="list-item">
                            <div class="list-item-icon">
                                <i class="bi bi-check-circle"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">2024-12-09</div>
                                <div class="text-muted small">دخول: 08:20 | خروج: 17:25</div>
                            </div>
                            <span class="badge-status badge-success">حاضر</span>
                        </div>
                    </div>
                    
                    <!-- Payroll Screen -->
                    <div id="payrollScreen" style="display: none;">
                        <div class="screen-title">ملخص الرواتب</div>
                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <div class="stat-card">
                                    <div class="stat-value">45,000</div>
                                    <div class="stat-label">إجمالي الراتب</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-card">
                                    <div class="stat-value">42,500</div>
                                    <div class="stat-label">صافي الراتب</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="screen-title">سجل الرواتب</div>
                        <div class="list-item">
                            <div class="list-item-icon">
                                <i class="bi bi-wallet2"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">نوفمبر 2024</div>
                                <div class="text-muted small">الراتب الأساسي: 40,000 | صافي: 42,500</div>
                            </div>
                            <span class="badge-status badge-success">موافق</span>
                        </div>
                        <div class="list-item">
                            <div class="list-item-icon">
                                <i class="bi bi-wallet2"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">أكتوبر 2024</div>
                                <div class="text-muted small">الراتب الأساسي: 40,000 | صافي: 42,500</div>
                            </div>
                            <span class="badge-status badge-success">موافق</span>
                        </div>
                    </div>
                    
                    <!-- Leaves Screen -->
                    <div id="leavesScreen" style="display: none;">
                        <div class="screen-title">رصيد الإجازات</div>
                        <div class="row g-3 mb-4">
                            <div class="col-4">
                                <div class="stat-card text-center">
                                    <div class="stat-value">21</div>
                                    <div class="stat-label">سنوية</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="stat-card text-center">
                                    <div class="stat-value">30</div>
                                    <div class="stat-label">مرضية</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="stat-card text-center">
                                    <div class="stat-value">5</div>
                                    <div class="stat-label">طارئة</div>
                                </div>
                            </div>
                        </div>
                        
                        <button class="btn btn-primary w-100 mb-4" style="background: #2B5BA4; border: none;">
                            <i class="bi bi-plus-circle me-2"></i>طلب إجازة
                        </button>
                        
                        <div class="screen-title">سجل الإجازات</div>
                        <div class="list-item">
                            <div class="list-item-icon">
                                <i class="bi bi-calendar-check"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">إجازة سنوية</div>
                                <div class="text-muted small">من: 2024-12-15 | إلى: 2024-12-20</div>
                            </div>
                            <span class="badge-status badge-warning">معلق</span>
                        </div>
                        <div class="list-item">
                            <div class="list-item-icon">
                                <i class="bi bi-calendar-check"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">إجازة مرضية</div>
                                <div class="text-muted small">من: 2024-11-10 | إلى: 2024-11-12</div>
                            </div>
                            <span class="badge-status badge-success">موافق</span>
                        </div>
                    </div>
                </div>
                
                <!-- Bottom Navigation -->
                <div class="bottom-nav">
                    <div class="nav-item active" onclick="showScreen('dashboard')">
                        <i class="bi bi-speedometer2"></i>
                        <span>الرئيسية</span>
                    </div>
                    <div class="nav-item" onclick="showScreen('attendance')">
                        <i class="bi bi-clock-history"></i>
                        <span>الحضور</span>
                    </div>
                    <div class="nav-item" onclick="showScreen('payroll')">
                        <i class="bi bi-wallet2"></i>
                        <span>الرواتب</span>
                    </div>
                    <div class="nav-item" onclick="showScreen('leaves')">
                        <i class="bi bi-calendar-check"></i>
                        <span>الإجازات</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center text-white mt-4">
            <p class="mb-2">هذه معاينة واجهة التطبيق</p>
            <a href="{{ route('mobile-app') }}" class="btn btn-light">
                <i class="bi bi-arrow-left me-2"></i>العودة إلى صفحة المعلومات
            </a>
        </div>
    </div>
    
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
            });
            event.target.closest('.nav-item').classList.add('active');
        }
    </script>
</body>
</html>


