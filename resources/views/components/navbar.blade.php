<nav class="navbar navbar-expand-lg navbar-merp fixed-top">
    <div class="container">
        <!-- Left Side: Logo and Navigation (RTL: Right Side) -->
        <a class="navbar-brand" href="{{ route('home') }}" style="text-decoration: none;">
            @include('components.merp-logo', ['size' => 'default'])
        </a>
        
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <i class="bi bi-list" style="color: #1e3a5f; font-size: 1.5rem;"></i>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}" style="color: #1e3a5f; font-weight: 600; font-size: 0.9rem;">
                        <i class="bi bi-house me-1"></i>
                        {{ app()->getLocale() === 'ar' ? 'الرئيسية' : 'Home' }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('packages') }}" style="color: #1e3a5f; font-weight: 600; font-size: 0.9rem;">
                        <i class="bi bi-gift me-1"></i>
                        {{ app()->getLocale() === 'ar' ? 'الأنظمة' : 'Systems' }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('mobile-app') }}" style="color: #1e3a5f; font-weight: 600; font-size: 0.9rem;">
                        <i class="bi bi-phone me-1"></i>
                        {{ app()->getLocale() === 'ar' ? 'التطبيق المحمول' : 'Mobile App' }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('contact') }}" style="color: #1e3a5f; font-weight: 600; font-size: 0.9rem;">
                        <i class="bi bi-envelope me-1"></i>
                        {{ app()->getLocale() === 'ar' ? 'اتصل بنا' : 'Contact Us' }}
                    </a>
                </li>
            </ul>
            
            <!-- Right Side: Language Switcher and Auth Buttons (RTL: Left Side) -->
            <div class="d-flex align-items-center gap-2">
                <!-- Language Switcher -->
                <div class="lang-switcher" style="background: rgba(255, 255, 255, 0.9); border: 1px solid rgba(30, 58, 95, 0.1); border-radius: 50px; padding: 4px; display: inline-flex; gap: 4px;">
                    <a href="{{ route('locale.switch', 'ar') }}" class="{{ app()->getLocale() === 'ar' ? 'active' : '' }}" style="
                        padding: 6px 16px;
                        border-radius: 50px;
                        color: {{ app()->getLocale() === 'ar' ? '#1e3a5f' : '#94a3b8' }};
                        background: {{ app()->getLocale() === 'ar' ? 'linear-gradient(135deg, #00A89C 0%, #3B82F6 100%)' : 'transparent' }};
                        color: {{ app()->getLocale() === 'ar' ? 'white' : '#94a3b8' }};
                        text-decoration: none;
                        font-weight: 700;
                        font-size: 0.85rem; /* Smaller */
                        transition: all 0.3s ease;
                    ">عربي</a>
                    <a href="{{ route('locale.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}" style="
                        padding: 6px 16px;
                        border-radius: 50px;
                        color: {{ app()->getLocale() === 'en' ? '#1e3a5f' : '#94a3b8' }};
                        background: {{ app()->getLocale() === 'en' ? 'linear-gradient(135deg, #00A89C 0%, #3B82F6 100%)' : 'transparent' }};
                        color: {{ app()->getLocale() === 'en' ? 'white' : '#94a3b8' }};
                        text-decoration: none;
                        font-weight: 700;
                        font-size: 0.85rem; /* Smaller */
                        transition: all 0.3s ease;
                    ">EN</a>
                </div>
                
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-merp">
                        {{ app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Dashboard' }}
                    </a>
                @else
                    <a href="{{ route('register') }}" class="btn" style="
                        background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
                        color: white;
                        border: none;
                        padding: 10px 24px;
                        border-radius: 50px;
                        font-weight: 700;
                        text-decoration: none;
                        display: inline-flex;
                        align-items: center;
                        gap: 8px;
                        transition: all 0.3s ease;
                        box-shadow: 0 4px 15px rgba(0, 168, 156, 0.3);
                        font-size: 0.9rem; /* Smaller */
                    ">
                        <i class="bi bi-person"></i>
                        {{ app()->getLocale() === 'ar' ? 'إنشاء حساب' : 'Create Account' }}
                    </a>
                    <a href="{{ route('login') }}" class="btn" style="
                        background: rgba(0, 168, 156, 0.1);
                        color: #1e3a5f;
                        border: 2px solid rgba(0, 168, 156, 0.3);
                        padding: 10px 24px;
                        border-radius: 50px;
                        font-weight: 700;
                        text-decoration: none;
                        display: inline-flex;
                        align-items: center;
                        gap: 8px;
                        transition: all 0.3s ease;
                        font-size: 0.9rem; /* Smaller */
                    ">
                        <i class="bi bi-box-arrow-in-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
                        {{ app()->getLocale() === 'ar' ? 'تسجيل الدخول' : 'Login' }}
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<style>
/* Smooth Transitions */
.navbar-nav .nav-link {
    transition: all 0.3s ease;
    position: relative;
}

.navbar-nav .nav-link:hover {
    color: #00A89C !important;
}

.navbar-nav .nav-link::after {
    content: '';
    position: absolute;
    bottom: 0;
    {{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 50%;
    width: 0;
    height: 2px;
    background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
    transition: all 0.3s ease;
    transform: translateX({{ app()->getLocale() === 'ar' ? '50%' : '-50%' }});
}

.navbar-nav .nav-link:hover::after {
    width: 80%;
}
</style>

