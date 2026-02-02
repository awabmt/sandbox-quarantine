<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'MERP') - {{ app()->getLocale() === 'ar' ? 'منصة إدارة الأعمال المتكاملة' : 'Integrated Business Management Platform' }}</title>
    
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
    
    <style>
        :root {
            /* Brand Colors from Logo */
            --merp-navy: #1e3a5f;
            --merp-teal: #17a2b8;
            --merp-blue: #2563eb;
            --merp-gradient: linear-gradient(135deg, #17a2b8 0%, #2563eb 100%);
            --merp-gradient-hover: linear-gradient(135deg, #1493a6 0%, #1d4fd7 100%);
            --merp-light: #f8fafc;
            --merp-dark: #0f1f2e;
            
            /* Additional Colors for Hero Section */
            --primary-color: #2B5BA4;
            --primary-dark: #1E4580;
            --primary-light: #3A6DB8;
            --secondary-color: #1BB5A4;
            --secondary-dark: #159688;
            --secondary-light: #2DC9B8;
        }

        * {
            font-family: 'Cairo', sans-serif !important;
        }

        body {
            background-color: var(--merp-light);
            min-height: 100vh;
            font-family: 'Cairo', sans-serif;
            font-size: 0.9rem; /* Smaller base font size */
        }
        
        /* Smaller font sizes throughout */
        h1 { font-size: 2.2rem !important; }
        h2 { font-size: 1.8rem !important; }
        h3 { font-size: 1.5rem !important; }
        h4 { font-size: 1.3rem !important; }
        h5 { font-size: 1.1rem !important; }
        h6 { font-size: 1rem !important; }
        p, .lead { font-size: 1rem !important; }
        .display-1 { font-size: 4rem !important; }
        .display-2 { font-size: 3.5rem !important; }
        .display-3 { font-size: 3rem !important; }
        .display-4 { font-size: 2.5rem !important; }
        .display-5 { font-size: 2rem !important; }
        .display-6 { font-size: 1.75rem !important; }

        .bg-merp {
            background: var(--merp-gradient);
        }

        .bg-merp-dark {
            background: var(--merp-dark);
        }

        .text-merp-navy {
            color: var(--merp-navy);
        }

        .text-merp-teal {
            color: var(--merp-teal);
        }

        .text-merp-blue {
            color: var(--merp-blue);
        }

        .btn-merp {
            background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%) !important;
            border: none !important;
            color: white !important;
            padding: 12px 32px;
            border-radius: 50px !important;
            font-weight: 700;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 168, 156, 0.3);
        }

        .btn-merp:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 168, 156, 0.4);
            color: white !important;
        }

        .btn-merp-outline {
            background: white !important;
            color: #1e3a5f !important;
            padding: 10px 30px;
            border-radius: 50px !important;
            font-weight: 700;
            transition: all 0.3s ease;
            position: relative;
            border: 2px solid transparent !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .btn-merp-outline::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 50px;
            padding: 2px;
            background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            z-index: -1;
        }

        .btn-merp-outline:hover {
            background: rgba(255, 255, 255, 0.95) !important;
            color: #1e3a5f !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .navbar-merp {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 15px 0;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.05);
        }

        .navbar-merp .nav-link {
            color: #1e3a5f;
            font-weight: 600;
            margin: 0 10px;
            transition: color 0.3s ease;
        }

        .navbar-merp .nav-link:hover {
            color: #00A89C;
        }

        .brand-logo {
            font-size: 1.6rem; /* Smaller logo text */
            font-weight: 900;
            color: #1e3a5f; /* Use solid color instead of gradient for better visibility */
            letter-spacing: 1px;
        }

        .brand-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            background: white;
            border-radius: 12px;
            position: relative;
            box-shadow: 0 4px 15px rgba(23, 162, 184, 0.3);
        }

        .brand-icon-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 3px;
        }

        .brand-icon-grid-item {
            width: 9px;
            height: 9px;
            background: linear-gradient(135deg, #17a2b8 0%, #2563eb 100%);
            border-radius: 3px;
        }

        .card-hover {
            transition: all 0.3s ease;
            border: none;
            border-radius: 16px;
            overflow: hidden;
        }

        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .hero-section {
            background: var(--merp-gradient);
            min-height: 100vh;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 20px;
        }

        .package-card {
            background: white;
            border-radius: 24px;
            padding: 40px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .package-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(23, 162, 184, 0.15);
        }

        .package-card.featured {
            border: 3px solid var(--merp-teal);
            transform: scale(1.05);
        }

        .package-card.featured::before {
            content: '{{ app()->getLocale() === "ar" ? "الأكثر طلباً" : "Most Popular" }}';
            position: absolute;
            top: 20px;
            {{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: -30px;
            background: var(--merp-gradient);
            color: white;
            padding: 5px 40px;
            font-size: 12px;
            font-weight: 700;
            transform: rotate({{ app()->getLocale() === 'ar' ? '-' : '' }}45deg);
        }

        .price-tag {
            font-size: 3rem;
            font-weight: 900;
            background: var(--merp-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .price-tag small {
            font-size: 1rem;
            font-weight: 400;
            color: #6c757d;
        }

        footer {
            background: var(--merp-dark);
            color: rgba(255, 255, 255, 0.7);
        }

        footer a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        footer a:hover {
            color: var(--merp-teal);
        }

        .stats-box {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 30px;
            text-align: center;
            backdrop-filter: blur(10px);
        }

        .stats-number {
            font-size: 3rem;
            font-weight: 900;
            color: white;
        }

        .lang-switcher {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 50px;
            padding: 5px;
            display: inline-flex;
            gap: 5px;
        }

        .lang-switcher a {
            padding: 5px 15px;
            border-radius: 50px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s ease;
        }

        .lang-switcher a.active {
            background: white;
            color: var(--merp-navy);
        }

        .lang-switcher a:hover {
            color: white;
        }
    </style>

    @yield('styles')
</head>
<body>
    @include('components.navbar')
    
    @yield('content')
    
    @include('components.footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- MERP Loader -->
    <script src="{{ asset('js/merp-loader.js') }}"></script>
    
    @yield('scripts')
</body>
</html>
