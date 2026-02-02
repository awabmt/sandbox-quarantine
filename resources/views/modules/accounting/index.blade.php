@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'لوحة تحكم الحسابات' : 'Accounting Dashboard')
@section('module-color', '#10b981')
@section('module-icon', 'bi-calculator-fill')

@section('content')
@php $tenant = $tenant ?? app('tenant'); @endphp
@if(!$tenant->isZatcaReadyForInvoicing())
    <div class="alert alert-warning d-flex align-items-center flex-wrap gap-3 mb-4" style="border-radius: 12px; border: 2px solid #f59e0b;">
        <i class="bi bi-exclamation-triangle-fill flex-shrink-0" style="font-size: 1.5rem; color: #d97706;"></i>
        <div class="flex-grow-1" style="min-width: 200px;">
            <strong>{{ app()->getLocale() === 'ar' ? 'لا يمكن اعتماد الفاتورة قبل تفعيل ربط ZATCA' : 'Cannot approve invoice before ZATCA is connected' }}</strong>
            <p class="mb-0 mt-1 text-muted">{{ app()->getLocale() === 'ar' ? 'يمكنك إنشاء الفاتورة وحفظها كمسودة، لكن لإصدارها (اعتمادها) يجب إكمال إعداد الفوترة الإلكترونية من صفحة إعدادات ZATCA.' : 'You can create and save the invoice as draft, but to issue (approve) it you must complete e-invoicing setup from ZATCA settings page.' }}</p>
        </div>
        @if(auth()->user() && auth()->user()->role === 'owner')
            <a href="{{ url('/settings/zatca') }}" class="btn btn-warning flex-shrink-0" style="text-decoration: none; white-space: nowrap; font-weight: 600;">
                <i class="bi bi-shield-check {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>{{ app()->getLocale() === 'ar' ? 'إعداد ZATCA' : 'ZATCA Setup' }}
            </a>
        @else
            <span class="badge bg-secondary flex-shrink-0" style="font-size: 0.9rem;">{{ app()->getLocale() === 'ar' ? 'يتطلب صلاحية المالك' : 'Owner access required' }}</span>
        @endif
    </div>
