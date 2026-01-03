@extends('layouts.app')

@section('title', (app()->getLocale() === 'ar' ? __('app.nav_contact') : __('app.contact')) . ' - ' . config('app.name'))

@section('content')
{{-- Header --}}
<div class="hero-gradient py-5" style="margin-top: 80px;">
    <div class="container hero-content text-center">
        {{-- Inverted Logo --}}
        <div class="d-flex align-items-center justify-content-center gap-3 mb-4" style="flex-direction: {{ app()->getLocale() === 'ar' ? 'row-reverse' : 'row' }};">
            {{-- Inverted Icon: White background with colored squares --}}
            <div style="
                width: 80px;
                height: 80px;
                background: white;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 8px 24px rgba(255, 255, 255, 0.3);
                border: 3px solid rgba(255, 255, 255, 0.5);
            ">
                <div style="
                    display: grid;
                    grid-template-columns: repeat(2, 1fr);
                    gap: 6px;
                    padding: 16px;
                ">
                    <div style="
                        width: 18px;
                        height: 18px;
                        background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
                        border-radius: 4px;
                        box-shadow: 0 2px 6px rgba(0, 168, 156, 0.4);
                    "></div>
                    <div style="
                        width: 18px;
                        height: 18px;
                        background: linear-gradient(135deg, #3B82F6 0%, #00A89C 100%);
                        border-radius: 4px;
                        box-shadow: 0 2px 6px rgba(59, 130, 246, 0.4);
                    "></div>
                    <div style="
                        width: 18px;
                        height: 18px;
                        background: linear-gradient(135deg, #3B82F6 0%, #00A89C 100%);
                        border-radius: 4px;
                        box-shadow: 0 2px 6px rgba(59, 130, 246, 0.4);
                    "></div>
                    <div style="
                        width: 18px;
                        height: 18px;
                        background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
                        border-radius: 4px;
                        box-shadow: 0 2px 6px rgba(0, 168, 156, 0.4);
                    "></div>
                </div>
            </div>
            {{-- Text: MERP --}}
            <span style="
                font-size: 2.5rem;
                font-weight: 900;
                color: white;
                letter-spacing: 3px;
                font-family: 'Cairo', sans-serif;
                text-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            ">MERP</span>
        </div>
        
        <h1 class="display-5 fw-bold mb-3" style="color: white; font-size: 2.2rem;">{{ app()->getLocale() === 'ar' ? __('app.contact_title') : __('app.contact_title') }}</h1>
        <p class="lead opacity-90" style="color: white; font-size: 0.95rem;">{{ app()->getLocale() === 'ar' ? __('app.contact_subtitle') : __('app.contact_subtitle') }}</p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5">
        {{-- Contact Form --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-lg-5">
                    <h4 class="fw-bold mb-4" style="color: #1e3a5f; font-size: 1.3rem;">{{ app()->getLocale() === 'ar' ? __('app.send_message') : __('app.send_message') }}</h4>
                    
                    <form action="{{ route('contact.send') }}" method="POST" id="contactForm">
                        @csrf
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" style="color: #1e3a5f; font-size: 0.9rem; font-weight: 600;">{{ app()->getLocale() === 'ar' ? __('app.form_name') : __('app.form_name') }} <span class="text-danger">*</span></label>
                                <input type="text" 
                                       name="name" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       value="{{ old('name') }}"
                                       placeholder="{{ app()->getLocale() === 'ar' ? __('app.form_name_placeholder') : __('app.form_name_placeholder') }}"
                                       required
                                       style="font-size: 0.9rem;">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label" style="color: #1e3a5f; font-size: 0.9rem; font-weight: 600;">{{ app()->getLocale() === 'ar' ? __('app.form_email') : __('app.form_email') }} <span class="text-danger">*</span></label>
                                <input type="email" 
                                       name="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       value="{{ old('email') }}"
                                       placeholder="{{ app()->getLocale() === 'ar' ? __('app.form_email_placeholder') : __('app.form_email_placeholder') }}"
                                       required
                                       style="font-size: 0.9rem;">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label" style="color: #1e3a5f; font-size: 0.9rem; font-weight: 600;">{{ app()->getLocale() === 'ar' ? __('app.form_phone') : __('app.form_phone') }}</label>
                                <input type="tel" 
                                       name="phone" 
                                       class="form-control @error('phone') is-invalid @enderror" 
                                       value="{{ old('phone') }}"
                                       placeholder="{{ app()->getLocale() === 'ar' ? __('app.form_phone_placeholder') : __('app.form_phone_placeholder') }}"
                                       style="font-size: 0.9rem;">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label" style="color: #1e3a5f; font-size: 0.9rem; font-weight: 600;">{{ app()->getLocale() === 'ar' ? __('app.form_company') : __('app.form_company') }}</label>
                                <input type="text" 
                                       name="company" 
                                       class="form-control @error('company') is-invalid @enderror" 
                                       value="{{ old('company') }}"
                                       placeholder="{{ app()->getLocale() === 'ar' ? __('app.form_company_placeholder') : __('app.form_company_placeholder') }}"
                                       style="font-size: 0.9rem;">
                                @error('company')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label" style="color: #1e3a5f; font-size: 0.9rem; font-weight: 600;">{{ app()->getLocale() === 'ar' ? __('app.form_subject') : __('app.form_subject') }} <span class="text-danger">*</span></label>
                                <select name="subject" class="form-select @error('subject') is-invalid @enderror" required style="font-size: 0.9rem;">
                                    <option value="">{{ app()->getLocale() === 'ar' ? __('app.form_subject_placeholder') : __('app.form_subject_placeholder') }}</option>
                                    <option value="general" {{ old('subject') === 'general' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? __('app.subject_general') : __('app.subject_general') }}</option>
                                    <option value="sales" {{ old('subject') === 'sales' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? __('app.subject_sales') : __('app.subject_sales') }}</option>
                                    <option value="support" {{ old('subject') === 'support' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? __('app.subject_support') : __('app.subject_support') }}</option>
                                    <option value="partnership" {{ old('subject') === 'partnership' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? __('app.subject_partnership') : __('app.subject_partnership') }}</option>
                                    <option value="demo" {{ old('subject') === 'demo' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? __('app.subject_demo') : __('app.subject_demo') }}</option>
                                </select>
                                @error('subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label" style="color: #1e3a5f; font-size: 0.9rem; font-weight: 600;">{{ app()->getLocale() === 'ar' ? __('app.form_message') : __('app.form_message') }} <span class="text-danger">*</span></label>
                                <textarea name="message" 
                                          class="form-control @error('message') is-invalid @enderror" 
                                          rows="5"
                                          placeholder="{{ app()->getLocale() === 'ar' ? __('app.form_message_placeholder') : __('app.form_message_placeholder') }}"
                                          required
                                          style="font-size: 0.9rem;">{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-12">
                                <button type="submit" class="btn btn-merp btn-lg px-5" style="font-size: 0.9rem;">
                                    <i class="bi bi-send me-2"></i>{{ app()->getLocale() === 'ar' ? __('app.form_submit') : __('app.form_submit') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        {{-- Contact Info --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4" style="color: #2B5BA4; font-size: 1.1rem;">{{ app()->getLocale() === 'ar' ? __('app.contact_info') : __('app.contact_info') }}</h5>
                    
                    <div class="d-flex gap-3 mb-4">
                        <div class="flex-shrink-0">
                            <div class="rounded-circle p-3" style="background: rgba(43, 91, 164, 0.1);">
                                <i class="bi bi-geo-alt-fill fs-5" style="color: #2B5BA4;"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1" style="color: #1e3a5f; font-size: 0.95rem;">{{ app()->getLocale() === 'ar' ? __('app.contact_address') : __('app.contact_address') }}</h6>
                            <p class="text-muted mb-0 small" style="font-size: 0.85rem;">{{ app()->getLocale() === 'ar' ? __('app.address_line1') : __('app.address_line1') }}<br>{{ app()->getLocale() === 'ar' ? __('app.address_line2') : __('app.address_line2') }}</p>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-3 mb-4">
                        <div class="flex-shrink-0">
                            <div class="rounded-circle p-3" style="background: rgba(43, 91, 164, 0.1);">
                                <i class="bi bi-telephone-fill fs-5" style="color: #2B5BA4;"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1" style="color: #1e3a5f; font-size: 0.95rem;">{{ app()->getLocale() === 'ar' ? __('app.contact_phone') : __('app.contact_phone') }}</h6>
                            <p class="text-muted mb-0 small" style="font-size: 0.85rem;">
                                <a href="tel:+966123456789" class="text-decoration-none" style="color: #2B5BA4;">+966 12 345 6789</a>
                            </p>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-3 mb-4">
                        <div class="flex-shrink-0">
                            <div class="rounded-circle p-3" style="background: rgba(43, 91, 164, 0.1);">
                                <i class="bi bi-envelope-fill fs-5" style="color: #2B5BA4;"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1" style="color: #1e3a5f; font-size: 0.95rem;">{{ app()->getLocale() === 'ar' ? __('app.contact_email') : __('app.contact_email') }}</h6>
                            <p class="text-muted mb-0 small" style="font-size: 0.85rem;">
                                <a href="mailto:info@merp.sa" class="text-decoration-none" style="color: #2B5BA4;">info@merp.sa</a><br>
                                <a href="mailto:support@merp.sa" class="text-decoration-none" style="color: #2B5BA4;">support@merp.sa</a>
                            </p>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-3">
                        <div class="flex-shrink-0">
                            <div class="rounded-circle p-3" style="background: rgba(43, 91, 164, 0.1);">
                                <i class="bi bi-clock-fill fs-5" style="color: #2B5BA4;"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1" style="color: #1e3a5f; font-size: 0.95rem;">{{ app()->getLocale() === 'ar' ? __('app.working_hours') : __('app.working_hours') }}</h6>
                            <p class="text-muted mb-0 small" style="font-size: 0.85rem;">{{ app()->getLocale() === 'ar' ? __('app.working_hours_detail') : __('app.working_hours_detail') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- Social Links --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3" style="color: #1e3a5f; font-size: 1.1rem;">{{ app()->getLocale() === 'ar' ? __('app.follow_us') : __('app.follow_us') }}</h5>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-outline-primary rounded-circle p-2" style="width: 45px; height: 45px;">
                            <i class="bi bi-twitter-x"></i>
                        </a>
                        <a href="#" class="btn btn-outline-primary rounded-circle p-2" style="width: 45px; height: 45px;">
                            <i class="bi bi-linkedin"></i>
                        </a>
                        <a href="#" class="btn btn-outline-primary rounded-circle p-2" style="width: 45px; height: 45px;">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="#" class="btn btn-outline-primary rounded-circle p-2" style="width: 45px; height: 45px;">
                            <i class="bi bi-youtube"></i>
                        </a>
                        <a href="#" class="btn btn-outline-primary rounded-circle p-2" style="width: 45px; height: 45px;">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Map Section --}}
    <section class="mt-5">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="ratio ratio-21x9">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3624.6847453180736!2d46.6885!3d24.7136!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjTCsDQyJzQ5LjAiTiA0NsKwNDEnMTguNiJF!5e0!3m2!1sen!2ssa!4v1234567890"
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </section>
</div>

<style>
/* Contact Page - Blue Theme */
.hero-gradient {
    background: linear-gradient(135deg, #2B5BA4 0%, #3B82F6 100%) !important;
}

.hero-gradient::before {
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.08'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
}

.btn-merp {
    background: linear-gradient(135deg, #2B5BA4 0%, #3B82F6 100%) !important;
    border: none;
    color: white;
}

.btn-merp:hover {
    background: linear-gradient(135deg, #1E4580 0%, #2563EB 100%) !important;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(43, 91, 164, 0.4);
}

.btn-outline-primary {
    border-color: #2B5BA4;
    color: #2B5BA4;
}

.btn-outline-primary:hover {
    background: #2B5BA4;
    border-color: #2B5BA4;
    color: white;
}

.form-control:focus,
.form-select:focus {
    border-color: #2B5BA4;
    box-shadow: 0 0 0 0.2rem rgba(43, 91, 164, 0.25);
}
</style>
@endsection


