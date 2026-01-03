@extends('layouts.app')

@section('title', __('web.nav_pricing'))

@php
    // Separate plans by type
    $modulePlans = $plans->filter(fn($p) => in_array($p->code, ['hr', 'accounting', 'projects', 'inventory', 'maintenance', 'sales']));
    $aiPlans = $plans->filter(fn($p) => str_starts_with($p->code, 'ai_'));
    $customPlan = $plans->firstWhere('code', 'custom');
@endphp

@section('content')
{{-- Header --}}
<div class="hero-gradient py-5">
    <div class="container hero-content text-center">
        <h1 class="display-5 fw-bold mb-3">{{ __('plans.pricing_title') }}</h1>
        <p class="lead opacity-90">{{ __('plans.pricing_subtitle') }}</p>
        
        {{-- Billing Toggle --}}
        <div class="d-inline-flex align-items-center gap-3 bg-white bg-opacity-10 rounded-pill px-4 py-2 mt-4">
            <span class="fw-medium billing-label active" id="monthly-label">{{ __('plans.monthly') }}</span>
            <div class="form-check form-switch m-0">
                <input class="form-check-input" type="checkbox" role="switch" id="billingToggle" style="width: 3rem; height: 1.5rem; cursor: pointer;">
            </div>
            <span class="fw-medium billing-label" id="yearly-label">
                {{ __('plans.yearly') }}
                <span class="badge ms-1" style="background-color: #1BB5A4;">{{ __('plans.save_20') }}</span>
            </span>
        </div>
    </div>
</div>

