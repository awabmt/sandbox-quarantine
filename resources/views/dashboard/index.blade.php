@extends('layouts.dashboard')

@section('title', app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Dashboard')
@section('page-title', app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Dashboard')

@section('content')
<!-- Welcome Banner -->
<div class="welcome-banner-simple mb-4">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="welcome-avatar-simple">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <div>
                        <h2 class="fw-bold mb-1" style="font-size: 1.8rem; color: #1e3a5f;">
                            {{ app()->getLocale() === 'ar' ? 'مرحباً،' : 'Welcome,' }} {{ $user->name }}
                        </h2>
                        <p class="mb-0" style="color: #64748b; font-size: 0.95rem;">{{ $tenant->name }}</p>
                    </div>
                </div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill" style="background: rgba(30, 58, 95, 0.08); border: 1px solid rgba(30, 58, 95, 0.15);">
                    <i class="bi bi-building" style="color: #1e3a5f;"></i>
                    <span class="fw-bold" style="color: #1e3a5f; letter-spacing: 1px; font-size: 0.9rem;">
                        {{ $tenant->company_code }}
                    </span>
                </div>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="{{ route('subscriptions.create') }}" class="btn-welcome-simple">
                    <i class="bi bi-plus-lg me-2"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'إضافة باقة' : 'Add Package' }}</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card-simple">
            <div class="stat-icon-simple" style="background: rgba(0, 168, 156, 0.1);">
                <i class="bi bi-check2-circle" style="color: #00A89C;"></i>
            </div>
            <div class="stat-content-simple">
                <h3 class="stat-number-simple">{{ $stats['active_subscriptions'] }}</h3>
                <p class="stat-label-simple">{{ app()->getLocale() === 'ar' ? 'اشتراكات نشطة' : 'Active Subscriptions' }}</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="stat-card-simple">
            <div class="stat-icon-simple" style="background: rgba(59, 130, 246, 0.1);">
                <i class="bi bi-people" style="color: #3B82F6;"></i>
            </div>
            <div class="stat-content-simple">
                <h3 class="stat-number-simple">{{ $stats['total_users'] }}</h3>
                <p class="stat-label-simple">{{ app()->getLocale() === 'ar' ? 'المستخدمين' : 'Users' }}</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="stat-card-simple">
            <div class="stat-icon-simple" style="background: rgba(30, 58, 95, 0.1);">
                <i class="bi bi-calendar-check" style="color: #1e3a5f;"></i>
            </div>
            <div class="stat-content-simple">
                <h3 class="stat-number-simple">{{ $stats['days_since_joined'] }}</h3>
                <p class="stat-label-simple">{{ app()->getLocale() === 'ar' ? 'يوماً معنا' : 'Days With Us' }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Modules Section -->
<div class="section-header-simple mb-4">
    <div>
        <h3 class="section-title-simple">
            <i class="bi bi-grid-3x3-gap me-2" style="color: #1e3a5f;"></i>
            {{ app()->getLocale() === 'ar' ? 'البرامج المتاحة' : 'Available Modules' }}
        </h3>
        <p class="section-subtitle-simple">
            {{ app()->getLocale() === 'ar' ? 'اختر البرنامج الذي تريد استخدامه' : 'Choose the module you want to use' }}
        </p>
    </div>
    <a href="{{ route('packages') }}" class="btn-view-all-simple">
        <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }} me-2"></i>
        {{ app()->getLocale() === 'ar' ? 'عرض جميع الباقات' : 'View All Packages' }}
    </a>
</div>

@if($packages->isEmpty())
    <!-- No Packages Message -->
    <div class="alert alert-info border-0 shadow-sm" style="border-radius: 16px; padding: 40px; text-align: center;">
        <div class="mb-3">
            <i class="bi bi-inbox" style="font-size: 4rem; color: #00A89C; opacity: 0.5;"></i>
        </div>
        <h4 class="fw-bold mb-3" style="color: #1e3a5f;">
            {{ app()->getLocale() === 'ar' ? 'لا توجد باقات متاحة حالياً' : 'No packages available' }}
        </h4>
        <p class="text-muted mb-4">
            {{ app()->getLocale() === 'ar' 
                ? 'لم يتم إضافة أي باقات بعد. يرجى تشغيل seeder لإضافة الباقات.' 
                : 'No packages have been added yet. Please run the seeder to add packages.' }}
        </p>
        <a href="{{ route('packages') }}" class="btn btn-primary">
            <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }} me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'عرض جميع الباقات' : 'View All Packages' }}
        </a>
    </div>
