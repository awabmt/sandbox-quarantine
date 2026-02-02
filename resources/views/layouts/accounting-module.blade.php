<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'الحسابات') - MERP</title>
    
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

        .accounting-layout {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .accounting-sidebar {
            width: 280px;
            background: linear-gradient(180deg, #0f5132 0%, #051b11 100%);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        /* Collapsed Sidebar */
        .accounting-sidebar.collapsed {
            width: 80px;
        }
        
        .accounting-sidebar.collapsed .brand-logo-container,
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
            color: #10b981;
            padding-right: 25px;
        }

        [dir="ltr"] .menu-link:hover {
            padding-right: 20px;
            padding-left: 25px;
        }

        .menu-link.active {
            background: rgba(16, 185, 129, 0.15);
            color: #10b981;
            border-left-color: #10b981;
        }

        [dir="ltr"] .menu-link.active {
            border-left-color: transparent;
            border-right-color: #10b981;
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
            color: #10b981;
            background: rgba(255, 255, 255, 0.03);
        }

        .submenu-link.active {
            color: #10b981;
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

        /* Main Content */
        .accounting-main {
            flex: 1;
            margin-right: 280px;
            min-height: 100vh;
            transition: margin 0.3s ease;
        }

        [dir="ltr"] .accounting-main {
            margin-right: 0;
            margin-left: 280px;
        }
        
        .accounting-sidebar.collapsed ~ .accounting-main {
            margin-right: 80px;
        }
        
        [dir="ltr"] .accounting-sidebar.collapsed ~ .accounting-main {
            margin-right: 0;
            margin-left: 80px;
        }

        .accounting-topbar {
            background: white;
            padding: 20px 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-title {
            font-size: 1.75rem;
            font-weight: 800;
            color: #1e3a5f;
            margin: 0;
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
        }

        .user-profile:hover {
            background: linear-gradient(135deg, rgba(0, 168, 156, 0.2) 0%, rgba(59, 130, 246, 0.2) 100%);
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

        .user-profile .dropdown-arrow {
            color: #64748b;
            font-size: 0.75rem;
            transition: transform 0.3s ease;
        }

        .user-profile[aria-expanded="true"] .dropdown-arrow {
            transform: rotate(180deg);
        }

        .user-dropdown-menu {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            padding: 10px;
            min-width: 220px;
            margin-top: 10px !important;
            background: white;
            animation: dropdownFadeIn 0.2s ease-out;
        }

        @keyframes dropdownFadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .user-dropdown-menu .dropdown-item {
            border-radius: 10px;
            padding: 12px 16px;
            font-weight: 600;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #1e3a5f;
            transition: all 0.2s ease;
        }

        .user-dropdown-menu .dropdown-item:hover {
            background: linear-gradient(135deg, rgba(0, 168, 156, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%);
            color: #00A89C;
        }

        .user-dropdown-menu .dropdown-item i {
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
        }

        .user-dropdown-menu .dropdown-item.text-danger:hover {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }

        .user-dropdown-menu .dropdown-divider {
            margin: 8px 0;
            border-color: rgba(30, 58, 95, 0.1);
        }

        /* Language Switcher */
        .lang-switcher {
            display: inline-flex;
            background: rgba(30, 58, 95, 0.08);
            border-radius: 50px;
            padding: 4px;
            gap: 4px;
        }

        .lang-btn {
            padding: 8px 16px;
            border-radius: 50px;
            color: #64748b;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            border: none;
            background: transparent;
        }

        .lang-btn:hover {
            color: #1e3a5f;
            background: rgba(255, 255, 255, 0.5);
        }

        .lang-btn.active {
            background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(0, 168, 156, 0.3);
        }

        .lang-btn.active:hover {
            color: white;
            transform: scale(1.02);
        }

        /* Card Styles */
        .card-merp-modern {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(30, 58, 95, 0.08);
            transition: all 0.3s ease;
        }

        .card-merp-modern:hover {
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            transform: translateY(-2px);
        }

        .card-merp-gradient {
            background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
            color: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 8px 24px rgba(0, 168, 156, 0.3);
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

        /* Accounting Dashboard Styles */
        .accounting-stat-card {
            background: white;
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(30, 58, 95, 0.08);
            height: 100%;
        }

        .accounting-stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, transparent 0%, currentColor 100%);
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.4s ease;
        }

        [dir="ltr"] .accounting-stat-card::before {
            right: auto;
            left: 0;
            transform-origin: left;
        }

        .accounting-stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
        }

        .accounting-stat-card:hover::before {
            transform: scaleX(1);
        }

        .accounting-stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 20px;
            position: relative;
            transition: all 0.4s ease;
        }

        .accounting-stat-card:hover .accounting-stat-icon {
            transform: scale(1.1) rotate(5deg);
        }

        .accounting-stat-value {
            font-size: 2.5rem;
            font-weight: 900;
            line-height: 1;
            margin-bottom: 10px;
            color: #1e3a5f;
        }

        .accounting-stat-label {
            color: #64748b;
            font-size: 0.95rem;
            font-weight: 600;
            margin: 0;
        }

        /* Balance Sheet Cards */
        .balance-sheet-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(30, 58, 95, 0.08);
            transition: all 0.4s ease;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .balance-sheet-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 6px;
            height: 100%;
            transition: width 0.4s ease;
        }

        [dir="ltr"] .balance-sheet-card::before {
            right: auto;
            left: 0;
        }

        .balance-sheet-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
        }

        .balance-sheet-card:hover::before {
            width: 100%;
            opacity: 0.05;
        }

        .balance-sheet-value {
            font-size: 2rem;
            font-weight: 900;
            margin-bottom: 8px;
            line-height: 1;
        }

        .balance-sheet-label {
            font-size: 1rem;
            font-weight: 700;
            color: #64748b;
            margin: 0;
        }

        /* Enhanced Table Styles */
        .accounting-table {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(30, 58, 95, 0.08);
        }

        .accounting-table table {
            margin: 0;
        }

        .accounting-table thead {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        }

        .accounting-table thead th {
            border: none;
            padding: 18px 20px;
            font-weight: 700;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #475569;
        }

        .accounting-table tbody tr {
            transition: all 0.2s ease;
            border-bottom: 1px solid #f1f5f9;
        }

        .accounting-table tbody tr:hover {
            background: #f8fafc;
            transform: scale(1.01);
        }

        .accounting-table tbody td {
            padding: 16px 20px;
            vertical-align: middle;
            border: none;
            color: #1e293b;
        }

        /* Quick Links Cards */
        .quick-link-card {
            background: white;
            border-radius: 20px;
            padding: 30px 20px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            border: 2px solid transparent;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            display: block;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .quick-link-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(0, 168, 156, 0.05) 0%, rgba(59, 130, 246, 0.05) 100%);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .quick-link-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
            border-color: #00A89C;
            text-decoration: none;
        }

        .quick-link-card:hover::before {
            opacity: 1;
        }

        .quick-link-icon {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, rgba(0, 168, 156, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%);
            color: #00A89C;
            transition: all 0.4s ease;
            position: relative;
            z-index: 1;
        }

        .quick-link-card:hover .quick-link-icon {
            background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
            color: white;
            transform: scale(1.1) rotate(5deg);
        }

        .quick-link-text {
            font-size: 1rem;
            font-weight: 700;
            color: #1e3a5f;
            margin: 0;
            position: relative;
            z-index: 1;
        }

        .quick-link-card:hover .quick-link-text {
            color: #00A89C;
        }

        /* Card Header Enhancement */
        .accounting-card-header {
            background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
            border-bottom: 2px solid #f1f5f9;
            padding: 20px 25px;
            border-radius: 20px 20px 0 0;
        }

        .accounting-card-header h5 {
            margin: 0;
            font-weight: 800;
            font-size: 1.25rem;
            color: #1e3a5f;
        }

        .accounting-card-header i {
            color: #00A89C;
            margin-left: 10px;
        }

        [dir="ltr"] .accounting-card-header i {
            margin-left: 0;
            margin-right: 10px;
        }

        .accounting-card-body {
            padding: 25px;
        }

        /* Status Badges */
        .accounting-badge {
            padding: 6px 14px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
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

            .accounting-stat-value {
                font-size: 2rem;
            }

            .balance-sheet-value {
                font-size: 1.5rem;
            }
        }
    </style>

    @yield('styles')
</head>
<body>
    <div class="accounting-layout">
        <!-- Sidebar -->
        <aside class="accounting-sidebar" id="accountingSidebar">
            <button class="sidebar-toggle" id="accountingSidebarToggle">
                <i class="bi bi-chevron-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}"></i>
            </button>
            <div class="sidebar-brand">
                <a href="{{ route('home') }}" class="brand-logo-container" style="text-decoration: none;">
                    @include('components.merp-logo', ['size' => 'default', 'variant' => 'inverted'])
                </a>
                <div class="brand-subtitle">
                    {{ app()->getLocale() === 'ar' ? 'الحسابات' : 'Accounting' }}
                </div>
            </div>

            <nav class="sidebar-menu">
                <!-- الرئيسية -->
                <div class="menu-section">
                    <div class="menu-section-title">{{ app()->getLocale() === 'ar' ? 'الرئيسية' : 'Main' }}</div>
                    <div class="menu-item">
                        <a href="{{ route('accounting.index') }}" class="menu-link {{ request()->routeIs('accounting.index') ? 'active' : '' }}">
                            <i class="bi bi-speedometer2"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Dashboard' }}</span>
                        </a>
                    </div>
                </div>

                <!-- الحسابات -->
                <div class="menu-section">
                    <div class="menu-section-title">{{ app()->getLocale() === 'ar' ? 'الحسابات' : 'Accounts' }}</div>
                    <div class="menu-item">
                        <a href="{{ route('accounting.chart-of-accounts') }}" class="menu-link {{ request()->routeIs('accounting.chart-of-accounts') ? 'active' : '' }}">
                            <i class="bi bi-diagram-3-fill"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'شجرة الحسابات' : 'Chart of Accounts' }}</span>
                        </a>
                    </div>
                </div>

                <!-- المعاملات -->
                <div class="menu-section">
                    <div class="menu-section-title">{{ app()->getLocale() === 'ar' ? 'المعاملات' : 'Transactions' }}</div>
                    <div class="menu-item">
                        <a href="{{ url('/accounting/customers') }}" class="menu-link {{ request()->is('accounting/customers*') ? 'active' : '' }}">
                            <i class="bi bi-people-fill"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'العملاء' : 'Customers' }}</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a href="{{ route('accounting.sales-invoices') }}" class="menu-link {{ request()->routeIs('accounting.sales-invoice*') ? 'active' : '' }}">
                            <i class="bi bi-receipt"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'فواتير المبيعات' : 'Sales Invoices' }}</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a href="{{ route('accounting.journal-entries') }}" class="menu-link {{ request()->routeIs('accounting.journal-entries*') ? 'active' : '' }}">
                            <i class="bi bi-journal-text"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'القيود اليومية' : 'Journal Entries' }}</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a href="{{ route('accounting.payment-vouchers') }}" class="menu-link {{ request()->routeIs('accounting.payment-vouchers*') || request()->routeIs('accounting.payment-voucher*') ? 'active' : '' }}">
                            <i class="bi bi-cash-coin"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'سندات الصرف' : 'Payment Vouchers' }}</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a href="{{ route('accounting.receipt-vouchers') }}" class="menu-link {{ request()->routeIs('accounting.receipt-vouchers*') || request()->routeIs('accounting.receipt-voucher*') ? 'active' : '' }}">
                            <i class="bi bi-cash-stack"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'سندات القبض' : 'Receipt Vouchers' }}</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a href="{{ route('accounting.petty-cash') }}" class="menu-link {{ request()->routeIs('accounting.petty-cash*') ? 'active' : '' }}">
                            <i class="bi bi-wallet2"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'صندوق النقدية ' : 'Petty Cash' }}</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a href="{{ route('accounting.bank-reconciliation') }}" class="menu-link {{ request()->routeIs('accounting.bank-reconciliation*') ? 'active' : '' }}">
                            <i class="bi bi-bank"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'التسوية البنكية' : 'Bank Reconciliation' }}</span>
                        </a>
                    </div>
                </div>

                <!-- التقارير -->
                <div class="menu-section">
                    <div class="menu-section-title">{{ app()->getLocale() === 'ar' ? 'التقارير' : 'Reports' }}</div>
                    <div class="menu-item">
                        <a href="{{ route('accounting.general-ledger') }}" class="menu-link {{ request()->routeIs('accounting.general-ledger') ? 'active' : '' }}">
                            <i class="bi bi-book-fill"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'دفتر الأستاذ' : 'General Ledger' }}</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a href="{{ route('accounting.financial-reports') }}" class="menu-link {{ request()->routeIs('accounting.financial-reports') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-bar-graph"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'التقارير المالية' : 'Financial Reports' }}</span>
                        </a>
                    </div>
                </div>

                <!-- النظام -->
                <div class="menu-section">
                    <div class="menu-section-title">{{ app()->getLocale() === 'ar' ? 'النظام' : 'System' }}</div>
                    @if(auth()->user() && in_array(auth()->user()->role, ['owner', 'admin', 'accountant']))
                    <div class="menu-item">
                        <a href="{{ url('/accounting/settings/account-mapping') }}" class="menu-link {{ request()->is('accounting/settings/account-mapping*') ? 'active' : '' }}">
                            <i class="bi bi-diagram-3"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'ربط الحسابات' : 'Account Mapping' }}</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a href="{{ route('accounting.tax-settings') }}" class="menu-link {{ request()->routeIs('accounting.tax-settings*') ? 'active' : '' }}">
                            <i class="bi bi-percent"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'إعدادات الضريبة' : 'Tax Settings' }}</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a href="{{ url('/settings/zatca') }}" class="menu-link">
                            <i class="bi bi-shield-check"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'إعدادات الضريبة / ZATCA' : 'Tax / ZATCA Settings' }}</span>
                            <i class="bi bi-box-arrow-up-right ms-1" style="font-size: 0.75rem; opacity: 0.7;"></i>
                        </a>
                    </div>
                    @endif
                    <div class="menu-item">
                        <a href="{{ route('dashboard') }}" class="menu-link">
                            <i class="bi bi-house-door"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'لوحة التحكم الرئيسية' : 'Main Dashboard' }}</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a href="{{ route('profile') }}" class="menu-link {{ request()->routeIs('profile*') ? 'active' : '' }}">
                            <i class="bi bi-person-circle"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'الملف الشخصي' : 'Profile' }}</span>
                        </a>
                    </div>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="accounting-main">
            <!-- Topbar -->
            <div class="accounting-topbar">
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

                    <div class="dropdown">
                        <div class="user-profile" data-bs-toggle="dropdown" aria-expanded="false" id="userDropdown">
                            <div class="user-info">
                                <p class="user-name">{{ auth()->user()->name ?? '' }}</p>
                                <p class="user-role">{{ app()->getLocale() === 'ar' ? 'محاسب' : 'Accountant' }}</p>
                            </div>
                            <div class="user-avatar">{{ substr(auth()->user()->name ?? 'A', 0, 1) }}</div>
                            <i class="bi bi-chevron-down dropdown-arrow"></i>
                        </div>
                        <ul class="dropdown-menu dropdown-menu-{{ app()->getLocale() === 'ar' ? 'start' : 'end' }} user-dropdown-menu" aria-labelledby="userDropdown">
                            <li>
                                <a class="dropdown-item" href="{{ route('home') }}">
                                    <i class="bi bi-grid-3x3-gap-fill"></i>
                                    {{ app()->getLocale() === 'ar' ? 'لوحة البرامج' : 'Programs Dashboard' }}
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="d-inline w-100">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
                                        {{ app()->getLocale() === 'ar' ? 'تسجيل الخروج' : 'Logout' }}
                                    </button>
                                </form>
                            </li>
                        </ul>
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
            <div class="accounting-content" style="padding: 30px;">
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

        /* Searchable Select */
        .select-search-wrapper { position: relative; margin-bottom: 0; }
        .select-search-input {
            width: 100%; margin-bottom: 6px; padding: 6px 10px 6px 32px;
            font-size: 0.875rem; border: 1px solid #dee2e6; border-radius: 6px;
        }
        [dir="rtl"] .select-search-input {
            padding: 6px 32px 6px 10px;
        }
        .select-search-wrapper .select-search-input:focus {
            border-color: #86b7fe; outline: 0; box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }
        .select-search-wrapper .select-search-icon {
            position: absolute; top: 8px; left: 10px;
            color: #6c757d; pointer-events: none; z-index: 2; font-size: 0.9rem;
        }
        [dir="rtl"] .select-search-wrapper .select-search-icon {
            left: auto; right: 10px;
        }
    </style>
    
    
    <!-- Sidebar Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('accountingSidebar');
        const toggleBtn = document.getElementById('accountingSidebarToggle');
        const mainContent = document.querySelector('.accounting-main');
        
        // Load saved state from localStorage
        const savedState = localStorage.getItem('accountingSidebarCollapsed');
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
                localStorage.setItem('accountingSidebarCollapsed', isCollapsed);
                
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

        // Searchable Select - بحث داخل القوائم المنسدلة
        function initSelectSearch() {
            document.querySelectorAll('.form-select.select-searchable').forEach(function(select) {
                if (select.closest('.select-search-wrapper')) return;
                var wrapper = document.createElement('div');
                wrapper.className = 'select-search-wrapper';
                select.parentNode.insertBefore(wrapper, select);
                var icon = document.createElement('i');
                icon.className = 'bi bi-search select-search-icon';
                var input = document.createElement('input');
                input.type = 'text';
                input.className = 'form-control form-control-sm select-search-input';
                input.placeholder = '{{ app()->getLocale() === "ar" ? "بحث..." : "Search..." }}';
                input.setAttribute('autocomplete', 'off');
                wrapper.appendChild(icon);
                wrapper.appendChild(input);
                wrapper.appendChild(select);
            });
        }
        document.addEventListener('DOMContentLoaded', initSelectSearch);
        document.addEventListener('input', function(e) {
            if (!e.target.classList.contains('select-search-input')) return;
            var wrapper = e.target.closest('.select-search-wrapper');
            if (!wrapper) return;
            var select = wrapper.querySelector('select');
            if (!select) return;
            var q = e.target.value.toLowerCase().trim();
            [].forEach.call(select.options, function(opt) {
                if (opt.value === '') { opt.hidden = false; return; }
                opt.hidden = q !== '' && opt.text.toLowerCase().indexOf(q) === -1;
            });
        });
    </script>
        {{-- <script src="{{ asset('js/merp-loader.js') }}"></script> --}}

    @yield('scripts')
</body>
</html>
