<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'الموارد البشرية') - MERP</title>
    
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
    
    <!-- MERP Brand -->
    <link href="{{ asset('css/merp-brand.css') }}" rel="stylesheet">
    <link href="{{ asset('css/merp-modern.css') }}" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Cairo', sans-serif !important;
        }

        body {
            background: #f8fafc;
            overflow-x: hidden;
        }

        .hr-layout {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles - مطابقة مع الوثيقة: 240px */
        .hr-sidebar {
            width: 240px;
            background: linear-gradient(180deg, #1A237E 0%, #0f1f2e 100%);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: all 300ms ease-in-out;
        }
        
        /* Collapsed Sidebar - مطابقة مع الوثيقة: 64px */
        .hr-sidebar.collapsed {
            width: 64px;
        }
        
        .hr-sidebar.collapsed .brand-logo-container,
        .hr-sidebar.collapsed .merp-logo-text,
        .hr-sidebar.collapsed .menu-link span,
        .hr-sidebar.collapsed .menu-section-title,
        .hr-sidebar.collapsed .brand-subtitle {
            opacity: 0;
            width: 0;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .hr-sidebar.collapsed .merp-logo-container {
            padding: 12px !important;
            justify-content: center;
        }
        
        .hr-sidebar.collapsed .merp-logo-icon {
            margin: 0 auto;
        }
        
        .hr-sidebar.collapsed .menu-link {
            justify-content: center;
            padding: 12px !important;
        }
        
        .hr-sidebar.collapsed .menu-link i {
            margin: 0 !important;
        }
        
        .hr-sidebar.collapsed .sidebar-brand {
            padding: 20px 10px;
        }
        
        .hr-sidebar.collapsed .submenu-link {
            display: none;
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
        
        .hr-sidebar.collapsed .sidebar-toggle {
            {{ app()->getLocale() === 'ar' ? 'left' : 'right' }}: 50%;
            transform: translateX({{ app()->getLocale() === 'ar' ? '' : '-' }}50%);
        }
        
        .hr-sidebar.collapsed .sidebar-toggle i {
            transform: rotate(180deg);
        }

        .hr-sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .hr-sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }

        .hr-sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
        }

        .sidebar-brand {
            padding: 20px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            background: white;
            margin: 10px;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .hr-sidebar.collapsed .sidebar-brand {
            padding: 15px 10px;
            margin: 10px 5px;
        }

        .brand-logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
            flex-direction: column;
        }
        
        .sidebar-brand .merp-logo-container {
            background: transparent !important;
            padding: 0 !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            border: none !important;
            backdrop-filter: none !important;
            width: 100%;
            justify-content: center;
        }
        
        .sidebar-brand .merp-logo-container:hover {
            transform: none !important;
            box-shadow: none !important;
        }
        
        .sidebar-brand .merp-logo-text {
            color: #1e3a5f !important;
            text-shadow: none !important;
            font-size: 1.4rem !important;
        }
        
        .sidebar-brand .merp-logo-icon {
            background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%) !important;
            box-shadow: 0 4px 12px rgba(0, 168, 156, 0.3) !important;
            width: 40px !important;
            height: 40px !important;
        }
        
        .sidebar-brand .merp-logo-icon > div {
            gap: 3px !important;
            padding: 8px !important;
        }
        
        .sidebar-brand .merp-logo-icon > div > div {
            width: 8px !important;
            height: 8px !important;
        }

        .brand-subtitle {
            color: #1e3a5f !important;
            font-size: 1rem !important;
            font-weight: 800 !important;
            margin-top: 12px;
            text-align: center;
            letter-spacing: 0.5px;
            padding-top: 12px;
            border-top: 2px solid rgba(0, 168, 156, 0.2);
            background: linear-gradient(135deg, rgba(0, 168, 156, 0.05) 0%, rgba(59, 130, 246, 0.05) 100%);
            padding: 12px 8px;
            border-radius: 8px;
            margin-top: 15px;
        }
        
        .hr-sidebar.collapsed .brand-subtitle {
            display: none;
        }
        
        [dir="rtl"] .brand-subtitle {
            text-align: center;
        }
        
        [dir="ltr"] .brand-subtitle {
            text-align: center;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .menu-section {
            margin-bottom: 25px;
        }

        .menu-section-title {
            padding: 0 20px 10px;
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .menu-item {
            position: relative;
        }

        .menu-link {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        [dir="ltr"] .menu-link {
            border-left: none;
            border-right: 3px solid transparent;
        }

        .menu-link:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #00A89C;
            padding-right: 25px;
        }

        [dir="ltr"] .menu-link:hover {
            padding-right: 20px;
            padding-left: 25px;
        }

        .menu-link.active {
            background: rgba(0, 168, 156, 0.15);
            color: #00A89C;
            border-left-color: #00A89C;
        }

        [dir="ltr"] .menu-link.active {
            border-left-color: transparent;
            border-right-color: #00A89C;
        }

        .menu-link i {
            width: 24px;
            font-size: 1.2rem;
            margin-left: 12px;
        }

        [dir="ltr"] .menu-link i {
            margin-left: 0;
            margin-right: 12px;
        }

        .menu-link .badge {
            margin-right: auto;
            margin-left: 10px;
            background: #ef4444;
            font-size: 0.7rem;
            padding: 3px 8px;
        }

        [dir="ltr"] .menu-link .badge {
            margin-right: 10px;
            margin-left: auto;
        }

        /* Submenu */
        .submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .submenu.show {
            max-height: 500px;
        }

        .submenu-link {
            display: flex;
            align-items: center;
            padding: 10px 20px 10px 56px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        [dir="ltr"] .submenu-link {
            padding: 10px 56px 10px 20px;
        }

        .submenu-link:hover {
            color: #17a2b8;
            background: rgba(255, 255, 255, 0.03);
        }

        .submenu-link.active {
            color: #17a2b8;
        }

        .submenu-link::before {
            content: '';
            width: 6px;
            height: 6px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            margin-left: 12px;
        }

        [dir="ltr"] .submenu-link::before {
            margin-left: 0;
            margin-right: 12px;
        }

        .menu-toggle {
            margin-right: auto;
            margin-left: 10px;
            transition: transform 0.3s ease;
        }

        [dir="ltr"] .menu-toggle {
            margin-right: 10px;
            margin-left: auto;
        }

        .menu-link.collapsed .menu-toggle {
            transform: rotate(-90deg);
        }

        [dir="ltr"] .menu-link.collapsed .menu-toggle {
            transform: rotate(90deg);
        }

        /* Main Content - مطابقة مع الوثيقة: padding 24px */
        .hr-main {
            flex: 1;
            margin-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 240px;
            min-height: 100vh;
            transition: margin 300ms ease-in-out;
        }

        [dir="ltr"] .hr-main {
            margin-right: 0;
            margin-left: 240px;
        }
        
        .hr-sidebar.collapsed ~ .hr-main {
            margin-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 64px;
        }
        
        [dir="ltr"] .hr-sidebar.collapsed ~ .hr-main {
            margin-right: 0;
            margin-left: 64px;
        }
        
        .hr-content {
            padding: 24px;
            background: #F5F5F5;
        }

        /* كروت الموارد البشرية - تمييز واضح عن الخلفية */
        .hr-content .card-merp-modern {
            background: #ffffff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08), 0 2px 6px rgba(23, 162, 184, 0.06);
            border: 1px solid rgba(0, 168, 156, 0.15);
            transition: all 300ms ease;
            position: relative;
            overflow: hidden;
        }
        .hr-content .card-merp-modern::before {
            content: '';
            position: absolute;
            top: 0;
            {{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(180deg, #00A89C 0%, #3B82F6 100%);
            border-radius: 12px 0 0 12px;
        }
        [dir="ltr"] .hr-content .card-merp-modern::before {
            border-radius: 0 12px 12px 0;
        }
        .hr-content .card-merp-modern:hover {
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1), 0 4px 12px rgba(23, 162, 184, 0.12);
            transform: translateY(-2px);
            border-color: rgba(0, 168, 156, 0.25);
        }

        .hr-topbar {
            background: white;
            padding: 16px 24px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 64px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .page-title {
            font-size: 32px;
            font-weight: 700;
            color: #1A237E;
            margin: 0;
            line-height: 1.6;
        }

        .topbar-actions {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 16px;
            background: linear-gradient(135deg, rgba(0, 168, 156, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%);
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }

        .user-profile:hover {
            background: linear-gradient(135deg, rgba(0, 168, 156, 0.2) 0%, rgba(59, 130, 246, 0.2) 100%);
        }

        .user-profile-dropdown {
            position: absolute;
            top: calc(100% + 10px);
            {{ app()->getLocale() === 'ar' ? 'left' : 'right' }}: 0;
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
            min-width: 220px;
            padding: 8px;
            z-index: 1000;
            display: none;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .user-profile-dropdown.show {
            display: block;
            animation: fadeInDown 0.3s ease-out;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dropdown-item-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #1e3a5f;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .dropdown-item-profile:hover {
            background: linear-gradient(135deg, rgba(0, 168, 156, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%);
            color: #00A89C;
        }

        .dropdown-item-profile i {
            width: 20px;
            font-size: 1.1rem;
        }

        .dropdown-item-profile.danger {
            color: #ef4444;
        }

        .dropdown-item-profile.danger:hover {
            background: rgba(239, 68, 68, 0.1);
            color: #dc2626;
        }

        .dropdown-divider-profile {
            height: 1px;
            background: #e2e8f0;
            margin: 8px 0;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 800;
            font-size: 1rem;
        }

        .user-info {
            text-align: right;
        }

        [dir="ltr"] .user-info {
            text-align: left;
        }

        .user-name {
            font-weight: 700;
            color: #1e3a5f;
            font-size: 0.95rem;
            margin: 0;
        }

        .user-role {
            font-size: 0.75rem;
            color: #94a3b8;
            font-weight: 600;
        }

        /* Card styles from merp-modern.css (platform identity) */
        .card-merp-gradient {
            background: linear-gradient(135deg, #26C6DA 0%, #1E88E5 100%);
            color: white;
            border-radius: 4px;
            padding: 24px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .module-icon-modern {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
        }

        .auth-link {
            color: #00A89C;
            font-weight: 700;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .auth-link:hover {
            color: #3B82F6;
        }

        /* Language Switcher */
        .lang-switcher {
            display: flex;
            background: linear-gradient(135deg, rgba(0, 168, 156, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%);
            border-radius: 50px;
            padding: 4px;
            gap: 4px;
        }

        .lang-btn {
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 700;
            text-decoration: none;
            color: #64748b;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .lang-btn:hover {
            color: #00A89C;
            background: rgba(255, 255, 255, 0.5);
        }

        .lang-btn.active {
            background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(0, 168, 156, 0.3);
        }

        @media (max-width: 768px) {
            .hr-sidebar {
                transform: translateX(-100%);
            }

            [dir="ltr"] .hr-sidebar {
                transform: translateX(100%);
            }

            .hr-main {
                margin-right: 0;
                margin-left: 0;
            }
        }
    </style>

    @yield('styles')
</head>
<body>
    <div class="hr-layout">
        <!-- Sidebar -->
        <aside class="hr-sidebar" id="hrSidebar">
            <button class="sidebar-toggle" id="hrSidebarToggle" type="button">
                <i class="bi bi-chevron-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}"></i>
            </button>
            <div class="sidebar-brand">
                <a href="{{ route('home') }}" class="brand-logo-container" style="text-decoration: none;">
                    @include('components.merp-logo', ['size' => 'default', 'variant' => 'inverted'])
                </a>
                <div class="brand-subtitle">
                    {{ app()->getLocale() === 'ar' ? 'الموارد البشرية' : 'Human Resources' }}
                </div>
            </div>

            <nav class="sidebar-menu">
                @php
                    $tenant = app('tenant');
                    $user = auth()->user();
                    
                    // التحقق من أن المستخدم موظف عادي (بدون user_id) وليس مدير موارد بشرية
                    $employee = \App\Models\HR\Employee::where('tenant_id', $tenant->id)
                        ->where(function($q) use ($user) {
                            $q->where('user_id', $user->id)
                              ->orWhere('email', $user->email);
                        })
                        ->first();
                    
                    // الموظف العادي = موظف بدون user_id مرتبط
                    // مدير الموارد البشرية = موظف له user_id مرتبط (يجب أن يرى كل شيء)
                    $isRegularEmployee = $employee && !$employee->user_id;
                    
                    // المالك والمدير ومدير الموارد البشرية يروا كل شيء
                    $isHRManager = $user->isOwner() || $user->isAdmin() || ($employee && $employee->user_id);
                @endphp
                
                @if($isHRManager)
                <!-- الرئيسية -->
                <div class="menu-section">
                    <div class="menu-section-title">{{ app()->getLocale() === 'ar' ? 'الرئيسية' : 'Main' }}</div>
                    <div class="menu-item">
                        <a href="{{ route('modules.hr.index') }}" class="menu-link {{ request()->routeIs('modules.hr.dashboard') || request()->routeIs('modules.hr.index') ? 'active' : '' }}">
                            <i class="bi bi-speedometer2"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Dashboard' }}</span>
                        </a>
                    </div>
                </div>
                @endif

                @if($isHRManager)
                <!-- إدارة الموظفين -->
                <div class="menu-section">
                    <div class="menu-section-title">{{ app()->getLocale() === 'ar' ? 'إدارة الموظفين' : 'Employee Management' }}</div>
                    
                    <div class="menu-item">
                        <a href="{{ route('modules.hr.employees') }}" class="menu-link {{ request()->routeIs('modules.hr.employees*') ? 'active' : '' }}">
                            <i class="bi bi-people-fill"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'الموظفين' : 'Employees' }}</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a href="{{ route('modules.hr.organization-chart') }}" class="menu-link {{ request()->routeIs('modules.hr.organization-chart') ? 'active' : '' }}">
                            <i class="bi bi-diagram-3-fill"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'الهيكل التنظيمي' : 'Organization Chart' }}</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a href="{{ route('modules.hr.departments') }}" class="menu-link {{ request()->routeIs('modules.hr.departments*') ? 'active' : '' }}">
                            <i class="bi bi-building"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'الإدارات' : 'Departments' }}</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a href="{{ route('modules.hr.positions') }}" class="menu-link {{ request()->routeIs('modules.hr.positions*') ? 'active' : '' }}">
                            <i class="bi bi-briefcase-fill"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'المناصب' : 'Positions' }}</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a href="{{ route('modules.hr.contracts') }}" class="menu-link {{ request()->routeIs('modules.hr.contracts*') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-text"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'العقود' : 'Contracts' }}</span>
                        </a>
                    </div>
                </div>
                @endif

                <!-- الحضور والإجازات -->
                <div class="menu-section">
                    <div class="menu-section-title">{{ app()->getLocale() === 'ar' ? 'الحضور والإجازات' : 'Attendance & Leaves' }}</div>
                    
                    <div class="menu-item">
                        @php $attendanceActive = request()->routeIs('modules.hr.attendance*'); @endphp
                        <a href="#attendanceMenu" class="menu-link {{ $attendanceActive ? '' : 'collapsed' }}" data-bs-toggle="collapse" aria-expanded="{{ $attendanceActive ? 'true' : 'false' }}">
                            <i class="bi bi-clock-history"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'الحضور' : 'Attendance' }}</span>
                            <i class="bi bi-chevron-down menu-toggle"></i>
                        </a>
                        <div class="collapse submenu {{ $attendanceActive ? 'show' : '' }}" id="attendanceMenu">
                            @if($isRegularEmployee)
                                <a href="{{ route('modules.hr.attendance') }}" class="submenu-link {{ request()->routeIs('modules.hr.attendance') ? 'active' : '' }}">{{ app()->getLocale() === 'ar' ? 'سجل الحضور والانصراف' : 'My Attendance Record' }}</a>
                            @else
                                <a href="{{ route('modules.hr.attendance') }}" class="submenu-link {{ request()->routeIs('modules.hr.attendance') && !request()->routeIs('modules.hr.attendance.*') ? 'active' : '' }}">{{ app()->getLocale() === 'ar' ? 'الحضور اليومي' : 'Daily Attendance' }}</a>
                                <a href="{{ route('modules.hr.attendance.records') }}" class="submenu-link {{ request()->routeIs('modules.hr.attendance.records') ? 'active' : '' }}">{{ app()->getLocale() === 'ar' ? 'سجلات الحضور' : 'Attendance Records' }}</a>
                                <a href="{{ route('modules.hr.attendance.sheets') }}" class="submenu-link {{ request()->routeIs('modules.hr.attendance.sheets') ? 'active' : '' }}">{{ app()->getLocale() === 'ar' ? 'دفاتر الحضور' : 'Attendance Sheets' }}</a>
                                <a href="{{ route('modules.hr.attendance.days') }}" class="submenu-link {{ request()->routeIs('modules.hr.attendance.days') ? 'active' : '' }}">{{ app()->getLocale() === 'ar' ? 'أيام العمل' : 'Working Days' }}</a>
                                <a href="{{ route('modules.hr.attendance.sessions') }}" class="submenu-link {{ request()->routeIs('modules.hr.attendance.sessions') ? 'active' : '' }}">{{ app()->getLocale() === 'ar' ? 'سجل الجلسات' : 'Session Logs' }}</a>
                            @endif
                        </div>
                    </div>

                    @if($isHRManager)
                    <div class="menu-item">
                        @php $leavesActive = request()->routeIs('modules.hr.leaves*'); @endphp
                        <a href="#leavesMenu" class="menu-link {{ $leavesActive ? '' : 'collapsed' }}" data-bs-toggle="collapse" aria-expanded="{{ $leavesActive ? 'true' : 'false' }}">
                            <i class="bi bi-calendar-event"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'الإجازات' : 'Leaves' }}</span>
                            <i class="bi bi-chevron-down menu-toggle"></i>
                        </a>
                        <div class="collapse submenu {{ $leavesActive ? 'show' : '' }}" id="leavesMenu">
                            <a href="{{ route('modules.hr.leaves') }}" class="submenu-link {{ request()->routeIs('modules.hr.leaves') && !request()->routeIs('modules.hr.leaves.*') ? 'active' : '' }}">{{ app()->getLocale() === 'ar' ? 'نظرة عامة' : 'Overview' }}</a>
                            <a href="{{ route('modules.hr.leaves.requests') }}" class="submenu-link {{ request()->routeIs('modules.hr.leaves.requests') ? 'active' : '' }}">{{ app()->getLocale() === 'ar' ? 'طلبات الإجازة' : 'Leave Requests' }}</a>
                            <a href="{{ route('modules.hr.leaves.permissions') }}" class="submenu-link {{ request()->routeIs('modules.hr.leaves.permissions') ? 'active' : '' }}">{{ app()->getLocale() === 'ar' ? 'أذونات الإجازة' : 'Leave Permissions' }}</a>
                            <a href="{{ route('modules.hr.leaves.balance') }}" class="submenu-link {{ request()->routeIs('modules.hr.leaves.balance') ? 'active' : '' }}">{{ app()->getLocale() === 'ar' ? 'رصيد الإجازات' : 'Leave Balance' }}</a>
                        </div>
                    </div>

                    <div class="menu-item">
                        @php $shiftsActive = request()->routeIs('modules.hr.shifts*'); @endphp
                        <a href="#shiftsMenu" class="menu-link {{ $shiftsActive ? '' : 'collapsed' }}" data-bs-toggle="collapse" aria-expanded="{{ $shiftsActive ? 'true' : 'false' }}">
                            <i class="bi bi-calendar3"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'الورديات' : 'Shifts' }}</span>
                            <i class="bi bi-chevron-down menu-toggle"></i>
                        </a>
                        <div class="collapse submenu {{ $shiftsActive ? 'show' : '' }}" id="shiftsMenu">
                            <a href="{{ route('modules.hr.shifts.manage') }}" class="submenu-link {{ request()->routeIs('modules.hr.shifts.manage') ? 'active' : '' }}">{{ app()->getLocale() === 'ar' ? 'إدارة الورديات' : 'Shift Management' }}</a>
                            <a href="{{ route('modules.hr.shifts.custom') }}" class="submenu-link {{ request()->routeIs('modules.hr.shifts.custom') ? 'active' : '' }}">{{ app()->getLocale() === 'ar' ? 'الورديات المخصصة' : 'Custom Shifts' }}</a>
                            <a href="{{ route('modules.hr.shifts.schedule') }}" class="submenu-link {{ request()->routeIs('modules.hr.shifts.schedule') ? 'active' : '' }}">{{ app()->getLocale() === 'ar' ? 'جدول الورديات' : 'Shift Schedule' }}</a>
                        </div>
                    </div>
                    @endif
                </div>

                @if($isHRManager)
                <!-- الرواتب والمزايا -->
                <div class="menu-section">
                    <div class="menu-section-title">{{ app()->getLocale() === 'ar' ? 'الرواتب والمزايا' : 'Payroll & Benefits' }}</div>
                    
                    <div class="menu-item">
                        <a href="{{ route('modules.hr.payroll') }}" class="menu-link {{ request()->routeIs('modules.hr.payroll') ? 'active' : '' }}">
                            <i class="bi bi-cash-stack"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'الرواتب' : 'Payroll' }}</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a href="{{ route('modules.hr.payslips') }}" class="menu-link {{ request()->routeIs('modules.hr.payslips*') ? 'active' : '' }}">
                            <i class="bi bi-receipt"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'قسائم الرواتب' : 'Payslips' }}</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a href="{{ route('modules.hr.gosi') }}" class="menu-link {{ request()->routeIs('modules.hr.gosi*') ? 'active' : '' }}">
                            <i class="bi bi-shield-check"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'التأمينات (GOSI)' : 'GOSI' }}</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a href="{{ route('modules.hr.mudad') }}" class="menu-link {{ request()->routeIs('modules.hr.mudad*') ? 'active' : '' }}">
                            <i class="bi bi-shield-lock"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'مدد (WPS)' : 'Mudad (WPS)' }}</span>
                        </a>
                    </div>
                </div>

                <!-- الأنظمة التنظيمية -->
                <div class="menu-section">
                    <div class="menu-section-title">{{ app()->getLocale() === 'ar' ? 'الأنظمة التنظيمية' : 'Regulatory Systems' }}</div>
                    
                    <div class="menu-item">
                        @php $muqeemActive = request()->routeIs('modules.hr.muqeem*'); @endphp
                        <a href="#muqeemMenu" class="menu-link {{ $muqeemActive ? '' : 'collapsed' }}" data-bs-toggle="collapse" aria-expanded="{{ $muqeemActive ? 'true' : 'false' }}">
                            <i class="bi bi-passport"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'مقيم' : 'Muqeem' }}</span>
                            <i class="bi bi-chevron-down menu-toggle"></i>
                        </a>
                        <div class="collapse submenu {{ $muqeemActive ? 'show' : '' }}" id="muqeemMenu">
                            <a href="{{ route('modules.hr.muqeem') }}" class="submenu-link {{ request()->routeIs('modules.hr.muqeem') && !request()->routeIs('modules.hr.muqeem.*') ? 'active' : '' }}">{{ app()->getLocale() === 'ar' ? 'نظرة عامة' : 'Overview' }}</a>
                            @if($isHRManager)
                            <a href="{{ route('modules.hr.muqeem.manage') }}" class="submenu-link {{ request()->routeIs('modules.hr.muqeem.manage') ? 'active' : '' }}" style="background: rgba(59, 130, 246, 0.1); font-weight: 700;">
                                <i class="bi bi-gear me-1"></i>
                                {{ app()->getLocale() === 'ar' ? 'إدارة مقيم' : 'Manage Muqeem' }}
                            </a>
                            @endif
                            <a href="{{ route('modules.hr.muqeem.iqama-renewal') }}" class="submenu-link {{ request()->routeIs('modules.hr.muqeem.iqama-renewal') ? 'active' : '' }}">{{ app()->getLocale() === 'ar' ? 'تجديد الإقامات' : 'Iqama Renewal' }}</a>
                            <a href="{{ route('modules.hr.muqeem.exit-reentry') }}" class="submenu-link {{ request()->routeIs('modules.hr.muqeem.exit-reentry') ? 'active' : '' }}">{{ app()->getLocale() === 'ar' ? 'خروج وعودة' : 'Exit & Re-entry' }}</a>
                            <a href="{{ route('modules.hr.muqeem.final-exit') }}" class="submenu-link {{ request()->routeIs('modules.hr.muqeem.final-exit') ? 'active' : '' }}">{{ app()->getLocale() === 'ar' ? 'خروج نهائي' : 'Final Exit' }}</a>
                        </div>
                    </div>
                </div>
                @endif

                <!-- الطلبات والتقارير -->
                <div class="menu-section">
                    <div class="menu-section-title">{{ app()->getLocale() === 'ar' ? 'الطلبات والتقارير' : 'Requests & Reports' }}</div>
                    
                    <div class="menu-item">
                        <a href="{{ route('modules.hr.requests') }}" class="menu-link {{ request()->routeIs('modules.hr.requests*') ? 'active' : '' }}">
                            <i class="bi bi-inbox"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'الطلبات' : 'Requests' }}</span>
                            @php
                            $tenant = app('tenant');
                            $pendingCount = \App\Models\HR\Leave::where('tenant_id', $tenant->id)->where('status', 'pending')->count();
                            @endphp
                            @if($pendingCount > 0)
                            <span class="badge">{{ $pendingCount }}</span>
                            @endif
                        </a>
                    </div>

                    @if($isHRManager)
                    <div class="menu-item">
                        <a href="{{ route('modules.hr.reports') }}" class="menu-link {{ request()->routeIs('modules.hr.reports*') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-bar-graph"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'التقارير' : 'Reports' }}</span>
                        </a>
                    </div>
                    @endif
                </div>

                @if($isRegularEmployee)
                <!-- الملف الشخصي -->
                <div class="menu-section">
                    <div class="menu-section-title">{{ app()->getLocale() === 'ar' ? 'الملف الشخصي' : 'Profile' }}</div>
                    
                    <div class="menu-item">
                        <a href="{{ route('profile') }}" class="menu-link {{ request()->routeIs('profile*') ? 'active' : '' }}">
                            <i class="bi bi-person-circle"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'الملف الشخصي' : 'My Profile' }}</span>
                        </a>
                    </div>
                </div>
                @else
                <!-- الإعدادات -->
                <div class="menu-section">
                    <div class="menu-section-title">{{ app()->getLocale() === 'ar' ? 'النظام' : 'System' }}</div>
                    
                    <div class="menu-item">
                        <a href="{{ route('modules.hr.settings') }}" class="menu-link {{ request()->routeIs('modules.hr.settings*') ? 'active' : '' }}">
                            <i class="bi bi-gear"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'الإعدادات' : 'Settings' }}</span>
                        </a>
                    </div>
                </div>
                @endif
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="hr-main">
            <!-- Topbar -->
            <div class="hr-topbar">
                <h1 class="page-title">@yield('title', 'لوحة التحكم')</h1>
                
                <div class="topbar-actions">
                    <!-- Language Switcher -->
                    <div class="lang-switcher">
                        <a href="{{ route('locale.switch', 'ar') }}" class="lang-btn {{ app()->getLocale() === 'ar' ? 'active' : '' }}">
                            عربي
                        </a>
                        <a href="{{ route('locale.switch', 'en') }}" class="lang-btn {{ app()->getLocale() === 'en' ? 'active' : '' }}">
                            EN
                        </a>
                    </div>
                    
                    <button class="btn btn-merp-outline btn-sm">
                        <i class="bi bi-bell"></i>
                    </button>

                    <div class="user-profile" id="userProfileDropdown" style="position: relative;">
                        <div class="user-info">
                            <p class="user-name">{{ auth()->user()->name ?? 'أواب محمد' }}</p>
                            <p class="user-role">{{ app()->getLocale() === 'ar' ? 'مدير الموارد البشرية' : 'HR Manager' }}</p>
                        </div>
                        <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'أ', 0, 1)) }}</div>
                        
                        <!-- Dropdown Menu -->
                        <div class="user-profile-dropdown" id="profileDropdownMenu">
                            <a href="{{ route('launcher') }}" class="dropdown-item-profile">
                                <i class="bi bi-grid-3x3-gap"></i>
                                <span>{{ app()->getLocale() === 'ar' ? 'واجهة البرامج' : 'Launcher' }}</span>
                            </a>
                            <div class="dropdown-divider-profile"></div>
                            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                                @csrf
                                <button type="submit" class="dropdown-item-profile danger w-100" style="border: none; background: none; text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};">
                                    <i class="bi bi-box-arrow-right"></i>
                                    <span>{{ app()->getLocale() === 'ar' ? 'تسجيل الخروج' : 'Logout' }}</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notifications -->
            <div class="notifications-container" style="position: fixed; top: 15px; {{ app()->getLocale() === 'ar' ? 'left' : 'right' }}: 15px; z-index: 10000; max-width: 320px;">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show notification-alert" role="alert" style="border-radius: 8px; box-shadow: 0 4px 20px rgba(16, 185, 129, 0.5); border: none; margin-bottom: 8px; padding: 10px 12px; font-size: 0.85rem; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill me-2" style="font-size: 1.1rem;"></i>
                            <div class="flex-grow-1">
                                <strong style="font-size: 0.9rem; font-weight: 700;">{{ app()->getLocale() === 'ar' ? 'نجح!' : 'Success!' }}</strong>
                                <p class="mb-0 mt-1" style="font-size: 0.8rem; opacity: 0.95;">{{ session('success') }}</p>
                            </div>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close" style="opacity: 0.8;"></button>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show notification-alert" role="alert" style="border-radius: 8px; box-shadow: 0 4px 20px rgba(239, 68, 68, 0.5); border: none; margin-bottom: 8px; padding: 10px 12px; font-size: 0.85rem; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white;">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-exclamation-triangle-fill me-2" style="font-size: 1.1rem;"></i>
                            <div class="flex-grow-1">
                                <strong style="font-size: 0.9rem; font-weight: 700;">{{ app()->getLocale() === 'ar' ? 'خطأ!' : 'Error!' }}</strong>
                                <p class="mb-0 mt-1" style="font-size: 0.8rem; opacity: 0.95;">{{ session('error') }}</p>
                            </div>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close" style="opacity: 0.8;"></button>
                        </div>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show notification-alert" role="alert" style="border-radius: 8px; box-shadow: 0 4px 20px rgba(245, 158, 11, 0.5); border: none; margin-bottom: 8px; padding: 10px 12px; font-size: 0.85rem; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-exclamation-triangle-fill me-2" style="font-size: 1.1rem;"></i>
                            <div class="flex-grow-1">
                                <strong style="font-size: 0.9rem; font-weight: 700;">{{ app()->getLocale() === 'ar' ? 'تحذير!' : 'Warning!' }}</strong>
                                <p class="mb-0 mt-1" style="font-size: 0.8rem; opacity: 0.95;">{{ session('warning') }}</p>
                            </div>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close" style="opacity: 0.8;"></button>
                        </div>
                    </div>
                @endif

                @if(session('info'))
                    <div class="alert alert-info alert-dismissible fade show notification-alert" role="alert" style="border-radius: 8px; box-shadow: 0 4px 20px rgba(59, 130, 246, 0.5); border: none; margin-bottom: 8px; padding: 10px 12px; font-size: 0.85rem; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white;">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-info-circle-fill me-2" style="font-size: 1.1rem;"></i>
                            <div class="flex-grow-1">
                                <strong style="font-size: 0.9rem; font-weight: 700;">{{ app()->getLocale() === 'ar' ? 'معلومة' : 'Info' }}</strong>
                                <p class="mb-0 mt-1" style="font-size: 0.8rem; opacity: 0.95;">{{ session('info') }}</p>
                            </div>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close" style="opacity: 0.8;"></button>
                        </div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show notification-alert" role="alert" style="border-radius: 8px; box-shadow: 0 4px 20px rgba(239, 68, 68, 0.5); border: none; margin-bottom: 8px; padding: 10px 12px; font-size: 0.85rem; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white;">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-exclamation-triangle-fill me-2" style="font-size: 1.1rem; margin-top: 2px;"></i>
                            <div class="flex-grow-1">
                                <strong style="font-size: 0.9rem; font-weight: 700;">{{ app()->getLocale() === 'ar' ? 'يوجد أخطاء!' : 'Errors Found!' }}</strong>
                                <ul class="mb-0 mt-1 ps-3" style="font-size: 0.75rem; opacity: 0.95;">
                                    @foreach($errors->all() as $error)
                                        <li style="margin-bottom: 3px;">{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close" style="opacity: 0.8;"></button>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Page Content -->
            <div class="hr-content">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Auto-hide notifications after 5 seconds -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.notification-alert');
            alerts.forEach(function(alert) {
                // Auto-hide after 5 seconds
                setTimeout(function() {
                    alert.classList.add('fade');
                    setTimeout(function() {
                        alert.remove();
                    }, 300);
                }, 5000);
            });
        });
    </script>
    
    <style>
        .notification-alert {
            animation: slideInNotification 0.3s ease-out;
        }
        
        @keyframes slideInNotification {
            from {
                opacity: 0;
                transform: translateX({{ app()->getLocale() === 'ar' ? '-100%' : '100%' }});
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .notification-alert .btn-close {
            filter: brightness(0.8);
        }
        
        .notification-alert:hover {
            transform: scale(1.02);
            transition: transform 0.2s ease;
        }
        
        /* تحسين الإشعارات - صغيرة وألوان قوية */
        .notification-alert {
            min-width: 280px;
            max-width: 320px;
        }
        
        .notification-alert strong {
            display: block;
            margin-bottom: 4px;
        }
        
        .notification-alert p {
            line-height: 1.4;
        }
        
        /* تحسين الأيقونات */
        .notification-alert i {
            flex-shrink: 0;
        }
    </style>
    
    <!-- Sidebar Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('hrSidebar');
            const toggleBtn = document.getElementById('hrSidebarToggle');
            const mainContent = document.querySelector('.hr-main');
            
            // Load saved state from localStorage
            const savedState = localStorage.getItem('hrSidebarCollapsed');
            if (savedState === 'true') {
                sidebar.classList.add('collapsed');
                if (mainContent) {
                    mainContent.style.margin{{ app()->getLocale() === 'ar' ? 'Right' : 'Left' }} = '64px';
                }
            }
            
            // Toggle sidebar
            if (toggleBtn) {
                toggleBtn.addEventListener('click', function() {
                    sidebar.classList.toggle('collapsed');
                    const isCollapsed = sidebar.classList.contains('collapsed');
                    
                    // Save state to localStorage
                    localStorage.setItem('hrSidebarCollapsed', isCollapsed);
                    
                    // Adjust main content margin - مطابقة مع الوثيقة
                    if (mainContent) {
                        if (isCollapsed) {
                            mainContent.style.margin{{ app()->getLocale() === 'ar' ? 'Right' : 'Left' }} = '64px';
                        } else {
                            mainContent.style.margin{{ app()->getLocale() === 'ar' ? 'Right' : 'Left' }} = '240px';
                        }
                    }
                });
            }

            // User Profile Dropdown
            const userProfile = document.getElementById('userProfileDropdown');
            const profileDropdown = document.getElementById('profileDropdownMenu');
            
            if (userProfile && profileDropdown) {
                userProfile.addEventListener('click', function(e) {
                    e.stopPropagation();
                    profileDropdown.classList.toggle('show');
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', function(e) {
                    if (!userProfile.contains(e.target)) {
                        profileDropdown.classList.remove('show');
                    }
                });
            }
        });
        
    </script>
        <script src="{{ asset('js/merp-loader.js') }}"></script>

    @yield('scripts')
</body>
</html>
