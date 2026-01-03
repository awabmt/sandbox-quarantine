@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'الباقات والأسعار' : 'Packages & Pricing')

@section('content')
<!-- Hero Section -->
<div class="hero-gradient py-5" style="margin-top: 80px; background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%) !important;">
    <div class="container hero-content">
        <div class="row align-items-center py-4">
            <div class="col-12 text-center text-white">
                <div class="hero-badge-packages animate-fade-in-up" style="
                    display: inline-flex;
                    align-items: center;
                    padding: 10px 24px;
                    background: rgba(255, 255, 255, 0.15);
                    backdrop-filter: blur(10px);
                    border: 1px solid rgba(255, 255, 255, 0.2);
                    border-radius: 50px;
                    color: white;
                    font-weight: 600;
                    font-size: 0.9rem;
                    margin-bottom: 30px;
                ">
                    <i class="bi bi-tags-fill me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'الباقات والأسعار' : 'Packages & Pricing' }}
                </div>
                
                <h1 class="display-4 fw-bold mb-4 animate-fade-in-up delay-1" style="color: white; font-size: 2.2rem;">
                    {{ app()->getLocale() === 'ar' ? 'اختر الباقة المناسبة لك' : 'Choose Your Perfect Plan' }}
                </h1>
                
                <p class="lead mb-4 opacity-90 animate-fade-in-up delay-2" style="color: white; font-size: 0.95rem;">
                    {{ app()->getLocale() === 'ar' 
                        ? 'أسعار شفافة ومرنة تناسب جميع احتياجات عملك مع تجربة مجانية لمدة 14 يوماً'
                        : 'Transparent and flexible pricing for all your business needs with 14-day free trial' }}
                </p>

                <div class="pricing-switch animate-fade-in-up delay-3" style="
                    display: inline-flex;
                    align-items: center;
                    gap: 15px;
                    background: rgba(255, 255, 255, 0.15);
                    backdrop-filter: blur(10px);
                    padding: 10px 16px;
                    border-radius: 50px;
                    border: 1px solid rgba(255, 255, 255, 0.3);
                ">
                    <span class="switch-label {{ app()->getLocale() === 'ar' ? 'active' : '' }}" id="monthly-label-switch" style="
                        color: {{ app()->getLocale() === 'ar' ? 'white' : 'rgba(255, 255, 255, 0.7)' }};
                        font-weight: 700;
                        font-size: 0.95rem;
                        transition: all 0.3s;
                        cursor: pointer;
                    ">
                        {{ app()->getLocale() === 'ar' ? 'شهرياً' : 'Monthly' }}
                    </span>
                    <label class="switch" style="position: relative; width: 60px; height: 32px; margin: 0;">
                        <input type="checkbox" id="pricingToggle" style="opacity: 0; width: 0; height: 0;">
                        <span class="slider" style="
                            position: absolute;
                            cursor: pointer;
                            top: 0;
                            left: 0;
                            right: 0;
                            bottom: 0;
                            background: rgba(255, 255, 255, 0.3);
                            border-radius: 50px;
                            transition: 0.4s;
                        ">
                            <span style="
                                position: absolute;
                                content: '';
                                height: 26px;
                                width: 26px;
                                left: 3px;
                                bottom: 3px;
                                background: white;
                                border-radius: 50%;
                                transition: 0.4s;
                                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
                            "></span>
                        </span>
                    </label>
                    <span class="switch-label {{ app()->getLocale() !== 'ar' ? 'active' : '' }}" id="yearly-label-switch" style="
                        color: {{ app()->getLocale() !== 'ar' ? 'white' : 'rgba(255, 255, 255, 0.7)' }};
                        font-weight: 700;
                        font-size: 0.95rem;
                        transition: all 0.3s;
                        cursor: pointer;
                    ">
                        {{ app()->getLocale() === 'ar' ? 'سنوياً' : 'Yearly' }}
                        <span class="save-badge" style="
                            display: inline-block;
                            padding: 3px 10px;
                            background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
                            color: white;
                            border-radius: 12px;
                            font-size: 0.75rem;
                            font-weight: 800;
                            margin-left: 6px;
                            box-shadow: 0 2px 8px rgba(0, 168, 156, 0.4);
                        ">{{ app()->getLocale() === 'ar' ? 'وفر 20%' : 'Save 20%' }}</span>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pricing Cards -->
