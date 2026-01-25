@extends('layouts.app')

@section('title', 'إنشاء حساب جديد')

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
        max-width: 450px;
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
        padding-right: 50px;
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

    [dir="ltr"] .form-control-auth {
        padding-right: 16px;
        padding-left: 50px;
    }

    .input-group-auth {
        position: relative;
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

    .password-strength {
        height: 4px;
        background: rgba(30, 58, 95, 0.08);
        border-radius: 2px;
        margin-top: 8px;
        overflow: hidden;
        position: relative;
    }

    .password-strength-bar {
        height: 100%;
        transition: width 0.4s cubic-bezier(0.4, 0, 0.2, 1), background 0.4s ease;
        border-radius: 2px;
        position: relative;
    }

    .password-strength-bar::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        animation: shimmer 2s infinite;
    }

    @keyframes shimmer {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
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
        font-size: 1.5rem;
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

    /* Error States */
    .form-control-auth.is-invalid {
        border-color: #ef4444;
        box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
    }

    .form-control-auth.is-invalid:focus {
        border-color: #ef4444;
        box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.15);
    }

    /* Loading State */
    .btn-merp:disabled {
        opacity: 0.7;
        cursor: not-allowed;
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
            <h5 class="auth-title mt-4 mb-2">{{ app()->getLocale() === 'ar' ? 'إنشاء حساب جديد' : 'Create New Account' }}</h5>
            <p class="auth-subtitle mb-0">{{ app()->getLocale() === 'ar' ? 'ابدأ رحلتك مع MERP اليوم' : 'Start your journey with MERP today' }}</p>
        </div>

        <form action="{{ route('register') }}" method="POST">
            @csrf
            
            @if ($errors->any())
                <div class="alert alert-danger mb-4" style="border-radius: 12px; border-left: 4px solid #ef4444; background: rgba(239, 68, 68, 0.1); padding: 16px;">
                    <div class="d-flex align-items-start">
                        <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size: 1.5rem; margin-left: 12px;"></i>
                        <div>
                            <h6 class="mb-2" style="color: #dc2626; font-weight: 700;">{{ app()->getLocale() === 'ar' ? 'يرجى تصحيح الأخطاء التالية:' : 'Please fix the following errors:' }}</h6>
                            <ul class="mb-0" style="padding-right: 20px; color: #991b1b;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif
            
            <div class="mb-3">
                <label class="form-label">{{ app()->getLocale() === 'ar' ? 'اسم الشركة / المؤسسة' : 'Company Name' }}</label>
                <div class="input-group-auth">
                    <input type="text" name="company_name" 
                           class="form-control form-control-auth @error('company_name') is-invalid @enderror" 
                           value="{{ old('company_name') }}" 
                           placeholder="{{ app()->getLocale() === 'ar' ? 'أدخل اسم شركتك' : 'Enter company name' }}" 
                           required>
                    <i class="bi bi-building input-icon"></i>
                </div>
                @error('company_name')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الاسم الكامل' : 'Full Name' }}</label>
                <div class="input-group-auth">
                    <input type="text" name="name" 
                           class="form-control form-control-auth @error('name') is-invalid @enderror" 
                           value="{{ old('name') }}" 
                           placeholder="{{ app()->getLocale() === 'ar' ? 'أدخل اسمك الكامل' : 'Enter your full name' }}" 
                           required>
                    <i class="bi bi-person input-icon"></i>
                </div>
                @error('name')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني' : 'Email' }}</label>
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
                <label class="form-label">{{ app()->getLocale() === 'ar' ? 'رقم الهاتف (اختياري)' : 'Phone (Optional)' }}</label>
                <div class="input-group-auth">
                    <input type="tel" name="phone" 
                           class="form-control form-control-auth" 
                           value="{{ old('phone') }}" 
                           placeholder="+966 5X XXX XXXX">
                    <i class="bi bi-phone input-icon"></i>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">{{ app()->getLocale() === 'ar' ? 'كلمة المرور' : 'Password' }}</label>
                <div class="input-group-auth">
                    <input type="password" name="password" id="password"
                           class="form-control form-control-auth @error('password') is-invalid @enderror" 
                           placeholder="{{ app()->getLocale() === 'ar' ? '12 حرف على الأقل' : 'At least 12 characters' }}" 
                           required minlength="12">
                    <i class="bi bi-lock input-icon"></i>
                </div>
                <div class="password-strength">
                    <div class="password-strength-bar" id="passwordStrength"></div>
                </div>
                @error('password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">{{ app()->getLocale() === 'ar' ? 'تأكيد كلمة المرور' : 'Confirm Password' }}</label>
                <div class="input-group-auth">
                    <input type="password" name="password_confirmation" 
                           class="form-control form-control-auth" 
                           placeholder="{{ app()->getLocale() === 'ar' ? 'أعد إدخال كلمة المرور' : 'Re-enter password' }}" 
                           required>
                    <i class="bi bi-lock-fill input-icon"></i>
                </div>
            </div>

            <div class="mb-4">
                <div class="form-check">
                    <input type="checkbox" name="terms" class="form-check-input @error('terms') is-invalid @enderror" id="terms" required>
                    <label class="form-check-label" for="terms" style="font-weight: 500; color: #475569; font-size: 0.875rem; line-height: 1.5;">
                        {{ app()->getLocale() === 'ar' ? 'أوافق على' : 'I agree to' }} 
                        <a href="#" class="auth-link">{{ app()->getLocale() === 'ar' ? 'الشروط والأحكام' : 'Terms' }}</a> 
                        {{ app()->getLocale() === 'ar' ? 'و' : 'and' }} 
                        <a href="#" class="auth-link">{{ app()->getLocale() === 'ar' ? 'سياسة الخصوصية' : 'Privacy Policy' }}</a>
                    </label>
                </div>
                @error('terms')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-merp w-100">
                <span>{{ app()->getLocale() === 'ar' ? 'إنشاء الحساب' : 'Create Account' }}</span>
                <i class="bi bi-rocket-takeoff ms-2"></i>
            </button>
        </form>

        <div class="text-center mt-4 pt-3" style="border-top: 1px solid rgba(30, 58, 95, 0.1);">
            <p class="mb-0" style="font-weight: 500; font-size: 0.9rem; color: #64748b;">
                {{ app()->getLocale() === 'ar' ? 'لديك حساب بالفعل؟' : 'Already have an account?' }}
                <a href="{{ route('login') }}" class="auth-link">{{ app()->getLocale() === 'ar' ? 'سجل دخولك' : 'Sign In' }}</a>
            </p>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('password').addEventListener('input', function() {
        const password = this.value;
        const strengthBar = document.getElementById('passwordStrength');
        let strength = 0;
        
        if (password.length >= 12) strength += 25;
        if (password.match(/[A-Z]/)) strength += 25;
        if (password.match(/[0-9]/)) strength += 25;
        if (password.match(/[^A-Za-z0-9]/)) strength += 25;
        
        strengthBar.style.width = strength + '%';
        
        if (strength <= 25) {
            strengthBar.style.background = '#ef4444';
        } else if (strength <= 50) {
            strengthBar.style.background = '#f59e0b';
        } else if (strength <= 75) {
            strengthBar.style.background = '#3b82f6';
        } else {
            strengthBar.style.background = '#10b981';
        }
    });
</script>
@endsection







