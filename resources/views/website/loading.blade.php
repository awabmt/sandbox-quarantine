<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ app()->getLocale() === 'ar' ? 'جاري التحميل...' : 'Loading...' }} - MERP</title>
    
    <!-- Cairo Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Cairo', sans-serif;
            overflow: hidden;
        }
        
        .loading-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 99999;
            overflow: hidden;
        }
        
        /* Animated Background Pattern */
        .loading-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                radial-gradient(circle at 20% 30%, rgba(0, 168, 156, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(59, 130, 246, 0.03) 0%, transparent 50%);
            animation: bgPulse 4s ease-in-out infinite;
        }
        
        @keyframes bgPulse {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 1; }
        }
        
        /* Grid Pattern */
        .grid-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                linear-gradient(rgba(0, 168, 156, 0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 168, 156, 0.02) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: gridMove 20s linear infinite;
            z-index: 0;
        }
        
        @keyframes gridMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }
        
        .logo-container {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 50px;
            animation: fadeInUp 1s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Logo Wrapper */
        .logo-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 60px;
            background: white;
            border-radius: 30px;
            box-shadow: 
                0 25px 80px rgba(0, 0, 0, 0.1),
                0 0 0 1px rgba(0, 168, 156, 0.15) inset,
                0 0 100px rgba(0, 168, 156, 0.1);
            animation: logoFloat 3s ease-in-out infinite;
            position: relative;
            overflow: hidden;
        }
        
        .logo-wrapper::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                45deg,
                transparent 40%,
                rgba(0, 168, 156, 0.03) 50%,
                transparent 60%
            );
            animation: shine 3s ease-in-out infinite;
        }
        
        @keyframes shine {
            0% { transform: translateX(-100%) rotate(45deg); }
            100% { transform: translateX(100%) rotate(45deg); }
        }
        
        @keyframes logoFloat {
            0%, 100% { 
                transform: translateY(0) scale(1); 
                box-shadow: 
                    0 25px 80px rgba(0, 0, 0, 0.1),
                    0 0 0 1px rgba(0, 168, 156, 0.15) inset,
                    0 0 100px rgba(0, 168, 156, 0.1);
            }
            50% { 
                transform: translateY(-15px) scale(1.03); 
                box-shadow: 
                    0 35px 100px rgba(0, 0, 0, 0.15),
                    0 0 0 1px rgba(0, 168, 156, 0.2) inset,
                    0 0 120px rgba(0, 168, 156, 0.15);
            }
        }
        
        /* SVG Logo Image */
        .logo-image {
            width: 300px;
            height: auto;
            position: relative;
            z-index: 2;
            filter: drop-shadow(0 8px 20px rgba(0, 168, 156, 0.2));
            animation: logoPulse 2s ease-in-out infinite;
        }
        
        @keyframes logoPulse {
            0%, 100% { 
                filter: drop-shadow(0 8px 20px rgba(0, 168, 156, 0.2));
                transform: scale(1);
            }
            50% { 
                filter: drop-shadow(0 12px 30px rgba(0, 168, 156, 0.35));
                transform: scale(1.02);
            }
        }
        
        /* Glow Ring Effect */
        .glow-ring {
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            background: transparent;
            border: 3px solid transparent;
            background-image: linear-gradient(white, white), linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
            background-origin: border-box;
            background-clip: padding-box, border-box;
            opacity: 0.3;
            animation: glowRotate 6s linear infinite;
        }
        
        @keyframes glowRotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        /* Particles */
        .particle {
            position: absolute;
            width: 8px;
            height: 8px;
            background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
            border-radius: 50%;
            opacity: 0.6;
            animation: particleFloat 4s ease-in-out infinite;
        }
        
        .particle:nth-child(1) { top: 20%; left: 10%; animation-delay: 0s; }
        .particle:nth-child(2) { top: 30%; right: 15%; animation-delay: 0.5s; }
        .particle:nth-child(3) { bottom: 25%; left: 20%; animation-delay: 1s; }
        .particle:nth-child(4) { bottom: 35%; right: 10%; animation-delay: 1.5s; }
        .particle:nth-child(5) { top: 50%; left: 5%; animation-delay: 2s; }
        .particle:nth-child(6) { top: 40%; right: 5%; animation-delay: 2.5s; }
        
        @keyframes particleFloat {
            0%, 100% {
                transform: translateY(0) scale(1);
                opacity: 0.6;
            }
            50% {
                transform: translateY(-20px) scale(1.2);
                opacity: 0.9;
            }
        }
        
        /* Loading Progress Bar */
        .progress-container {
            width: 400px;
            height: 6px;
            background: rgba(0, 168, 156, 0.1);
            border-radius: 10px;
            overflow: hidden;
            position: relative;
        }
        
        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #00A89C 0%, #3B82F6 100%);
            border-radius: 10px;
            width: 0%;
            animation: progressLoad 2s ease-in-out forwards;
            box-shadow: 0 0 20px rgba(0, 168, 156, 0.5);
            position: relative;
        }
        
        .progress-bar::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 30px;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.5));
            animation: shimmer 1s ease-in-out infinite;
        }
        
        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        
        @keyframes progressLoad {
            0% { width: 0%; }
            20% { width: 30%; }
            40% { width: 50%; }
            60% { width: 70%; }
            80% { width: 90%; }
            100% { width: 100%; }
        }
        
        /* Loading Text */
        .loading-text {
            color: #64748b;
            font-size: 1rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            animation: textFade 2s ease-in-out infinite;
        }
        
        @keyframes textFade {
            0%, 100% { opacity: 0.6; }
            50% { opacity: 1; }
        }
        
        /* Decorative Elements */
        .decorative-circle {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(0, 168, 156, 0.08) 0%, rgba(59, 130, 246, 0.08) 100%);
            animation: float 6s ease-in-out infinite;
        }
        
        .circle-1 {
            width: 300px;
            height: 300px;
            top: -150px;
            left: -150px;
            animation-delay: 0s;
        }
        
        .circle-2 {
            width: 250px;
            height: 250px;
            bottom: -125px;
            right: -125px;
            animation-delay: 1s;
        }
        
        .circle-3 {
            width: 200px;
            height: 200px;
            top: 50%;
            right: 10%;
            animation-delay: 2s;
        }
        
        @keyframes float {
            0%, 100% { 
                transform: translate(0, 0) scale(1);
            }
            33% { 
                transform: translate(20px, -20px) scale(1.05);
            }
            66% { 
                transform: translate(-20px, 20px) scale(0.95);
            }
        }
        
        /* Fade out animation */
        .loading-container.fade-out {
            opacity: 0;
            transition: opacity 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        @media (max-width: 768px) {
            .logo-image {
                width: 220px;
            }
            
            .logo-wrapper {
                padding: 30px 40px;
                border-radius: 25px;
            }
            
            .progress-container {
                width: 280px;
            }
            
            .glow-ring {
                width: 280px;
                height: 280px;
            }
            
            .particle {
                width: 6px;
                height: 6px;
            }
        }
        
        @media (max-width: 480px) {
            .logo-image {
                width: 180px;
            }
            
            .logo-wrapper {
                padding: 25px 30px;
                border-radius: 20px;
            }
            
            .progress-container {
                width: 220px;
            }
            
            .glow-ring {
                width: 220px;
                height: 220px;
            }
        }
    </style>
</head>
<body>
    <div class="loading-container" id="loadingScreen">
        <div class="grid-overlay"></div>
        
        <!-- Decorative Circles -->
        <div class="decorative-circle circle-1"></div>
        <div class="decorative-circle circle-2"></div>
        <div class="decorative-circle circle-3"></div>
        
        <!-- Floating Particles -->
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        
        <div class="logo-container">
            <!-- Glow Ring -->
            <div class="glow-ring"></div>
            
            <!-- Logo -->
            <div class="logo-wrapper">
                <img src="{{ asset('images/logo.svg') }}" alt="MERP Logo" class="logo-image">
            </div>
            
            <!-- Progress Bar -->
            <div class="progress-container">
                <div class="progress-bar"></div>
            </div>
            
            <!-- Loading Text -->
            <div class="loading-text">
                {{ app()->getLocale() === 'ar' ? 'جاري التحميل...' : 'Loading...' }}
            </div>
        </div>
    </div>
    
    <script>
        // Auto hide after 2 seconds
        window.addEventListener('load', function() {
            setTimeout(function() {
                const loadingScreen = document.getElementById('loadingScreen');
                loadingScreen.classList.add('fade-out');
                setTimeout(function() {
                    loadingScreen.style.display = 'none';
                }, 800);
            }, 2000);
        });
    </script>
</body>
</html>