@else
    <div class="row g-3">
        @foreach($packages as $package)
            <div class="col-md-6 col-lg-4">
                <div class="module-card-simple {{ !$package->is_subscribed ? 'locked' : '' }}">
                    @if($package->is_subscribed)
                        <span class="module-badge-simple active">
                            <i class="bi bi-check-circle-fill me-1"></i> 
                            {{ app()->getLocale() === 'ar' ? 'مفعّل' : 'Active' }}
                        </span>
                    @else
                        <span class="module-badge-simple locked">
                            <i class="bi bi-lock-fill me-1"></i> 
                            {{ app()->getLocale() === 'ar' ? 'غير مفعّل' : 'Locked' }}
                        </span>
                    @endif
                    
                    <div class="module-icon-simple" style="background: {{ $package->color ? 'linear-gradient(135deg, ' . $package->color . ' 0%, ' . $package->color . 'dd 100%)' : 'linear-gradient(135deg, #00A89C 0%, #3B82F6 100%)' }};">
                        <i class="bi {{ $package->icon ?? 'bi-box' }}"></i>
                    </div>
                    
                    <h5 class="module-name-simple">{{ $package->localized_name }}</h5>
                    <p class="module-desc-simple">{{ \Illuminate\Support\Str::limit($package->localized_description ?? '', 60) }}</p>
                    
                    @if($package->is_subscribed && isset($package->subscription) && $package->subscription)
                        @php
                            try {
                                $daysLeft = $package->subscription->daysRemaining();
                            } catch (\Exception $e) {
                                $daysLeft = 0;
                            }
                        @endphp
                        @if($daysLeft > 0)
                            <div class="module-status-simple">
                                <i class="bi bi-clock-history me-2"></i>
                                <span>{{ app()->getLocale() === 'ar' ? "متبقي $daysLeft يوم" : "$daysLeft days left" }}</span>
                            </div>
                        @endif
                        @php
                            $routeName = null;
                            switch($package->code) {
                                case 'hr':
                                    $routeName = 'modules.hr.index';
                                    break;
                                case 'accounting':
                                    $routeName = 'accounting.index';
                                    break;
                                case 'inventory':
                                    $routeName = 'modules.inventory.index';
                                    break;
                                case 'sales':
                                    $routeName = 'modules.sales.index';
                                    break;
                                case 'projects':
                                    $routeName = 'modules.projects.index';
                                    break;
                                case 'maintenance':
                                    $routeName = 'modules.maintenance.index';
                                    break;
                                default:
                                    $routeName = 'modules.' . $package->code . '.index';
                            }
                        @endphp
                        @if($routeName && Route::has($routeName))
                            <a href="{{ route($routeName) }}" class="btn-module-simple">
                                <span>{{ app()->getLocale() === 'ar' ? 'فتح البرنامج' : 'Open Module' }}</span>
                                <i class="bi bi-box-arrow-in-right"></i>
                            </a>
                        @else
                            <div class="btn-module-simple" style="opacity: 0.6; cursor: not-allowed;">
                                <span>{{ app()->getLocale() === 'ar' ? 'قريباً' : 'Coming Soon' }}</span>
                                <i class="bi bi-clock"></i>
                            </div>
                        @endif
                    @else
                        <div class="module-price-simple">
                            <span class="price-amount-simple">{{ number_format($package->price_monthly ?? 0) }}</span>
                            <span class="price-currency-simple">{{ app()->getLocale() === 'ar' ? 'ر.س/شهرياً' : 'SAR/month' }}</span>
                        </div>
                        <a href="{{ route('subscriptions.create', ['package' => $package->code]) }}" class="btn-module-outline-simple">
                            <i class="bi bi-cart-plus me-2"></i>
                            {{ app()->getLocale() === 'ar' ? 'اشترك الآن' : 'Subscribe Now' }}
                        </a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endif

