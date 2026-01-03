@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'اختر شركتك' : 'Select Your Company')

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
        max-width: 500px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        position: relative;
        z-index: 1;
    }

    .search-icon {
        width: 100px;
        height: 100px;
        background: rgba(23, 162, 184, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 30px;
    }

    .search-icon i {
        font-size: 3rem;
        color: var(--merp-secondary);
    }

    .form-control-auth {
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 18px 24px;
        font-size: 1.1rem;
        transition: all 0.3s ease;
    }

    .form-control-auth:focus {
        border-color: var(--merp-secondary);
        box-shadow: 0 0 0 4px rgba(23, 162, 184, 0.1);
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
            
            <div class="search-icon">
                <i class="bi bi-building"></i>
            </div>
            
            <h4 class="fw-bold mb-2">
                {{ app()->getLocale() === 'ar' ? 'ابحث عن شركتك' : 'Find Your Company' }}
            </h4>
            <p class="text-muted">
                {{ app()->getLocale() === 'ar' ? 'أدخل اسم شركتك المسجل في MERP' : 'Enter your company name registered in MERP' }}
            </p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle me-2"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('tenant.search') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <div class="input-group">
                    <input type="text" name="company" 
                           class="form-control form-control-auth" 
                           value="{{ old('company') }}" 
                           placeholder="{{ app()->getLocale() === 'ar' ? 'اسم الشركة' : 'Company name' }}" 
                           required autofocus>
                    <span class="input-group-text bg-white px-4" style="font-size: 1.1rem; border: 2px solid #e5e7eb; border-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 0;">
                        .merp.sa
                    </span>
                </div>
                <small class="text-muted mt-2 d-block">
                    {{ app()->getLocale() === 'ar' ? 'مثال: my-company أو شركتي' : 'Example: my-company' }}
                </small>
            </div>

            <button type="submit" class="btn btn-merp w-100 py-3">
                <i class="bi bi-search me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'بحث' : 'Search' }}
            </button>
        </form>

        <div class="text-center mt-4">
            <p class="text-muted mb-2">
                {{ app()->getLocale() === 'ar' ? 'أو' : 'Or' }}
            </p>
            <p class="text-muted mb-0">
                {{ app()->getLocale() === 'ar' ? 'ليس لديك حساب؟' : "Don't have an account?" }}
                <a href="{{ route('register') }}" class="fw-bold" style="color: var(--merp-secondary);">
                    {{ app()->getLocale() === 'ar' ? 'سجل شركتك الآن' : 'Register your company' }}
                </a>
            </p>
        </div>
    </div>
</div>
@endsection





