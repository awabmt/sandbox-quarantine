@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'إعدادات الحضور' : 'Attendance Settings')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb" class="mb-2">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('modules.hr.settings') }}" style="color: #00A89C;">{{ app()->getLocale() === 'ar' ? 'الإعدادات' : 'Settings' }}</a></li>
                    <li class="breadcrumb-item active">{{ app()->getLocale() === 'ar' ? 'إعدادات الحضور' : 'Attendance Settings' }}</li>
                </ol>
            </nav>
            <h2 style="color: #1e3a5f; font-weight: 800;">
                <i class="bi bi-clock me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'إعدادات الحضور والانصراف' : 'Attendance Settings' }}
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
                    <i class="bi bi-clock-history me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'أوقات العمل' : 'Working Hours' }}
                </h5>
                
                <form>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'وقت بداية العمل' : 'Work Start Time' }}</label>
                            <input type="time" class="form-control" value="08:00">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'وقت نهاية العمل' : 'Work End Time' }}</label>
                            <input type="time" class="form-control" value="17:00">
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'وقت بداية الاستراحة' : 'Break Start Time' }}</label>
                            <input type="time" class="form-control" value="12:00">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'وقت نهاية الاستراحة' : 'Break End Time' }}</label>
                            <input type="time" class="form-control" value="13:00">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'ساعات العمل اليومية' : 'Daily Working Hours' }}</label>
                        <input type="number" class="form-control" value="8" min="1" max="24" step="0.5">
                    </div>

                    <hr>

                    <h6 class="mb-3" style="color: #1e3a5f; font-weight: 800;">
                        {{ app()->getLocale() === 'ar' ? 'قواعد الحضور' : 'Attendance Rules' }}
                    </h6>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="allowLateCheckIn" checked>
                            <label class="form-check-label" for="allowLateCheckIn">
                                {{ app()->getLocale() === 'ar' ? 'السماح بالتأخير مع تسجيل مخالفة' : 'Allow late check-in with violation record' }}
                            </label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'حد التأخير المسموح (بالدقائق)' : 'Allowed Late Minutes' }}</label>
                        <input type="number" class="form-control" value="15" min="0">
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="allowEarlyCheckOut" checked>
                            <label class="form-check-label" for="allowEarlyCheckOut">
                                {{ app()->getLocale() === 'ar' ? 'السماح بالانصراف المبكر مع تسجيل مخالفة' : 'Allow early check-out with violation record' }}
                            </label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'حد الانصراف المبكر المسموح (بالدقائق)' : 'Allowed Early Check-out Minutes' }}</label>
                        <input type="number" class="form-control" value="30" min="0">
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
                        ? 'قم بتكوين أوقات العمل وقواعد الحضور والانصراف. هذه الإعدادات ستطبق على جميع الموظفين ما لم يتم تحديد إعدادات خاصة لموظف معين.' 
                        : 'Configure working hours and attendance rules. These settings will apply to all employees unless specific settings are set for a particular employee.' }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection


