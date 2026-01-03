@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'إعدادات GOSI' : 'GOSI Settings')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb" class="mb-2">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('modules.hr.settings') }}" style="color: #00A89C;">{{ app()->getLocale() === 'ar' ? 'الإعدادات' : 'Settings' }}</a></li>
                    <li class="breadcrumb-item active">{{ app()->getLocale() === 'ar' ? 'إعدادات GOSI' : 'GOSI Settings' }}</li>
                </ol>
            </nav>
            <h2 style="color: #1e3a5f; font-weight: 800;">
                <i class="bi bi-shield-check me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'إعدادات التأمينات الاجتماعية (GOSI)' : 'GOSI Settings' }}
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
                    <i class="bi bi-percent me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'نسب المساهمة' : 'Contribution Rates' }}
                </h5>
                
                <form>
                    <div class="alert alert-info d-flex align-items-center" role="alert">
                        <i class="bi bi-info-circle me-2" style="font-size: 1.5rem;"></i>
                        <div>
                            <strong>{{ app()->getLocale() === 'ar' ? 'ملاحظة:' : 'Note:' }}</strong>
                            {{ app()->getLocale() === 'ar' 
                                ? 'النسب التالية هي النسب القياسية للتأمينات الاجتماعية في المملكة العربية السعودية.' 
                                : 'The following rates are the standard rates for social insurance in Saudi Arabia.' }}
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'نسبة مساهمة الموظف (%)' : 'Employee Contribution Rate (%)' }}</label>
                        <input type="number" class="form-control" value="9" min="0" max="100" step="0.01">
                        <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'نسبة من الراتب الأساسي يتحملها الموظف' : 'Percentage of basic salary borne by employee' }}</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'نسبة مساهمة صاحب العمل (%)' : 'Employer Contribution Rate (%)' }}</label>
                        <input type="number" class="form-control" value="12" min="0" max="100" step="0.01">
                        <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'نسبة من الراتب الأساسي يتحملها صاحب العمل' : 'Percentage of basic salary borne by employer' }}</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'النسبة الإجمالية (%)' : 'Total Rate (%)' }}</label>
                        <input type="text" class="form-control" value="21" readonly style="background-color: #f8f9fa;">
                        <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'إجمالي نسبة المساهمة' : 'Total contribution rate' }}</small>
                    </div>

                    <hr>

                    <h6 class="mb-3" style="color: #1e3a5f; font-weight: 800;">
                        {{ app()->getLocale() === 'ar' ? 'إعدادات إضافية' : 'Additional Settings' }}
                    </h6>

                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'الحد الأدنى للراتب القابل للمساهمة (ريال)' : 'Minimum Salary for Contribution (SAR)' }}</label>
                        <input type="number" class="form-control" value="4000" min="0">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'الحد الأقصى للراتب القابل للمساهمة (ريال)' : 'Maximum Salary for Contribution (SAR)' }}</label>
                        <input type="number" class="form-control" value="45000" min="0">
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="applyGosi" checked>
                            <label class="form-check-label" for="applyGosi">
                                {{ app()->getLocale() === 'ar' ? 'تطبيق GOSI تلقائياً على جميع الموظفين' : 'Apply GOSI automatically to all employees' }}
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
            <div class="card-merp-modern mb-4">
                <h6 class="mb-3" style="color: #1e3a5f; font-weight: 800;">
                    <i class="bi bi-info-circle me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'معلومات' : 'Information' }}
                </h6>
                <p class="text-muted small mb-0">
                    {{ app()->getLocale() === 'ar' 
                        ? 'قم بتكوين نسب التأمينات الاجتماعية (GOSI). النسب القياسية هي 9% للموظف و 12% لصاحب العمل.' 
                        : 'Configure GOSI contribution rates. Standard rates are 9% for employee and 12% for employer.' }}
                </p>
            </div>

            <div class="card-merp-modern" style="background: linear-gradient(135deg, rgba(0, 168, 156, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%); border: 2px solid rgba(0, 168, 156, 0.2);">
                <h6 class="mb-3" style="color: #1e3a5f; font-weight: 800;">
                    <i class="bi bi-calculator me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'مثال على الحساب' : 'Calculation Example' }}
                </h6>
                <div class="mb-2">
                    <small class="text-muted d-block">{{ app()->getLocale() === 'ar' ? 'راتب أساسي: 10,000 ريال' : 'Basic Salary: 10,000 SAR' }}</small>
                    <small class="text-muted d-block">{{ app()->getLocale() === 'ar' ? 'مساهمة الموظف (9%): 900 ريال' : 'Employee (9%): 900 SAR' }}</small>
                    <small class="text-muted d-block">{{ app()->getLocale() === 'ar' ? 'مساهمة صاحب العمل (12%): 1,200 ريال' : 'Employer (12%): 1,200 SAR' }}</small>
                    <small class="text-muted d-block"><strong>{{ app()->getLocale() === 'ar' ? 'الإجمالي: 2,100 ريال' : 'Total: 2,100 SAR' }}</strong></small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