<section class="pricing-section">
    <div class="container">
        <div class="row g-4">
            @php
            $packages = [
                [
                    'icon' => 'bi-people-fill',
                    'icon_bg' => 'linear-gradient(135deg, #3B82F6 0%, #60A5FA 100%)',
                    'name_ar' => 'الموارد البشرية',
                    'name_en' => 'Human Resources',
                    'desc_ar' => 'إدارة متكاملة للموظفين والرواتب',
                    'desc_en' => 'Complete employee and payroll management',
                    'price' => 299,
                    'features_ar' => ['إدارة الموظفين', 'الحضور والانصراف', 'الإجازات', 'الرواتب + GOSI', 'العقود', 'التقييمات'],
                    'features_en' => ['Employee Management', 'Attendance', 'Leaves', 'Payroll + GOSI', 'Contracts', 'Evaluations'],
                    'popular' => false
                ],
                [
                    'icon' => 'bi-calculator-fill',
                    'icon_bg' => 'linear-gradient(135deg, #10B981 0%, #34D399 100%)',
                    'name_ar' => 'المحاسبة المالية',
                    'name_en' => 'Accounting',
                    'desc_ar' => 'نظام محاسبي متكامل وتقارير مالية',
                    'desc_en' => 'Complete accounting and financial reports',
                    'price' => 399,
                    'features_ar' => ['دليل الحسابات', 'القيود اليومية', 'التقارير المالية', 'الفواتير', 'الضرائب', 'الميزانية'],
                    'features_en' => ['Chart of Accounts', 'Journal Entries', 'Financial Reports', 'Invoicing', 'Tax Management', 'Budgeting'],
                    'popular' => true
                ],
                [
                    'icon' => 'bi-box-seam-fill',
                    'icon_bg' => 'linear-gradient(135deg, #F59E0B 0%, #FBBF24 100%)',
                    'name_ar' => 'إدارة المخزون',
                    'name_en' => 'Inventory',
                    'desc_ar' => 'إدارة ذكية للمخزون والمنتجات',
                    'desc_en' => 'Smart inventory and product management',
                    'price' => 349,
                    'features_ar' => ['إدارة المنتجات', 'المستودعات', 'حركة المخزون', 'تتبع الباركود', 'التنبيهات التلقائية', 'تقارير المخزون'],
                    'features_en' => ['Product Management', 'Warehouses', 'Stock Movement', 'Barcode Tracking', 'Auto Alerts', 'Inventory Reports'],
                    'popular' => false
                ],
                [
                    'icon' => 'bi-cart-fill',
                    'icon_bg' => 'linear-gradient(135deg, #8B5CF6 0%, #A78BFA 100%)',
                    'name_ar' => 'المبيعات',
                    'name_en' => 'Sales & CRM',
                    'desc_ar' => 'إدارة المبيعات والعملاء',
                    'desc_en' => 'Sales and customer management',
                    'price' => 329,
                    'features_ar' => ['إدارة العملاء', 'الفواتير', 'عروض الأسعار', 'تتبع المبيعات', 'التقارير', 'إدارة العلاقات'],
                    'features_en' => ['Customer Management', 'Invoicing', 'Quotations', 'Sales Tracking', 'Reports', 'CRM'],
                    'popular' => false
                ],
                [
                    'icon' => 'bi-kanban-fill',
                    'icon_bg' => 'linear-gradient(135deg, #8B5CF6 0%, #A78BFA 100%)',
                    'name_ar' => 'إدارة المشاريع',
                    'name_en' => 'Projects',
                    'desc_ar' => 'إدارة احترافية للمشاريع',
                    'desc_en' => 'Professional project management',
                    'price' => 279,
                    'features_ar' => ['إدارة المشاريع', 'المهام', 'التقويم', 'تتبع الوقت', 'التقارير', 'التعاون'],
                    'features_en' => ['Project Management', 'Tasks', 'Calendar', 'Time Tracking', 'Reports', 'Collaboration'],
                    'popular' => false
                ],
                [
                    'icon' => 'bi-cpu-fill',
                    'icon_bg' => 'linear-gradient(135deg, #9333EA 0%, #7C3AED 100%)',
                    'name_ar' => 'الذكاء الاصطناعي',
                    'name_en' => 'AI Assistant',
                    'desc_ar' => 'مساعد ذكي مدعوم بالذكاء الاصطناعي',
                    'desc_en' => 'Smart AI-powered assistant',
                    'price' => 499,
                    'features_ar' => ['تحليل البيانات الذكي', 'توقعات المبيعات', 'التوصيات الذكية', 'معالجة اللغة', 'أتمتة المهام', 'تقارير ذكية'],
                    'features_en' => ['Smart Data Analysis', 'Sales Forecasting', 'Smart Recommendations', 'NLP', 'Task Automation', 'Smart Reports'],
                    'popular' => false,
                    'new' => true
                ]
            ];
            @endphp

            @foreach($packages as $index => $package)
            <div class="col-lg-4 col-md-6">
                <div class="pricing-card-modern {{ $package['popular'] ?? false ? 'popular' : '' }}" style="
                    background: white;
                    border-radius: 16px;
                    padding: 40px 30px;
                    text-align: center;
                    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
                    transition: all 0.3s ease;
                    height: 100%;
                    position: relative;
                    border: 2px solid {{ $package['popular'] ?? false ? '#2B5BA4' : 'transparent' }};
                ">
                    @if($package['popular'] ?? false)
                    <div class="popular-badge-modern" style="
                        position: absolute;
                        top: -15px;
                        left: 50%;
                        transform: translateX(-50%);
                        background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
                        color: white;
                        padding: 8px 20px;
                        border-radius: 50px;
                        font-size: 0.8rem;
                        font-weight: 700;
                        box-shadow: 0 4px 15px rgba(0, 168, 156, 0.4);
                    ">
                        <i class="bi bi-star-fill me-1"></i>
                        {{ app()->getLocale() === 'ar' ? 'الأكثر شعبية' : 'Most Popular' }}
                    </div>
                    @endif
                    
                    <!-- Discount Badge for Yearly -->
                    <div class="yearly-discount-badge" style="
                        position: absolute;
                        top: 20px;
                        {{ app()->getLocale() === 'ar' ? 'left' : 'right' }}: 20px;
                        background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
                        color: white;
                        padding: 6px 14px;
                        border-radius: 50px;
                        font-size: 0.75rem;
                        font-weight: 800;
                        display: none;
                        z-index: 10;
                        box-shadow: 0 4px 12px rgba(0, 168, 156, 0.3);
                    ">
                        <i class="bi bi-tag-fill me-1"></i>
                        {{ app()->getLocale() === 'ar' ? 'خصم 20%' : '20% OFF' }}
                    </div>

                    @if(isset($package['new']) && $package['new'])
                    <div class="new-badge-modern" style="
                        position: absolute;
                        top: 20px;
                        right: 20px;
                        background: linear-gradient(135deg, #9333EA 0%, #7C3AED 100%);
                        color: white;
                        padding: 6px 14px;
                        border-radius: 50px;
                        font-size: 0.75rem;
                        font-weight: 700;
                    ">
                        <i class="bi bi-stars me-1"></i>
                        {{ app()->getLocale() === 'ar' ? 'جديد' : 'NEW' }}
                    </div>
                    @endif

                    <div class="package-icon-modern" style="
                        width: 80px;
                        height: 80px;
                        background: {{ $package['icon_bg'] ?? $package['gradient'] ?? 'linear-gradient(135deg, #2B5BA4 0%, #1BB5A4 100%)' }};
                        border-radius: 16px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        margin: 0 auto 25px;
                        color: white;
                        font-size: 2.2rem;
                        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
                        transition: all 0.3s;
                    ">
                        <i class="bi {{ $package['icon'] }}"></i>
                    </div>

                    <h3 class="package-name-modern" style="
                        font-size: 1.3rem;
                        font-weight: 800;
                        color: #1e3a5f;
                        margin-bottom: 15px;
                    ">
                        {{ app()->getLocale() === 'ar' ? $package['name_ar'] : $package['name_en'] }}
                    </h3>

                    <p class="package-desc-modern" style="
                        color: #64748b;
                        text-align: center;
                        margin-bottom: 25px;
                        font-size: 0.9rem;
                    ">
                        {{ app()->getLocale() === 'ar' ? $package['desc_ar'] : $package['desc_en'] }}
                    </p>

                    <div class="price-wrapper-modern" style="
                        text-align: center;
                        padding: 20px 0;
                        margin-bottom: 25px;
                        border-top: 2px solid #f0f0f0;
                        border-bottom: 2px solid #f0f0f0;
                        position: relative;
                    ">
                        <!-- Monthly Price -->
                        <div class="monthly-price">
                            <div style="display: flex; align-items: baseline; justify-content: center; gap: 5px;">
                                <span class="currency-modern" style="
                                    font-size: 1rem;
                                    font-weight: 600;
                                    color: #64748b;
                                ">{{ app()->getLocale() === 'ar' ? 'ر.س' : 'SAR' }}</span>
                                <span class="price-modern" data-monthly-price="{{ $package['price'] }}" style="
                                    font-size: 2.5rem;
                                    font-weight: 900;
                                    color: #3B82F6;
                                    line-height: 1;
                                ">{{ $package['price'] }}</span>
                            </div>
                            <div class="text-muted small mt-1" style="color: #64748b; font-weight: 600;">
                                /{{ app()->getLocale() === 'ar' ? 'شهر' : 'month' }}
                            </div>
                        </div>
                        
                        <!-- Yearly Price -->
                        <div class="yearly-price" style="display: none;">
                            <div style="display: flex; align-items: baseline; justify-content: center; gap: 5px;">
                                <span class="currency-modern" style="
                                    font-size: 1rem;
                                    font-weight: 600;
                                    color: #64748b;
                                ">{{ app()->getLocale() === 'ar' ? 'ر.س' : 'SAR' }}</span>
                                <span class="price-modern" data-yearly-price="{{ floor($package['price'] * 0.8) }}" style="
                                    font-size: 2.5rem;
                                    font-weight: 900;
                                    color: #00A89C;
                                    line-height: 1;
                                ">{{ floor($package['price'] * 0.8) }}</span>
                            </div>
                            <div class="text-muted small mt-1" style="color: #64748b; font-weight: 600;">
                                /{{ app()->getLocale() === 'ar' ? 'شهر' : 'month' }}
                            </div>
                            <div class="mt-2">
                                <span class="badge px-3 py-2" style="
                                    background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
                                    color: white;
                                    font-weight: 700;
                                    font-size: 0.8rem;
                                ">
                                    <i class="bi bi-check-circle me-1"></i>
                                    {{ app()->getLocale() === 'ar' ? 'يُدفع سنوياً' : 'Billed Yearly' }}
                                </span>
                            </div>
                            <div class="mt-2">
                                <span style="
                                    text-decoration: line-through;
                                    color: #94a3b8;
                                    font-size: 1.1rem;
                                    font-weight: 600;
                                ">{{ $package['price'] }}</span>
                                <span class="ms-2" style="
                                    color: #00A89C;
                                    font-weight: 800;
                                    font-size: 0.9rem;
                                ">{{ app()->getLocale() === 'ar' ? 'وفر 20%' : 'Save 20%' }}</span>
                            </div>
                        </div>
                    </div>

                    <ul class="features-list-modern" style="
                        list-style: none;
                        padding: 0;
                        margin: 0 0 30px 0;
                    ">
                        @foreach(app()->getLocale() === 'ar' ? $package['features_ar'] : $package['features_en'] as $feature)
                        <li style="
                            display: flex;
                            align-items: center;
                            gap: 12px;
                            padding: 10px 0;
                            color: #1e3a5f;
                            font-size: 0.9rem;
                        ">
                            <i class="bi bi-check-circle-fill" style="color: #00A89C; font-size: 1.1rem; flex-shrink: 0;"></i>
                            <span>{{ $feature }}</span>
                        </li>
                        @endforeach
                    </ul>

                    <a href="{{ route('register') }}" class="btn-package-modern" data-billing="monthly" style="
                        display: block;
                        width: 100%;
                        padding: 14px;
                        background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
                        color: white;
                        text-align: center;
                        border-radius: 50px;
                        font-weight: 700;
                        font-size: 0.9rem;
                        text-decoration: none;
                        box-shadow: 0 4px 15px rgba(0, 168, 156, 0.3);
                        transition: all 0.3s ease;
                    " onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(0, 168, 156, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(0, 168, 156, 0.3)'">
                        {{ app()->getLocale() === 'ar' ? 'ابدأ الآن' : 'Get Started' }}
                        <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }} ms-2"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Enterprise Package -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="enterprise-card-modern" style="
                    background: linear-gradient(135deg, rgba(0, 168, 156, 0.05) 0%, rgba(59, 130, 246, 0.05) 100%);
                    border: 3px solid #00A89C;
                    border-radius: 24px;
                    padding: 50px;
                ">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <div class="enterprise-icon-modern" style="
                                width: 70px;
                                height: 70px;
                                background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
                                color: white;
                                border-radius: 18px;
                                display: inline-flex;
                                align-items: center;
                                justify-content: center;
                                font-size: 2rem;
                                margin-bottom: 20px;
                            ">
                                <i class="bi bi-building-fill"></i>
                            </div>
                            <h3 class="enterprise-title-modern" style="
                                font-size: 1.8rem;
                                font-weight: 900;
                                color: #1e3a5f;
                                margin-bottom: 15px;
                            ">
                                {{ app()->getLocale() === 'ar' ? 'باقة المؤسسات' : 'Enterprise Package' }}
                            </h3>
                            <p class="enterprise-desc-modern" style="
                                font-size: 1rem;
                                color: #64748b;
                                margin-bottom: 25px;
                                line-height: 1.7;
                            ">
                                {{ app()->getLocale() === 'ar' 
                                    ? 'حل شامل ومخصص للمؤسسات الكبيرة مع كافة البرامج + الذكاء الاصطناعي ودعم أولوية'
                                    : 'Complete customized solution for large enterprises with all modules + AI and priority support' }}
                            </p>
                            <ul class="enterprise-features-modern" style="
                                list-style: none;
                                padding: 0;
                                margin: 0;
                                display: grid;
                                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                                gap: 15px;
                            ">
                                <li style="display: flex; align-items: center; gap: 10px; color: #1e3a5f; font-weight: 600; font-size: 0.9rem;">
                                    <i class="bi bi-check-circle-fill" style="color: #1BB5A4; font-size: 1.1rem;"></i> 
                                    {{ app()->getLocale() === 'ar' ? 'جميع البرامج' : 'All Modules' }}
                                </li>
                                <li style="display: flex; align-items: center; gap: 10px; color: #1e3a5f; font-weight: 600; font-size: 0.9rem;">
                                    <i class="bi bi-check-circle-fill" style="color: #1BB5A4; font-size: 1.1rem;"></i> 
                                    {{ app()->getLocale() === 'ar' ? 'مستخدمين غير محدودين' : 'Unlimited Users' }}
                                </li>
                                <li style="display: flex; align-items: center; gap: 10px; color: #1e3a5f; font-weight: 600; font-size: 0.9rem;">
                                    <i class="bi bi-check-circle-fill" style="color: #1BB5A4; font-size: 1.1rem;"></i> 
                                    {{ app()->getLocale() === 'ar' ? 'دعم أولوية 24/7' : '24/7 Priority Support' }}
                                </li>
                                <li style="display: flex; align-items: center; gap: 10px; color: #1e3a5f; font-weight: 600; font-size: 0.9rem;">
                                    <i class="bi bi-check-circle-fill" style="color: #1BB5A4; font-size: 1.1rem;"></i> 
                                    {{ app()->getLocale() === 'ar' ? 'تخصيص كامل' : 'Full Customization' }}
                                </li>
                                <li style="display: flex; align-items: center; gap: 10px; color: #1e3a5f; font-weight: 600; font-size: 0.9rem;">
                                    <i class="bi bi-check-circle-fill" style="color: #1BB5A4; font-size: 1.1rem;"></i> 
                                    {{ app()->getLocale() === 'ar' ? 'تدريب مخصص' : 'Dedicated Training' }}
                                </li>
                            </ul>
                        </div>
                        <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                            <a href="{{ route('contact') }}" class="btn-enterprise-modern" style="
                                display: inline-flex;
                                align-items: center;
                                padding: 16px 36px;
                                background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
                                color: white;
                                border-radius: 50px;
                                font-weight: 700;
                                font-size: 0.9rem;
                                text-decoration: none;
                                box-shadow: 0 4px 15px rgba(0, 168, 156, 0.3);
                                transition: all 0.3s ease;
                            " onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(0, 168, 156, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(0, 168, 156, 0.3)'">
                                <i class="bi bi-telephone me-2"></i>
                                {{ app()->getLocale() === 'ar' ? 'تواصل معنا' : 'Contact Us' }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="all-features-section">
    <div class="container">
        <div class="section-head-packages">
            <span class="section-tag-packages">
                {{ app()->getLocale() === 'ar' ? 'المميزات' : 'Features' }}
            </span>
            <h2 class="section-heading-packages">
                {{ app()->getLocale() === 'ar' ? 'جميع الباقات تتضمن' : 'All Packages Include' }}
            </h2>
        </div>

        <div class="row g-4">
            @php
            $allFeatures = [
                ['icon' => 'bi-shield-lock-fill', 'title_ar' => 'تشفير كامل', 'title_en' => 'Full Encryption', 'desc_ar' => 'حماية متقدمة للبيانات', 'desc_en' => 'Advanced data protection'],
                ['icon' => 'bi-cloud-check-fill', 'title_ar' => 'نسخ احتياطي', 'title_en' => 'Auto Backup', 'desc_ar' => 'نسخ احتياطي يومي تلقائي', 'desc_en' => 'Automatic daily backups'],
                ['icon' => 'bi-headset', 'title_ar' => 'دعم فني', 'title_en' => '24/7 Support', 'desc_ar' => 'دعم فني متاح دائماً', 'desc_en' => 'Always available support'],
                ['icon' => 'bi-phone-fill', 'title_ar' => 'تطبيق موبايل', 'title_en' => 'Mobile App', 'desc_ar' => 'iOS & Android', 'desc_en' => 'iOS & Android'],
                ['icon' => 'bi-graph-up-arrow', 'title_ar' => 'تقارير متقدمة', 'title_en' => 'Advanced Reports', 'desc_ar' => 'تحليلات شاملة', 'desc_en' => 'Comprehensive analytics'],
                ['icon' => 'bi-globe2', 'title_ar' => 'وصول عالمي', 'title_en' => 'Global Access', 'desc_ar' => 'من أي مكان', 'desc_en' => 'From anywhere'],
                ['icon' => 'bi-arrow-repeat', 'title_ar' => 'تحديثات مستمرة', 'title_en' => 'Regular Updates', 'desc_ar' => 'ميزات جديدة دائماً', 'desc_en' => 'Always new features'],
                ['icon' => 'bi-speedometer2', 'title_ar' => 'أداء عالي', 'title_en' => 'High Performance', 'desc_ar' => 'سرعة فائقة', 'desc_en' => 'Lightning fast'],
            ];
            @endphp

            @foreach($allFeatures as $index => $feature)
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
                <div class="feature-box-package">
                    <div class="feature-icon-package">
                        <i class="bi {{ $feature['icon'] }}"></i>
                    </div>
                    <h5 class="feature-title-package">
                        {{ app()->getLocale() === 'ar' ? $feature['title_ar'] : $feature['title_en'] }}
                    </h5>
                    <p class="feature-desc-package">
                        {{ app()->getLocale() === 'ar' ? $feature['desc_ar'] : $feature['desc_en'] }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq-section">
    <div class="container">
        <div class="section-head-packages">
            <span class="section-tag-packages">
                {{ app()->getLocale() === 'ar' ? 'الأسئلة الشائعة' : 'FAQs' }}
            </span>
            <h2 class="section-heading-packages">
                {{ app()->getLocale() === 'ar' ? 'أسئلة متكررة' : 'Frequently Asked Questions' }}
            </h2>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="faqAccordion">
                    @php
                    $faqs = [
                        [
                            'q_ar' => 'هل يمكنني تجربة النظام مجاناً؟',
                            'q_en' => 'Can I try the system for free?',
                            'a_ar' => 'نعم، نوفر تجربة مجانية لمدة 14 يوماً لجميع الباقات بدون الحاجة لبطاقة ائتمانية.',
                            'a_en' => 'Yes, we offer a 14-day free trial for all packages without requiring a credit card.',
                        ],
                        [
                            'q_ar' => 'هل يمكنني تغيير الباقة لاحقاً؟',
                            'q_en' => 'Can I change my package later?',
                            'a_ar' => 'بالتأكيد، يمكنك الترقية أو التخفيض في أي وقت وسيتم احتساب الفرق تلقائياً.',
                            'a_en' => 'Absolutely! You can upgrade or downgrade anytime and the difference will be calculated automatically.',
                        ],
                        [
                            'q_ar' => 'ما هي طرق الدفع المتاحة؟',
                            'q_en' => 'What payment methods are available?',
                            'a_ar' => 'نقبل جميع طرق الدفع الإلكتروني بما في ذلك Visa، Mastercard، مدى، وApple Pay.',
                            'a_en' => 'We accept all electronic payment methods including Visa, Mastercard, Mada, and Apple Pay.',
                        ],
                        [
                            'q_ar' => 'هل بياناتي آمنة؟',
                            'q_en' => 'Is my data safe?',
                            'a_ar' => 'نعم، نستخدم أعلى معايير الأمان بتشفير SSL 256-bit ونسخ احتياطي يومي تلقائي.',
                            'a_en' => 'Yes, we use the highest security standards with SSL 256-bit encryption and automatic daily backups.',
                        ],
                    ];
                    @endphp

                    @foreach($faqs as $index => $faq)
                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        <h2 class="accordion-header">
                            <button class="accordion-button {{ $index !== 0 ? 'collapsed' : '' }}" type="button" 
                                    data-bs-toggle="collapse" data-bs-target="#faq{{ $index }}">
                                {{ app()->getLocale() === 'ar' ? $faq['q_ar'] : $faq['q_en'] }}
                            </button>
                        </h2>
                        <div id="faq{{ $index }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" 
                             data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                {{ app()->getLocale() === 'ar' ? $faq['a_ar'] : $faq['a_en'] }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-packages">
    <div class="cta-bg-overlay"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center text-white">
                <h2 class="cta-title-packages">
                    {{ app()->getLocale() === 'ar' ? 'جاهز للبدء؟' : 'Ready to Get Started?' }}
                </h2>
                <p class="cta-desc-packages">
                    {{ app()->getLocale() === 'ar' 
                        ? 'ابدأ رحلتك مع ميرب اليوم واحصل على نسخة تجريبية مجانية لمدة 14 يوماً'
                        : 'Start your journey with MERP today and get a 14-day free trial' }}
                </p>
                <a href="{{ route('register') }}" class="btn-cta-packages">
                    <i class="bi bi-rocket-takeoff me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'ابدأ التجربة المجانية' : 'Start Free Trial' }}
                </a>
            </div>
        </div>
    </div>
</section>

<style>
/* Hero Gradient - Updated Colors */
.hero-gradient {
    background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%) !important;
    color: #fff;
    position: relative;
    overflow: hidden;
    padding-top: 5rem !important;
    padding-bottom: 3rem !important;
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

/* Pricing Section */
.pricing-section {
    padding: 100px 0;
    background: #f8fafc;
    position: relative;
    z-index: 2;
}

.pricing-card-modern:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.12) !important;
}

.pricing-card-modern.popular {
    border-color: #00A89C !important;
    box-shadow: 0 8px 24px rgba(0, 168, 156, 0.15) !important;
}

.package-icon-modern:hover {
    transform: scale(1.1) rotate(-5deg);
}

/* Switch Animation */
input:checked + .slider {
    background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
}

input:checked + .slider span {
    transform: translateX(28px);
}

.switch-label.active {
    color: white !important;
    opacity: 1 !important;
}

.switch-label:not(.active) {
    opacity: 0.6 !important;
}

/* All Features Section */
.all-features-section {
    padding: 100px 0;
    background: white;
}

.section-head-packages {
    text-align: center;
    margin-bottom: 60px;
}

.section-tag-packages {
    display: inline-block;
    padding: 8px 20px;
    background: linear-gradient(135deg, rgba(0, 168, 156, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%);
    color: #00A89C;
    border-radius: 50px;
    font-weight: 700;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 20px;
}

.section-heading-packages {
    font-size: 2rem;
    font-weight: 900;
    color: #1e3a5f;
    line-height: 1.2;
}

.feature-box-package {
    background: white;
    border-radius: 16px;
    padding: 30px 20px;
    text-align: center;
    border: 2px solid #f0f0f0;
    transition: all 0.3s;
    height: 100%;
}

.feature-box-package:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.08);
    border-color: #00A89C;
}

