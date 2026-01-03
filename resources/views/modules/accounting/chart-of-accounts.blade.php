@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'شجرة الحسابات' : 'Chart of Accounts')
@section('module-color', '#10b981')
@section('module-icon', 'bi-diagram-3-fill')

@section('styles')
<style>
    .account-tree {
        background: white;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        border: 1px solid rgba(30, 58, 95, 0.08);
    }
    
    .account-item {
        padding: 16px 20px;
        margin: 8px 0;
        border-radius: 12px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        border: 1px solid transparent;
        background: #fafbfc;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    
    .account-item:hover {
        background: linear-gradient(135deg, rgba(0, 168, 156, 0.05) 0%, rgba(59, 130, 246, 0.05) 100%);
        transform: translateX({{ app()->getLocale() === 'ar' ? '-8px' : '8px' }});
        border-color: rgba(0, 168, 156, 0.2);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }
    
    .account-item.parent {
        font-weight: 800;
        color: #1e3a5f;
        background: linear-gradient(135deg, rgba(0, 168, 156, 0.08) 0%, rgba(59, 130, 246, 0.08) 100%);
        border: 1px solid rgba(0, 168, 156, 0.15);
    }
    
    .account-item.child {
        padding-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 40px;
        color: #475569;
        font-weight: 600;
    }
    
    .account-item.grandchild {
        padding-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 70px;
        color: #64748b;
        font-weight: 500;
    }
    
    .account-info {
        display: flex;
        align-items: center;
        flex: 1;
    }
    
    .account-code {
        font-weight: 700;
        color: #00A89C;
        margin-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}: 15px;
        padding: 4px 12px;
        background: rgba(0, 168, 156, 0.1);
        border-radius: 8px;
        font-size: 0.9rem;
        min-width: 80px;
        text-align: center;
    }
    
    .account-name {
        font-weight: inherit;
        flex: 1;
    }
    
    .account-balance {
        font-weight: 700;
        color: #3b82f6;
        padding: 6px 16px;
        background: rgba(59, 130, 246, 0.1);
        border-radius: 10px;
        font-size: 0.95rem;
    }
    
    [dir="ltr"] .account-balance {
        float: right;
    }
</style>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-12">
        <div class="accounting-table">
            <div class="accounting-card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-diagram-3-fill"></i>
                    {{ app()->getLocale() === 'ar' ? 'شجرة الحسابات' : 'Chart of Accounts' }}
                </h5>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAccountModal" style="background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%); border: none; border-radius: 12px; padding: 10px 20px; font-weight: 700; box-shadow: 0 4px 15px rgba(0, 168, 156, 0.3);">
                    <i class="bi bi-plus-circle {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
                    {{ app()->getLocale() === 'ar' ? 'إضافة حساب' : 'Add Account' }}
                </button>
            </div>
            <div class="accounting-card-body">
                <div class="account-tree">
                    @if($accounts && $accounts->count() > 0)
                        @foreach($accounts as $account)
                            @include('modules.accounting.partials.account-tree-item', ['account' => $account, 'level' => 0])
                        @endforeach
                    @else
                        <div class="p-5 text-center">
                            <div style="width: 80px; height: 80px; border-radius: 20px; background: linear-gradient(135deg, rgba(0, 168, 156, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%); display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: #00A89C; font-size: 2.5rem;">
                                <i class="bi bi-diagram-3"></i>
                            </div>
                            <h5 style="color: #1e3a5f; font-weight: 800; margin-bottom: 10px;">{{ app()->getLocale() === 'ar' ? 'لا توجد حسابات' : 'No Accounts' }}</h5>
                            <p style="color: #64748b; margin-bottom: 25px;">{{ app()->getLocale() === 'ar' ? 'ابدأ بإضافة حساب جديد للمتابعة' : 'Start by adding a new account to continue' }}</p>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAccountModal" style="background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%); border: none; border-radius: 12px; padding: 12px 30px; font-weight: 700; box-shadow: 0 4px 15px rgba(0, 168, 156, 0.3);">
                                <i class="bi bi-plus-circle {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
                                {{ app()->getLocale() === 'ar' ? 'إضافة حساب جديد' : 'Add New Account' }}
                            </button>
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
            <form action="{{ route('accounting.accounts.create') }}" method="POST">
                @csrf
                <div class="modal-body" style="padding: 30px;">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 700; color: #1e3a5f; margin-bottom: 8px;">{{ app()->getLocale() === 'ar' ? 'كود الحساب' : 'Account Code' }} <span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control" required style="border-radius: 12px; border: 1px solid #e2e8f0; padding: 12px 16px; transition: all 0.3s ease;" onfocus="this.style.borderColor='#00A89C'; this.style.boxShadow='0 0 0 3px rgba(0,168,156,0.1)'" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 700; color: #1e3a5f; margin-bottom: 8px;">{{ app()->getLocale() === 'ar' ? 'الحساب الأب' : 'Parent Account' }}</label>
                            <select name="parent_id" class="form-select" style="border-radius: 12px; border: 1px solid #e2e8f0; padding: 12px 16px; transition: all 0.3s ease;" onfocus="this.style.borderColor='#00A89C'; this.style.boxShadow='0 0 0 3px rgba(0,168,156,0.1)'" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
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
@endsection

