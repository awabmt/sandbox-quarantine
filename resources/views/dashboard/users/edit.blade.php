@extends('layouts.dashboard')

@section('title', 'تعديل مستخدم')
@section('page-title', 'تعديل المستخدم')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <!-- Edit User Info -->
        <div class="card border-0 mb-4" style="border-radius: 20px;">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">معلومات المستخدم</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('users.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">الاسم الكامل <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-medium">البريد الإلكتروني</label>
                            <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                            <small class="text-muted">لا يمكن تغيير البريد الإلكتروني</small>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-medium">رقم الهاتف</label>
                            <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                                   value="{{ old('phone', $user->phone) }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-medium">المسمى الوظيفي</label>
                            <input type="text" name="job_title" class="form-control @error('job_title') is-invalid @enderror" 
                                   value="{{ old('job_title', $user->job_title) }}">
                            @error('job_title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-medium">الصلاحية <span class="text-danger">*</span></label>
                            <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                                <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>مستخدم عادي</option>
                                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>مدير</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-medium">الحالة</label>
                            <div class="form-check form-switch mt-2">
                                <input type="checkbox" name="is_active" value="1" class="form-check-input" 
                                       id="is_active" {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">نشط</label>
                            </div>
                        </div>
                        
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-merp">
                                <i class="bi bi-check-lg me-2"></i>
                                حفظ التغييرات
                            </button>
                            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary me-2">إلغاء</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Reset Password -->
        <div class="card border-0" style="border-radius: 20px;">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">إعادة تعيين كلمة المرور</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('users.reset-password', $user) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">كلمة المرور الجديدة</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                                   required minlength="12">
                            <small class="text-muted">12 حرف على الأقل</small>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-medium">تأكيد كلمة المرور</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                        
                        <div class="col-12">
                            <button type="submit" class="btn btn-merp-outline">
                                <i class="bi bi-key me-2"></i>
                                إعادة تعيين كلمة المرور
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection









