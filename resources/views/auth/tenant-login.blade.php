@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'تسجيل دخول الشركات' : 'Company Login')

@section('styles')
<style>
    .auth-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #17294B 0%, #1e3a5f 30%, #00A89C 70%, #3B82F6 100%);
        background-size: 400% 400%;
        animation: gradientShift 15s ease infinite;
        position: relative;
        overflow: hidden;
        padding: 40px 20px;
    }

    @keyframes gradientShift {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    /* Animated Background Orbs */
    .auth-container::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(0, 168, 156, 0.15) 0%, transparent 70%);
        animation: rotate 20s linear infinite;
    }

    .auth-container::after {
        content: '';
        position: absolute;
        bottom: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(59, 130, 246, 0.15) 0%, transparent 70%);
        animation: rotate 25s linear infinite reverse;
    }

    @keyframes rotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    /* Grid Pattern Overlay */
    .auth-grid-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: 
            linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
        background-size: 50px 50px;
        animation: gridMove 20s linear infinite;
        z-index: 0;
    }

    @keyframes gridMove {
        0% { transform: translate(0, 0); }
        100% { transform: translate(50px, 50px); }
    }

    .auth-card {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(20px);
        border-radius: 24px;
        padding: 40px 35px;
        width: 100%;
        max-width: 480px;
        margin-top: 60px;
        box-shadow: 
            0 25px 60px rgba(0, 0, 0, 0.2),
            0 0 0 1px rgba(255, 255, 255, 0.3) inset,
            0 0 100px rgba(0, 168, 156, 0.1);
        position: relative;
        z-index: 1;
        animation: slideUp 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid rgba(255, 255, 255, 0.5);
    }

    .auth-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #00A89C 0%, #3B82F6 100%);
        border-radius: 24px 24px 0 0;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .auth-logo-container {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        margin-bottom: 30px;
        transition: transform 0.3s ease;
    }

    .auth-logo-container:hover {
        transform: scale(1.05);
    }

    .auth-logo-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 
            0 8px 25px rgba(0, 168, 156, 0.3),
            0 0 0 3px rgba(255, 255, 255, 0.2) inset;
        position: relative;
        overflow: hidden;
    }

    .auth-logo-icon::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        animation: shine 3s infinite;
    }

    @keyframes shine {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .auth-logo-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 3px;
        padding: 8px;
        position: relative;
        z-index: 1;
    }

    .auth-logo-grid-item {
        width: 10px;
        height: 10px;
        background: white;
        border-radius: 3px;
        animation: gridPulse 2s ease-in-out infinite;
    }

    .auth-logo-grid-item:nth-child(1) { animation-delay: 0s; }
    .auth-logo-grid-item:nth-child(2) { animation-delay: 0.2s; }
    .auth-logo-grid-item:nth-child(3) { animation-delay: 0.4s; }
    .auth-logo-grid-item:nth-child(4) { animation-delay: 0.6s; }

    @keyframes gridPulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.7; transform: scale(0.9); }
    }

    .auth-logo-text {
        font-size: 2rem;
        font-weight: 900;
        background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        text-decoration: none;
        letter-spacing: 2px;
        position: relative;
    }

    .form-control-auth {
        border: 2px solid rgba(30, 58, 95, 0.12);
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 0.9rem;
        font-weight: 500;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: rgba(255, 255, 255, 0.9);
        color: #1e3a5f;
    }

    .form-control-auth::placeholder {
        color: #94a3b8;
        font-weight: 400;
    }

    .form-control-auth:focus {
        border-color: #00A89C;
        box-shadow: 
            0 0 0 4px rgba(0, 168, 156, 0.1),
            0 4px 12px rgba(0, 168, 156, 0.15);
        background: white;
        outline: none;
        transform: translateY(-1px);
    }

    .input-group-auth {
        position: relative;
    }

    .input-group-auth .form-control-auth {
        padding-right: 50px;
    }

    .input-group-auth .input-icon {
        position: absolute;
        right: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        z-index: 2;
    }

    .input-group-auth:focus-within .input-icon {
        color: #00A89C;
        transform: translateY(-50%) scale(1.1);
    }

    [dir="ltr"] .input-group-auth .form-control-auth {
        padding-right: 16px;
        padding-left: 50px;
    }

    [dir="ltr"] .input-group-auth .input-icon {
        right: auto;
        left: 16px;
    }

    .form-label {
        font-weight: 700;
        color: #1e3a5f;
        margin-bottom: 8px;
        font-size: 0.875rem;
        display: block;
    }

    .info-box {
        background: linear-gradient(135deg, rgba(0, 168, 156, 0.08) 0%, rgba(59, 130, 246, 0.08) 100%);
        border: 2px solid rgba(0, 168, 156, 0.2);
        border-radius: 16px;
        padding: 18px;
        margin-bottom: 25px;
        backdrop-filter: blur(10px);
    }

    .info-box i {
        color: #00A89C !important;
    }

    .form-check-input:checked {
        background-color: #00A89C;
        border-color: #00A89C;
        box-shadow: 0 0 0 3px rgba(0, 168, 156, 0.15);
    }

    .form-check-input:focus {
        border-color: #00A89C;
        box-shadow: 0 0 0 3px rgba(0, 168, 156, 0.15);
    }

    /* Modern Button Styles */
    .btn-merp {
        background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%) !important;
        border: none !important;
        color: white !important;
        border-radius: 50px !important;
        font-weight: 700;
        padding: 13px 32px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 15px rgba(0, 168, 156, 0.3);
        position: relative;
        overflow: hidden;
    }

    .btn-merp:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 168, 156, 0.4);
        color: white !important;
    }

    /* Section Title */
    .auth-title {
        color: #1e3a5f;
        font-size: 1.6rem;
        font-weight: 800;
        margin-bottom: 8px;
        background: linear-gradient(135deg, #1e3a5f 0%, #00A89C 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .auth-subtitle {
        color: #64748b;
        font-size: 0.9rem;
        font-weight: 500;
    }

    /* Link Styles */
    .auth-link {
        color: #00A89C;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s ease;
        position: relative;
    }

    .auth-link::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 0;
        height: 2px;
        background: linear-gradient(90deg, #00A89C, #3B82F6);
        transition: width 0.3s ease;
    }

    .auth-link:hover {
        color: #3B82F6;
    }

    .auth-link:hover::after {
        width: 100%;
    }

    /* Responsive Design */
    @media (max-width: 576px) {
        .auth-card {
            padding: 30px 25px;
            max-width: 100%;
            border-radius: 20px;
            margin-top: 30px;
        }

        .auth-logo-text {
            font-size: 1.6rem;
        }

        .auth-title {
            font-size: 1.3rem;
        }

        .auth-subtitle {
            font-size: 0.85rem;
        }

        .form-control-auth {
            padding: 11px 14px;
            padding-right: 45px;
            font-size: 0.875rem;
        }

        [dir="ltr"] .form-control-auth {
            padding-left: 45px;
        }

        .input-group-auth .input-icon {
            font-size: 1rem;
            right: 14px;
        }

        [dir="ltr"] .input-group-auth .input-icon {
            left: 14px;
        }
    }
</style>
@endsection

@section('content')
<div class="auth-container">
    <div class="auth-grid-overlay"></div>
    <div class="auth-card">
        <div class="text-center mb-5">
            <a href="{{ route('home') }}" style="text-decoration: none; display: inline-block;">
                @include('components.merp-logo', ['size' => 'large'])
            </a>

            <h4 class="auth-title mt-4 mb-2">
                {{ app()->getLocale() === 'ar' ? 'تسجيل دخول الشركات' : 'Company Login' }}
            </h4>
            <p class="auth-subtitle mb-0">
                {{ app()->getLocale() === 'ar' ? 'أدخل كود شركتك وبيانات الدخول' : 'Enter your company code and credentials' }}
            </p>
        </div>

        <!-- Info Box -->
        <div class="info-box">
            <div class="d-flex align-items-start gap-3">
                <i class="bi bi-info-circle fs-4"></i>
                <div style="flex: 1;">
                    <strong style="color: #1e3a5f; font-size: 0.95rem;">
                        {{ app()->getLocale() === 'ar' ? 'كود الشركة' : 'Company Code' }}
                    </strong>
                    <p class="small mb-0 mt-1" style="color: #475569; font-weight: 500; line-height: 1.6;">
                        {{ app()->getLocale() === 'ar' ? 'استلمت كود شركتك عند التسجيل (مثال: ABC-1234)' : 'You received your company code upon registration (e.g: ABC-1234)' }}
                    </p>
                </div>
            </div>
        </div>

        @if($errors->any())
            <div class="alert alert-danger mb-4" style="border-radius: 12px; border: 2px solid rgba(239, 68, 68, 0.2); background: rgba(239, 68, 68, 0.05);">
                <i class="bi bi-exclamation-circle me-2"></i>
                @foreach($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <form action="{{ route('tenant.login.post') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">
                    <i class="bi bi-building me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'كود الشركة' : 'Company Code' }}
                    <span class="text-danger">*</span>
                </label>
                <input type="text" name="company_code" 
                       class="form-control form-control-auth text-center @error('company_code') is-invalid @enderror" 
                       value="{{ old('company_code') }}" 
                       placeholder="{{ app()->getLocale() === 'ar' ? 'ABC-1234' : 'ABC-1234' }}"
                       style="font-size: 1.1rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; padding-right: 16px;"
                       required autofocus>
                @error('company_code')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">
                    {{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني' : 'Email' }}
                    <span class="text-danger">*</span>
                </label>
                <div class="input-group-auth">
                    <input type="email" name="email" 
                           class="form-control form-control-auth @error('email') is-invalid @enderror" 
                           value="{{ old('email') }}" 
                           placeholder="{{ app()->getLocale() === 'ar' ? 'أدخل بريدك الإلكتروني' : 'Enter your email' }}" 
                           required>
                    <i class="bi bi-envelope input-icon"></i>
                </div>
                @error('email')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center">
                    <label class="form-label mb-0">
                        {{ app()->getLocale() === 'ar' ? 'كلمة المرور' : 'Password' }}
                        <span class="text-danger">*</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="auth-link" style="font-size: 0.9rem;">
                        {{ app()->getLocale() === 'ar' ? 'نسيت كلمة المرور؟' : 'Forgot password?' }}
                    </a>
                </div>
                <div class="input-group-auth mt-2">
                    <input type="password" name="password" 
                           class="form-control form-control-auth @error('password') is-invalid @enderror" 
                           placeholder="{{ app()->getLocale() === 'ar' ? 'أدخل كلمة المرور' : 'Enter your password' }}" 
                           required>
                    <i class="bi bi-lock input-icon"></i>
                </div>
                @error('password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <div class="form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label" for="remember" style="font-weight: 500; color: #475569; font-size: 0.875rem;">
                        {{ app()->getLocale() === 'ar' ? 'تذكرني' : 'Remember me' }}
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-merp w-100">
                <span>{{ app()->getLocale() === 'ar' ? 'تسجيل الدخول' : 'Login' }}</span>
                <i class="bi bi-box-arrow-in-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }} ms-2"></i>
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('tenant.simple-login') }}" style="color: #94a3b8; font-weight: 600; font-size: 0.9rem; text-decoration: none; transition: color 0.3s ease;">
                <i class="bi bi-question-circle me-1"></i>
                {{ app()->getLocale() === 'ar' ? 'نسيت كود الشركة؟ سجل دخول بالبريد فقط' : 'Forgot company code? Login with email only' }}
            </a>
        </div>

        <hr class="my-4" style="border-color: rgba(30, 58, 95, 0.1);">

        <div class="text-center">
            <p class="mb-0" style="font-weight: 500; font-size: 0.9rem; color: #64748b;">
                {{ app()->getLocale() === 'ar' ? 'ليس لديك حساب؟' : "Don't have an account?" }}
                <a href="{{ route('register') }}" class="auth-link">
                    {{ app()->getLocale() === 'ar' ? 'سجل شركتك الآن' : 'Register your company' }}
                </a>
            </p>
        </div>
    </div>
</div>
@endsection