.feature-icon-package {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, rgba(0, 168, 156, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%);
    color: #00A89C;
    border-radius: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    margin-bottom: 20px;
    transition: all 0.3s;
}

.feature-box-package:hover .feature-icon-package {
    background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
    color: white;
    transform: scale(1.1);
}

.feature-title-package {
    font-size: 1.1rem;
    font-weight: 800;
    color: #1e3a5f;
    margin-bottom: 10px;
}

.feature-desc-package {
    color: #64748b;
    margin: 0;
    font-size: 0.9rem;
}

/* FAQ Section */
.faq-section {
    padding: 100px 0;
    background: #f8fafc;
}

.accordion-item {
    border: none;
    margin-bottom: 15px;
    border-radius: 16px !important;
    overflow: hidden;
}

.accordion-button {
    background: white;
    color: #1e3a5f;
    font-weight: 700;
    font-size: 1.1rem;
    padding: 20px 25px;
    border: 2px solid #f0f0f0;
    border-radius: 16px !important;
}

.accordion-button:not(.collapsed) {
    background: linear-gradient(135deg, rgba(0, 168, 156, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%);
    color: #00A89C;
    border-color: #00A89C;
}

.accordion-button:focus {
    box-shadow: none;
}

.accordion-body {
    padding: 25px;
    color: #64748b;
    line-height: 1.8;
    background: white;
}

/* CTA Section */
.cta-packages {
    padding: 100px 0;
    background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
    position: relative;
    overflow: hidden;
}

.cta-bg-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.08'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    opacity: 0.5;
}