<div class="container py-5">
    {{-- Current Subscriptions Status --}}
    @auth
        @php
            $activeSubscriptions = auth()->user()->activeSubscriptions()->with('plan')->get();
        @endphp
        @if($activeSubscriptions->count() > 0)
            <div class="card border-0 shadow-sm rounded-4 mb-5" style="border-right: 4px solid #1BB5A4 !important;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-check-circle-fill me-2" style="color: #1BB5A4;"></i>
                            {{ __('plans.your_subscriptions') }}
                        </h5>
                        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-speedometer2 me-1"></i>{{ __('web.nav_dashboard') }}
                        </a>
                    </div>
                    <div class="row g-3">
                        @foreach($activeSubscriptions as $sub)
                            <div class="col-md-6 col-lg-4">
                                <div class="bg-light rounded-3 p-3">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 rounded-circle d-flex align-items-center justify-content-center me-3" 
                                             style="width: 40px; height: 40px; background: rgba(27, 181, 164, 0.1);">
                                            <i class="bi bi-box-seam" style="color: #1BB5A4;"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="fw-bold small">{{ $sub->plan->name_translated }}</div>
                                            <div class="text-muted small">
                                                {{ __('plans.ends_at') }}: {{ $sub->ends_at->format('Y-m-d') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    @endauth

    {{-- Warning Message (if redirected) --}}
    @if(session('warning'))
        <div class="alert alert-warning d-flex align-items-center mb-5 rounded-4 shadow-sm" role="alert">
            <div class="flex-shrink-0 me-3">
                <i class="bi bi-exclamation-triangle-fill fs-3"></i>
            </div>
            <div>
                <p class="mb-0 fw-bold">{{ session('warning') }}</p>
            </div>
        </div>
    @endif

    {{-- ========== Section 1: Module Plans ========== --}}
    <section class="mb-5">
        <div class="text-center mb-4">
            <span class="badge px-3 py-2 mb-3" style="background: linear-gradient(135deg, #2B5BA4, #1BB5A4); font-size: 0.9rem;">
                <i class="bi bi-grid-3x3-gap me-1"></i>{{ __('plans.modules_section') ?? 'الأنظمة الأساسية' }}
            </span>
            <h2 class="fw-bold">{{ __('plans.choose_modules') ?? 'اختر الأنظمة التي تحتاجها' }}</h2>
            <p class="text-muted">{{ __('plans.modules_desc') ?? 'اشترك في الأنظمة التي تناسب عملك - يمكنك الاشتراك في نظام واحد أو أكثر' }}</p>
        </div>

        <div class="row g-4 justify-content-center">
            @foreach($modulePlans as $plan)
                <div class="col-md-6 col-lg-4">
                    <div class="card plan-card h-100 border-0 shadow {{ $plan->is_featured ? 'featured border-primary' : '' }}" 
                         style="border-radius: 20px; overflow: hidden; transition: all 0.3s ease;">
                        
                        @if($plan->is_featured)
                            <div class="text-center py-2" style="background: linear-gradient(135deg, #2B5BA4, #1BB5A4);">
                                <span class="text-white fw-bold small">
                                    <i class="bi bi-star-fill me-1"></i>{{ __('plans.most_popular') }}
                                </span>
                            </div>
                        @endif
                        
                        <div class="card-body p-4 d-flex flex-column">
                            {{-- Plan Header --}}
                            <div class="text-center mb-3">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" 
                                     style="width: 70px; height: 70px; background: linear-gradient(135deg, rgba(43, 91, 164, 0.1), rgba(27, 181, 164, 0.1));">
                                    @switch($plan->code)
                                        @case('hr')
                                            <i class="bi bi-people fs-2" style="color: #2B5BA4;"></i>
                                            @break
                                        @case('accounting')
                                            <i class="bi bi-calculator fs-2" style="color: #1BB5A4;"></i>
                                            @break
                                        @case('projects')
                                            <i class="bi bi-kanban fs-2" style="color: #2B5BA4;"></i>
                                            @break
                                        @case('inventory')
                                            <i class="bi bi-box-seam fs-2" style="color: #E9A23B;"></i>
                                            @break
                                        @case('maintenance')
                                            <i class="bi bi-tools fs-2" style="color: #1BB5A4;"></i>
                                            @break
                                        @case('sales')
                                            <i class="bi bi-cart-check fs-2" style="color: #2B5BA4;"></i>
                                            @break
                                    @endswitch
                                </div>
                                <h5 class="fw-bold mb-2">{{ $plan->name_translated }}</h5>
                                <p class="text-muted small mb-0">{{ $plan->description_translated }}</p>
                            </div>

                            {{-- Price --}}
                            <div class="text-center mb-4 pb-3 border-bottom">
                                <div class="monthly-price">
                                    <span class="display-5 fw-bold" style="color: #2B5BA4;">{{ number_format($plan->price_monthly) }}</span>
                                    <span class="text-muted">{{ __('plans.currency') }}</span>
                                    <div class="text-muted small">{{ __('plans.per_month') }}</div>
                                </div>
                                <div class="yearly-price d-none">
                                    <span class="display-5 fw-bold" style="color: #1BB5A4;">{{ number_format($plan->yearly_price / 12, 0) }}</span>
                                    <span class="text-muted">{{ __('plans.currency') }}</span>
                                    <div class="text-muted small">{{ __('plans.per_month') }}</div>
                                    <div class="mt-2">
                                        <span class="badge px-3 py-2" style="background: linear-gradient(135deg, #1BB5A4, #159688);">
                                            {{ __('plans.billed_yearly', ['amount' => number_format($plan->yearly_price)]) }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            {{-- Features List --}}
                            <ul class="list-unstyled mb-4 flex-grow-1 small">
                                @foreach(array_slice($plan->features_translated, 0, 6) as $feature)
                                    <li class="d-flex align-items-start mb-2">
                                        <i class="bi bi-check-circle-fill me-2 mt-1" style="color: #1BB5A4;"></i>
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                                <li class="d-flex align-items-start mb-2">
                                    <i class="bi bi-check-circle-fill me-2 mt-1" style="color: #1BB5A4;"></i>
                                    <span>{{ __('plans.max_users', ['count' => $plan->max_users]) }}</span>
                                </li>
                            </ul>

                            {{-- CTA Button --}}
                            @auth
                                @php
                                    $isSubscribed = auth()->user()->isSubscribedToPlan($plan->id);
                                @endphp
                                @if($isSubscribed)
                                    <button class="btn btn-success w-100 py-3 rounded-3" disabled>
                                        <i class="bi bi-check-lg me-2"></i>{{ __('plans.subscribed') }}
                                    </button>
                                @else
                                    <a href="{{ route('checkout.show', $plan->id) }}" 
                                       class="btn {{ $plan->is_featured ? 'btn-primary' : 'btn-outline-primary' }} w-100 py-3 rounded-3 subscribe-btn">
                                        <i class="bi bi-cart-check me-2"></i>{{ __('plans.subscribe_now') }}
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('register') }}?plan={{ $plan->id }}" 
                                   class="btn {{ $plan->is_featured ? 'btn-primary' : 'btn-outline-primary' }} w-100 py-3 rounded-3 subscribe-btn">
                                    <i class="bi bi-person-plus me-2"></i>{{ __('plans.get_started') }}
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ========== Section 2: AI Add-ons ========== --}}
    @if($aiPlans->count() > 0)
    <section class="mb-5 py-5" style="background: linear-gradient(135deg, rgba(43, 91, 164, 0.03), rgba(27, 181, 164, 0.03)); margin: 0 -1rem; padding-left: 1rem; padding-right: 1rem; border-radius: 20px;">
        <div class="text-center mb-4">
            <span class="badge px-3 py-2 mb-3" style="background: linear-gradient(135deg, #9333EA, #7C3AED); font-size: 0.9rem;">
                <i class="bi bi-robot me-1"></i>{{ __('plans.ai_section') ?? 'إضافات الذكاء الاصطناعي' }}
            </span>
            <h2 class="fw-bold">{{ __('plans.ai_title') ?? 'عزز أنظمتك بالذكاء الاصطناعي' }}</h2>
            <p class="text-muted">{{ __('plans.ai_desc') ?? 'أضف قدرات الذكاء الاصطناعي لتحليل البيانات والتنبؤات الذكية' }}</p>
        </div>

        <div class="row g-4 justify-content-center">
            @foreach($aiPlans as $plan)
                <div class="col-md-6 col-lg-5">
                    <div class="card plan-card h-100 border-0 shadow {{ $plan->is_featured ? 'featured' : '' }}" 
                         style="border-radius: 20px; overflow: hidden; border: 2px solid {{ $plan->is_featured ? '#9333EA' : 'transparent' }} !important;">
                        
                        @if($plan->is_featured)
                            <div class="text-center py-2" style="background: linear-gradient(135deg, #9333EA, #7C3AED);">
                                <span class="text-white fw-bold small">
                                    <i class="bi bi-lightning-fill me-1"></i>{{ __('plans.recommended') ?? 'موصى به' }}
                                </span>
                            </div>
                        @endif
                        
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="text-center mb-3">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" 
                                     style="width: 70px; height: 70px; background: linear-gradient(135deg, rgba(147, 51, 234, 0.1), rgba(124, 58, 237, 0.1));">
                                    <i class="bi bi-robot fs-2" style="color: #9333EA;"></i>
                                </div>
                                <h5 class="fw-bold mb-2">{{ $plan->name_translated }}</h5>
                                <p class="text-muted small mb-0">{{ $plan->description_translated }}</p>
                            </div>

                            <div class="text-center mb-4 pb-3 border-bottom">
                                <div class="monthly-price">
                                    <span class="display-5 fw-bold" style="color: #9333EA;">{{ number_format($plan->price_monthly) }}</span>
                                    <span class="text-muted">{{ __('plans.currency') }}</span>
                                    <div class="text-muted small">{{ __('plans.per_month') }}</div>
                                </div>
                                <div class="yearly-price d-none">
                                    <span class="display-5 fw-bold" style="color: #7C3AED;">{{ number_format($plan->yearly_price / 12, 0) }}</span>
                                    <span class="text-muted">{{ __('plans.currency') }}</span>
                                    <div class="text-muted small">{{ __('plans.per_month') }}</div>
                                    <div class="mt-2">
                                        <span class="badge px-3 py-2" style="background: linear-gradient(135deg, #9333EA, #7C3AED);">
                                            {{ __('plans.billed_yearly', ['amount' => number_format($plan->yearly_price)]) }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <ul class="list-unstyled mb-4 flex-grow-1 small">
                                @foreach($plan->features_translated as $feature)
                                    <li class="d-flex align-items-start mb-2">
                                        <i class="bi bi-check-circle-fill me-2 mt-1" style="color: #9333EA;"></i>
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            @auth
                                <a href="{{ route('checkout.show', $plan->id) }}" 
                                   class="btn w-100 py-3 rounded-3 subscribe-btn" style="background: linear-gradient(135deg, #9333EA, #7C3AED); color: white; border: none;">
                                    <i class="bi bi-plus-circle me-2"></i>{{ __('plans.add_to_subscription') ?? 'أضف للاشتراك' }}
                                </a>
                            @else
                                <a href="{{ route('register') }}?plan={{ $plan->id }}" 
                                   class="btn w-100 py-3 rounded-3 subscribe-btn" style="background: linear-gradient(135deg, #9333EA, #7C3AED); color: white; border: none;">
                                    <i class="bi bi-person-plus me-2"></i>{{ __('plans.get_started') }}
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- ========== Section 3: Custom Plan ========== --}}
    @if($customPlan)
    <section class="mb-5">
        <div class="rounded-4 p-5 text-center text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #2B5BA4, #1BB5A4);">
            <div class="position-relative" style="z-index: 1;">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-4" 
                     style="width: 80px; height: 80px; background: rgba(255,255,255,0.2);">
                    <i class="bi bi-gear-wide-connected fs-1"></i>
                </div>
                <h2 class="fw-bold mb-3">{{ $customPlan->name_translated }}</h2>
                <p class="opacity-90 mb-4 col-lg-8 mx-auto">{{ $customPlan->description_translated }}</p>
                
                <div class="row g-3 justify-content-center mb-4">
                    @foreach(array_slice($customPlan->features_translated, 0, 4) as $feature)
                        <div class="col-md-3 col-6">
                            <div class="bg-white bg-opacity-10 rounded-3 p-3">
                                <i class="bi bi-check2-circle mb-2 d-block"></i>
                                <span class="small">{{ $feature }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <a href="{{ route('contact') }}" class="btn btn-light btn-lg px-5">
                    <i class="bi bi-chat-dots me-2"></i>{{ __('plans.contact_sales') }}
                </a>
            </div>
            
            {{-- Background decoration --}}
            <div class="position-absolute" style="top: -50px; right: -50px; width: 200px; height: 200px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
            <div class="position-absolute" style="bottom: -30px; left: -30px; width: 150px; height: 150px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
        </div>
    </section>
    @endif

    {{-- FAQ Section --}}
    <section class="mt-5 pt-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold section-title">{{ __('plans.faq_title') }}</h2>
            <p class="text-muted">{{ __('plans.faq_subtitle') }}</p>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="faqAccordion">
                    @foreach(__('plans.faqs') as $index => $faq)
                        <div class="accordion-item border-0 mb-3 rounded-4 overflow-hidden shadow-sm">
                            <h2 class="accordion-header">
                                <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }} fw-bold" 
                                        type="button" 
                                        data-bs-toggle="collapse" 
                                        data-bs-target="#faq{{ $index }}">
                                    <i class="bi bi-question-circle me-2" style="color: #2B5BA4;"></i>
                                    {{ $faq['question'] }}
                                </button>
                            </h2>
                            <div id="faq{{ $index }}" 
                                 class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" 
                                 data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted">
                                    {{ $faq['answer'] }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('styles')
<style>
    .plan-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .plan-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(43, 91, 164, 0.15) !important;
    }
    
    .plan-card.featured {
        border: 2px solid #2B5BA4 !important;
    }
    
    .subscribe-btn {
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .subscribe-btn:hover {
        transform: scale(1.02);
    }
    
    .billing-label {
        transition: opacity 0.3s ease;
    }
    
    .billing-label.active {
        opacity: 1;
    }
    
    .billing-label:not(.active) {
        opacity: 0.6;
    }
    
    .accordion-button:not(.collapsed) {
        background-color: rgba(43, 91, 164, 0.05);
        color: #2B5BA4;
    }
    
    .accordion-button:focus {
        box-shadow: 0 0 0 0.25rem rgba(43, 91, 164, 0.15);
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    $('#billingToggle').on('change', function() {
        if ($(this).is(':checked')) {
            $('.monthly-price').addClass('d-none');
            $('.yearly-price').removeClass('d-none');
            $('#monthly-label').removeClass('active');
            $('#yearly-label').addClass('active');
        } else {
            $('.monthly-price').removeClass('d-none');
            $('.yearly-price').addClass('d-none');
            $('#monthly-label').addClass('active');
            $('#yearly-label').removeClass('active');
        }
    });
});
</script>
@endpush


