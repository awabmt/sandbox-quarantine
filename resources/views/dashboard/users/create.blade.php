@extends('layouts.dashboard')

@section('title', 'إضافة مستخدم')
@section('page-title', 'إضافة مستخدم جديد')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0" style="border-radius: 20px;">
            <div class="card-body p-5">
                <form action="{{ route('users.store') }}" method="POST">
                    @csrf
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">الاسم الكامل <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-medium">البريد الإلكتروني <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-medium">رقم الهاتف</label>
                            <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                                   value="{{ old('phone') }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-medium">المسمى الوظيفي</label>
                            <input type="text" name="job_title" class="form-control @error('job_title') is-invalid @enderror" 
                                   value="{{ old('job_title') }}">
                            @error('job_title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-medium">الصلاحية <span class="text-danger">*</span></label>
                            <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                                <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>مستخدم عادي</option>
                                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>مدير</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">المدير يمكنه إدارة المستخدمين والاشتراكات</small>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label fw-medium">البرامج المسموح بها</label>
                            <div class="card border">
                                <div class="card-body">
                                    @if($availablePackages->isEmpty())
                                        <p class="text-muted mb-0">
                                            <i class="bi bi-info-circle me-2"></i>
                                            لا توجد باقات مفعلة حالياً
                                        </p>
                                    @else
                                        <div class="row g-3">
                                            @foreach($availablePackages as $package)
                                                <div class="col-md-6">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="modules[]" 
                                                               value="{{ $package->id }}" id="module_{{ $package->id }}"
                                                               {{ is_array(old('modules')) && in_array($package->id, old('modules')) ? 'checked' : '' }}>
                                                        <label class="form-check-label d-flex align-items-center gap-2" for="module_{{ $package->id }}">
                                                            <div style="width: 30px; height: 30px; background: {{ $package->color }}; border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                                                                <i class="bi {{ $package->icon }} text-white"></i>
                                                            </div>
                                                            <span class="fw-medium">{{ $package->name }}</span>
                                                        </label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <small class="text-muted mt-2 d-block">
                                            <i class="bi bi-info-circle me-1"></i>
                                            اختر البرامج التي يمكن للمستخدم الوصول إليها
                                        </small>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <hr class="my-3">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-medium">كلمة المرور <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                                   required minlength="12">
                            <small class="text-muted">12 حرف على الأقل</small>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-medium">تأكيد كلمة المرور <span class="text-danger">*</span></label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                        
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-merp">
                                <i class="bi bi-person-plus me-2"></i>
                                إضافة المستخدم
                            </button>
                            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary me-2">إلغاء</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection



