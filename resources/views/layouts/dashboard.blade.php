<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('app.dashboard')) - MERP</title>
    
    <!-- Cairo Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Bootstrap RTL/LTR -->
    @if(app()->getLocale() === 'ar')
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    @endif
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- MERP Brand Identity -->
    <link href="{{ asset('css/merp-brand.css') }}" rel="stylesheet">
    
    <!-- MERP Modern UI -->
    <link href="{{ asset('css/merp-modern.css') }}" rel="stylesheet">
    
    <!-- Custom Scrollbar -->
    <link href="{{ asset('css/scrollbar.css') }}" rel="stylesheet">
    
    @stack('styles')
    
    <style>
        :root {
            --sidebar-width: 280px;
            --merp-navy: #1e3a5f;
            --merp-teal: #17a2b8;
            --merp-blue: #2563eb;
            --merp-gradient: linear-gradient(135deg, #17a2b8 0%, #2563eb 100%);
            --merp-light: #f8fafc;
            --merp-dark: #0f1f2e;
            --merp-success: #10b981;
        }

        * {
            font-family: 'Cairo', sans-serif !important;
        }

        body {
            background-color: var(--merp-light);
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #1e3a5f 0%, #0f1f2e 100%);
            min-height: 100vh;
            position: fixed;
            top: 0;
            {{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 0;
            z-index: 1000;
            transition: all 0.3s ease;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.15);
        }
        
        /* Collapsed Sidebar */
        .sidebar.collapsed {
            width: 80px;
        }
        
        .sidebar.collapsed .brand-logo-container,
        .sidebar.collapsed .merp-logo-text,
        .sidebar.collapsed .nav-link span,
        .sidebar.collapsed .sidebar-section,
        .sidebar.collapsed small {
            opacity: 0;
            width: 0;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .sidebar.collapsed .merp-logo-container {
            padding: 12px !important;
            justify-content: center;
        }
        
        .sidebar.collapsed .merp-logo-icon {
            margin: 0 auto;
        }
        
        .sidebar.collapsed .nav-link {
            justify-content: center;
            padding: 14px !important;
            margin: 5px 10px;
        }
        
        .sidebar.collapsed .nav-link i {
            margin: 0 !important;
        }
        
        .sidebar.collapsed .sidebar-brand {
            padding: 20px 10px;
        }
        
        .sidebar-toggle {
            position: absolute;
            top: 20px;
            {{ app()->getLocale() === 'ar' ? 'left' : 'right' }}: 15px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 10;
        }
        
        .sidebar-toggle:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: scale(1.1);
        }
        
        .sidebar.collapsed .sidebar-toggle {
            {{ app()->getLocale() === 'ar' ? 'left' : 'right' }}: 50%;
            transform: translateX({{ app()->getLocale() === 'ar' ? '' : '-' }}50%);
        }
        
        .sidebar.collapsed .sidebar-toggle i {
            transform: rotate(180deg);
        }

        .sidebar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 10% 20%, rgba(23, 162, 184, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 90% 80%, rgba(37, 99, 235, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        .sidebar-brand {
            padding: 30px 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            position: relative;
            z-index: 1;
        }

        .sidebar-brand .brand-logo-container {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 10px;
        }
        
        .sidebar-brand .merp-logo-container {
            background: rgba(255, 255, 255, 1) !important;
            padding: 12px 20px !important;
            border-radius: 16px !important;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25), 0 0 0 1px rgba(255, 255, 255, 0.5) inset !important;
            border: 2px solid rgba(255, 255, 255, 0.4) !important;
            backdrop-filter: blur(10px) !important;
            transition: all 0.3s ease !important;
        }
        
        .sidebar-brand .merp-logo-container:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3), 0 0 0 1px rgba(255, 255, 255, 0.6) inset !important;
        }
        
        .sidebar-brand .merp-logo-text {
            color: #1e3a5f !important;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.05) !important;
        }
        
        .sidebar-brand .merp-logo-icon {
            background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%) !important;
            box-shadow: 0 4px 15px rgba(0, 168, 156, 0.4), 0 0 0 2px rgba(255, 255, 255, 0.3) inset !important;
        }

        .sidebar-brand small {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .sidebar-menu {
            padding: 20px 0;
            max-height: calc(100vh - 100px);
            overflow-y: auto;
        }

        /* Scrollbar for Sidebar */
        .sidebar-menu::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar-menu::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }

        .sidebar-menu::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 10px;
        }

        .sidebar-menu::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        .sidebar-menu .nav-link {
            color: rgba(255, 255, 255, 0.75);
            padding: 14px 25px;
            margin: 5px 15px;
            border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            gap: 14px;
            font-weight: 600;
            font-size: 0.95rem;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .sidebar-menu .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            {{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(180deg, #17a2b8 0%, #2563eb 100%);
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        .sidebar-menu .nav-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.1);
            transform: translateX({{ app()->getLocale() === 'ar' ? '-' : '' }}5px);
        }

        .sidebar-menu .nav-link:hover::before {
            transform: scaleY(1);
        }

        .sidebar-menu .nav-link.active {
            color: white;
            background: linear-gradient(90deg, rgba(23, 162, 184, 0.2) 0%, rgba(37, 99, 235, 0.2) 100%);
            box-shadow: 0 4px 15px rgba(23, 162, 184, 0.2);
        }

        .sidebar-menu .nav-link.active::before {
            transform: scaleY(1);
        }

        .sidebar-menu .nav-link i {
            font-size: 1.3rem;
            width: 28px;
            text-align: center;
        }

        .sidebar-section {
            padding: 20px 25px 10px;
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: 800;
            position: relative;
            z-index: 1;
        }

        /* Main Content */
        .main-content {
            margin-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: var(--sidebar-width);
            min-height: 100vh;
            max-height: 100vh;
            overflow-y: auto;
            transition: margin 0.3s ease;
        }
        
        .sidebar.collapsed ~ .main-content {
            margin-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 80px;
        }

        /* Scrollbar for Main Content */
        .main-content::-webkit-scrollbar {
            width: 8px;
        }

        .main-content::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .main-content::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #17a2b8 0%, #3d5a9e 100%);
            border-radius: 10px;
        }

        .main-content::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #138496 0%, #2d4a7e 100%);
        }

        /* Top Navbar */
        .top-navbar {
            background: white;
            padding: 20px 35px;
            box-shadow: 0 2px 20px rgba(30, 58, 95, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(10px);
        }

        .page-title-modern {
            font-size: 1.75rem;
            font-weight: 800;
            background: linear-gradient(135deg, #1e3a5f 0%, #17a2b8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin: 0;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #17a2b8 0%, #2563eb 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 800;
            font-size: 1.1rem;
            box-shadow: 0 4px 12px rgba(23, 162, 184, 0.3);
        }

        /* Content Area */
        .content-area {
            padding: 30px;
        }

        /* Cards */
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 4px 20px rgba(30, 58, 95, 0.08);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #17a2b8 0%, #2563eb 100%);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s ease;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 40px rgba(30, 58, 95, 0.15);
        }

        .stat-card:hover::before {
            transform: scaleX(1);
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            background: linear-gradient(135deg, rgba(23, 162, 184, 0.1) 0%, rgba(37, 99, 235, 0.1) 100%);
            transition: all 0.3s ease;
        }

        .stat-card:hover .stat-icon {
            transform: scale(1.1);
            background: linear-gradient(135deg, #17a2b8 0%, #2563eb 100%);
            color: white !important;
        }

        .module-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .module-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .module-icon {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 20px;
            color: white;
        }

        .btn-merp {
            background: var(--merp-gradient);
            border: none;
            color: white;
            padding: 12px 28px;
            border-radius: 10px;
            font-weight: 700;
            transition: all 0.3s ease;
        }

        .btn-merp:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(23, 162, 184, 0.4);
            color: white;
        }

        .btn-merp-outline {
            background: transparent;
            border: 2px solid var(--merp-secondary);
            color: var(--merp-secondary);
            padding: 10px 26px;
            border-radius: 10px;
            font-weight: 700;
        }

        .btn-merp-outline:hover {
            background: var(--merp-gradient);
            color: white;
            border-color: transparent;
        }

        @media (max-width: 991px) {
            .sidebar {
                transform: translateX({{ app()->getLocale() === 'ar' ? '' : '-' }}100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin: 0;
            }
        }

        @yield('styles')
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <button class="sidebar-toggle" id="sidebarToggle" title="{{ app()->getLocale() === 'ar' ? 'تقليص/توسيع القائمة' : 'Collapse/Expand Sidebar' }}">
            <i class="bi bi-{{ app()->getLocale() === 'ar' ? 'chevron-right' : 'chevron-left' }}"></i>
        </button>
        <div class="sidebar-brand">
            <div class="brand-logo-container">
                @include('components.merp-logo', ['size' => 'default', 'variant' => 'inverted'])
            </div>
            <small style="color: rgba(255, 255, 255, 0.7); font-size: 0.75rem; font-weight: 600; margin-top: 8px; display: block;">
                {{ app()->getLocale() === 'ar' ? 'منصة إدارة الأعمال المتكاملة' : 'Integrated Business Platform' }}
            </small>
        </div>

        <nav class="sidebar-menu">
            <a href="{{ route('launcher') }}" class="nav-link {{ request()->routeIs('launcher') ? 'active' : '' }}">
                <i class="bi bi-grid-3x3-gap-fill"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'البرامج' : 'Launcher' }}</span>
            </a>
            
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Dashboard' }}</span>
            </a>

            <div class="sidebar-section">{{ app()->getLocale() === 'ar' ? 'البرامج' : 'MODULES' }}</div>
            
            @php
                $modules = [
                    ['code' => 'hr', 'name_ar' => 'الموارد البشرية', 'name_en' => 'HR', 'icon' => 'bi-people-fill'],
                    ['code' => 'accounting', 'name_ar' => 'الحسابات', 'name_en' => 'Accounting', 'icon' => 'bi-calculator-fill'],
                    ['code' => 'inventory', 'name_ar' => 'المخزون', 'name_en' => 'Inventory', 'icon' => 'bi-box-seam-fill'],
                    ['code' => 'sales', 'name_ar' => 'المبيعات', 'name_en' => 'Sales', 'icon' => 'bi-cart-fill'],
                    ['code' => 'projects', 'name_ar' => 'المشاريع', 'name_en' => 'Projects', 'icon' => 'bi-kanban-fill'],
                    ['code' => 'maintenance', 'name_ar' => 'الصيانة', 'name_en' => 'Maintenance', 'icon' => 'bi-tools'],
                ];
            @endphp

            @foreach($modules as $module)
                @php
                    $routeName = 'modules.' . $module['code'];
                    // Special handling for HR module
                    if ($module['code'] === 'hr') {
                        $routeName = 'modules.hr.index';
                    }
                    // Special handling for Accounting module
                    if ($module['code'] === 'accounting') {
                        $routeName = 'accounting.index';
                    }
                @endphp
                <a href="{{ route($routeName) }}" class="nav-link {{ request()->routeIs('modules.' . $module['code'] . '*') || ($module['code'] === 'hr' && request()->routeIs('modules.hr.index')) || ($module['code'] === 'accounting' && request()->routeIs('accounting.*')) ? 'active' : '' }}">
                    <i class="bi {{ $module['icon'] }}"></i>
                    <span>{{ app()->getLocale() === 'ar' ? $module['name_ar'] : $module['name_en'] }}</span>
                </a>
            @endforeach

            <div class="sidebar-section">{{ app()->getLocale() === 'ar' ? 'الإعدادات' : 'SETTINGS' }}</div>

            <a href="{{ route('subscriptions.index') }}" class="nav-link {{ request()->routeIs('subscriptions.*') ? 'active' : '' }}">
                <i class="bi bi-credit-card-fill"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'الاشتراكات' : 'Subscriptions' }}</span>
            </a>

            @if(auth()->user()->isAdmin())
                <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'المستخدمين' : 'Users' }}</span>
                </a>
            @endif

            <a href="{{ route('profile') }}" class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}">
                <i class="bi bi-person-fill"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'الملف الشخصي' : 'Profile' }}</span>
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn d-lg-none" onclick="toggleSidebar()">
                    <i class="bi bi-list fs-4"></i>
                </button>
                <h1 class="page-title-modern">@yield('page-title', app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Dashboard')</h1>
            </div>

            <div class="d-flex align-items-center gap-4">
                <!-- Language Switcher -->
                <div class="dropdown">
                    <button class="btn btn-sm" data-bs-toggle="dropdown">
                        <i class="bi bi-translate fs-5"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('locale.switch', 'ar') }}">العربية</a></li>
                        <li><a class="dropdown-item" href="{{ route('locale.switch', 'en') }}">English</a></li>
                    </ul>
                </div>

                <!-- User Menu -->
                <div class="dropdown">
                    <div class="d-flex align-items-center gap-2" data-bs-toggle="dropdown" style="cursor: pointer;">
                        <div class="user-avatar">
                            {{ auth()->user()->initials }}
                        </div>
                        <div class="d-none d-md-block">
                            <div class="fw-bold">{{ auth()->user()->name }}</div>
                            <small class="text-muted">{{ $currentTenant->name ?? '' }}</small>
                        </div>
                        <i class="bi bi-chevron-down"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="bi bi-person me-2"></i> {{ app()->getLocale() === 'ar' ? 'الملف الشخصي' : 'Profile' }}</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i> {{ app()->getLocale() === 'ar' ? 'تسجيل الخروج' : 'Logout' }}
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Fixed Alerts Container (Top Left) -->
        <div class="alert-fixed-container">
            @if(session('company_code'))
                <div class="alert alert-success alert-large alert-dismissible fade show" role="alert" style="border-radius: 20px; border: 3px solid #10b981; box-shadow: 0 10px 30px rgba(16, 185, 129, 0.2);">
                    <h5 class="alert-heading fw-bold mb-2">
                        <i class="bi bi-check-circle me-2"></i>
                        {{ app()->getLocale() === 'ar' ? 'مرحباً بك في MERP!' : 'Welcome to MERP!' }}
                    </h5>
                    <p class="mb-2 fw-semibold">{{ app()->getLocale() === 'ar' ? 'كود شركتك الفريد:' : 'Your unique company code:' }}</p>
                    <div class="d-inline-block p-3 rounded mb-2" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);">
                        <h3 class="mb-0 fw-bold" style="font-family: 'Courier New', monospace; letter-spacing: 3px;">
                            {{ session('company_code') }}
                        </h3>
                    </div>
                    <p class="mb-2 small">
                        <i class="bi bi-info-circle me-1"></i>
                        {{ app()->getLocale() === 'ar' ? 'احفظ هذا الكود! ستحتاجه عند تسجيل الدخول مرة أخرى' : 'Save this code! You will need it to login again' }}
                    </p>
                    <button type="button" class="btn btn-light btn-sm" onclick="copyCompanyCode()" style="border-radius: 12px; font-weight: 700;">
                        <i class="bi bi-clipboard me-2"></i>
                        {{ app()->getLocale() === 'ar' ? 'نسخ الكود' : 'Copy Code' }}
                    </button>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    {{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="bi bi-info-circle me-2"></i>
                    {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>

        <!-- Content Area -->
        <div class="content-area">
            @yield('content')
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Auto-hide notifications after 4 seconds -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert-fixed-container .alert');
            alerts.forEach(function(alert) {
                // Auto-hide after 4 seconds
                setTimeout(function() {
                    alert.classList.add('alert-hiding');
                    setTimeout(function() {
                        alert.remove();
                    }, 300);
                }, 4000);
            });
        });
    </script>
    
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }

        function copyCompanyCode() {
            const companyCode = '{{ session('company_code') }}';
            if (companyCode) {
                navigator.clipboard.writeText(companyCode).then(function() {
                    alert('{{ app()->getLocale() === 'ar' ? 'تم نسخ الكود بنجاح!' : 'Code copied successfully!' }}');
                }, function(err) {
                    console.error('Failed to copy: ', err);
                });
            }
        }
    </script>
    
    <!-- MERP Loader -->
    <script src="{{ asset('js/merp-loader.js') }}"></script>

    <!-- Sidebar Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('sidebarToggle');
            const mainContent = document.querySelector('.main-content');
            
            // Load saved state from localStorage
            const savedState = localStorage.getItem('sidebarCollapsed');
            if (savedState === 'true') {
                sidebar.classList.add('collapsed');
                if (mainContent) {
                    mainContent.style.margin{{ app()->getLocale() === 'ar' ? 'Right' : 'Left' }} = '80px';
                }
            }
            
            // Toggle sidebar
            if (toggleBtn) {
                toggleBtn.addEventListener('click', function() {
                    sidebar.classList.toggle('collapsed');
                    const isCollapsed = sidebar.classList.contains('collapsed');
                    
                    // Save state to localStorage
                    localStorage.setItem('sidebarCollapsed', isCollapsed);
                    
                    // Adjust main content margin
                    if (mainContent) {
                        if (isCollapsed) {
                            mainContent.style.margin{{ app()->getLocale() === 'ar' ? 'Right' : 'Left' }} = '80px';
                        } else {
                            mainContent.style.margin{{ app()->getLocale() === 'ar' ? 'Right' : 'Left' }} = '280px';
                        }
                    }
                });
            }
        });
        <script src="{{ asset('js/merp-loader.js') }}"></script>

    </script>
    
    @yield('scripts')
</body>
</html>