<!-- Quick Actions -->
<div class="section-header-simple mt-5 mb-4">
    <div>
        <h3 class="section-title-simple">
            <i class="bi bi-lightning-charge me-2" style="color: #1e3a5f;"></i>
            {{ app()->getLocale() === 'ar' ? 'إجراءات سريعة' : 'Quick Actions' }}
        </h3>
        <p class="section-subtitle-simple">
            {{ app()->getLocale() === 'ar' ? 'الوصول السريع للمهام الشائعة' : 'Quick access to common tasks' }}
        </p>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-3">
        <a href="{{ route('users.create') }}" class="quick-action-card-simple">
            <div class="quick-action-icon-simple" style="background: rgba(59, 130, 246, 0.1);">
                <i class="bi bi-person-plus-fill" style="color: #3B82F6;"></i>
            </div>
            <h6 class="quick-action-title-simple">
                {{ app()->getLocale() === 'ar' ? 'إضافة مستخدم' : 'Add User' }}
            </h6>
        </a>
    </div>
    
    <div class="col-md-3">
        <a href="{{ route('subscriptions.index') }}" class="quick-action-card-simple">
            <div class="quick-action-icon-simple" style="background: rgba(0, 168, 156, 0.1);">
                <i class="bi bi-credit-card-fill" style="color: #00A89C;"></i>
            </div>
            <h6 class="quick-action-title-simple">
                {{ app()->getLocale() === 'ar' ? 'إدارة الاشتراكات' : 'Manage Subscriptions' }}
            </h6>
        </a>
    </div>
    
    <div class="col-md-3">
        <a href="{{ route('settings') }}" class="quick-action-card-simple">
            <div class="quick-action-icon-simple" style="background: rgba(30, 58, 95, 0.1);">
                <i class="bi bi-gear-fill" style="color: #1e3a5f;"></i>
            </div>
            <h6 class="quick-action-title-simple">
                {{ app()->getLocale() === 'ar' ? 'الإعدادات' : 'Settings' }}
            </h6>
        </a>
    </div>
    
    <div class="col-md-3">
        <a href="{{ route('profile') }}" class="quick-action-card-simple">
            <div class="quick-action-icon-simple" style="background: rgba(59, 130, 246, 0.1);">
                <i class="bi bi-person-circle" style="color: #3B82F6;"></i>
            </div>
            <h6 class="quick-action-title-simple">
                {{ app()->getLocale() === 'ar' ? 'الملف الشخصي' : 'Profile' }}
            </h6>
        </a>
    </div>
</div>

<style>
/* Welcome Banner - Simple & Professional */
.welcome-banner-simple {
    background: white;
    border-radius: 16px;
    padding: 30px;
    border: 2px solid rgba(30, 58, 95, 0.1);
    box-shadow: 0 4px 12px rgba(30, 58, 95, 0.08);
}

.welcome-avatar-simple {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    font-weight: 900;
    color: white;
    box-shadow: 0 4px 12px rgba(0, 168, 156, 0.3);
}

.btn-welcome-simple {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
    color: white;
    border-radius: 12px;
    font-weight: 700;
    font-size: 0.9rem;
    text-decoration: none;
    box-shadow: 0 4px 12px rgba(0, 168, 156, 0.25);
    transition: all 0.3s ease;
}

.btn-welcome-simple:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 168, 156, 0.35);
    color: white;
}

/* Stats Cards - Simple */
.stat-card-simple {
    background: white;
    border-radius: 12px;
    padding: 24px;
    border: 2px solid rgba(30, 58, 95, 0.1);
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 16px;
}

.stat-card-simple:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(30, 58, 95, 0.12);
    border-color: rgba(0, 168, 156, 0.3);
}

.stat-icon-simple {
    width: 56px;
    height: 56px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 1.5rem;
}

.stat-content-simple {
    flex-grow: 1;
}

.stat-number-simple {
    font-size: 2rem;
    font-weight: 900;
    color: #1e3a5f;
    margin: 0;
    line-height: 1;
}

.stat-label-simple {
    color: #64748b;
    font-weight: 600;
    margin: 6px 0 0 0;
    font-size: 0.85rem;
}

/* Section Header - Simple */
.section-header-simple {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 20px;
}

.section-title-simple {
    font-size: 1.5rem;
    font-weight: 800;
    color: #1e3a5f;
    margin: 0 0 5px 0;
    display: flex;
    align-items: center;
}

.section-subtitle-simple {
    color: #64748b;
    margin: 0;
    font-size: 0.85rem;
}

.btn-view-all-simple {
    display: inline-flex;
    align-items: center;
    padding: 8px 16px;
    background: rgba(30, 58, 95, 0.08);
    color: #1e3a5f;
    border-radius: 10px;
    font-weight: 700;
    font-size: 0.85rem;
    text-decoration: none;
    transition: all 0.3s;
    border: 1px solid rgba(30, 58, 95, 0.15);
}

.btn-view-all-simple:hover {
    background: rgba(30, 58, 95, 0.15);
    color: #1e3a5f;
}

/* Module Cards - Simple */
.module-card-simple {
    background: white;
    border-radius: 16px;
    padding: 28px 20px;
    border: 2px solid rgba(30, 58, 95, 0.1);
    transition: all 0.3s ease;
    position: relative;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.module-card-simple:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(30, 58, 95, 0.12);
    border-color: rgba(0, 168, 156, 0.3);
}