.cta-title-packages {
    font-size: 2.2rem;
    font-weight: 900;
    margin-bottom: 20px;
    color: white;
}

.cta-desc-packages {
    font-size: 1rem;
    opacity: 0.95;
    margin-bottom: 40px;
    color: white;
}

.btn-cta-packages {
    display: inline-flex;
    align-items: center;
    padding: 16px 40px;
    background: white;
    color: #00A89C;
    border-radius: 50px;
    font-weight: 700;
    font-size: 0.9rem;
    text-decoration: none;
    box-shadow: 0 8px 24px rgba(0,0,0,0.2);
    transition: all 0.3s ease;
}

.btn-cta-packages:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 32px rgba(0,0,0,0.3);
    color: #3B82F6;
}

/* Animations */
@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
}

@keyframes bounce {
    0%, 100% { transform: translate(-50%, 0); }
    50% { transform: translate(-50%, -15px); }
}

/* Responsive */
@media (max-width: 992px) {
    .section-heading-packages {
        font-size: 1.8rem;
    }
    
    .cta-title-packages {
        font-size: 1.8rem;
    }
}

@media (max-width: 768px) {
    .pricing-switch {
        flex-direction: column;
        gap: 10px;
    }
    
    .enterprise-card-modern {
        padding: 30px 20px !important;
    }
}

