@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'الصفحة الرئيسية' : 'Home')

@section('content')
<!-- Hero Section -->
<div class="hero-gradient py-5">
    <div class="container hero-content">
        <div class="row align-items-center py-4">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <h1 class="display-4 fw-bold mb-4 animate-fade-in-up" style="color: white; font-size: 2.2rem;">
                    {{ app()->getLocale() === 'ar' 
                        ? 'منصة متكاملة لإدارة الموارد، الحسابات، المشاريع، المخزون والصيانة في نظام واحد' 
                        : 'Integrated Platform for Managing Resources, Accounts, Projects, Inventory and Maintenance in One System' }}
                </h1>
                <p class="lead mb-4 opacity-90 animate-fade-in-up delay-1" style="color: white; font-size: 0.95rem;">
                    {{ app()->getLocale() === 'ar' 
                        ? 'نظام متكامل باللغة العربية والإنجليزية، يدعم الربط بالبصمة والتكامل المالي الكامل، ومناسب للشركات والمكاتب المتوسطة والكبيرة.' 
                        : 'An integrated system in Arabic and English, supports fingerprint integration and full financial integration, suitable for small, medium, and large companies.' }}
                </p>
                <div class="d-flex gap-3 flex-wrap animate-fade-in-up delay-2">
                    <a href="{{ route('pricing') }}" class="btn btn-light btn-lg px-4" style="
                        background: linear-gradient(135deg, #2B5BA4 0%, #1BB5A4 100%);
                        color: white;
                        border: none;
                        border-radius: 50px;
                        font-weight: 700;
                        font-size: 0.9rem;
                        padding: 12px 24px;
                        box-shadow: 0 4px 15px rgba(43, 91, 164, 0.3);
                        transition: all 0.3s ease;
                    " onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(43, 91, 164, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(43, 91, 164, 0.3)'">
                        <i class="bi bi-tags me-2"></i>{{ app()->getLocale() === 'ar' ? 'استعرض الباقات' : 'Browse Packages' }}
                    </a>
                    <a href="#modules" class="btn btn-outline-light btn-lg px-4 btn-hero-outline" style="
                        background: white;
                        color: #1e3a5f;
                        border: 2px solid transparent;
                        border-radius: 50px;
                        font-weight: 700;
                        font-size: 0.9rem;
                        padding: 12px 24px;
                        position: relative;
                    ">
                        <i class="bi bi-grid-3x3-gap me-2"></i>{{ app()->getLocale() === 'ar' ? 'استكشف الأنظمة' : 'Explore Systems' }}
                    </a>
                    <a href="{{ route('mobile-app') }}" class="btn btn-outline-light btn-lg px-4 btn-hero-outline" style="
                        background: white;
                        color: #1e3a5f;
                        border: 2px solid transparent;
                        border-radius: 50px;
                        font-weight: 700;
                        font-size: 0.9rem;
                        padding: 12px 24px;
                        position: relative;
                    ">
                        <i class="bi bi-phone me-2"></i>{{ app()->getLocale() === 'ar' ? 'التطبيق المحمول' : 'Mobile App' }}
                    </a>
                </div>
                
                <!-- Stats Section -->
                <div class="row mt-5 g-3 animate-fade-in-up delay-3">
                    <div class="col-4">
                        <div class="stat-card" style="
                            background: rgba(255, 255, 255, 0.1);
                            backdrop-filter: blur(10px);
                            border-radius: 12px;
                            padding: 20px;
                            text-align: center;
                        ">
                            <div class="stat-number" style="
                                font-size: 1.8rem;
                                font-weight: 900;
                                color: #ffffff !important;
                                margin-bottom: 5px;
                            ">500+</div>
                            <div class="small opacity-75" style="color: rgba(255, 255, 255, 0.8); font-size: 0.85rem;">{{ app()->getLocale() === 'ar' ? 'عميل نشط' : 'Active Clients' }}</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-card" style="
                            background: rgba(255, 255, 255, 0.1);
                            backdrop-filter: blur(10px);
                            border-radius: 12px;
                            padding: 20px;
                            text-align: center;
                        ">
                            <div class="stat-number" style="
                                font-size: 1.8rem;
                                font-weight: 900;
                                color: #ffffff !important;
                                margin-bottom: 5px;
                            ">1,000K</div>
                            <div class="small opacity-75" style="color: rgba(255, 255, 255, 0.8); font-size: 0.85rem;">{{ app()->getLocale() === 'ar' ? 'عملية شهرياً' : 'Monthly Operations' }}</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-card" style="
                            background: rgba(255, 255, 255, 0.1);
                            backdrop-filter: blur(10px);
                            border-radius: 12px;
                            padding: 20px;
                            text-align: center;
                        ">
                            <div class="stat-number" style="
                                font-size: 1.8rem;
                                font-weight: 900;
                                color: #ffffff !important;
                                margin-bottom: 5px;
                            ">99.9%</div>
                            <div class="small opacity-75" style="color: rgba(255, 255, 255, 0.8); font-size: 0.85rem;">{{ app()->getLocale() === 'ar' ? 'وقت التشغيل' : 'Uptime' }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 text-center animate-fade-in-up delay-2">
                <div class="position-relative">
                    <div class="bg-white rounded-4 shadow-lg p-3" style="transform: rotate(-2deg);">
                        <img src="{{ asset('images/dashboard-preview.png') }}" 
                             alt="MERP" 
                             class="img-fluid rounded-3"
                             onerror="this.src='https://placehold.co/600x400/2B5BA4/ffffff?text=MERP'">
                    </div>
                    <div class="position-absolute top-0 end-0 translate-middle rounded-pill px-3 py-2 small fw-bold shadow" style="
                        background-color: #1BB5A4; 
                        color: #fff;
                        font-size: 0.85rem;
                    ">
                        <i class="bi bi-check-circle me-1"></i>{{ app()->getLocale() === 'ar' ? 'تجربة مباشرة' : 'Live Demo' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Features Section -->
<section class="features-modern">
    <div class="container">
        <div class="section-head">
            <span class="section-tag">{{ app()->getLocale() === 'ar' ? 'المميزات' : 'Features' }}</span>
            <h2 class="section-heading">
                {{ app()->getLocale() === 'ar' ? 'كل ما تحتاجه في مكان واحد' : 'Everything You Need in One Place' }}
            </h2>
            <p class="section-subheading">
                {{ app()->getLocale() === 'ar' 
                    ? 'مجموعة شاملة من الأدوات والمميزات لإدارة عملك بكفاءة عالية' 
                    : 'Comprehensive tools and features for efficient business management' }}
            </p>
        </div>

        <div class="row g-4">
            @php
            $features = [
                [
                    'icon' => 'bi-lightning-charge-fill',
                    'color' => 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
                    'title_ar' => 'أداء فائق السرعة',
                    'title_en' => 'Lightning Fast',
                    'desc_ar' => 'استجابة فورية لجميع العمليات مع تحميل سريع للبيانات',
                    'desc_en' => 'Instant response with fast data loading'
                ],
                [
                    'icon' => 'bi-shield-lock-fill',
                    'color' => 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
                    'title_ar' => 'أمان عالي المستوى',
                    'title_en' => 'Enterprise Security',
                    'desc_ar' => 'تشفير متقدم وحماية كاملة لبيانات شركتك',
                    'desc_en' => 'Advanced encryption and complete data protection'
                ],
                [
                    'icon' => 'bi-phone-fill',
                    'color' => 'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
                    'title_ar' => 'تطبيق موبايل',
                    'title_en' => 'Mobile Ready',
                    'desc_ar' => 'وصول كامل من أي جهاز ذكي في أي وقت ومكان',
                    'desc_en' => 'Full access from any device, anytime, anywhere'
                ],
                [
                    'icon' => 'bi-globe2',
                    'color' => 'linear-gradient(135deg, #fa709a 0%, #fee140 100%)',
                    'title_ar' => 'متعدد اللغات',
                    'title_en' => 'Multi-Language',
                    'desc_ar' => 'دعم كامل للعربية والإنجليزية مع إمكانية إضافة لغات',
                    'desc_en' => 'Arabic & English with expandable languages'
                ],
                [
                    'icon' => 'bi-cloud-check-fill',
                    'color' => 'linear-gradient(135deg, #30cfd0 0%, #330867 100%)',
                    'title_ar' => 'نسخ احتياطي تلقائي',
                    'title_en' => 'Auto Backup',
                    'desc_ar' => 'نسخ احتياطي يومي آلي لضمان عدم فقدان البيانات',
                    'desc_en' => 'Automatic daily backups for data safety'
                ],
                [
                    'icon' => 'bi-headset',
                    'color' => 'linear-gradient(135deg, #a8edea 0%, #fed6e3 100%)',
                    'title_ar' => 'دعم فني متميز',
                    'title_en' => 'Premium Support',
                    'desc_ar' => 'فريق دعم متخصص متاح على مدار الساعة',
                    'desc_en' => 'Expert support team available 24/7'
                ]
            ];
            @endphp

            @foreach($features as $index => $feature)
            <div class="col-lg-4 col-md-6">
                <div class="feature-box" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    <div class="feature-icon-wrapper" style="background: {{ $feature['color'] }};">
                        <i class="bi {{ $feature['icon'] }}"></i>
                    </div>
                    <h4 class="feature-title">
                        {{ app()->getLocale() === 'ar' ? $feature['title_ar'] : $feature['title_en'] }}
                    </h4>
                    <p class="feature-text">
                        {{ app()->getLocale() === 'ar' ? $feature['desc_ar'] : $feature['desc_en'] }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Modules Section -->
<section class="modules-showcase" id="modules" style="padding: 100px 0; background: #f8fafc;">
    <div class="container">
        <div class="row g-4">
            @php
            $modules = [
                [
                    'icon' => 'bi-kanban-fill',
                    'icon_bg' => 'linear-gradient(135deg, #8B5CF6 0%, #A78BFA 100%)',
                    'name_ar' => 'نظام إدارة المشاريع',
                    'name_en' => 'Project Management System',
                    'desc_ar' => 'إدارة شاملة للمشاريع والمهام والفرق مع تتبع التقدم والموارد بكفاءة عالية',
                    'desc_en' => 'Comprehensive project, task, and team management with efficient progress and resource tracking'
                ],
                [
                    'icon' => 'bi-people-fill',
                    'icon_bg' => 'linear-gradient(135deg, #3B82F6 0%, #60A5FA 100%)',
                    'name_ar' => 'نظام الموارد البشرية',
                    'name_en' => 'Human Resources System',
                    'desc_ar' => 'إدارة كاملة للموظفين والرواتب والحضور والإجازات مع تقارير تفصيلية',
                    'desc_en' => 'Complete employee, payroll, attendance, and leave management with detailed reports'
                ],
                [
                    'icon' => 'bi-calculator-fill',
                    'icon_bg' => 'linear-gradient(135deg, #10B981 0%, #34D399 100%)',
                    'name_ar' => 'نظام الحسابات والمالية',
                    'name_en' => 'Accounts and Financial System',
                    'desc_ar' => 'إدارة مالية متكاملة مع الحسابات العامة والفواتير والتقارير المالية',
                    'desc_en' => 'Integrated financial management with general ledger, invoicing, and financial reports'
                ],
                [
                    'icon' => 'bi-tools',
                    'icon_bg' => 'linear-gradient(135deg, #EF4444 0%, #F87171 100%)',
                    'name_ar' => 'نظام الصيانة',
                    'name_en' => 'Maintenance System',
                    'desc_ar' => 'إدارة الصيانة الوقائية والطارئة مع تتبع الأصول وطلبات الصيانة',
                    'desc_en' => 'Preventive and emergency maintenance management with asset tracking and maintenance requests'
                ],
                [
                    'icon' => 'bi-box-seam-fill',
                    'icon_bg' => 'linear-gradient(135deg, #F59E0B 0%, #FBBF24 100%)',
                    'name_ar' => 'نظام المخزون',
                    'name_en' => 'Inventory System',
                    'desc_ar' => 'إدارة المخزون والمستودعات والطلبات مع تتبع دقيق للمواد والمنتجات',
                    'desc_en' => 'Inventory, warehouse, and order management with accurate material and product tracking'
                ]
            ];
            @endphp

            @foreach($modules as $module)
            <div class="col-lg-4 col-md-6">
                <div class="module-card-modern" style="
                    background: white;
                    border-radius: 16px;
                    padding: 40px 30px;
                    text-align: center;
                    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
                    transition: all 0.3s ease;
                    height: 100%;
                    display: flex;
                    flex-direction: column;
                    position: relative;
                ">
                    <!-- Module Icon -->
                    <div style="
                        width: 80px;
                        height: 80px;
                        background: {{ $module['icon_bg'] }};
                        border-radius: 16px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        margin: 0 auto 25px;
                        color: white;
                        font-size: 2.5rem;
                        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
                    ">
                        <i class="bi {{ $module['icon'] }}"></i>
                    </div>
                    
                    <!-- Module Title -->
                    <h4 style="
                        font-size: 1.3rem; /* Smaller */
                        font-weight: 800;
                        color: #1e3a5f;
                        margin-bottom: 15px;
                    ">
                        {{ app()->getLocale() === 'ar' ? $module['name_ar'] : $module['name_en'] }}
                    </h4>
                    
                    <!-- Module Description -->
                    <p style="
                        font-size: 0.9rem; /* Smaller */
                        color: #64748b;
                        line-height: 1.7;
                        margin-bottom: 30px;
                        flex-grow: 1;
                    ">
                        {{ app()->getLocale() === 'ar' ? $module['desc_ar'] : $module['desc_en'] }}
                    </p>
                    
                    <!-- Learn More Button -->
                    <a href="{{ route('packages') }}" class="btn-merp-outline" style="
                        width: 100%;
                        justify-content: center;
                        margin-top: auto;
                    ">
                        <span>{{ app()->getLocale() === 'ar' ? 'معرفة المزيد' : 'Learn More' }}</span>
                        <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-modern">
    <div class="cta-bg-pattern"></div>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h2 class="cta-heading">
                    {{ app()->getLocale() === 'ar' ? 'جاهز لتحويل عملك إلى المستوى التالي؟' : 'Ready to Transform Your Business?' }}
                </h2>
                <p class="cta-text">
                    {{ app()->getLocale() === 'ar' 
                        ? 'ابدأ رحلتك مع ميرب اليوم واحصل على نسخة تجريبية مجانية لمدة 14 يوماً بدون الحاجة لبطاقة ائتمانية' 
                        : 'Start your journey with MERP today and get a 14-day free trial with no credit card required' }}
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                <a href="{{ route('register') }}" class="btn-cta-large">
                    <span>{{ app()->getLocale() === 'ar' ? 'ابدأ الآن مجاناً' : 'Start Free Now' }}</span>
                    <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<style>
:root {
    --color-primary: #2B5BA4;
    --color-primary-dark: #1E4580;
    --color-primary-light: #3A6DB8;
    --color-secondary: #1BB5A4;
    --color-secondary-dark: #159688;
    --color-secondary-light: #2DC9B8;
    --color-navy: #1e3a5f;
    --color-navy-dark: #17294B;
    --color-accent: #f093fb;
    --color-dark: #1a202c;
    --color-light: #f7fafc;
    --color-text: #2d3748;
    --color-text-light: #718096;
}

/* Hero Gradient Section */
.hero-gradient {
    background: linear-gradient(135deg, #2B5BA4 0%, #1BB5A4 100%);
    color: #fff;
    position: relative;
    overflow: hidden;
    padding-top: 5rem !important; /* Increased padding to account for fixed navbar */
    padding-bottom: 3rem !important;
    margin-top: 0;
}

.hero-gradient::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.08'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    opacity: 0.5;
    z-index: 1;
}

.hero-gradient .hero-content {
    position: relative;
    z-index: 2;
}

/* Hero Outlined Buttons */
.btn-hero-outline::before {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 50px;
    padding: 2px;
    background: linear-gradient(135deg, #2B5BA4 0%, #1BB5A4 100%);
    -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
    mask-composite: exclude;
    z-index: -1;
}

.btn-hero-outline:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

/* Animations */
.animate-fade-in-up {
    animation: fadeInUp 0.8s ease-out;
}

.animate-fade-in-up.delay-1 {
    animation-delay: 0.2s;
    opacity: 0;
    animation-fill-mode: forwards;
}

.animate-fade-in-up.delay-2 {
    animation-delay: 0.4s;
    opacity: 0;
    animation-fill-mode: forwards;
}

.animate-fade-in-up.delay-3 {
    animation-delay: 0.6s;
    opacity: 0;
    animation-fill-mode: forwards;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Hero Section (Old - Keep for compatibility) */
.hero-modern {
    min-height: 100vh;
    position: relative;
    background: linear-gradient(135deg, #1e3a5f 0%, #3B82F6 50%, #00A89C 100%);
    padding: 120px 0 80px;
    overflow: hidden;
}

.hero-grid-bg {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    background-size: 60px 60px;
    animation: grid-move 20s linear infinite;
    opacity: 0.3;
}

@keyframes grid-move {
    0% { transform: translate(0, 0); }
    100% { transform: translate(50px, 50px); }
}

.hero-gradient-orbs {
    position: absolute;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    overflow: hidden;
    z-index: 1;
}

.orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(60px);
    opacity: 0.3;
}

.orb-1 {
    width: 400px;
    height: 400px;
    background: #00A89C;
    top: -200px;
    left: -100px;
    animation: float 15s ease-in-out infinite;
}

.orb-2 {
    width: 500px;
    height: 500px;
    background: #3B82F6;
    bottom: -250px;
    right: -150px;
    animation: float 20s ease-in-out infinite reverse;
}

.orb-3 {
    width: 300px;
    height: 300px;
    background: #24D9B6;
    top: 50%;
    left: 50%;
    animation: float 12s ease-in-out infinite;
}

.hero-content {
    position: relative;
    z-index: 2;
    padding: 20px 0;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    padding: 10px 20px;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 50px;
    color: white;
    font-weight: 600;
    font-size: 0.9rem;
    margin-bottom: 30px;
    animation: fadeInDown 0.8s ease;
}

.hero-main-title {
    font-size: 5.5rem;
    font-weight: 900;
    margin-bottom: 20px;
    line-height: 1;
    animation: fadeInUp 0.8s ease 0.2s both;
}

.gradient-text {
    background: linear-gradient(135deg, #ffffff 0%, #f0f0f0 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    text-shadow: 0 4px 20px rgba(0,0,0,0.2);
}

.hero-subtitle-text {
    font-size: 1.8rem;
    font-weight: 300;
    color: rgba(255, 255, 255, 0.95);
    margin-bottom: 25px;
    line-height: 1.4;
    animation: fadeInUp 0.8s ease 0.4s both;
}

.hero-desc-text {
    font-size: 1.1rem;
    color: rgba(255, 255, 255, 0.85);
    line-height: 1.8;
    margin-bottom: 40px;
    max-width: 550px;
    animation: fadeInUp 0.8s ease 0.6s both;
}

.hero-action-buttons {
    display: flex;
    gap: 15px;
    margin-bottom: 40px;
    flex-wrap: wrap;
    animation: fadeInUp 0.8s ease 0.8s both;
}

.btn-modern-primary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 16px 36px;
    background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
    color: white;
    border-radius: 50px;
    font-weight: 700;
    font-size: 1.05rem;
    text-decoration: none;
    box-shadow: 0 10px 30px rgba(0, 168, 156, 0.3);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.btn-modern-primary::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #24D9B6 0%, #1A87D0 100%);
    opacity: 0;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.btn-modern-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(0, 168, 156, 0.4);
    color: white;
}

.btn-modern-primary:hover::before {
    opacity: 1;
}

.btn-modern-primary:hover .btn-text {
    opacity: 0;
    transform: translateX(-10px);
}

.btn-modern-primary .btn-text,
.btn-modern-primary i {
    position: relative;
    z-index: 2;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.btn-modern-primary:hover i {
    transform: scale(1.2);
}

.btn-modern-secondary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 16px 36px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    color: white;
    border-radius: 50px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    font-weight: 600;
    font-size: 1.05rem;
    text-decoration: none;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.btn-modern-secondary::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
    opacity: 0;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.btn-modern-secondary:hover {
    background: rgba(255, 255, 255, 0.2);
    border-color: transparent;
    transform: translateY(-3px);
    color: white;
}

.btn-modern-secondary:hover::before {
    opacity: 1;
}

.btn-modern-secondary:hover .btn-text {
    opacity: 0;
    transform: translateX(-10px);
}

.btn-modern-secondary .btn-text,
.btn-modern-secondary i {
    position: relative;
    z-index: 2;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.btn-modern-secondary:hover i {
    transform: scale(1.2);
}

.hero-features-list {
    display: flex;
    gap: 25px;
    flex-wrap: wrap;
    animation: fadeInUp 0.8s ease 1s both;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 8px;
    color: rgba(255, 255, 255, 0.9);
    font-size: 0.95rem;
}

.feature-item i {
    color: #fee140;
    font-size: 1.1rem;
}

/* Hero Visual */
.hero-visual {
    position: relative;
    height: 600px;
    animation: fadeIn 1s ease 0.5s both;
}

.visual-card {
    position: absolute;
    background: white;
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    display: flex;
    align-items: center;
    gap: 15px;
    min-width: 280px;
    animation: float 6s ease-in-out infinite;
}

.visual-card-1 {
    top: 50px;
    left: 0;
    animation-delay: 0s;
}

.visual-card-2 {
    top: 200px;
    right: 0;
    animation-delay: 1s;
}

.visual-card-3 {
    bottom: 80px;
    left: 50px;
    animation-delay: 2s;
}

.card-icon {
    width: 60px;
    height: 60px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    color: white;
    flex-shrink: 0;
}

.card-content h4 {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--color-dark);
    margin: 0 0 5px 0;
}

.card-content p {
    font-size: 0.9rem;
    color: var(--color-text-light);
    margin: 0;
}

.central-logo {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 200px;
    height: 200px;
}

.logo-rings {
    position: absolute;
    width: 100%;
    height: 100%;
}

.ring {
    position: absolute;
    border: 2px solid rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    animation: pulse-ring 3s ease-out infinite;
}

.ring-1 {
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    animation-delay: 0s;
}

.ring-2 {
    top: 15px;
    left: 15px;
    right: 15px;
    bottom: 15px;
    animation-delay: 1s;
}

.ring-3 {
    top: 30px;
    left: 30px;
    right: 30px;
    bottom: 30px;
    animation-delay: 2s;
}

.logo-center {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 120px;
    height: 120px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    animation: rotate-slow 20s linear infinite;
}

.logo-2x2-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 8px;
}

.logo-2x2-grid span {
    width: 28px;
    height: 28px;
    background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
    border-radius: 6px;
    animation: grid-pulse 2s ease-in-out infinite;
}

.logo-2x2-grid span:nth-child(1) { animation-delay: 0s; }
.logo-2x2-grid span:nth-child(2) { animation-delay: 0.2s; }
.logo-2x2-grid span:nth-child(3) { animation-delay: 0.4s; }
.logo-2x2-grid span:nth-child(4) { animation-delay: 0.6s; }

/* Stats Section */
.stats-section {
    padding: 60px 0;
    background: white;
    margin-top: -30px;
    position: relative;
    z-index: 3;
}

.stat-box {
    text-align: center;
    padding: 30px 20px;
}

.stat-number {
    font-size: 3.5rem;
    font-weight: 900;
    background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 10px;
    line-height: 1;
}

/* Hero Section Stats - White Numbers */
.hero-gradient .stat-card .stat-number {
    color: #ffffff !important;
    -webkit-text-fill-color: #ffffff !important;
    background: none !important;
    -webkit-background-clip: unset !important;
    background-clip: unset !important;
}

.stat-label {
    font-size: 1rem;
    color: var(--color-text-light);
    font-weight: 600;
}

/* Features Section */
.features-modern {
    padding: 100px 0;
    background: var(--color-light);
}

.section-head {
    text-align: center;
    margin-bottom: 70px;
}

.section-tag {
    display: inline-block;
    padding: 8px 20px;
    background: linear-gradient(135deg, rgba(0, 168, 156, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%);
    color: var(--color-primary);
    border-radius: 50px;
    font-weight: 700;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 20px;
}

.section-heading {
    font-size: 2.8rem;
    font-weight: 900;
    color: var(--color-dark);
    margin-bottom: 20px;
    line-height: 1.2;
}

.section-subheading {
    font-size: 1.2rem;
    color: var(--color-text-light);
    max-width: 700px;
    margin: 0 auto;
    line-height: 1.7;
}

.feature-box {
    background: white;
    border-radius: 20px;
    padding: 40px 30px;
    height: 100%;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    border: 2px solid transparent;
}

.feature-box:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
    border-color: rgba(102, 126, 234, 0.2);
}

.feature-icon-wrapper {
    width: 70px;
    height: 70px;
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 25px;
    color: white;
    font-size: 2rem;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    transition: all 0.3s ease;
}

.feature-box:hover .feature-icon-wrapper {
    transform: scale(1.1) rotate(-5deg);
}

.feature-title {
    font-size: 1.35rem;
    font-weight: 800;
    color: var(--color-dark);
    margin-bottom: 15px;
}

.feature-text {
    font-size: 1rem;
    color: var(--color-text-light);
    line-height: 1.7;
    margin: 0;
}

/* Modules Section */
.modules-showcase {
    padding: 100px 0;
    background: white;
}

.module-card-modern {
    transition: all 0.3s ease;
}

.module-card-modern:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.12) !important;
}

/* CTA Section */
.cta-modern {
    padding: 80px 0;
    background: linear-gradient(135deg, #17294B 0%, #1e3a5f 50%, #00A89C 100%);
    position: relative;
    overflow: hidden;
}

.cta-bg-pattern {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: 
        radial-gradient(circle at 20% 50%, rgba(255,255,255,0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 50%, rgba(255,255,255,0.08) 0%, transparent 50%);
}

.cta-heading {
    font-size: 2.5rem;
    font-weight: 900;
    color: white;
    margin-bottom: 15px;
    line-height: 1.2;
}

.cta-text {
    font-size: 1.15rem;
    color: rgba(255, 255, 255, 0.9);
    line-height: 1.7;
    margin: 0;
}

.btn-cta-large {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 18px 40px;
    background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
    color: white;
    border-radius: 50px;
    font-weight: 800;
    font-size: 1.15rem;
    text-decoration: none;
    box-shadow: 0 15px 40px rgba(0, 168, 156, 0.3);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    white-space: nowrap;
    position: relative;
    overflow: hidden;
}

.btn-cta-large::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #24D9B6 0%, #1A87D0 100%);
    opacity: 0;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.btn-cta-large:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 50px rgba(0, 168, 156, 0.4);
    color: white;
}

.btn-cta-large:hover::before {
    opacity: 1;
}

.btn-cta-large:hover span {
    opacity: 0;
    transform: translateX(-10px);
}

.btn-cta-large span,
.btn-cta-large i {
    position: relative;
    z-index: 2;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.btn-cta-large:hover i {
    transform: scale(1.2);
}

/* Animations */
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
}

@keyframes pulse-ring {
    0% { transform: scale(1); opacity: 0.3; }
    50% { transform: scale(1.05); opacity: 0.1; }
    100% { transform: scale(1); opacity: 0.3; }
}

@keyframes grid-pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}

@keyframes rotate-slow {
    from { transform: translate(-50%, -50%) rotate(0deg); }
    to { transform: translate(-50%, -50%) rotate(360deg); }
}

/* Hero CTA Buttons */
.btn-hero-cta::before,
.btn-hero-cta-mobile::before {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 50px;
    padding: 2px;
    background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
    -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
    mask-composite: exclude;
    z-index: 1;
}

.btn-hero-cta-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0, 168, 156, 0.4) !important;
}

/* Hero CTA Buttons Hover */
.btn-hero-cta:hover,
.btn-hero-cta-mobile:hover {
    background: rgba(255, 255, 255, 0.95) !important;
    transform: translateY(-3px);
    color: #1e3a5f !important;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1) !important;
}

/* Responsive */
@media (max-width: 992px) {
    .hero-main-title {
        font-size: 2.5rem;
    }
    
    .hero-visual-card {
        margin-top: 50px;
    }
    
    .hero-visual-card h1 {
        font-size: 5rem !important;
    }
    
    .modules-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .hero-main-title {
        font-size: 2rem;
    }
    
    .hero-visual-card h1 {
        font-size: 4rem !important;
        letter-spacing: 4px !important;
    }
    
    .hero-subtitle-text {
        font-size: 1.4rem;
    }
    
    .section-heading {
        font-size: 2.2rem;
    }
    
    .cta-heading {
        font-size: 2rem;
    }
    
    .stat-number {
        font-size: 2.5rem;
    }
    
    .hero-action-buttons {
        flex-direction: column;
    }
    
    .btn-hero-cta,
    .btn-hero-cta-mobile {
        width: 100% !important;
    }
}

/* Counter Animation Script */
</style>

<script>
// Counter Animation
document.addEventListener('DOMContentLoaded', function() {
    const counters = document.querySelectorAll('.stat-number');
    const speed = 200;
    
    const animateCounters = () => {
        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            const count = +counter.innerText;
            const increment = target / speed;
            
            if(count < target) {
                counter.innerText = Math.ceil(count + increment);
                setTimeout(() => animateCounters(), 1);
            } else {
                counter.innerText = target;
            }
        });
    };
    
    // Trigger animation when stats section is in view
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting) {
                animateCounters();
                observer.unobserve(entry.target);
            }
        });
    });
    
    const statsSection = document.querySelector('.stats-section');
    if(statsSection) {
        observer.observe(statsSection);
    }
});
</script>
@endsection
