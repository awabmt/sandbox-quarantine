<footer style="
    background: linear-gradient(135deg, #1e3a5f 0%, #17294B 100%);
    color: rgba(255, 255, 255, 0.9);
    padding: 50px 0 30px;
    margin-top: 80px;
    position: relative;
    overflow: hidden;
">
    <!-- Background Pattern -->
    <div style="
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.03\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');
        opacity: 0.5;
        z-index: 1;
    "></div>
    
    <div class="container" style="position: relative; z-index: 2;">
        <!-- Main Footer Content - Single Row -->
        <div class="row align-items-center mb-4">
            <!-- Logo & Description -->
            <div class="col-lg-3 col-md-12 mb-4 mb-lg-0">
                <div class="mb-3">
                    @include('components.merp-logo', ['size' => 'default'])
                </div>
                <p style="
                    color: rgba(255, 255, 255, 0.8);
                    line-height: 1.7;
                    margin-bottom: 20px;
                    font-size: 0.9rem;
                ">
                    {{ app()->getLocale() === 'ar' 
                        ? 'منصة متكاملة لإدارة الموارد فقط. نوفر حلولاً شاملة لإدارة الموارد البشرية، المحاسبة المالية، إدارة المخزون والمشتريات، المبيعات وخدمة العملاء، إدارة المشاريع، والصيانة في نظام واحد.' 
                        : 'Integrated platform for resource management only. We provide comprehensive solutions for human resources, financial accounting, inventory and purchasing management, sales and customer service, project management, and maintenance in one system.' }}
                </p>
                
                <!-- Social Media -->
                <div class="d-flex gap-2">
                    <a href="#" style="
                        width: 38px;
                        height: 38px;
                        background: rgba(255, 255, 255, 0.1);
                        border-radius: 10px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        color: white;
                        text-decoration: none;
                        transition: all 0.3s ease;
                    " onmouseover="this.style.background='rgba(255, 255, 255, 0.2)'; this.style.transform='translateY(-3px)'" onmouseout="this.style.background='rgba(255, 255, 255, 0.1)'; this.style.transform='translateY(0)'">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="#" style="
                        width: 38px;
                        height: 38px;
                        background: rgba(255, 255, 255, 0.1);
                        border-radius: 10px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        color: white;
                        text-decoration: none;
                        transition: all 0.3s ease;
                    " onmouseover="this.style.background='rgba(255, 255, 255, 0.2)'; this.style.transform='translateY(-3px)'" onmouseout="this.style.background='rgba(255, 255, 255, 0.1)'; this.style.transform='translateY(0)'">
                        <i class="bi bi-twitter-x"></i>
                    </a>
                    <a href="#" style="
                        width: 38px;
                        height: 38px;
                        background: rgba(255, 255, 255, 0.1);
                        border-radius: 10px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        color: white;
                        text-decoration: none;
                        transition: all 0.3s ease;
                    " onmouseover="this.style.background='rgba(255, 255, 255, 0.2)'; this.style.transform='translateY(-3px)'" onmouseout="this.style.background='rgba(255, 255, 255, 0.1)'; this.style.transform='translateY(0)'">
                        <i class="bi bi-linkedin"></i>
                    </a>
                    <a href="#" style="
                        width: 38px;
                        height: 38px;
                        background: rgba(255, 255, 255, 0.1);
                        border-radius: 10px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        color: white;
                        text-decoration: none;
                        transition: all 0.3s ease;
                    " onmouseover="this.style.background='rgba(255, 255, 255, 0.2)'; this.style.transform='translateY(-3px)'" onmouseout="this.style.background='rgba(255, 255, 255, 0.1)'; this.style.transform='translateY(0)'">
                        <i class="bi bi-instagram"></i>
                    </a>
                </div>
            </div>
            
            <!-- Quick Links & Resources - Horizontal Layout -->
            <div class="col-lg-6 col-md-12 mb-4 mb-lg-0">
                <div class="row g-3">
                    <!-- Quick Links -->
                    <div class="col-md-6">
                        <h6 style="
                            color: white;
                            font-weight: 800;
                            font-size: 1rem;
                            margin-bottom: 15px;
                            display: flex;
                            align-items: center;
                            gap: 8px;
                        ">
                            <i class="bi bi-link-45deg" style="color: #00A89C; font-size: 1.1rem;"></i>
                            {{ app()->getLocale() === 'ar' ? 'روابط سريعة' : 'Quick Links' }}
                        </h6>
                        <ul style="list-style: none; padding: 0; margin: 0;">
                            <li class="mb-2">
                                <a href="{{ route('home') }}" style="
                                    color: rgba(255, 255, 255, 0.75);
                                    text-decoration: none;
                                    transition: all 0.3s ease;
                                    display: inline-flex;
                                    align-items: center;
                                    gap: 8px;
                                    font-size: 0.88rem;
                                " onmouseover="this.style.color='#00A89C'; this.style.paddingLeft='5px'" onmouseout="this.style.color='rgba(255, 255, 255, 0.75)'; this.style.paddingLeft='0'">
                                    <i class="bi bi-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}" style="font-size: 0.65rem;"></i>
                                    {{ app()->getLocale() === 'ar' ? 'الرئيسية' : 'Home' }}
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="{{ route('packages') }}" style="
                                    color: rgba(255, 255, 255, 0.75);
                                    text-decoration: none;
                                    transition: all 0.3s ease;
                                    display: inline-flex;
                                    align-items: center;
                                    gap: 8px;
                                    font-size: 0.88rem;
                                " onmouseover="this.style.color='#00A89C'; this.style.paddingLeft='5px'" onmouseout="this.style.color='rgba(255, 255, 255, 0.75)'; this.style.paddingLeft='0'">
                                    <i class="bi bi-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}" style="font-size: 0.65rem;"></i>
                                    {{ app()->getLocale() === 'ar' ? 'الأنظمة' : 'Systems' }}
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="{{ route('mobile-app') }}" style="
                                    color: rgba(255, 255, 255, 0.75);
                                    text-decoration: none;
                                    transition: all 0.3s ease;
                                    display: inline-flex;
                                    align-items: center;
                                    gap: 8px;
                                    font-size: 0.88rem;
                                " onmouseover="this.style.color='#00A89C'; this.style.paddingLeft='5px'" onmouseout="this.style.color='rgba(255, 255, 255, 0.75)'; this.style.paddingLeft='0'">
                                    <i class="bi bi-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}" style="font-size: 0.65rem;"></i>
                                    {{ app()->getLocale() === 'ar' ? 'التطبيق المحمول' : 'Mobile App' }}
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="{{ route('contact') }}" style="
                                    color: rgba(255, 255, 255, 0.75);
                                    text-decoration: none;
                                    transition: all 0.3s ease;
                                    display: inline-flex;
                                    align-items: center;
                                    gap: 8px;
                                    font-size: 0.88rem;
                                " onmouseover="this.style.color='#00A89C'; this.style.paddingLeft='5px'" onmouseout="this.style.color='rgba(255, 255, 255, 0.75)'; this.style.paddingLeft='0'">
                                    <i class="bi bi-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}" style="font-size: 0.65rem;"></i>
                                    {{ app()->getLocale() === 'ar' ? 'اتصل بنا' : 'Contact Us' }}
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="{{ route('about') ?? '#' }}" style="
                                    color: rgba(255, 255, 255, 0.75);
                                    text-decoration: none;
                                    transition: all 0.3s ease;
                                    display: inline-flex;
                                    align-items: center;
                                    gap: 8px;
                                    font-size: 0.88rem;
                                " onmouseover="this.style.color='#00A89C'; this.style.paddingLeft='5px'" onmouseout="this.style.color='rgba(255, 255, 255, 0.75)'; this.style.paddingLeft='0'">
                                    <i class="bi bi-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}" style="font-size: 0.65rem;"></i>
                                    {{ app()->getLocale() === 'ar' ? 'معلومات عنا' : 'About Us' }}
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="#" style="
                                    color: rgba(255, 255, 255, 0.75);
                                    text-decoration: none;
                                    transition: all 0.3s ease;
                                    display: inline-flex;
                                    align-items: center;
                                    gap: 8px;
                                    font-size: 0.88rem;
                                " onmouseover="this.style.color='#00A89C'; this.style.paddingLeft='5px'" onmouseout="this.style.color='rgba(255, 255, 255, 0.75)'; this.style.paddingLeft='0'">
                                    <i class="bi bi-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}" style="font-size: 0.65rem;"></i>
                                    {{ app()->getLocale() === 'ar' ? 'الوظائف' : 'Careers' }}
                                </a>
                            </li>
                        </ul>
                    </div>
                    
                    <!-- Resources & Legal -->
                    <div class="col-md-6">
                        <h6 style="
                            color: white;
                            font-weight: 800;
                            font-size: 1rem;
                            margin-bottom: 15px;
                            display: flex;
                            align-items: center;
                            gap: 8px;
                        ">
                            <i class="bi bi-folder-fill" style="color: #00A89C; font-size: 1.1rem;"></i>
                            {{ app()->getLocale() === 'ar' ? 'الموارد والقانونية' : 'Resources & Legal' }}
                        </h6>
                        <ul style="list-style: none; padding: 0; margin: 0;">
                            <li class="mb-2">
                                <a href="#" style="
                                    color: rgba(255, 255, 255, 0.75);
                                    text-decoration: none;
                                    transition: all 0.3s ease;
                                    display: inline-flex;
                                    align-items: center;
                                    gap: 8px;
                                    font-size: 0.88rem;
                                " onmouseover="this.style.color='#00A89C'; this.style.paddingLeft='5px'" onmouseout="this.style.color='rgba(255, 255, 255, 0.75)'; this.style.paddingLeft='0'">
                                    <i class="bi bi-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}" style="font-size: 0.65rem;"></i>
                                    {{ app()->getLocale() === 'ar' ? 'المرونة والتحديثات' : 'Flexibility & Updates' }}
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="#" style="
                                    color: rgba(255, 255, 255, 0.75);
                                    text-decoration: none;
                                    transition: all 0.3s ease;
                                    display: inline-flex;
                                    align-items: center;
                                    gap: 8px;
                                    font-size: 0.88rem;
                                " onmouseover="this.style.color='#00A89C'; this.style.paddingLeft='5px'" onmouseout="this.style.color='rgba(255, 255, 255, 0.75)'; this.style.paddingLeft='0'">
                                    <i class="bi bi-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}" style="font-size: 0.65rem;"></i>
                                    {{ app()->getLocale() === 'ar' ? 'الشركات الناشئة' : 'Startups' }}
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="#" style="
                                    color: rgba(255, 255, 255, 0.75);
                                    text-decoration: none;
                                    transition: all 0.3s ease;
                                    display: inline-flex;
                                    align-items: center;
                                    gap: 8px;
                                    font-size: 0.88rem;
                                " onmouseover="this.style.color='#00A89C'; this.style.paddingLeft='5px'" onmouseout="this.style.color='rgba(255, 255, 255, 0.75)'; this.style.paddingLeft='0'">
                                    <i class="bi bi-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}" style="font-size: 0.65rem;"></i>
                                    {{ app()->getLocale() === 'ar' ? 'مركز المساعدة' : 'Help Center' }}
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="#" style="
                                    color: rgba(255, 255, 255, 0.75);
                                    text-decoration: none;
                                    transition: all 0.3s ease;
                                    display: inline-flex;
                                    align-items: center;
                                    gap: 8px;
                                    font-size: 0.88rem;
                                " onmouseover="this.style.color='#00A89C'; this.style.paddingLeft='5px'" onmouseout="this.style.color='rgba(255, 255, 255, 0.75)'; this.style.paddingLeft='0'">
                                    <i class="bi bi-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}" style="font-size: 0.65rem;"></i>
                                    {{ app()->getLocale() === 'ar' ? 'الشروط والأحكام' : 'Terms & Conditions' }}
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="#" style="
                                    color: rgba(255, 255, 255, 0.75);
                                    text-decoration: none;
                                    transition: all 0.3s ease;
                                    display: inline-flex;
                                    align-items: center;
                                    gap: 8px;
                                    font-size: 0.88rem;
                                " onmouseover="this.style.color='#00A89C'; this.style.paddingLeft='5px'" onmouseout="this.style.color='rgba(255, 255, 255, 0.75)'; this.style.paddingLeft='0'">
                                    <i class="bi bi-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}" style="font-size: 0.65rem;"></i>
                                    {{ app()->getLocale() === 'ar' ? 'إدارة ملفات تعريف الارتباط' : 'Cookie Management' }}
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Offices & Contact - Horizontal Layout -->
            <div class="col-lg-3 col-md-12">
                <h6 style="
                    color: white;
                    font-weight: 800;
                    font-size: 1rem;
                    margin-bottom: 15px;
                    display: flex;
                    align-items: center;
                    gap: 8px;
                ">
                    <i class="bi bi-geo-alt-fill" style="color: #00A89C; font-size: 1.1rem;"></i>
                    {{ app()->getLocale() === 'ar' ? 'مكاتبنا' : 'Our Offices' }}
                </h6>
                
                <!-- Offices - Compact Horizontal Cards -->
                <div class="row g-2 mb-3">
                    <!-- Office 1 -->
                    <div class="col-12">
                        <div style="
                            background: rgba(255, 255, 255, 0.05);
                            border-radius: 10px;
                            padding: 12px;
                            transition: all 0.3s ease;
                        " onmouseover="this.style.background='rgba(255, 255, 255, 0.1)'; this.style.transform='translateX({{ app()->getLocale() === 'ar' ? '-3px' : '3px' }})'" onmouseout="this.style.background='rgba(255, 255, 255, 0.05)'; this.style.transform='translateX(0)'">
                            <div class="d-flex align-items-center gap-2">
                                <div style="
                                    width: 30px;
                                    height: 30px;
                                    background: linear-gradient(135deg, #10B981 0%, #34D399 100%);
                                    border-radius: 8px;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    flex-shrink: 0;
                                ">
                                    <i class="bi bi-flag-fill text-white" style="font-size: 0.85rem;"></i>
                                </div>
                                <div style="flex: 1; min-width: 0;">
                                    <div style="
                                        color: white;
                                        font-weight: 700;
                                        font-size: 0.85rem;
                                        margin-bottom: 2px;
                                        white-space: nowrap;
                                        overflow: hidden;
                                        text-overflow: ellipsis;
                                    ">
                                        {{ app()->getLocale() === 'ar' ? 'السعودية والخليج' : 'Saudi & Gulf' }}
                                    </div>
                                    <div style="
                                        color: rgba(255, 255, 255, 0.7);
                                        font-size: 0.75rem;
                                        white-space: nowrap;
                                        overflow: hidden;
                                        text-overflow: ellipsis;
                                    ">
                                        {{ app()->getLocale() === 'ar' ? 'الرياض' : 'Riyadh' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Office 2 -->
                    <div class="col-12">
                        <div style="
                            background: rgba(255, 255, 255, 0.05);
                            border-radius: 10px;
                            padding: 12px;
                            transition: all 0.3s ease;
                        " onmouseover="this.style.background='rgba(255, 255, 255, 0.1)'; this.style.transform='translateX({{ app()->getLocale() === 'ar' ? '-3px' : '3px' }})'" onmouseout="this.style.background='rgba(255, 255, 255, 0.05)'; this.style.transform='translateX(0)'">
                            <div class="d-flex align-items-center gap-2">
                                <div style="
                                    width: 30px;
                                    height: 30px;
                                    background: linear-gradient(135deg, #3B82F6 0%, #60A5FA 100%);
                                    border-radius: 8px;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    flex-shrink: 0;
                                ">
                                    <i class="bi bi-flag-fill text-white" style="font-size: 0.85rem;"></i>
                                </div>
                                <div style="flex: 1; min-width: 0;">
                                    <div style="
                                        color: white;
                                        font-weight: 700;
                                        font-size: 0.85rem;
                                        margin-bottom: 2px;
                                        white-space: nowrap;
                                        overflow: hidden;
                                        text-overflow: ellipsis;
                                    ">
                                        {{ app()->getLocale() === 'ar' ? 'أمريكا' : 'America' }}
                                    </div>
                                    <div style="
                                        color: rgba(255, 255, 255, 0.7);
                                        font-size: 0.75rem;
                                        white-space: nowrap;
                                        overflow: hidden;
                                        text-overflow: ellipsis;
                                    ">
                                        {{ app()->getLocale() === 'ar' ? 'الولايات المتحدة' : 'United States' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Office 3 -->
                    <div class="col-12">
                        <div style="
                            background: rgba(255, 255, 255, 0.05);
                            border-radius: 10px;
                            padding: 12px;
                            transition: all 0.3s ease;
                        " onmouseover="this.style.background='rgba(255, 255, 255, 0.1)'; this.style.transform='translateX({{ app()->getLocale() === 'ar' ? '-3px' : '3px' }})'" onmouseout="this.style.background='rgba(255, 255, 255, 0.05)'; this.style.transform='translateX(0)'">
                            <div class="d-flex align-items-center gap-2">
                                <div style="
                                    width: 30px;
                                    height: 30px;
                                    background: linear-gradient(135deg, #8B5CF6 0%, #A78BFA 100%);
                                    border-radius: 8px;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    flex-shrink: 0;
                                ">
                                    <i class="bi bi-flag-fill text-white" style="font-size: 0.85rem;"></i>
                                </div>
                                <div style="flex: 1; min-width: 0;">
                                    <div style="
                                        color: white;
                                        font-weight: 700;
                                        font-size: 0.85rem;
                                        margin-bottom: 2px;
                                        white-space: nowrap;
                                        overflow: hidden;
                                        text-overflow: ellipsis;
                                    ">
                                        {{ app()->getLocale() === 'ar' ? 'بريطانيا والاتحاد الأوروبي' : 'UK & EU' }}
                                    </div>
                                    <div style="
                                        color: rgba(255, 255, 255, 0.7);
                                        font-size: 0.75rem;
                                        white-space: nowrap;
                                        overflow: hidden;
                                        text-overflow: ellipsis;
                                    ">
                                        {{ app()->getLocale() === 'ar' ? 'لندن' : 'London' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Contact Info -->
                <div style="
                    border-top: 1px solid rgba(255, 255, 255, 0.1);
                    padding-top: 15px;
                ">
                    <div class="mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-envelope-fill" style="color: #00A89C; font-size: 0.9rem;"></i>
                        <a href="mailto:info@merp.com" style="
                            color: rgba(255, 255, 255, 0.8);
                            text-decoration: none;
                            font-size: 0.85rem;
                            transition: all 0.3s ease;
                        " onmouseover="this.style.color='#00A89C'" onmouseout="this.style.color='rgba(255, 255, 255, 0.8)'">
                            info@merp.com
                        </a>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-telephone-fill" style="color: #00A89C; font-size: 0.9rem;"></i>
                        <a href="tel:+966500000000" style="
                            color: rgba(255, 255, 255, 0.8);
                            text-decoration: none;
                            font-size: 0.85rem;
                            transition: all 0.3s ease;
                        " onmouseover="this.style.color='#00A89C'" onmouseout="this.style.color='rgba(255, 255, 255, 0.8)'">
                            +966 50 000 0000
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Copyright & Legal Links - Single Row -->
        <div style="
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 25px;
            margin-top: 30px;
        ">
            <div class="row align-items-center">
                <div class="col-md-6 mb-3 mb-md-0">
                    <p style="
                        color: rgba(255, 255, 255, 0.6);
                        font-size: 0.85rem;
                        margin: 0;
                    ">
                        &copy; {{ date('Y') }} MERP. {{ app()->getLocale() === 'ar' ? 'جميع الحقوق محفوظة' : 'All rights reserved' }}.
                    </p>
                </div>
                <div class="col-md-6">
                    <div class="d-flex gap-3 justify-content-md-end justify-content-start flex-wrap" style="
                        flex-wrap: wrap;
                        gap: 12px;
                    ">
                        <a href="#" style="
                            color: rgba(255, 255, 255, 0.6);
                            text-decoration: none;
                            font-size: 0.85rem;
                            transition: all 0.3s ease;
                            white-space: nowrap;
                        " onmouseover="this.style.color='#00A89C'" onmouseout="this.style.color='rgba(255, 255, 255, 0.6)'">
                            {{ app()->getLocale() === 'ar' ? 'سياسة الخصوصية' : 'Privacy Policy' }}
                        </a>
                        <span style="color: rgba(255, 255, 255, 0.3);">|</span>
                        <a href="#" style="
                            color: rgba(255, 255, 255, 0.6);
                            text-decoration: none;
                            font-size: 0.85rem;
                            transition: all 0.3s ease;
                            white-space: nowrap;
                        " onmouseover="this.style.color='#00A89C'" onmouseout="this.style.color='rgba(255, 255, 255, 0.6)'">
                            {{ app()->getLocale() === 'ar' ? 'الشروط والأحكام' : 'Terms & Conditions' }}
                        </a>
                        <span style="color: rgba(255, 255, 255, 0.3);">|</span>
                        <a href="#" style="
                            color: rgba(255, 255, 255, 0.6);
                            text-decoration: none;
                            font-size: 0.85rem;
                            transition: all 0.3s ease;
                            white-space: nowrap;
                        " onmouseover="this.style.color='#00A89C'" onmouseout="this.style.color='rgba(255, 255, 255, 0.6)'">
                            {{ app()->getLocale() === 'ar' ? 'إدارة ملفات تعريف الارتباط' : 'Cookie Management' }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