.module-card-simple.locked {
    opacity: 0.7;
}

.module-badge-simple {
    position: absolute;
    top: 16px;
    right: 16px;
    padding: 5px 12px;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 700;
    z-index: 2;
}

.module-badge-simple.active {
    background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
    color: white;
}

.module-badge-simple.locked {
    background: #94a3b8;
    color: white;
}

.module-icon-simple {
    width: 64px;
    height: 64px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 18px;
    color: white;
    font-size: 1.8rem;
    box-shadow: 0 6px 20px rgba(0, 168, 156, 0.25);
    transition: all 0.3s;
}

.module-card-simple:hover .module-icon-simple {
    transform: scale(1.05);
}

.module-name-simple {
    font-size: 1.2rem;
    font-weight: 800;
    color: #1e3a5f;
    margin: 0 0 10px 0;
    text-align: center;
}

.module-desc-simple {
    color: #64748b;
    text-align: center;
    margin: 0 0 18px 0;
    font-size: 0.85rem;
    line-height: 1.6;
    flex-grow: 1;
}

.module-status-simple {
    text-align: center;
    padding: 10px;
    background: rgba(0, 168, 156, 0.08);
    border-radius: 10px;
    margin-bottom: 18px;
    color: #00A89C;
    font-weight: 600;
    font-size: 0.85rem;
}

.module-price-simple {
    text-align: center;
    margin-bottom: 18px;
}

.price-amount-simple {
    font-size: 1.8rem;
    font-weight: 900;
    color: #1e3a5f;
}

.price-currency-simple {
    font-size: 0.85rem;
    color: #64748b;
    margin-right: 5px;
}

.btn-module-simple {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 12px;
    background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
    color: white;
    text-align: center;
    border-radius: 12px;
    font-weight: 700;
    font-size: 0.9rem;
    text-decoration: none;
    box-shadow: 0 4px 12px rgba(0, 168, 156, 0.25);
    transition: all 0.3s ease;
}

.btn-module-simple:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 168, 156, 0.35);
    color: white;
}

.btn-module-outline-simple {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 12px;
    background: white;
    color: #1e3a5f;
    text-align: center;
    border: 2px solid rgba(30, 58, 95, 0.2);
    border-radius: 12px;
    font-weight: 700;
    font-size: 0.9rem;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-module-outline-simple:hover {
    background: rgba(30, 58, 95, 0.05);
    border-color: #1e3a5f;
    color: #1e3a5f;
    transform: translateY(-2px);
}

/* Quick Actions - Simple */
.quick-action-card-simple {
    background: white;
    border-radius: 14px;
    padding: 24px 18px;
    text-align: center;
    text-decoration: none;
    border: 2px solid rgba(30, 58, 95, 0.1);
    transition: all 0.3s ease;
    display: block;
    height: 100%;
}

.quick-action-card-simple:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(30, 58, 95, 0.12);
    border-color: rgba(0, 168, 156, 0.3);
    text-decoration: none;
}

.quick-action-icon-simple {
    width: 56px;
    height: 56px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 16px;
    font-size: 1.5rem;
    transition: all 0.3s;
}

.quick-action-card-simple:hover .quick-action-icon-simple {
    transform: scale(1.05);
}

.quick-action-title-simple {
    font-weight: 700;
    color: #1e3a5f;
    margin: 0;
    font-size: 0.9rem;
}

/* Responsive */
@media (max-width: 768px) {
    .welcome-banner-simple {
        padding: 24px 18px;
    }
    
    .section-header-simple {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
    
    .stat-card-simple {
        flex-direction: column;
        text-align: center;
    }
}
</style>
@endsection

@section('scripts')
<script>
function copyCompanyCode() {
    const code = "{{ session('company_code') }}";
    navigator.clipboard.writeText(code).then(() => {
        // Show toast notification instead of alert
        const toast = document.createElement('div');
        toast.style.cssText = 'position: fixed; top: 20px; right: 20px; background: #10b981; color: white; padding: 15px 25px; border-radius: 12px; box-shadow: 0 10px 30px rgba(16, 185, 129, 0.3); z-index: 9999; font-weight: 600;';
        toast.innerHTML = '<i class="bi bi-check-circle me-2"></i>{{ app()->getLocale() === 'ar' ? 'تم نسخ الكود!' : 'Code copied!' }}';
        document.body.appendChild(toast);
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transition = 'opacity 0.3s';
            setTimeout(() => toast.remove(), 300);
        }, 2000);
    });
}
</script>
@endsection
