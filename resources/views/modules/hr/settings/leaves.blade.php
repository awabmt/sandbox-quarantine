@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'إعدادات الإجازات' : 'Leave Settings')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb" class="mb-2">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('modules.hr.settings') }}" style="color: #00A89C;">{{ app()->getLocale() === 'ar' ? 'الإعدادات' : 'Settings' }}</a></li>
                    <li class="breadcrumb-item active">{{ app()->getLocale() === 'ar' ? 'إعدادات الإجازات' : 'Leave Settings' }}</li>
                </ol>
            </nav>
            <h2 style="color: #1e3a5f; font-weight: 800;">
                <i class="bi bi-calendar-event me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'إعدادات الإجازات' : 'Leave Settings' }}
            </h2>
        </div>
        <a href="{{ route('modules.hr.settings') }}" class="btn btn-merp-outline">
            <i class="bi bi-arrow-left me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'رجوع' : 'Back' }}
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card-merp-modern">
                <h5 class="mb-4" style="color: #1e3a5f; font-weight: 800;">
                    <i class="bi bi-calendar-check me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'أنواع الإجازات والحدود' : 'Leave Types & Limits' }}
                </h5>
                
                <form>
                    <div class="mb-4">
                        <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'الإجازة السنوية (بالأيام)' : 'Annual Leave (Days)' }}</label>
                        <input type="number" class="form-control" value="30" min="0">
                        <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'عدد أيام الإجازة السنوية الممنوحة سنوياً' : 'Number of annual leave days granted per year' }}</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'الإجازة المرضية (بالأيام)' : 'Sick Leave (Days)' }}</label>
                        <input type="number" class="form-control" value="10" min="0">
                        <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'عدد أيام الإجازة المرضية الممنوحة سنوياً' : 'Number of sick leave days granted per year' }}</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'الإجازة الطارئة (بالأيام)' : 'Emergency Leave (Days)' }}</label>
                        <input type="number" class="form-control" value="5" min="0">
                        <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'عدد أيام الإجازة الطارئة الممنوحة سنوياً' : 'Number of emergency leave days granted per year' }}</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'الإجازة بدون راتب (بالأيام)' : 'Unpaid Leave (Days)' }}</label>
                        <input type="number" class="form-control" value="5" min="0">
                        <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'عدد أيام الإجازة بدون راتب المسموحة سنوياً' : 'Number of unpaid leave days allowed per year' }}</small>
                    </div>

                    <hr>

                    <h6 class="mb-3" style="color: #1e3a5f; font-weight: 800;">
                        {{ app()->getLocale() === 'ar' ? 'قواعد الإجازات' : 'Leave Rules' }}
                    </h6>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="allowHalfDay" checked>
                            <label class="form-check-label" for="allowHalfDay">
                                {{ app()->getLocale() === 'ar' ? 'السماح بالإجازة نصف يومية' : 'Allow half-day leave' }}
                            </label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="allowCarryForward" checked>
                            <label class="form-check-label" for="allowCarryForward">
                                {{ app()->getLocale() === 'ar' ? 'السماح بترحيل رصيد الإجازات' : 'Allow leave balance carry forward' }}
                            </label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'الحد الأقصى للترحيل (بالأيام)' : 'Maximum Carry Forward (Days)' }}</label>
                        <input type="number" class="form-control" value="10" min="0">
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="requireApproval" checked>
                            <label class="form-check-label" for="requireApproval">
                                {{ app()->getLocale() === 'ar' ? 'يتطلب موافقة المدير' : 'Require manager approval' }}
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-merp">
                        <i class="bi bi-check-circle me-2"></i>
                        {{ app()->getLocale() === 'ar' ? 'حفظ الإعدادات' : 'Save Settings' }}
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-merp-modern">
                <h6 class="mb-3" style="color: #1e3a5f; font-weight: 800;">
                    <i class="bi bi-info-circle me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'معلومات' : 'Information' }}
                </h6>
                <p class="text-muted small mb-0">
                    {{ app()->getLocale() === 'ar' 
                        ? 'قم بتكوين أنواع الإجازات والحدود المسموحة. يمكنك أيضاً تعيين قواعد خاصة للإجازات مثل السماح بالإجازات نصف اليومية أو ترحيل الرصيد.' 
                        : 'Configure leave types and allowed limits. You can also set specific rules for leaves such as allowing half-day leaves or balance carry forward.' }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection


