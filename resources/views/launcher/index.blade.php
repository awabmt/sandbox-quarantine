<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MERP - {{ $tenant->name }}</title>
    
    <!-- Cairo Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- MERP Brand Identity -->
    <link href="{{ asset('css/merp-brand.css') }}" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Cairo', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #17294B 0%, #1e3a5f 50%, #00A89C 100%);
            overflow: hidden;
            position: relative;
        }

        /* Animated Background */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.02'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            animation: bgMove 20s linear infinite;
        }

        @keyframes bgMove {
            0% { background-position: 0 0; }
            100% { background-position: 60px 60px; }
        }

        /* Company Info Header */
        .company-info-header {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            padding: 12px 20px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
        }

        [dir="rtl"] .company-info-header {
            left: auto;
            right: 20px;
        }

        .company-info-content {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-direction: row;
            white-space: nowrap;
        }

        [dir="rtl"] .company-info-content {
            flex-direction: row-reverse;
        }

        .company-name-section,
        .company-code-section {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: white;
            font-weight: 600;
        }

        .company-name-section i,
        .company-code-section i {
            font-size: 1rem;
            opacity: 0.9;
        }

        .company-name {
            font-size: 0.95rem;
            font-weight: 700;
        }

        .company-code {
            font-size: 0.9rem;
            font-weight: 800;
            font-family: 'Courier New', monospace;
            letter-spacing: 1px;
            padding: 4px 10px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 8px;
        }

        /* User Menu Inline */
        .user-menu-inline {
            position: relative;
            margin-left: 16px;
            padding-left: 16px;
            border-left: 1px solid rgba(255, 255, 255, 0.3);
        }

        [dir="rtl"] .user-menu-inline {
            margin-left: 0;
            margin-right: 16px;
            padding-left: 0;
            padding-right: 16px;
            border-left: none;
            border-right: 1px solid rgba(255, 255, 255, 0.3);
        }

        .user-info-section {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .user-info-section:hover {
            opacity: 0.9;
        }

        .user-avatar-inline {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 800;
            font-size: 0.9rem;
            box-shadow: 0 2px 8px rgba(0, 168, 156, 0.3);
        }

        .user-name-inline {
            font-size: 0.9rem;
            font-weight: 700;
        }

        .user-menu-inline .bi-chevron-down {
            font-size: 0.75rem;
            transition: transform 0.3s ease;
        }

        .user-menu-inline:hover .bi-chevron-down {
            transform: rotate(180deg);
        }

        .user-dropdown-inline {
            position: absolute;
            top: calc(100% + 10px);
            left: 0;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            min-width: 200px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 1001;
        }

        [dir="rtl"] .user-dropdown-inline {
            left: auto;
            right: 0;
        }

        .user-menu-inline:hover .user-dropdown-inline {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .user-dropdown-inline a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 20px;
            color: #1e3a5f;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .user-dropdown-inline a:first-child {
            border-radius: 12px 12px 0 0;
        }

        .user-dropdown-inline a:hover {
            background: rgba(30, 58, 95, 0.05);
        }

        .user-dropdown-inline a i {
            font-size: 1rem;
            color: #00A89C;
        }

        .user-dropdown-inline button {
            width: 100%;
            background: none;
            border: none;
            text-align: left;
            cursor: pointer;
            padding: 12px 20px;
            color: #dc3545;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        [dir="rtl"] .user-dropdown-inline button {
            text-align: right;
        }

        .user-dropdown-inline button:hover {
            background: rgba(220, 53, 69, 0.05);
        }

        .user-dropdown-inline button i {
            margin-right: 10px;
        }

        [dir="rtl"] .user-dropdown-inline button i {
            margin-right: 0;
            margin-left: 10px;
        }

        .btn-logout-inline {
            width: 100%;
            background: none;
            border: none;
            text-align: left;
            cursor: pointer;
            padding: 12px 20px;
            color: #dc3545;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        [dir="rtl"] .btn-logout-inline {
            text-align: right;
        }

        .btn-logout-inline:hover {
            background: rgba(220, 53, 69, 0.05);
        }

        @media (max-width: 768px) {
            .company-info-header {
                top: 10px;
                left: 10px;
                padding: 10px 16px;
            }

            [dir="rtl"] .company-info-header {
                left: auto;
                right: 10px;
            }

            .company-info-content {
                flex-direction: row;
                gap: 12px;
                align-items: center;
                flex-wrap: wrap;
            }

            .company-name,
            .company-code {
                font-size: 0.85rem;
            }
        }

        .launcher-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 1;
        }

        /* Central Logo */
        .central-logo {
            position: relative;
            cursor: pointer;
            transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        .central-logo:hover {
            transform: scale(1.05);
        }
        
        .central-logo .merp-logo-container {
            background: rgba(255, 255, 255, 0.95) !important;
            padding: 20px 30px !important;
            border-radius: 20px !important;
            box-shadow: 
                0 20px 60px rgba(0, 0, 0, 0.3),
                0 0 0 10px rgba(255, 255, 255, 0.1),
                0 0 0 20px rgba(255, 255, 255, 0.05) !important;
            position: relative;
            overflow: hidden;
        }
        
        .central-logo .merp-logo-container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(0, 168, 156, 0.1), transparent);
            animation: shine 4s infinite;
        }

        @keyframes shine {
            0% { transform: rotate(0deg) translate(-50%, -50%); }
            100% { transform: rotate(360deg) translate(-50%, -50%); }
        }
        
        .central-logo .merp-logo-icon {
            animation: grid-pulse 2s ease-in-out infinite;
        }
        
        .central-logo .merp-logo-icon div div:nth-child(1) { animation-delay: 0s; }
        .central-logo .merp-logo-icon div div:nth-child(2) { animation-delay: 0.2s; }
        .central-logo .merp-logo-icon div div:nth-child(3) { animation-delay: 0.4s; }
        .central-logo .merp-logo-icon div div:nth-child(4) { animation-delay: 0.6s; }

        @keyframes grid-pulse {
            0%, 100% {
                opacity: 1;
                transform: scale(1);
            }
            50% {
                opacity: 0.8;
                transform: scale(0.95);
            }
        }

        /* Modules Container */
        .modules-container {
            position: absolute;
            width: 600px;
            height: 600px;
            pointer-events: none;
        }

        .launcher-container:hover .modules-container {
            pointer-events: auto;
        }

        /* Individual Module */
        .module {
            position: absolute;
            width: 120px;
            height: 120px;
            top: 50%;
            left: 50%;
            margin: -60px 0 0 -60px;
            opacity: 0;
            transform: scale(0) translate(0, 0);
            transition: all 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        .launcher-container:hover .module {
            opacity: 1;
            transform: scale(1);
        }

        /* Circular Positioning - Support up to 6 modules */
        .module:nth-child(1) { transition-delay: 0.1s; }
        .module:nth-child(2) { transition-delay: 0.15s; }
        .module:nth-child(3) { transition-delay: 0.2s; }
        .module:nth-child(4) { transition-delay: 0.25s; }
        .module:nth-child(5) { transition-delay: 0.3s; }
        .module:nth-child(6) { transition-delay: 0.35s; }

        .launcher-container:hover .module:nth-child(1) {
            transform: scale(1) translate(0, -250px);
        }
        .launcher-container:hover .module:nth-child(2) {
            transform: scale(1) translate(216px, -125px);
        }
        .launcher-container:hover .module:nth-child(3) {
            transform: scale(1) translate(216px, 125px);
        }
        .launcher-container:hover .module:nth-child(4) {
            transform: scale(1) translate(0, 250px);
        }
        .launcher-container:hover .module:nth-child(5) {
            transform: scale(1) translate(-216px, 125px);
        }
        .launcher-container:hover .module:nth-child(6) {
            transform: scale(1) translate(-216px, -125px);
        }
        
        /* For modules beyond 6, use a grid pattern */
        .launcher-container:hover .module:nth-child(n+7) {
            transform: scale(1) translate(0, 0);
            opacity: 0.5;
        }

        .module-card {
            width: 100%;
            height: 100%;
            background: white;
            border-radius: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .module-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, transparent 0%, rgba(255,255,255,0.1) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .module-card.subscribed:hover {
            transform: scale(1.1) translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        .module-card:hover::before {
            opacity: 1;
        }

        .module-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin-bottom: 8px;
            transition: all 0.3s ease;
        }

        .module-card:hover .module-icon {
            transform: scale(1.2) rotate(10deg);
        }

        .module-name {
            font-size: 0.85rem;
            font-weight: 700;
            color: #1a3a52;
            text-align: center;
            padding: 0 5px;
        }

        .module-badge {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
        }

        .module-badge i {
            font-size: 10px;
            color: white;
        }

        .module-badge.subscribed {
            background: #10b981;
        }

        .module-badge.not-subscribed {
            background: #94a3b8;
        }

        /* Styling for subscribed modules */
        .module-card.subscribed {
            background: white;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            cursor: pointer;
        }

        .module-card.subscribed:hover {
            transform: scale(1.1) translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        /* Styling for not-subscribed modules */
        .module-card.not-subscribed {
            background: #f5f5f5;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            cursor: not-allowed;
            opacity: 0.7;
        }

        .module-card.not-subscribed:hover {
            transform: scale(1.05) translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
            opacity: 0.85;
        }

        .module-icon.not-subscribed {
            opacity: 0.6;
            filter: grayscale(50%);
        }

        .module-name.not-subscribed {
            color: #9E9E9E;
        }

        .module.not-subscribed {
            pointer-events: none;
        }

        .module.not-subscribed:hover {
            cursor: not-allowed;
        }



        /* User Menu */
        .user-menu {
            position: absolute;
            top: 30px;
            right: 30px;
            z-index: 10;
        }

        .user-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #00A89C, #3B82F6);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 800;
            font-size: 1.2rem;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0, 168, 156, 0.3);
            transition: all 0.3s ease;
        }

        .user-avatar:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4);
        }

        .user-dropdown {
            position: absolute;
            top: 60px;
            right: 0;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            min-width: 200px;
            max-height: 400px;
            overflow-y: auto;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
        }

        /* Scrollbar Styling */
        .user-dropdown::-webkit-scrollbar {
            width: 6px;
        }

        .user-dropdown::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .user-dropdown::-webkit-scrollbar-thumb {
            background: #17a2b8;
            border-radius: 10px;
        }

        .user-dropdown::-webkit-scrollbar-thumb:hover {
            background: #138496;
        }

        .user-menu:hover .user-dropdown {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .user-dropdown a {
            display: block;
            padding: 12px 20px;
            color: #1a3a52;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .user-dropdown a:first-child {
            border-radius: 12px 12px 0 0;
        }

        .user-dropdown a:last-child {
            border-radius: 0 0 12px 12px;
            color: #dc3545;
        }

        .user-dropdown a:hover {
            background: #f8f9fa;
            padding-right: 25px;
        }

        .user-dropdown a i {
            margin-left: 10px;
        }

        /* Hint Text */
        .hint-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, 160px);
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
            font-weight: 600;
            text-align: center;
            animation: pulse 2s infinite;
            pointer-events: none;
        }

        @keyframes pulse {
            0%, 100% { opacity: 0.7; }
            50% { opacity: 1; }
        }

        .launcher-container:hover .hint-text {
            opacity: 0;
        }

        /* Language Switcher */
        .lang-switcher {
            position: absolute;
            top: 30px;
            left: 30px;
            z-index: 10;
        }

        .lang-btn {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 8px 16px;
            border-radius: 50px;
            font-weight: 700;
            cursor: pointer;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .lang-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 255, 255, 0.5);
            transform: scale(1.05);
        }

        /* Available Programs Section */
        .available-programs-section {
            display: none;
        }

        .available-programs-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .available-programs-header h2 {
            color: #1e3a5f;
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .available-programs-header h2 i {
            color: #00A89C;
        }

        .available-programs-header p {
            color: #64748b;
            font-size: 1rem;
            font-weight: 500;
        }

        .available-programs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .available-program-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .available-program-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
        }

        .available-program-card.subscribed {
            border-color: #10b981;
        }

        .available-program-card.locked {
            opacity: 0.85;
        }

        .program-card-header {
            position: relative;
            padding: 25px;
            text-align: center;
        }

        .program-icon {
            width: 70px;
            height: 70px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 2rem;
            color: white;
        }

        .program-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            color: white;
        }

        .program-badge.subscribed {
            background: rgba(16, 185, 129, 0.9);
        }

        .program-badge.locked {
            background: rgba(148, 163, 184, 0.9);
        }

        .program-card-body {
            padding: 20px;
        }

        .program-card-body h3 {
            color: #1e3a5f;
            font-size: 1.3rem;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .program-card-body p {
            color: #64748b;
            font-size: 0.9rem;
            line-height: 1.6;
            margin: 0;
        }

        .program-card-footer {
            padding: 15px 20px;
            background: #f8f9fa;
            border-top: 1px solid #e2e8f0;
        }

        .btn-program-action {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 12px 20px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.95rem;
            text-decoration: none;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-program-action:not(.locked) {
            background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
            color: white;
        }

        .btn-program-action:not(.locked):hover {
            transform: scale(1.02);
            box-shadow: 0 4px 15px rgba(0, 168, 156, 0.4);
        }

        .btn-program-action.locked {
            background: #cbd5e1;
            color: #475569;
        }

        .btn-program-action.locked:hover {
            background: #94a3b8;
            color: white;
        }

        /* Scrollbar for available programs section */
        .available-programs-section::-webkit-scrollbar {
            width: 8px;
        }

        .available-programs-section::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .available-programs-section::-webkit-scrollbar-thumb {
            background: #00A89C;
            border-radius: 10px;
        }

        .available-programs-section::-webkit-scrollbar-thumb:hover {
            background: #008a7d;
        }

        @media (max-width: 768px) {
            .available-programs-section {
                width: 95%;
                padding: 20px;
                bottom: 20px;
            }

            .available-programs-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .available-programs-header h2 {
                font-size: 1.4rem;
            }
        }
    </style>
</head>
<body>
    <!-- Company Info Header -->
    <div class="company-info-header">
        <div class="company-info-content">
            <div class="company-name-section">
                <i class="bi bi-building me-2"></i>
                <span class="company-name">{{ $tenant->name }}</span>
            </div>
            <div class="company-code-section">
                <i class="bi bi-key me-2"></i>
                <span class="company-code">{{ $tenant->company_code }}</span>
            </div>
            <div class="user-menu-inline">
                <div class="user-info-section">
                    <div class="user-avatar-inline">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <span class="user-name-inline">{{ auth()->user()->name }}</span>
                    <i class="bi bi-chevron-down ms-2"></i>
                </div>
                <div class="user-dropdown-inline">
                    <a href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2"></i>
                        {{ app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Dashboard' }}
                    </a>
                    <a href="{{ route('profile') }}">
                        <i class="bi bi-person"></i>
                        {{ app()->getLocale() === 'ar' ? 'الملف الشخصي' : 'Profile' }}
                    </a>
                    <a href="{{ route('settings') }}">
                        <i class="bi bi-gear"></i>
                        {{ app()->getLocale() === 'ar' ? 'الإعدادات' : 'Settings' }}
                    </a>
                    <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" class="btn-logout-inline">
                            <i class="bi bi-box-arrow-right"></i>
                            {{ app()->getLocale() === 'ar' ? 'تسجيل الخروج' : 'Logout' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Language Switcher -->
    <div class="lang-switcher">
        <a href="{{ route('locale.switch', app()->getLocale() === 'ar' ? 'en' : 'ar') }}" class="lang-btn">
            <i class="bi bi-translate"></i>
            {{ app()->getLocale() === 'ar' ? 'English' : 'عربي' }}
        </a>
    </div>


    <!-- Main Launcher -->
    <div class="launcher-container">
        <!-- Central Logo -->
        <div class="central-logo" style="display: flex; flex-direction: column; align-items: center; gap: 20px;">
            <a href="{{ route('home') }}" style="text-decoration: none; display: flex; flex-direction: column; align-items: center; gap: 20px;">
                @include('components.merp-logo', ['size' => 'large', 'variant' => 'inverted'])
            </a>
        </div>

        <!-- Hint Text -->
        <div class="hint-text">
            <i class="bi bi-mouse"></i>
            {{ app()->getLocale() === 'ar' ? 'مرر الماوس لعرض البرامج المتاحة' : 'Hover to show available modules' }}
        </div>

        <!-- Modules in Circular Layout -->
        <div class="modules-container">
            @if(isset($modules) && count($modules) > 0)
                @foreach($modules as $module)
                    @php
                        // تحديد route لكل module
                        $moduleRoute = null;
                        $isSubscribed = isset($module['subscribed']) && $module['subscribed'] === true;
                        
                        switch($module['code']) {
                            case 'hr':
                                $moduleRoute = 'modules.hr.index';
                                break;
                            case 'accounting':
                                $moduleRoute = 'accounting.index';
                                break;
                            case 'inventory':
                                $moduleRoute = 'modules.inventory.index';
                                break;
                            case 'sales':
                                $moduleRoute = 'modules.sales.index';
                                break;
                            case 'projects':
                                $moduleRoute = 'modules.projects.index';
                                break;
                            case 'maintenance':
                                $moduleRoute = 'modules.maintenance.index';
                                break;
                            default:
                                $moduleRoute = 'modules.' . $module['code'] . '.index';
                        }
                    @endphp
                    @if($moduleRoute)
                        <a href="{{ $isSubscribed ? route($moduleRoute) : '#' }}" class="module {{ $isSubscribed ? 'subscribed' : 'not-subscribed' }}">
                            <div class="module-card {{ $isSubscribed ? 'subscribed' : 'not-subscribed' }}">
                                @if($isSubscribed)
                                    <div class="module-badge subscribed">
                                        <i class="bi bi-check-circle-fill"></i>
                                    </div>
                                @else
                                    <div class="module-badge not-subscribed">
                                        <i class="bi bi-lock-fill"></i>
                                    </div>
                                @endif
                                
                                <div class="module-icon {{ $isSubscribed ? '' : 'not-subscribed' }}" style="background: {{ $isSubscribed ? $module['color'] : '#9E9E9E' }};">
                                    <i class="bi {{ $module['icon'] }}"></i>
                                </div>
                                <div class="module-name {{ $isSubscribed ? '' : 'not-subscribed' }}">{{ $module['name'] }}</div>
                            </div>
                        </a>
                    @endif
                @endforeach
            @endif
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('error'))
    <div class="alert-container" style="position: fixed; top: 80px; left: 50%; transform: translateX(-50%); z-index: 9999; max-width: 500px; width: 90%;">
        <div class="alert alert-danger alert-dismissible fade show shadow-lg" role="alert" style="border-radius: 12px; border: none; padding: 20px; background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); color: white; box-shadow: 0 10px 30px rgba(220, 53, 69, 0.4);">
            <div style="display: flex; align-items: center; gap: 12px;">
                <i class="bi bi-exclamation-triangle-fill" style="font-size: 1.5rem;"></i>
                <div style="flex: 1;">
                    <strong style="font-size: 1.1rem; display: block; margin-bottom: 5px;">{{ app()->getLocale() === 'ar' ? 'تنبيه' : 'Warning' }}</strong>
                    <div style="font-size: 0.95rem;">{{ session('error') }}</div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close" style="opacity: 0.9;"></button>
            </div>
        </div>
    </div>
    @endif

    @if(session('success'))
    <div class="alert-container" style="position: fixed; top: 80px; left: 50%; transform: translateX(-50%); z-index: 9999; max-width: 500px; width: 90%;">
        <div class="alert alert-success alert-dismissible fade show shadow-lg" role="alert" style="border-radius: 12px; border: none; padding: 20px; background: linear-gradient(135deg, #28a745 0%, #218838 100%); color: white; box-shadow: 0 10px 30px rgba(40, 167, 69, 0.4);">
            <div style="display: flex; align-items: center; gap: 12px;">
                <i class="bi bi-check-circle-fill" style="font-size: 1.5rem;"></i>
                <div style="flex: 1;">
                    <strong style="font-size: 1.1rem; display: block; margin-bottom: 5px;">{{ app()->getLocale() === 'ar' ? 'نجح' : 'Success' }}</strong>
                    <div style="font-size: 0.95rem;">{{ session('success') }}</div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close" style="opacity: 0.9;"></button>
            </div>
        </div>
    </div>
    @endif

    <!-- Bootstrap JS for Alerts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Auto-hide alerts after 5 seconds -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
    </script>

    <!-- MERP Loader -->
    <script src="{{ asset('js/merp-loader.js') }}"></script>
</body>
</html>

