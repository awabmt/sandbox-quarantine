@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'من نحن' : 'About Us')

@section('content')
<div style="padding-top: 80px;">
    {{-- Hero Section --}}
    <section class="py-5" style="background: linear-gradient(135deg, #17a2b8 0%, #2563eb 100%);">
        <div class="container text-center text-white py-5">
            <h1 class="display-4 fw-bold mb-3">
                {{ app()->getLocale() === 'ar' ? 'من نحن' : 'About MERP' }}
            </h1>
            <p class="lead">
                {{ app()->getLocale() === 'ar' 
                    ? 'نظام متكامل لإدارة موارد المؤسسات مبني بأحدث التقنيات' 
                    : 'Complete ERP system built with the latest technologies' }}
            </p>
        </div>
    </section>

    {{-- Mission & Vision --}}
    <section class="py-5">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-md-6">
                    <div class="card-merp h-100 p-4">
                        <div class="stat-icon-modern mb-3" style="color: #17a2b8; background: linear-gradient(135deg, rgba(23, 162, 184, 0.1) 0%, rgba(37, 99, 235, 0.1) 100%);">
                            <i class="bi bi-bullseye"></i>
                        </div>
                        <h3 class="mb-3" style="color: #1e3a5f;">
                            {{ app()->getLocale() === 'ar' ? 'رؤيتنا' : 'Our Vision' }}
                        </h3>
                        <p class="text-muted" style="line-height: 1.8;">
                            {{ app()->getLocale() === 'ar'
                                ? 'أن نكون الخيار الأول للشركات الناشئة والمتوسطة في المملكة العربية السعودية لإدارة مواردها بكفاءة وفعالية من خلال نظام متكامل ومرن يلبي احتياجاتها المتنوعة.'
                                : 'To be the first choice for startups and SMEs in Saudi Arabia to manage their resources efficiently through an integrated and flexible system.' }}
                        </p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card-merp h-100 p-4">
                        <div class="stat-icon-modern mb-3" style="color: #2563eb; background: linear-gradient(135deg, rgba(37, 99, 235, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%);">
                            <i class="bi bi-rocket-takeoff"></i>
                        </div>
                        <h3 class="mb-3" style="color: #1e3a5f;">
                            {{ app()->getLocale() === 'ar' ? 'رسالتنا' : 'Our Mission' }}
                        </h3>
                        <p class="text-muted" style="line-height: 1.8;">
                            {{ app()->getLocale() === 'ar'
                                ? 'تقديم حلول تقنية متقدمة وسهلة الاستخدام تساعد الشركات على تحسين عملياتها التشغيلية، زيادة إنتاجيتها، وتحقيق أهدافها الاستراتيجية بكل سلاسة واحترافية.'
                                : 'Provide advanced and easy-to-use technical solutions that help companies improve their operations, increase productivity, and achieve strategic goals.' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section class="py-5" style="background: #f8fafc;">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold mb-3" style="color: #1e3a5f;">
                    {{ app()->getLocale() === 'ar' ? 'لماذا MERP؟' : 'Why Choose MERP?' }}
                </h2>
                <p class="lead text-muted">
                    {{ app()->getLocale() === 'ar'
                        ? 'نوفر لك أفضل الحلول التقنية لإدارة مؤسستك'
                        : 'We provide the best technical solutions for your business' }}
                </p>
            </div>

            <div class="row g-4">
                @php
                $features = [
                    [
                        'icon' => 'bi-shield-check',
                        'color' => '#10b981',
                        'title_ar' => 'أمان وحماية',
                        'title_en' => 'Secure & Protected',
                        'desc_ar' => 'نظام أمان متقدم مع تشفير شامل لحماية بياناتك',
                        'desc_en' => 'Advanced security system with comprehensive encryption'
                    ],
                    [
                        'icon' => 'bi-cloud-check',
                        'color' => '#17a2b8',
                        'title_ar' => 'سحابي ومرن',
                        'title_en' => 'Cloud-Based',
                        'desc_ar' => 'وصول من أي مكان وأي جهاز مع حفظ تلقائي',
                        'desc_en' => 'Access from anywhere with automatic backup'
                    ],
                    [
                        'icon' => 'bi-graph-up-arrow',
                        'color' => '#8b5cf6',
                        'title_ar' => 'تقارير متقدمة',
                        'title_en' => 'Advanced Reports',
                        'desc_ar' => 'تقارير تفصيلية ورسوم بيانية تفاعلية',
                        'desc_en' => 'Detailed reports and interactive charts'
                    ],
                    [
                        'icon' => 'bi-people',
                        'color' => '#f59e0b',
                        'title_ar' => 'دعم فني 24/7',
                        'title_en' => '24/7 Support',
                        'desc_ar' => 'فريق دعم فني متاح دائماً لمساعدتك',
                        'desc_en' => 'Support team always available to help'
                    ]
                ];
                @endphp

                @foreach($features as $feature)
                <div class="col-md-6 col-lg-3">
                    <div class="card-merp text-center h-100 p-4">
                        <div class="stat-icon-modern mx-auto mb-3" style="color: {{ $feature['color'] }};">
                            <i class="bi {{ $feature['icon'] }}"></i>
                        </div>
                        <h5 class="fw-bold mb-2" style="color: #1e3a5f;">
                            {{ app()->getLocale() === 'ar' ? $feature['title_ar'] : $feature['title_en'] }}
                        </h5>
                        <p class="text-muted mb-0 small">
                            {{ app()->getLocale() === 'ar' ? $feature['desc_ar'] : $feature['desc_en'] }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-5" style="background: linear-gradient(135deg, #17a2b8 0%, #2563eb 100%);">
        <div class="container py-5 text-center text-white">
            <h2 class="display-5 fw-bold mb-3">
                {{ app()->getLocale() === 'ar' ? 'ابدأ الآن مع MERP' : 'Get Started with MERP' }}
            </h2>
            <p class="lead mb-4">
                {{ app()->getLocale() === 'ar'
                    ? 'انضم إلى مئات الشركات التي تثق بنا'
                    : 'Join hundreds of companies that trust us' }}
            </p>
            <a href="{{ route('register') }}" class="btn btn-light btn-lg px-5 py-3" style="border-radius: 50px; font-weight: 700;">
                <i class="bi bi-rocket-takeoff me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'ابدأ مجاناً' : 'Start Free' }}
            </a>
        </div>
    </section>
</div>
@endsection




