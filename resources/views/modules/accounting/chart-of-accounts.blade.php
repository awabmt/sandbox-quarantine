@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'شجرة الحسابات' : 'Chart of Accounts')
@section('module-color', '#10b981')
@section('module-icon', 'bi-diagram-3-fill')

@section('styles')
<style>
    .accounts-container {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        border: 1px solid rgba(30, 58, 95, 0.08);
    }

    .account-tree-modern {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .account-tree-modern li {
        margin: 0;
        padding: 0;
    }

    .account-node {
        position: relative;
        margin-bottom: 8px;
    }

    .account-card {
        background: white;
        border: 2px solid #e2e8f0;
        border-radius: 14px;
        padding: 1.2rem 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }

    .account-card::before {
        content: '';
        position: absolute;
        top: 0;
        {{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 0;
        width: 4px;
        height: 100%;
        background: transparent;
        transition: all 0.3s;
    }

    .account-card:hover {
        transform: translateX({{ app()->getLocale() === 'ar' ? '-4px' : '4px' }});
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        border-color: #00A89C;
    }

    .account-card:hover::before {
        background: linear-gradient(180deg, #00A89C 0%, #3B82F6 100%);
    }

    /* Account Types Colors */
    .account-card[data-type="asset"]::before {
        background: linear-gradient(180deg, #10b981 0%, #059669 100%);
    }

    .account-card[data-type="liability"]::before {
        background: linear-gradient(180deg, #ef4444 0%, #dc2626 100%);
    }

    .account-card[data-type="equity"]::before {
        background: linear-gradient(180deg, #3b82f6 0%, #2563eb 100%);
    }

    .account-card[data-type="revenue"]::before {
        background: linear-gradient(180deg, #8b5cf6 0%, #7c3aed 100%);
    }

    .account-card[data-type="expense"]::before {
        background: linear-gradient(180deg, #f59e0b 0%, #d97706 100%);
    }

    .account-card.level-0 {
        background: linear-gradient(135deg, rgba(0, 168, 156, 0.05) 0%, rgba(59, 130, 246, 0.05) 100%);
        border-color: rgba(0, 168, 156, 0.2);
        font-weight: 800;
    }

    .account-card.level-1 {
        margin-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 2rem;
        background: #f8fafc;
        font-weight: 700;
    }

    .account-card.level-2 {
        margin-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 4rem;
        background: #ffffff;
        font-weight: 600;
    }

    .account-card.level-3 {
        margin-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 6rem;
        background: #ffffff;
        font-weight: 500;
    }

    .account-left {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex: 1;
    }

    .account-toggle {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: rgba(0, 168, 156, 0.1);
        color: #00A89C;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
        border: none;
        font-size: 0.9rem;
        flex-shrink: 0;
    }

    .account-toggle:hover {
        background: rgba(0, 168, 156, 0.2);
        transform: scale(1.1);
    }

    .account-toggle.collapsed i {
        transform: rotate(-90deg);
    }

    .account-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        color: white;
        flex-shrink: 0;
    }

    .account-icon[data-type="asset"] {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    .account-icon[data-type="liability"] {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    }

    .account-icon[data-type="equity"] {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    }

    .account-icon[data-type="revenue"] {
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
    }

    .account-icon[data-type="expense"] {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }

    .account-details {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 0.3rem;
    }

    .account-code-badge {
        display: inline-block;
        padding: 0.4rem 0.9rem;
        background: rgba(0, 168, 156, 0.1);
        color: #00A89C;
        border-radius: 8px;
        font-weight: 800;
        font-size: 0.85rem;
        font-family: 'Courier New', monospace;
        margin-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}: 0.8rem;
    }

    .account-name-text {
        font-weight: inherit;
        color: #1e3a5f;
        font-size: 1rem;
    }

    .account-type-badge {
        display: inline-block;
        padding: 0.25rem 0.7rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        margin-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 0.8rem;
    }

    .account-type-badge[data-type="asset"] {
        background: rgba(16, 185, 129, 0.1);
        color: #059669;
    }

    .account-type-badge[data-type="liability"] {
        background: rgba(239, 68, 68, 0.1);
        color: #dc2626;
    }

    .account-type-badge[data-type="equity"] {
        background: rgba(59, 130, 246, 0.1);
        color: #2563eb;
    }

    .account-type-badge[data-type="revenue"] {
        background: rgba(139, 92, 246, 0.1);
        color: #7c3aed;
    }

    .account-type-badge[data-type="expense"] {
        background: rgba(245, 158, 11, 0.1);
        color: #d97706;
    }

    .account-right {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .account-balance-modern {
        padding: 0.6rem 1.2rem;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(0, 168, 156, 0.1) 100%);
        border-radius: 10px;
        font-weight: 800;
        color: #1e3a5f;
        font-size: 1rem;
        min-width: 120px;
        text-align: center;
    }

    .account-balance-modern.positive {
        color: #059669;
    }

    .account-balance-modern.negative {
        color: #dc2626;
    }

    .account-actions {
        display: flex;
        gap: 0.5rem;
    }

    .account-action-btn {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
        font-size: 0.9rem;
    }

    .account-action-btn.edit {
        background: rgba(59, 130, 246, 0.1);
        color: #2563eb;
    }

    .account-action-btn.edit:hover {
        background: #2563eb;
        color: white;
    }

    .account-action-btn.delete {
        background: rgba(239, 68, 68, 0.1);
        color: #dc2626;
    }

    .account-action-btn.delete:hover {
        background: #dc2626;
        color: white;
    }

    .account-children {
        margin-top: 8px;
        {{ app()->getLocale() === 'ar' ? 'padding-right' : 'padding-left' }}: 2rem;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        max-height: 5000px;
        opacity: 1;
    }

    .account-children.collapsed {
        max-height: 0;
        margin: 0;
        padding: 0;
        opacity: 0;
        display: none;
    }
    
    .account-toggle.collapsed i {
        transform: rotate({{ app()->getLocale() === 'ar' ? '90deg' : '-90deg' }});
    }
    
    .account-toggle i {
        transition: transform 0.3s ease;
    }
    
    /* Improve collapsed state */
    .account-children:not(.collapsed) {
        display: block;
    }

    .tree-connector {
        position: absolute;
        {{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: -1rem;
        top: 0;
        bottom: 0;
        width: 2px;
        background: linear-gradient(180deg, #00A89C 0%, transparent 100%);
        opacity: 0.3;
    }

    .account-card.level-1 .tree-connector {
        display: block;
    }

    .account-card.level-2 .tree-connector {
        display: block;
        {{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: -2rem;
    }

    .account-card.level-3 .tree-connector {
        display: block;
        {{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: -3rem;
    }

    /* Empty State */
    .empty-accounts {
        text-align: center;
        padding: 5rem 2rem;
    }

    .empty-accounts-icon {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, rgba(0, 168, 156, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 2rem;
        color: #00A89C;
        font-size: 3rem;
    }

    /* Search & Filter */
    .search-filter-section {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.05);
    }

    .search-box-modern {
        position: relative;
    }

    .search-box-modern i {
        position: absolute;
        {{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 1.2rem;
        top: 50%;
        transform: translateY(-50%);
        color: #00A89C;
        font-size: 1.2rem;
    }

    .search-box-modern input {
        padding-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 3rem;
        border-radius: 12px;
        border: 2px solid #e2e8f0;
        padding-top: 0.9rem;
        padding-bottom: 0.9rem;
    }

    .search-box-modern input:focus {
        border-color: #00A89C;
        box-shadow: 0 0 0 4px rgba(0, 168, 156, 0.1);
    }
</style>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-12">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>{{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-x-circle-fill {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="bi bi-info-circle-fill {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>{{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            <div class="accounting-table">
            <div class="accounting-card-header d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <h5 class="mb-0">
                    <i class="bi bi-diagram-3-fill"></i>
                    {{ app()->getLocale() === 'ar' ? 'شجرة الحسابات' : 'Chart of Accounts' }}
                </h5>
                <div class="d-flex gap-2 flex-wrap">
                    @if(!$isMappingConfigured ?? false)
                        <a href="{{ url('/accounting/settings/account-mapping') }}" class="btn btn-warning">
                            <i class="bi bi-exclamation-triangle {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
                            {{ app()->getLocale() === 'ar' ? 'إعداد ربط الحسابات' : 'Configure Account Mapping' }}
                        </a>
                    @endif
                    <form action="{{ url('/accounting/chart-of-accounts') }}" method="GET" class="d-inline" id="showCustomerSubaccountsForm">
                        <div class="form-check form-switch d-inline-block" style="padding-top: 10px;">
                            <input class="form-check-input" type="checkbox" name="show_customer_subaccounts" value="1" 
                                {{ ($showCustomerSubaccounts ?? $includeCustomerSubaccounts ?? false) ? 'checked' : '' }} 
                                onchange="this.form.submit()">
                            <label class="form-check-label">
                                {{ app()->getLocale() === 'ar' ? 'إظهار حسابات العملاء الفرعية' : 'Show Customer Sub-accounts' }}
                            </label>
                        </div>
                    </form>
                    @if(!($hasAccounts ?? ($accounts && $accounts->count() > 0)))
                    <form action="{{ url('/accounting/chart-of-accounts/seed-module') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success" style="border: none; border-radius: 12px; padding: 10px 20px; font-weight: 700;">
                            <i class="bi bi-download {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
                            {{ app()->getLocale() === 'ar' ? 'تحميل وحدة المحاسبة (شجرة + ضريبة)' : 'Load Accounting Module (Chart + Tax)' }}
                        </button>
                    </form>
                    <form action="{{ url('/accounting/chart-of-accounts/seed-trial') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-success" style="border-radius: 12px; padding: 10px 20px; font-weight: 600;">
                            <i class="bi bi-download {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
                            {{ app()->getLocale() === 'ar' ? 'شجرة تجريبية فقط' : 'Trial Chart Only' }}
                        </button>
                    </form>
                    @endif
                    <form action="{{ url('/accounting/accounts/cleanup-deleted') }}" method="POST" class="d-inline" onsubmit="return confirm('{{ app()->getLocale() === 'ar' ? 'هل تريد تنظيف الحسابات المحذوفة والمعطّلة وتحرير أكوادها للاستخدام مجدداً؟' : 'Clean deleted/deactivated accounts and free their codes for reuse?' }}');">
                        @csrf
                        <button type="submit" class="btn btn-outline-warning" style="border-radius: 12px; padding: 10px 20px; font-weight: 600;" title="{{ app()->getLocale() === 'ar' ? 'تنظيف الحسابات المحذوفة والمعطّلة وتحرير الأكواد' : 'Clean deleted/deactivated accounts & free codes' }}">
                            <i class="bi bi-trash {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>{{ app()->getLocale() === 'ar' ? 'تنظيف وتحرير الأكواد' : 'Clean & Free Codes' }}
                        </button>
                    </form>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAccountModal" style="background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%); border: none; border-radius: 12px; padding: 10px 20px; font-weight: 700; box-shadow: 0 4px 15px rgba(0, 168, 156, 0.3);">
                        <i class="bi bi-plus-circle {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
                        {{ app()->getLocale() === 'ar' ? 'إضافة حساب' : 'Add Account' }}
                    </button>
                </div>
            </div>

            <!-- Search & Filter -->
            <div class="search-filter-section">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="search-box-modern">
                            <i class="bi bi-search"></i>
                            <input type="text" id="accountSearch" class="form-control" placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث عن حساب...' : 'Search for account...' }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select id="accountTypeFilter" class="form-select">
                            <option value="">{{ app()->getLocale() === 'ar' ? 'جميع الأنواع' : 'All Types' }}</option>
                            <option value="asset">{{ app()->getLocale() === 'ar' ? 'أصل' : 'Asset' }}</option>
                            <option value="liability">{{ app()->getLocale() === 'ar' ? 'خصم' : 'Liability' }}</option>
                            <option value="equity">{{ app()->getLocale() === 'ar' ? 'حقوق ملكية' : 'Equity' }}</option>
                            <option value="revenue">{{ app()->getLocale() === 'ar' ? 'إيراد' : 'Revenue' }}</option>
                            <option value="expense">{{ app()->getLocale() === 'ar' ? 'مصروف' : 'Expense' }}</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <div class="btn-group w-100" role="group">
                            <button type="button" class="btn btn-outline-primary" onclick="expandAll()" title="{{ app()->getLocale() === 'ar' ? 'توسيع الكل' : 'Expand All' }}">
                                <i class="bi bi-arrows-expand"></i>
                            </button>
                            <button type="button" class="btn btn-outline-secondary" onclick="collapseAll()" title="{{ app()->getLocale() === 'ar' ? 'طي الكل' : 'Collapse All' }}">
                                <i class="bi bi-arrows-collapse"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="accounting-card-body">
                <div class="accounts-container">
                    @if($accounts && $accounts->count() > 0)
                        <ul class="account-tree-modern">
                            @foreach($accounts as $account)
                                @include('modules.accounting.partials.account-tree-item-modern', ['account' => $account, 'level' => 0])
                            @endforeach
                        </ul>
                    @else
                        <div class="empty-accounts">
                            <div class="empty-accounts-icon">
                                <i class="bi bi-diagram-3"></i>
                            </div>
                            <h5 style="color: #1e3a5f; font-weight: 800; margin-bottom: 10px;">{{ app()->getLocale() === 'ar' ? 'لا توجد حسابات' : 'No Accounts' }}</h5>
                            <p style="color: #64748b; margin-bottom: 25px;">{{ app()->getLocale() === 'ar' ? 'يمكنك تحميل شجرة حسابات تجريبية كاملة (أصول، خصوم، حقوق ملكية، إيرادات، مصروفات) أو إضافة حساب جديد يدوياً.' : 'You can load a full trial chart of accounts (assets, liabilities, equity, revenue, expenses) or add a new account manually.' }}</p>
                            <div class="d-flex flex-wrap justify-content-center gap-3">
                                <form action="{{ url('/accounting/chart-of-accounts/seed-trial') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-lg" style="border: none; border-radius: 12px; padding: 12px 30px; font-weight: 700;">
                                        <i class="bi bi-download {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
                                        {{ app()->getLocale() === 'ar' ? 'تحميل شجرة الحسابات التجريبية' : 'Load Trial Chart of Accounts' }}
                                    </button>
                                </form>
                                <button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#addAccountModal" style="background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%); border: none; border-radius: 12px; padding: 12px 30px; font-weight: 700; box-shadow: 0 4px 15px rgba(0, 168, 156, 0.3);">
                                    <i class="bi bi-plus-circle {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
                                    {{ app()->getLocale() === 'ar' ? 'إضافة حساب جديد' : 'Add New Account' }}
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: إضافة حساب -->
<div class="modal fade" id="addAccountModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 20px; border: none; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);">
            <div class="modal-header" style="background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%); border-bottom: 2px solid #f1f5f9; border-radius: 20px 20px 0 0; padding: 25px 30px;">
                <h5 class="modal-title" style="font-weight: 800; color: #1e3a5f; font-size: 1.5rem;">
                    <i class="bi bi-plus-circle-fill me-2" style="color: #00A89C;"></i>
                    {{ app()->getLocale() === 'ar' ? 'إضافة حساب جديد' : 'Add New Account' }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ url('/accounting/accounts') }}" method="POST">
                @csrf
                <div class="modal-body" style="padding: 30px;">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 700; color: #1e3a5f; margin-bottom: 8px;">{{ app()->getLocale() === 'ar' ? 'كود الحساب' : 'Account Code' }} <span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control" required style="border-radius: 12px; border: 1px solid #e2e8f0; padding: 12px 16px; transition: all 0.3s ease;" onfocus="this.style.borderColor='#00A89C'; this.style.boxShadow='0 0 0 3px rgba(0,168,156,0.1)'" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 700; color: #1e3a5f; margin-bottom: 8px;">{{ app()->getLocale() === 'ar' ? 'الحساب الأب' : 'Parent Account' }}</label>
                            <select name="parent_id" class="form-select select-searchable" style="border-radius: 12px; border: 1px solid #e2e8f0; padding: 12px 16px; transition: all 0.3s ease;" onfocus="this.style.borderColor='#00A89C'; this.style.boxShadow='0 0 0 3px rgba(0,168,156,0.1)'" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                                <option value="">{{ app()->getLocale() === 'ar' ? 'حساب رئيسي' : 'Main Account' }}</option>
                                @foreach(\App\Models\Accounting\Account::where('tenant_id', app('tenant')->id)->active()->get() as $acc)
                                    <option value="{{ $acc->id }}">{{ $acc->code }} - {{ app()->getLocale() === 'ar' ? ($acc->name_ar ?? $acc->name) : ($acc->name_en ?? $acc->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 700; color: #1e3a5f; margin-bottom: 8px;">{{ app()->getLocale() === 'ar' ? 'اسم الحساب (عربي)' : 'Account Name (Arabic)' }} <span class="text-danger">*</span></label>
                            <input type="text" name="name_ar" class="form-control" required style="border-radius: 12px; border: 1px solid #e2e8f0; padding: 12px 16px; transition: all 0.3s ease;" onfocus="this.style.borderColor='#00A89C'; this.style.boxShadow='0 0 0 3px rgba(0,168,156,0.1)'" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 700; color: #1e3a5f; margin-bottom: 8px;">{{ app()->getLocale() === 'ar' ? 'اسم الحساب (إنجليزي)' : 'Account Name (English)' }} <span class="text-danger">*</span></label>
                            <input type="text" name="name_en" class="form-control" required style="border-radius: 12px; border: 1px solid #e2e8f0; padding: 12px 16px; transition: all 0.3s ease;" onfocus="this.style.borderColor='#00A89C'; this.style.boxShadow='0 0 0 3px rgba(0,168,156,0.1)'" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 700; color: #1e3a5f; margin-bottom: 8px;">{{ app()->getLocale() === 'ar' ? 'نوع الحساب' : 'Account Type' }} <span class="text-danger">*</span></label>
                            <select name="account_type" class="form-select" required style="border-radius: 12px; border: 1px solid #e2e8f0; padding: 12px 16px; transition: all 0.3s ease;" onfocus="this.style.borderColor='#00A89C'; this.style.boxShadow='0 0 0 3px rgba(0,168,156,0.1)'" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                                <option value="asset">{{ app()->getLocale() === 'ar' ? 'أصل' : 'Asset' }}</option>
                                <option value="liability">{{ app()->getLocale() === 'ar' ? 'خصم' : 'Liability' }}</option>
                                <option value="equity">{{ app()->getLocale() === 'ar' ? 'حقوق ملكية' : 'Equity' }}</option>
                                <option value="revenue">{{ app()->getLocale() === 'ar' ? 'إيراد' : 'Revenue' }}</option>
                                <option value="expense">{{ app()->getLocale() === 'ar' ? 'مصروف' : 'Expense' }}</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 700; color: #1e3a5f; margin-bottom: 8px;">{{ app()->getLocale() === 'ar' ? 'نوع الرصيد' : 'Balance Type' }} <span class="text-danger">*</span></label>
                            <select name="balance_type" class="form-select" required style="border-radius: 12px; border: 1px solid #e2e8f0; padding: 12px 16px; transition: all 0.3s ease;" onfocus="this.style.borderColor='#00A89C'; this.style.boxShadow='0 0 0 3px rgba(0,168,156,0.1)'" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                                <option value="debit">{{ app()->getLocale() === 'ar' ? 'مدين' : 'Debit' }}</option>
                                <option value="credit">{{ app()->getLocale() === 'ar' ? 'دائن' : 'Credit' }}</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 700; color: #1e3a5f; margin-bottom: 8px;">{{ app()->getLocale() === 'ar' ? 'رصيد الافتتاح' : 'Opening Balance' }}</label>
                            <input type="number" step="0.01" name="opening_balance" class="form-control" value="0" style="border-radius: 12px; border: 1px solid #e2e8f0; padding: 12px 16px; transition: all 0.3s ease;" onfocus="this.style.borderColor='#00A89C'; this.style.boxShadow='0 0 0 3px rgba(0,168,156,0.1)'" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 700; color: #1e3a5f; margin-bottom: 8px;">{{ app()->getLocale() === 'ar' ? 'فئة الحساب' : 'Account Category' }}</label>
                            <input type="text" name="account_category" class="form-control" style="border-radius: 12px; border: 1px solid #e2e8f0; padding: 12px 16px; transition: all 0.3s ease;" onfocus="this.style.borderColor='#00A89C'; this.style.boxShadow='0 0 0 3px rgba(0,168,156,0.1)'" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label" style="font-weight: 700; color: #1e3a5f; margin-bottom: 8px;">{{ app()->getLocale() === 'ar' ? 'ملاحظات' : 'Notes' }}</label>
                            <textarea name="notes" class="form-control" rows="3" style="border-radius: 12px; border: 1px solid #e2e8f0; padding: 12px 16px; transition: all 0.3s ease;" onfocus="this.style.borderColor='#00A89C'; this.style.boxShadow='0 0 0 3px rgba(0,168,156,0.1)'" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="background: #f8fafc; border-top: 2px solid #f1f5f9; border-radius: 0 0 20px 20px; padding: 20px 30px;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 12px; padding: 10px 25px; font-weight: 700; border: none; background: #e2e8f0; color: #475569;">{{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}</button>
                    <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%); border: none; border-radius: 12px; padding: 10px 30px; font-weight: 700; box-shadow: 0 4px 15px rgba(0, 168, 156, 0.3);">{{ app()->getLocale() === 'ar' ? 'إضافة' : 'Add' }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: تعديل حساب -->
<div class="modal fade" id="editAccountModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 20px; border: none; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);">
            <div class="modal-header" style="background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%); border-bottom: 2px solid #f1f5f9; border-radius: 20px 20px 0 0; padding: 25px 30px;">
                <h5 class="modal-title" style="font-weight: 800; color: #1e3a5f; font-size: 1.5rem;">
                    <i class="bi bi-pencil-square-fill me-2" style="color: #00A89C;"></i>
                    {{ app()->getLocale() === 'ar' ? 'تعديل حساب' : 'Edit Account' }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editAccountForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body" style="padding: 30px;">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 700; color: #1e3a5f; margin-bottom: 8px;">{{ app()->getLocale() === 'ar' ? 'كود الحساب' : 'Account Code' }} <span class="text-danger">*</span></label>
                            <input type="text" name="code" id="edit_code" class="form-control" required style="border-radius: 12px; border: 1px solid #e2e8f0; padding: 12px 16px; transition: all 0.3s ease;" onfocus="this.style.borderColor='#00A89C'; this.style.boxShadow='0 0 0 3px rgba(0,168,156,0.1)'" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 700; color: #1e3a5f; margin-bottom: 8px;">{{ app()->getLocale() === 'ar' ? 'الحساب الأب' : 'Parent Account' }}</label>
                            <select name="parent_id" id="edit_parent_id" class="form-select select-searchable" style="border-radius: 12px; border: 1px solid #e2e8f0; padding: 12px 16px; transition: all 0.3s ease;" onfocus="this.style.borderColor='#00A89C'; this.style.boxShadow='0 0 0 3px rgba(0,168,156,0.1)'" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                                <option value="">{{ app()->getLocale() === 'ar' ? 'حساب رئيسي' : 'Main Account' }}</option>
                                @foreach(\App\Models\Accounting\Account::where('tenant_id', app('tenant')->id)->active()->get() as $acc)
                                    <option value="{{ $acc->id }}">{{ $acc->code }} - {{ app()->getLocale() === 'ar' ? ($acc->name_ar ?? $acc->name) : ($acc->name_en ?? $acc->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 700; color: #1e3a5f; margin-bottom: 8px;">{{ app()->getLocale() === 'ar' ? 'اسم الحساب (عربي)' : 'Account Name (Arabic)' }} <span class="text-danger">*</span></label>
                            <input type="text" name="name_ar" id="edit_name_ar" class="form-control" required style="border-radius: 12px; border: 1px solid #e2e8f0; padding: 12px 16px; transition: all 0.3s ease;" onfocus="this.style.borderColor='#00A89C'; this.style.boxShadow='0 0 0 3px rgba(0,168,156,0.1)'" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 700; color: #1e3a5f; margin-bottom: 8px;">{{ app()->getLocale() === 'ar' ? 'اسم الحساب (إنجليزي)' : 'Account Name (English)' }} <span class="text-danger">*</span></label>
                            <input type="text" name="name_en" id="edit_name_en" class="form-control" required style="border-radius: 12px; border: 1px solid #e2e8f0; padding: 12px 16px; transition: all 0.3s ease;" onfocus="this.style.borderColor='#00A89C'; this.style.boxShadow='0 0 0 3px rgba(0,168,156,0.1)'" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 700; color: #1e3a5f; margin-bottom: 8px;">{{ app()->getLocale() === 'ar' ? 'نوع الحساب' : 'Account Type' }} <span class="text-danger">*</span></label>
                            <select name="account_type" id="edit_account_type" class="form-select" required style="border-radius: 12px; border: 1px solid #e2e8f0; padding: 12px 16px; transition: all 0.3s ease;" onfocus="this.style.borderColor='#00A89C'; this.style.boxShadow='0 0 0 3px rgba(0,168,156,0.1)'" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                                <option value="asset">{{ app()->getLocale() === 'ar' ? 'أصل' : 'Asset' }}</option>
                                <option value="liability">{{ app()->getLocale() === 'ar' ? 'خصم' : 'Liability' }}</option>
                                <option value="equity">{{ app()->getLocale() === 'ar' ? 'حقوق ملكية' : 'Equity' }}</option>
                                <option value="revenue">{{ app()->getLocale() === 'ar' ? 'إيراد' : 'Revenue' }}</option>
                                <option value="expense">{{ app()->getLocale() === 'ar' ? 'مصروف' : 'Expense' }}</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 700; color: #1e3a5f; margin-bottom: 8px;">{{ app()->getLocale() === 'ar' ? 'نوع الرصيد' : 'Balance Type' }} <span class="text-danger">*</span></label>
                            <select name="balance_type" id="edit_balance_type" class="form-select" required style="border-radius: 12px; border: 1px solid #e2e8f0; padding: 12px 16px; transition: all 0.3s ease;" onfocus="this.style.borderColor='#00A89C'; this.style.boxShadow='0 0 0 3px rgba(0,168,156,0.1)'" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                                <option value="debit">{{ app()->getLocale() === 'ar' ? 'مدين' : 'Debit' }}</option>
                                <option value="credit">{{ app()->getLocale() === 'ar' ? 'دائن' : 'Credit' }}</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 700; color: #1e3a5f; margin-bottom: 8px;">{{ app()->getLocale() === 'ar' ? 'رصيد الافتتاح' : 'Opening Balance' }}</label>
                            <input type="number" step="0.01" name="opening_balance" id="edit_opening_balance" class="form-control" value="0" style="border-radius: 12px; border: 1px solid #e2e8f0; padding: 12px 16px; transition: all 0.3s ease;" onfocus="this.style.borderColor='#00A89C'; this.style.boxShadow='0 0 0 3px rgba(0,168,156,0.1)'" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 700; color: #1e3a5f; margin-bottom: 8px;">{{ app()->getLocale() === 'ar' ? 'فئة الحساب' : 'Account Category' }}</label>
                            <input type="text" name="account_category" id="edit_account_category" class="form-control" style="border-radius: 12px; border: 1px solid #e2e8f0; padding: 12px 16px; transition: all 0.3s ease;" onfocus="this.style.borderColor='#00A89C'; this.style.boxShadow='0 0 0 3px rgba(0,168,156,0.1)'" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 700; color: #1e3a5f; margin-bottom: 8px;">{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</label>
                            <select name="is_active" id="edit_is_active" class="form-select" style="border-radius: 12px; border: 1px solid #e2e8f0; padding: 12px 16px; transition: all 0.3s ease;" onfocus="this.style.borderColor='#00A89C'; this.style.boxShadow='0 0 0 3px rgba(0,168,156,0.1)'" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                                <option value="1">{{ app()->getLocale() === 'ar' ? 'نشط' : 'Active' }}</option>
                                <option value="0">{{ app()->getLocale() === 'ar' ? 'غير نشط' : 'Inactive' }}</option>
                            </select>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label" style="font-weight: 700; color: #1e3a5f; margin-bottom: 8px;">{{ app()->getLocale() === 'ar' ? 'ملاحظات' : 'Notes' }}</label>
                            <textarea name="notes" id="edit_notes" class="form-control" rows="3" style="border-radius: 12px; border: 1px solid #e2e8f0; padding: 12px 16px; transition: all 0.3s ease;" onfocus="this.style.borderColor='#00A89C'; this.style.boxShadow='0 0 0 3px rgba(0,168,156,0.1)'" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="background: #f8fafc; border-top: 2px solid #f1f5f9; border-radius: 0 0 20px 20px; padding: 20px 30px;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 12px; padding: 10px 25px; font-weight: 700; border: none; background: #e2e8f0; color: #475569;">{{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}</button>
                    <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%); border: none; border-radius: 12px; padding: 10px 30px; font-weight: 700; box-shadow: 0 4px 15px rgba(0, 168, 156, 0.3);">{{ app()->getLocale() === 'ar' ? 'حفظ التعديلات' : 'Save Changes' }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Toggle account children visibility
    function toggleAccountChildren(event, childrenId) {
        event.stopPropagation();
        const children = document.getElementById(childrenId);
        const toggle = event.currentTarget;
        
        if (children) {
            children.classList.toggle('collapsed');
            toggle.classList.toggle('collapsed');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Search functionality
        const searchInput = document.getElementById('accountSearch');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                document.querySelectorAll('.account-card').forEach(card => {
                    const accountName = card.textContent.toLowerCase();
                    const accountCode = card.querySelector('.account-code-badge')?.textContent.toLowerCase() || '';
                    if (accountName.includes(searchTerm) || accountCode.includes(searchTerm)) {
                        card.closest('.account-node').style.display = '';
                        // Expand parent nodes
                        let parent = card.closest('.account-children');
                        while (parent) {
                            parent.classList.remove('collapsed');
                            const parentNode = parent.closest('.account-node');
                            if (parentNode) {
                                const toggle = parentNode.querySelector('.account-toggle');
                                if (toggle) toggle.classList.remove('collapsed');
                            }
                            parent = parentNode?.closest('.account-children');
                        }
                    } else {
                        card.closest('.account-node').style.display = 'none';
                    }
                });
            });
        }

        // Filter by type
        const typeFilter = document.getElementById('accountTypeFilter');
        if (typeFilter) {
            typeFilter.addEventListener('change', function() {
                const selectedType = this.value;
                document.querySelectorAll('.account-card').forEach(card => {
                    if (!selectedType || card.getAttribute('data-type') === selectedType) {
                        card.closest('.account-node').style.display = '';
                    } else {
                        card.closest('.account-node').style.display = 'none';
                    }
                });
            });
        }
    });

    function expandAll() {
        document.querySelectorAll('.account-children').forEach(children => {
            children.classList.remove('collapsed');
        });
        document.querySelectorAll('.account-toggle').forEach(toggle => {
            toggle.classList.remove('collapsed');
        });
    }

    function collapseAll() {
        document.querySelectorAll('.account-children').forEach(children => {
            children.classList.add('collapsed');
        });
        document.querySelectorAll('.account-toggle').forEach(toggle => {
            toggle.classList.add('collapsed');
        });
    }
    
    // Make sure toggle works on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize all toggles
        document.querySelectorAll('.account-toggle').forEach(toggle => {
            const childrenId = toggle.getAttribute('data-toggle-id');
            if (childrenId) {
                const children = document.getElementById(childrenId);
                if (children && children.classList.contains('collapsed')) {
                    toggle.classList.add('collapsed');
                }
            }
        });
    });

    function openEditModal(accountData) {
        // Set form action
        const baseUrl = '{{ url("/accounting/accounts") }}';
        document.getElementById('editAccountForm').action = baseUrl + '/' + accountData.id;
        
        // Fill form fields
        document.getElementById('edit_code').value = accountData.code || '';
        document.getElementById('edit_name_ar').value = accountData.name_ar || '';
        document.getElementById('edit_name_en').value = accountData.name_en || '';
        document.getElementById('edit_account_type').value = accountData.account_type || 'asset';
        document.getElementById('edit_account_category').value = accountData.account_category || '';
        document.getElementById('edit_balance_type').value = accountData.balance_type || 'debit';
        document.getElementById('edit_parent_id').value = accountData.parent_id || '';
        document.getElementById('edit_opening_balance').value = accountData.opening_balance || 0;
        document.getElementById('edit_notes').value = accountData.notes || '';
        document.getElementById('edit_is_active').value = accountData.is_active;
        
        // Show modal
        const modal = new bootstrap.Modal(document.getElementById('editAccountModal'));
        modal.show();
    }
</script>
@endpush
