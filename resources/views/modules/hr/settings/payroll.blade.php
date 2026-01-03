@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'إعدادات الرواتب' : 'Payroll Settings')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb" class="mb-2">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('modules.hr.settings') }}" style="color: #00A89C;">{{ app()->getLocale() === 'ar' ? 'الإعدادات' : 'Settings' }}</a></li>
                    <li class="breadcrumb-item active">{{ app()->getLocale() === 'ar' ? 'إعدادات الرواتب' : 'Payroll Settings' }}</li>
                </ol>
            </nav>
            <h2 style="color: #1e3a5f; font-weight: 800;">
                <i class="bi bi-cash-stack me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'إعدادات الرواتب' : 'Payroll Settings' }}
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
                    <i class="bi bi-calculator me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'قواعد حساب الرواتب' : 'Payroll Calculation Rules' }}
                </h5>
                
                <form>
                    <div class="mb-4">
                        <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'نوع الحساب' : 'Calculation Type' }}</label>
                        <select class="form-select">
                            <option value="monthly" selected>{{ app()->getLocale() === 'ar' ? 'شهري' : 'Monthly' }}</option>
                            <option value="daily">{{ app()->getLocale() === 'ar' ? 'يومي' : 'Daily' }}</option>
                            <option value="hourly">{{ app()->getLocale() === 'ar' ? 'ساعي' : 'Hourly' }}</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'عدد أيام العمل في الشهر' : 'Working Days per Month' }}</label>
                        <input type="number" class="form-control" value="30" min="1" max="31">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'عدد ساعات العمل في اليوم' : 'Working Hours per Day' }}</label>
                        <input type="number" class="form-control" value="8" min="1" max="24" step="0.5">
                    </div>

                    <hr>

                    <h6 class="mb-3" style="color: #1e3a5f; font-weight: 800;">
                        {{ app()->getLocale() === 'ar' ? 'البدلات الافتراضية' : 'Default Allowances' }}
                    </h6>

                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'بدل النقل (ريال)' : 'Transport Allowance (SAR)' }}</label>
                        <input type="number" class="form-control" value="500" min="0" step="0.01">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'بدل السكن (ريال)' : 'Housing Allowance (SAR)' }}</label>
                        <input type="number" class="form-control" value="1000" min="0" step="0.01">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'بدل الغذاء (ريال)' : 'Food Allowance (SAR)' }}</label>
                        <input type="number" class="form-control" value="300" min="0" step="0.01">
                    </div>

                    <hr>

                    <h6 class="mb-3" style="color: #1e3a5f; font-weight: 800;">
                        {{ app()->getLocale() === 'ar' ? 'قواعد الخصومات' : 'Deduction Rules' }}
                    </h6>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="deductAbsence" checked>
                            <label class="form-check-label" for="deductAbsence">
                                {{ app()->getLocale() === 'ar' ? 'خصم أيام الغياب' : 'Deduct absent days' }}
                            </label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="deductLate" checked>
                            <label class="form-check-label" for="deductLate">
                                {{ app()->getLocale() === 'ar' ? 'خصم التأخير' : 'Deduct late attendance' }}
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
                        ? 'قم بتكوين قواعد حساب الرواتب والبدلات الافتراضية. هذه الإعدادات ستستخدم كقيم افتراضية عند حساب رواتب الموظفين.' 
                        : 'Configure payroll calculation rules and default allowances. These settings will be used as default values when calculating employee salaries.' }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection


