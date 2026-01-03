@extends('layouts.app')

@section('title', 'نسيت كلمة المرور')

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
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        position: relative;
        z-index: 1;
    }

    .auth-logo {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--merp-primary);
        text-decoration: none;
    }

    .auth-logo span {
        color: var(--merp-gold);
    }

    .form-control-auth {
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 14px 18px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .form-control-auth:focus {
        border-color: var(--merp-accent);
        box-shadow: 0 0 0 4px rgba(233, 69, 96, 0.1);
    }

    .input-group-auth {
        position: relative;
    }

    .input-group-auth .form-control-auth {
        padding-right: 50px;
    }

    .input-group-auth .input-icon {
        position: absolute;
        right: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
    }

    [dir="ltr"] .input-group-auth .form-control-auth {
        padding-right: 18px;
        padding-left: 50px;
    }

    [dir="ltr"] .input-group-auth .input-icon {
        right: auto;
        left: 18px;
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
            <div class="my-4">
                <div class="feature-icon mx-auto" style="background: #fef3c7; color: #f59e0b;">
                    <i class="bi bi-key"></i>
                </div>
            </div>
            <h4 class="fw-bold mb-2">نسيت كلمة المرور؟</h4>
            <p class="text-muted">لا مشكلة! أدخل بريدك الإلكتروني وسنرسل لك رابط إعادة التعيين</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label class="form-label fw-medium">البريد الإلكتروني</label>
                <div class="input-group-auth">
                    <input type="email" name="email" 
                           class="form-control form-control-auth @error('email') is-invalid @enderror" 
                           value="{{ old('email') }}" 
                           placeholder="أدخل بريدك الإلكتروني" 
                           required autofocus>
                    <i class="bi bi-envelope input-icon"></i>
                </div>
                @error('email')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-merp w-100 py-3">
                <i class="bi bi-send me-2"></i>
                إرسال رابط إعادة التعيين
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('login') }}" class="text-muted">
                <i class="bi bi-arrow-right me-1"></i>
                العودة لتسجيل الدخول
            </a>
        </div>
    </div>
</div>
@endsection







