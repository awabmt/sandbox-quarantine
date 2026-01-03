@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'تسجيل الدخول' : 'Login')

@section('styles')
<style>
    .auth-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--merp-gradient);
        position: relative;
        overflow: hidden;
    }

    .auth-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }

    .auth-card {
        background: white;
        border-radius: 24px;
        padding: 50px;
        width: 100%;
        max-width: 450px;
        margin-top: 60px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        position: relative;
        z-index: 1;
    }

    .form-control-auth {
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 14px 18px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .form-control-auth:focus {
        border-color: var(--merp-secondary);
        box-shadow: 0 0 0 4px rgba(23, 162, 184, 0.1);
    }

    .input-group-auth {
        position: relative;
    }

    .input-group-auth .form-control-auth {
        padding-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 50px;
    }

    .input-group-auth .input-icon {
        position: absolute;
        {{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        z-index: 10;
    }

    .btn-merp {
        background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%) !important;
        border: none !important;
        color: white !important;
        border-radius: 50px !important;
        font-weight: 700;
        padding: 13px 32px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 15px rgba(0, 168, 156, 0.3);
    }

    .btn-merp:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 168, 156, 0.4);
        color: white !important;
    }

    @media (max-width: 576px) {
        .auth-card {
            padding: 30px 25px;
            max-width: 100%;
            border-radius: 20px;
            margin-top: 30px;
        }
    }
</style>
@endsection

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <div class="text-center mb-4">
            <a href="{{ route('home') }}" style="text-decoration: none; display: inline-block; margin-bottom: 20px;">
                @include('components.merp-logo', ['size' => 'large'])
            </a>

            <h4 class="fw-bold mt-3 mb-2">
                {{ app()->getLocale() === 'ar' ? 'تسجيل الدخول' : 'Login' }}
            </h4>
            <p class="text-muted">
                {{ app()->getLocale() === 'ar' ? 'سنعرض لك كود شركتك بعد تسجيل الدخول' : 'We will show you your company code after login' }}
            </p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle me-2"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('tenant.simple-login.post') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="form-label fw-medium">
                    {{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني' : 'Email' }}
                </label>
                <div class="input-group-auth">
                    <input type="email" name="email" 
                           class="form-control form-control-auth @error('email') is-invalid @enderror" 
                           value="{{ old('email') }}" 
                           placeholder="{{ app()->getLocale() === 'ar' ? 'أدخل بريدك الإلكتروني' : 'Enter your email' }}" 
                           required autofocus>
                    <i class="bi bi-envelope input-icon"></i>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-medium">
                    {{ app()->getLocale() === 'ar' ? 'كلمة المرور' : 'Password' }}
                </label>
                <div class="input-group-auth">
                    <input type="password" name="password" 
                           class="form-control form-control-auth" 
                           placeholder="{{ app()->getLocale() === 'ar' ? 'أدخل كلمة المرور' : 'Enter your password' }}" 
                           required>
                    <i class="bi bi-lock input-icon"></i>
                </div>
            </div>

            <div class="mb-4">
                <div class="form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label" for="remember">
                        {{ app()->getLocale() === 'ar' ? 'تذكرني' : 'Remember me' }}
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-merp w-100 py-3">
                <i class="bi bi-box-arrow-in-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }} me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'تسجيل الدخول' : 'Login' }}
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('tenant.login') }}" class="text-muted small">
                <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }} me-1"></i>
                {{ app()->getLocale() === 'ar' ? 'لديك كود الشركة؟ سجل دخول عادي' : 'Have company code? Normal login' }}
            </a>
        </div>
    </div>
</div>
@endsection





