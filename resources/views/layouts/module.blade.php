<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('module-title') - MERP</title>
    
    <!-- Cairo Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Bootstrap RTL/LTR -->
    @if (app()->getLocale() === 'ar')
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    @endif
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- MERP Brand Identity -->
    <link href="{{ asset('css/merp-brand.css') }}" rel="stylesheet">
    
    <!-- Custom Scrollbar -->
    <link href="{{ asset('css/scrollbar.css') }}" rel="stylesheet">
    
    <style>
        :root {
            --module-color: @yield('module-color', '#17a2b8');
        }

        * {
            font-family: 'Cairo', sans-serif;
        }

        body {
            background: #f8f9fa;
            min-height: 100vh;
        }

        /* Header */
        .module-header {
            background: linear-gradient(135deg, var(--module-color) 0%, #1a3a52 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .module-header .merp-logo-container {
            background: rgba(255, 255, 255, 1) !important;
            padding: 12px 20px !important;
            border-radius: 16px !important;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25), 0 0 0 1px rgba(255, 255, 255, 0.5) inset !important;
            border: 2px solid rgba(255, 255, 255, 0.4) !important;
            backdrop-filter: blur(10px) !important;
            transition: all 0.3s ease !important;
        }
        
        .module-header .merp-logo-container:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3), 0 0 0 1px rgba(255, 255, 255, 0.6) inset !important;
        }
        
        .module-header .merp-logo-text {
            color: #1e3a5f !important;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.05) !important;
        }
        
        .module-header .merp-logo-icon {
            background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%) !important;
            box-shadow: 0 4px 15px rgba(0, 168, 156, 0.4), 0 0 0 2px rgba(255, 255, 255, 0.3) inset !important;
        }

        .module-title {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 0;
        }

        .module-title i {
            font-size: 2.5rem;
            background: rgba(255, 255, 255, 0.2);
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
        }

        .module-title h1 {
            margin: 0;
            font-size: 2rem;
            font-weight: 800;
        }

        /* Navigation Buttons */
        .module-nav {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .module-nav .btn {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            font-weight: 700;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .module-nav .btn:hover {
            background: rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-2px);
        }

        /* Content Area */
        .module-content {
            padding: 0 2rem 2rem;
            max-height: calc(100vh - 200px);
            overflow-y: auto;
        }

        /* Scrollbar Styling for Module Content */
        .module-content::-webkit-scrollbar {
            width: 8px;
        }

        .module-content::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .module-content::-webkit-scrollbar-thumb {
            background: var(--module-color);
            border-radius: 10px;
        }

        .module-content::-webkit-scrollbar-thumb:hover {
            background: #1a3a52;
        }

        /* Stat Cards */
        .stat-card {
            background: linear-gradient(135deg, #17a2b8 0%, #3d5a9e 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .stat-info h3 {
            font-size: 2rem;
            font-weight: 900;
            margin: 0;
        }

        .stat-info p {
            margin: 0;
            opacity: 0.9;
            font-weight: 600;
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background: white;
            border-bottom: 2px solid #f8f9fa;
            padding: 1.5rem;
            border-radius: 15px 15px 0 0 !important;
        }

        .card-header h5 {
            color: #1a3a52;
            font-weight: 800;
        }

        /* Buttons */
        .btn-primary {
            background: var(--module-color);
            border: none;
            padding: 0.6rem 1.5rem;
            font-weight: 700;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: var(--module-color);
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        /* Alerts */
        .alert {
            border: none;
            border-radius: 12px;
            font-weight: 600;
        }

        .alert-info {
            background: #e0f2fe;
            color: #0369a1;
        }

        /* Breadcrumb */
        .breadcrumb {
            background: transparent;
            padding: 0;
            margin-bottom: 1.5rem;
        }

        .breadcrumb-item a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-weight: 600;
        }

        .breadcrumb-item a:hover {
            color: white;
        }

        .breadcrumb-item.active {
            color: white;
            font-weight: 700;
        }

        .breadcrumb-item + .breadcrumb-item::before {
            color: rgba(255, 255, 255, 0.6);
        }
    </style>
    
    @yield('styles')
</head>
<body>
    <!-- Header -->
    <div class="module-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="module-title" style="display: flex; align-items: center; gap: 20px; flex-wrap: wrap;">
                        <a href="{{ route('home') }}" style="text-decoration: none;">
                            @include('components.merp-logo', ['size' => 'default', 'variant' => 'inverted'])
                        </a>
                        <div>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item">
                                        <a href="{{ route('launcher') }}">
                                            <i class="bi bi-grid-3x3-gap"></i>
                                            {{ app()->getLocale() === 'ar' ? 'البرامج' : 'Launcher' }}
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active">@yield('module-title')</li>
                                </ol>
                            </nav>
                            <h1>@yield('module-title')</h1>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="module-nav justify-content-end">
                        <a href="{{ route('launcher') }}" class="btn">
                            <i class="bi bi-grid-3x3-gap"></i>
                            {{ app()->getLocale() === 'ar' ? 'البرامج' : 'Launcher' }}
                        </a>
                        <a href="{{ route('dashboard') }}" class="btn">
                            <i class="bi bi-speedometer2"></i>
                            {{ app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Dashboard' }}
                        </a>
                        <a href="{{ route('profile') }}" class="btn">
                            <i class="bi bi-person"></i>
                        </a>
                        <form action="{{ route('logout') }}" method="POST" style="margin: 0; display: inline;">
                            @csrf
                            <button type="submit" class="btn">
                                <i class="bi bi-box-arrow-right"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fixed Alerts Container (Top Left) -->
    <div class="alert-fixed-container">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('warning'))
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                {{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('info'))
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <i class="bi bi-info-circle me-2"></i>
                {{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <div class="module-content">
        <div class="container">
            @yield('module-content')
        </div>
    </div>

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
    
    <!-- MERP Loader -->
    <script src="{{ asset('js/merp-loader.js') }}"></script>
    
    @yield('scripts')
</body>
</html>

