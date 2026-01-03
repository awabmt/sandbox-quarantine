@extends('layouts.dashboard')

@section('title', app()->getLocale() === 'ar' ? 'الملف الشخصي' : 'Profile')

@push('styles')
<style>
    .card-body {
        max-height: 600px;
        overflow-y: auto;
    }
    
    .card-body::-webkit-scrollbar {
        width: 6px;
    }
    
    .card-body::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    .card-body::-webkit-scrollbar-thumb {
        background: #17a2b8;
        border-radius: 10px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">
        <i class="bi bi-person"></i>
        {{ app()->getLocale() === 'ar' ? 'الملف الشخصي' : 'Profile' }}
    </h1>

    <div class="row">
        <div class="col-lg-4">
            <!-- User Card -->
            <div class="card shadow mb-4">
                <div class="card-body text-center">
                    <div class="avatar-xl mx-auto mb-3" style="width: 120px; height: 120px; background: linear-gradient(135deg, #17a2b8, #3d5a9e); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; font-weight: 800;">
                        {{ $user->initials }}
                    </div>
                    <h4>{{ $user->name }}</h4>
                    <p class="text-muted">{{ $user->email }}</p>
                    <span class="badge bg-primary">{{ ucfirst($user->role) }}</span>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <!-- Profile Information -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold" style="color: #17a2b8;">
                        {{ app()->getLocale() === 'ar' ? 'معلومات الحساب' : 'Account Information' }}
                    </h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الاسم' : 'Name' }}</label>
                                <input type="text" class="form-control" name="name" value="{{ $user->name }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني' : 'Email' }}</label>
                                <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                                <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني لا يمكن تعديله' : 'Email cannot be changed' }}</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الهاتف' : 'Phone' }}</label>
                                <input type="text" class="form-control" name="phone" value="{{ $user->phone }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ app()->getLocale() === 'ar' ? 'المسمى الوظيفي' : 'Job Title' }}</label>
                                <input type="text" class="form-control" name="job_title" value="{{ $user->job_title }}">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i>
                            {{ app()->getLocale() === 'ar' ? 'حفظ التغييرات' : 'Save Changes' }}
                        </button>
                    </form>
                </div>
            </div>

            <!-- Change Password -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold" style="color: #17a2b8;">
                        {{ app()->getLocale() === 'ar' ? 'تغيير كلمة المرور' : 'Change Password' }}
                    </h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('profile.password') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'كلمة المرور الحالية' : 'Current Password' }}</label>
                            <input type="password" class="form-control" name="current_password" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'كلمة المرور الجديدة' : 'New Password' }}</label>
                            <input type="password" class="form-control" name="password" required minlength="12">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'تأكيد كلمة المرور' : 'Confirm Password' }}</label>
                            <input type="password" class="form-control" name="password_confirmation" required>
                        </div>

                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-shield-lock"></i>
                            {{ app()->getLocale() === 'ar' ? 'تغيير كلمة المرور' : 'Change Password' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