@endif
<div class="row g-4">
    <!-- الإحصائيات -->
    <div class="col-lg-3 col-md-6">
        <div class="accounting-stat-card" style="color: #10b981;">
            <div class="accounting-stat-icon" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(16, 185, 129, 0.15) 100%); color: #10b981;">
                <i class="bi bi-diagram-3-fill"></i>
            </div>
            <div class="accounting-stat-value">{{ number_format($stats['total_accounts'] ?? 0) }}</div>
            <p class="accounting-stat-label">{{ app()->getLocale() === 'ar' ? 'إجمالي الحسابات' : 'Total Accounts' }}</p>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="accounting-stat-card" style="color: #6366f1;">
            <div class="accounting-stat-icon" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, rgba(99, 102, 241, 0.15) 100%); color: #6366f1;">
                <i class="bi bi-journal-text"></i>
            </div>
            <div class="accounting-stat-value">{{ number_format($stats['total_entries'] ?? 0) }}</div>
            <p class="accounting-stat-label">{{ app()->getLocale() === 'ar' ? 'القيود المراجعة' : 'Posted Entries' }}</p>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="accounting-stat-card" style="color: #f59e0b;">
            <div class="accounting-stat-icon" style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.1) 0%, rgba(245, 158, 11, 0.15) 100%); color: #f59e0b;">
                <i class="bi bi-file-earmark-text"></i>
            </div>
            <div class="accounting-stat-value">{{ number_format($stats['draft_entries'] ?? 0) }}</div>
            <p class="accounting-stat-label">{{ app()->getLocale() === 'ar' ? 'القيود المسودة' : 'Draft Entries' }}</p>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="accounting-stat-card" style="color: #ef4444;">
            <div class="accounting-stat-icon" style="background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(239, 68, 68, 0.15) 100%); color: #ef4444;">
                <i class="bi bi-cash-stack"></i>
            </div>
            <div class="accounting-stat-value">{{ number_format($stats['total_debit'] ?? 0, 2) }}</div>
            <p class="accounting-stat-label">{{ app()->getLocale() === 'ar' ? 'إجمالي المدين' : 'Total Debit' }} <small class="text-muted">ر.س</small></p>
        </div>
    </div>

    <!-- الميزانية العمومية السريعة -->
    <div class="col-12">
        <div class="accounting-table">
            <div class="accounting-card-header">
                <h5 class="mb-0">
                    <i class="bi bi-pie-chart-fill"></i>
                    {{ app()->getLocale() === 'ar' ? 'الميزانية العمومية' : 'Balance Sheet' }}
                </h5>
            </div>
            <div class="accounting-card-body">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="balance-sheet-card" style="border-top: 4px solid #10b981;">
                            <div class="d-flex align-items-center" style="margin-bottom: 15px;">
                                <div class="balance-icon-wrapper" style="width: 50px; height: 50px; border-radius: 12px; background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(16, 185, 129, 0.2) 100%); display: flex; align-items: center; justify-content: center; margin-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}: 15px; color: #10b981; font-size: 1.5rem;">
                                    <i class="bi bi-building"></i>
                                </div>
                                <div>
                                    <p class="balance-sheet-label mb-1">{{ app()->getLocale() === 'ar' ? 'الأصول' : 'Assets' }}</p>
                                    <div class="balance-sheet-value" style="color: #10b981;">{{ number_format(abs($assets ?? 0), 2) }} <small style="font-size: 0.6em; color: #94a3b8;">ر.س</small></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="balance-sheet-card" style="border-top: 4px solid #ef4444;">
                            <div class="d-flex align-items-center" style="margin-bottom: 15px;">
                                <div class="balance-icon-wrapper" style="width: 50px; height: 50px; border-radius: 12px; background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(239, 68, 68, 0.2) 100%); display: flex; align-items: center; justify-content: center; margin-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}: 15px; color: #ef4444; font-size: 1.5rem;">
                                    <i class="bi bi-credit-card-2-front"></i>
                                </div>
                                <div>
                                    <p class="balance-sheet-label mb-1">{{ app()->getLocale() === 'ar' ? 'الخصوم' : 'Liabilities' }}</p>
                                    <div class="balance-sheet-value" style="color: #ef4444;">{{ number_format(abs($liabilities ?? 0), 2) }} <small style="font-size: 0.6em; color: #94a3b8;">ر.س</small></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="balance-sheet-card" style="border-top: 4px solid #3b82f6;">
                            <div class="d-flex align-items-center" style="margin-bottom: 15px;">
                                <div class="balance-icon-wrapper" style="width: 50px; height: 50px; border-radius: 12px; background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(59, 130, 246, 0.2) 100%); display: flex; align-items: center; justify-content: center; margin-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}: 15px; color: #3b82f6; font-size: 1.5rem;">
                                    <i class="bi bi-shield-check"></i>
                                </div>
                                <div>
                                    <p class="balance-sheet-label mb-1">{{ app()->getLocale() === 'ar' ? 'حقوق الملكية' : 'Equity' }}</p>
                                    <div class="balance-sheet-value" style="color: #3b82f6;">{{ number_format(abs($equity ?? 0), 2) }} <small style="font-size: 0.6em; color: #94a3b8;">ر.س</small></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- الإيرادات والمصروفات -->
                <div class="row g-4 mt-2">
                    <div class="col-md-6">
                        <div class="balance-sheet-card" style="border-top: 4px solid #8b5cf6;">
                            <div class="d-flex align-items-center" style="margin-bottom: 15px;">
                                <div class="balance-icon-wrapper" style="width: 50px; height: 50px; border-radius: 12px; background: linear-gradient(135deg, rgba(139, 92, 246, 0.1) 0%, rgba(139, 92, 246, 0.2) 100%); display: flex; align-items: center; justify-content: center; margin-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}: 15px; color: #8b5cf6; font-size: 1.5rem;">
                                    <i class="bi bi-graph-up-arrow"></i>
                                </div>
                                <div>
                                    <p class="balance-sheet-label mb-1">{{ app()->getLocale() === 'ar' ? 'الإيرادات' : 'Revenue' }}</p>
                                    <div class="balance-sheet-value" style="color: #8b5cf6;">{{ number_format(abs($revenue ?? 0), 2) }} <small style="font-size: 0.6em; color: #94a3b8;">ر.س</small></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="balance-sheet-card" style="border-top: 4px solid #f59e0b;">
                            <div class="d-flex align-items-center" style="margin-bottom: 15px;">
                                <div class="balance-icon-wrapper" style="width: 50px; height: 50px; border-radius: 12px; background: linear-gradient(135deg, rgba(245, 158, 11, 0.1) 0%, rgba(245, 158, 11, 0.2) 100%); display: flex; align-items: center; justify-content: center; margin-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}: 15px; color: #f59e0b; font-size: 1.5rem;">
                                    <i class="bi bi-graph-down-arrow"></i>
                                </div>
                                <div>
                                    <p class="balance-sheet-label mb-1">{{ app()->getLocale() === 'ar' ? 'المصروفات' : 'Expenses' }}</p>
                                    <div class="balance-sheet-value" style="color: #f59e0b;">{{ number_format(abs($expenses ?? 0), 2) }} <small style="font-size: 0.6em; color: #94a3b8;">ر.س</small></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- آخر القيود اليومية -->
    <div class="col-12">
        <div class="accounting-table">
            <div class="accounting-card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-clock-history"></i>
                    {{ app()->getLocale() === 'ar' ? 'آخر القيود اليومية' : 'Recent Journal Entries' }}
                </h5>
                <a href="{{ route('accounting.journal-entry.create') }}" class="btn btn-primary" style="background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%); border: none; border-radius: 12px; padding: 10px 20px; font-weight: 700; box-shadow: 0 4px 15px rgba(0, 168, 156, 0.3);">
                    <i class="bi bi-plus-circle {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
                    {{ app()->getLocale() === 'ar' ? 'إضافة قيد' : 'Add Entry' }}
                </a>
            </div>
            <div class="accounting-card-body" style="padding: 0;">
                @if($recentEntries && $recentEntries->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>{{ app()->getLocale() === 'ar' ? 'رقم القيد' : 'Entry #' }}</th>
                                    <th>{{ app()->getLocale() === 'ar' ? 'التاريخ' : 'Date' }}</th>
                                    <th>{{ app()->getLocale() === 'ar' ? 'الوصف' : 'Description' }}</th>
                                    <th class="text-end">{{ app()->getLocale() === 'ar' ? 'المدين' : 'Debit' }}</th>
                                    <th class="text-end">{{ app()->getLocale() === 'ar' ? 'الدائن' : 'Credit' }}</th>
                                    <th class="text-center">{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</th>
                                    <th class="text-center">{{ app()->getLocale() === 'ar' ? 'إجراءات' : 'Actions' }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentEntries as $entry)
                                <tr>
                                    <td><strong style="color: #1e3a5f; font-weight: 800;">{{ $entry->entry_number }}</strong></td>
                                    <td style="color: #64748b;">{{ $entry->entry_date->format('Y-m-d') }}</td>
                                    <td>{{ Str::limit($entry->description ?? '-', 50) }}</td>
                                    <td class="text-end" style="font-weight: 700; color: #10b981;">{{ number_format($entry->total_debit, 2) }} <small class="text-muted">ر.س</small></td>
                                    <td class="text-end" style="font-weight: 700; color: #ef4444;">{{ number_format($entry->total_credit, 2) }} <small class="text-muted">ر.س</small></td>
                                                    <td class="text-center">
                                                        @if(in_array($entry->status, ['posted', 'مراجع']))
                                                            <span class="accounting-badge" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">{{ app()->getLocale() === 'ar' ? 'مراجع' : 'Posted' }}</span>
                                                        @elseif(in_array($entry->status, ['draft', 'مسودة']))
                                                            <span class="accounting-badge" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">{{ app()->getLocale() === 'ar' ? 'مسودة' : 'Draft' }}</span>
                                                        @elseif(in_array($entry->status, ['cancelled', 'ملغى']))
                                                            <span class="accounting-badge" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white;">{{ app()->getLocale() === 'ar' ? 'ملغى' : 'Cancelled' }}</span>
                                                        @else
                                                            <span class="accounting-badge" style="background: linear-gradient(135deg, #94a3b8 0%, #64748b 100%); color: white;">{{ $entry->status }}</span>
                                                        @endif
                                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('accounting.journal-entry.show', $entry->id) }}" class="btn btn-sm" style="background: linear-gradient(135deg, rgba(0, 168, 156, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%); color: #00A89C; border: none; border-radius: 10px; padding: 8px 16px; font-weight: 700; transition: all 0.3s ease;">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-5 text-center">
                        <div style="width: 80px; height: 80px; border-radius: 20px; background: linear-gradient(135deg, rgba(0, 168, 156, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%); display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: #00A89C; font-size: 2.5rem;">
                            <i class="bi bi-journal-text"></i>
                        </div>
                        <h5 style="color: #1e3a5f; font-weight: 800; margin-bottom: 10px;">{{ app()->getLocale() === 'ar' ? 'لا توجد قيود يومية' : 'No Journal Entries' }}</h5>
                        <p style="color: #64748b; margin-bottom: 25px;">{{ app()->getLocale() === 'ar' ? 'ابدأ بإضافة قيد جديد للمتابعة' : 'Start by adding a new entry to continue' }}</p>
                        <a href="{{ route('accounting.journal-entry.create') }}" class="btn btn-primary" style="background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%); border: none; border-radius: 12px; padding: 12px 30px; font-weight: 700; box-shadow: 0 4px 15px rgba(0, 168, 156, 0.3);">
                            <i class="bi bi-plus-circle {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
                            {{ app()->getLocale() === 'ar' ? 'إضافة قيد جديد' : 'Add New Entry' }}
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- روابط سريعة -->
    <div class="col-12">
        <div class="accounting-table">
            <div class="accounting-card-header">
                <h5 class="mb-0">
                    <i class="bi bi-link-45deg"></i>
                    {{ app()->getLocale() === 'ar' ? 'روابط سريعة' : 'Quick Links' }}
                </h5>
            </div>
            <div class="accounting-card-body">
                <div class="row g-4">
                    <div class="col-lg-3 col-md-6">
                        <a href="{{ route('accounting.chart-of-accounts') }}" class="quick-link-card">
                            <div class="quick-link-icon">
                                <i class="bi bi-diagram-3-fill"></i>
                            </div>
                            <p class="quick-link-text">{{ app()->getLocale() === 'ar' ? 'شجرة الحسابات' : 'Chart of Accounts' }}</p>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <a href="{{ route('accounting.journal-entries') }}" class="quick-link-card">
                            <div class="quick-link-icon">
                                <i class="bi bi-journal-text"></i>
                            </div>
                            <p class="quick-link-text">{{ app()->getLocale() === 'ar' ? 'القيود اليومية' : 'Journal Entries' }}</p>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <a href="{{ route('accounting.general-ledger') }}" class="quick-link-card">
                            <div class="quick-link-icon">
                                <i class="bi bi-book-fill"></i>
                            </div>
                            <p class="quick-link-text">{{ app()->getLocale() === 'ar' ? 'دفتر الأستاذ' : 'General Ledger' }}</p>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <a href="{{ route('accounting.payment-vouchers') }}" class="quick-link-card">
                            <div class="quick-link-icon">
                                <i class="bi bi-cash-coin"></i>
                            </div>
                            <p class="quick-link-text">{{ app()->getLocale() === 'ar' ? 'سندات الصرف' : 'Payment Vouchers' }}</p>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <a href="{{ route('accounting.receipt-vouchers') }}" class="quick-link-card">
                            <div class="quick-link-icon">
                                <i class="bi bi-cash-stack"></i>
                            </div>
                            <p class="quick-link-text">{{ app()->getLocale() === 'ar' ? 'سندات القبض' : 'Receipt Vouchers' }}</p>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <a href="{{ route('accounting.petty-cash') }}" class="quick-link-card">
                            <div class="quick-link-icon">
                                <i class="bi bi-wallet2"></i>
                            </div>
                            <p class="quick-link-text">{{ app()->getLocale() === 'ar' ? 'الصندوق الصغير' : 'Petty Cash' }}</p>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <a href="{{ route('accounting.financial-reports') }}" class="quick-link-card">
                            <div class="quick-link-icon">
                                <i class="bi bi-file-earmark-bar-graph"></i>
                            </div>
                            <p class="quick-link-text">{{ app()->getLocale() === 'ar' ? 'التقارير المالية' : 'Financial Reports' }}</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .quick-link-card:hover {
        text-decoration: none !important;
    }
</style>
@endsection
