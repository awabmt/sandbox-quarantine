@extends('layouts.dashboard')

@section('title', 'صلاحيات المستخدم')
@section('page-title', 'صلاحيات المستخدم')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <!-- User Info Card -->
        <div class="card border-0 mb-4" style="border-radius: 20px;">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="user-avatar" style="width: 60px; height: 60px; font-size: 1.5rem;">
                        {{ $user->initials }}
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                        <p class="text-muted mb-0">{{ $user->email }}</p>
                        <span class="badge bg-primary mt-1">{{ $user->role === 'admin' ? 'مدير' : 'مستخدم' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Permissions Card -->
        <form action="{{ route('users.permissions.update', $user) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="card border-0" style="border-radius: 20px;">
                <div class="card-header bg-transparent border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-shield-check me-2"></i>
                        البرامج والصلاحيات
                    </h5>
                    <p class="text-muted small mb-0 mt-2">حدد البرامج المسموح بها والصلاحيات لكل برنامج</p>
                </div>
                <div class="card-body p-4">
                    @if($availablePackages->isEmpty())
                        <div class="text-center py-5">
                            <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                            <p class="text-muted mt-3">لا توجد باقات مفعلة حالياً</p>
                        </div>
                    @else
                        <div class="row g-4">
                            @foreach($availablePackages as $package)
                                @php
                                    $userModule = $user->modules->where('package_id', $package->id)->first();
                                    $hasAccess = (bool) $userModule;
                                    $permissions = $userModule?->permissions ?? [];
                                @endphp
                                
                                <div class="col-12">
                                    <div class="card border" style="border-radius: 16px;">
                                        <div class="card-body p-4">
                                            <div class="row align-items-center">
                                                <!-- Module Info -->
                                                <div class="col-md-4">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input module-toggle" type="checkbox" 
                                                               id="module_{{ $package->id }}" 
                                                               name="modules[{{ $package->id }}][active]"
                                                               value="1"
                                                               {{ $hasAccess ? 'checked' : '' }}
                                                               onchange="togglePermissions(this, '{{ $package->id }}')">
                                                        <label class="form-check-label d-flex align-items-center gap-3" for="module_{{ $package->id }}">
                                                            <div style="width: 50px; height: 50px; background: {{ $package->color }}; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                                                <i class="bi {{ $package->icon }} text-white fs-4"></i>
                                                            </div>
                                                            <div>
                                                                <h6 class="fw-bold mb-0">{{ $package->name }}</h6>
                                                                <small class="text-muted">{{ $package->code }}</small>
                                                            </div>
                                                        </label>
                                                    </div>
                                                </div>
                                                
                                                <!-- Permissions -->
                                                <div class="col-md-8">
                                                    <div class="permissions-box" id="permissions_{{ $package->id }}" style="{{ $hasAccess ? '' : 'display: none;' }}">
                                                        <div class="row g-2">
                                                            @foreach(['read' => 'عرض', 'create' => 'إضافة', 'update' => 'تعديل', 'delete' => 'حذف'] as $perm => $label)
                                                                <div class="col-6 col-md-3">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="checkbox" 
                                                                               id="perm_{{ $package->id }}_{{ $perm }}"
                                                                               name="modules[{{ $package->id }}][permissions][]"
                                                                               value="{{ $perm }}"
                                                                               {{ in_array($perm, $permissions) ? 'checked' : '' }}>
                                                                        <label class="form-check-label" for="perm_{{ $package->id }}_{{ $perm }}">
                                                                            <i class="bi bi-{{ $perm === 'read' ? 'eye' : ($perm === 'create' ? 'plus-circle' : ($perm === 'update' ? 'pencil' : 'trash')) }} me-1"></i>
                                                                            {{ $label }}
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-merp">
                                <i class="bi bi-check-lg me-2"></i>
                                حفظ الصلاحيات
                            </button>
                            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">إلغاء</a>
                        </div>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function togglePermissions(checkbox, packageId) {
    const permissionsBox = document.getElementById('permissions_' + packageId);
    if (checkbox.checked) {
        permissionsBox.style.display = 'block';
    } else {
        permissionsBox.style.display = 'none';
    }
}
</script>
@endsection







