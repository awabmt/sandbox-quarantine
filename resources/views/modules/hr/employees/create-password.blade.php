@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'إنشاء كلمة مرور للموظف' : 'Create Employee Password')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-key me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'إنشاء كلمة مرور للموظف' : 'Create Employee Password' }}
        </h2>
        <a href="{{ route('modules.hr.employees') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'رجوع' : 'Back' }}
        </a>
    </div>

    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card-merp-modern">
                <div class="card-body">
                    <div class="alert alert-info border-0 mb-4">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>{{ app()->getLocale() === 'ar' ? 'معلومات:' : 'Info:' }}</strong>
                        {{ app()->getLocale() === 'ar' 
                            ? 'سيتم إنشاء حساب للموظف يمكنه من خلاله تسجيل الدخول بكود الشركة والإيميل وكلمة المرور. يمكن للموظف بعد تسجيل الدخول رفع جميع الطلبات في النظام.' 
                            : 'An account will be created for the employee to login with company code, email, and password. After login, the employee can submit all requests in the system.' }}
                    </div>

                    <div class="mb-4 p-3 bg-light rounded">
                        <h6 class="fw-bold mb-3">{{ app()->getLocale() === 'ar' ? 'معلومات الموظف' : 'Employee Information' }}</h6>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <strong>{{ app()->getLocale() === 'ar' ? 'الاسم:' : 'Name:' }}</strong>
                                <span class="ms-2">{{ $employee->full_name }}</span>
                            </div>
                            <div class="col-md-6 mb-2">
                                <strong>{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني:' : 'Email:' }}</strong>
                                <span class="ms-2">{{ $employee->email }}</span>
                            </div>
                            <div class="col-md-6 mb-2">
                                <strong>{{ app()->getLocale() === 'ar' ? 'رقم الموظف:' : 'Employee Number:' }}</strong>
                                <span class="ms-2"><code>{{ $employee->employee_number }}</code></span>
                            </div>
                            <div class="col-md-6 mb-2">
                                <strong>{{ app()->getLocale() === 'ar' ? 'كود الشركة:' : 'Company Code:' }}</strong>
                                <span class="ms-2"><code>{{ app('tenant')->company_code }}</code></span>
                            </div>
                        </div>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 12px; box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3); border: none; background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <strong>{{ app()->getLocale() === 'ar' ? 'خطأ!' : 'Error!' }}</strong>
                            <p class="mb-0 mt-1">{{ session('error') }}</p>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('modules.hr.employees.store-password', $employee->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'كلمة المرور' : 'Password' }} <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required minlength="8">
                            <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'يجب أن تكون 8 أحرف على الأقل' : 'Must be at least 8 characters' }}</small>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">{{ app()->getLocale() === 'ar' ? 'تأكيد كلمة المرور' : 'Confirm Password' }} <span class="text-danger">*</span></label>
                            <input type="password" name="password_confirmation" class="form-control" required minlength="8">
                        </div>

                        <div class="alert alert-warning border-0">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>{{ app()->getLocale() === 'ar' ? 'ملاحظة:' : 'Note:' }}</strong>
                            {{ app()->getLocale() === 'ar' 
                                ? 'سيتمكن الموظف من تسجيل الدخول باستخدام: كود الشركة (' . app('tenant')->company_code . ') + البريد الإلكتروني + كلمة المرور' 
                                : 'Employee can login using: Company Code (' . app('tenant')->company_code . ') + Email + Password' }}
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none; font-weight: 600; padding: 12px 24px; border-radius: 8px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3); transition: all 0.3s;">
                                <i class="bi bi-check-circle me-2"></i>
                                {{ app()->getLocale() === 'ar' ? 'إنشاء كلمة المرور' : 'Create Password' }}
                            </button>
                            <a href="{{ route('modules.hr.employees') }}" class="btn" style="background: #6b7280; color: white; border: none; font-weight: 600; padding: 12px 24px; border-radius: 8px;">
                                {{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