/* Pricing Toggle Script */
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('pricingToggle');
    const monthlyPrices = document.querySelectorAll('.monthly-price');
    const yearlyPrices = document.querySelectorAll('.yearly-price');
    const monthlyLabel = document.getElementById('monthly-label-switch');
    const yearlyLabel = document.getElementById('yearly-label-switch');
    const discountBadges = document.querySelectorAll('.yearly-discount-badge');
    const packageButtons = document.querySelectorAll('.btn-package-modern');

    if (toggle) {
        toggle.addEventListener('change', function() {
            if (this.checked) {
                // Show yearly prices
                monthlyPrices.forEach(p => p.style.display = 'none');
                yearlyPrices.forEach(p => p.style.display = 'block');
                discountBadges.forEach(b => b.style.display = 'block');
                
                // Update labels
                monthlyLabel.classList.remove('active');
                monthlyLabel.style.color = 'rgba(255, 255, 255, 0.7)';
                yearlyLabel.classList.add('active');
                yearlyLabel.style.color = 'white';
                
                // Update buttons
                packageButtons.forEach(btn => {
                    btn.setAttribute('data-billing', 'yearly');
                });
            } else {
                // Show monthly prices
                monthlyPrices.forEach(p => p.style.display = 'block');
                yearlyPrices.forEach(p => p.style.display = 'none');
                discountBadges.forEach(b => b.style.display = 'none');
                
                // Update labels
                monthlyLabel.classList.add('active');
                monthlyLabel.style.color = 'white';
                yearlyLabel.classList.remove('active');
                yearlyLabel.style.color = 'rgba(255, 255, 255, 0.7)';
                
                // Update buttons
                packageButtons.forEach(btn => {
                    btn.setAttribute('data-billing', 'monthly');
                });
            }
        });
        
        // Make labels clickable
        monthlyLabel.addEventListener('click', function() {
            if (toggle.checked) {
                toggle.checked = false;
                toggle.dispatchEvent(new Event('change'));
            }
        });
        
        yearlyLabel.addEventListener('click', function() {
            if (!toggle.checked) {
                toggle.checked = true;
                toggle.dispatchEvent(new Event('change'));
            }
        });
    }
});
</script>
@endsection




