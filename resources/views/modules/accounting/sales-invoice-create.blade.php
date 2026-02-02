@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'إنشاء فاتورة مبيعات' : 'Create Sales Invoice')

@section('content')
@php $tenant = isset($tenant) ? $tenant : app('tenant'); @endphp
@if(!$tenant->isZatcaReadyForInvoicing())
    <div class="alert alert-warning d-flex align-items-center flex-wrap gap-3 mb-4" style="border-radius: 12px;">
        <i class="bi bi-exclamation-triangle-fill flex-shrink-0" style="font-size: 1.5rem;"></i>
        <div class="flex-grow-1" style="min-width: 200px;">
            <strong>{{ app()->getLocale() === 'ar' ? 'لا يمكن اعتماد الفاتورة قبل تفعيل ربط ZATCA' : 'Cannot approve invoice before ZATCA is connected' }}</strong>
            <p class="mb-0 mt-1">{{ app()->getLocale() === 'ar' ? 'يمكنك إنشاء الفاتورة وحفظها كمسودة، لكن لإصدارها (اعتمادها) يجب إكمال إعداد الفوترة الإلكترونية من صفحة إعدادات ZATCA.' : 'You can create and save the invoice as draft, but to issue (approve) it you must complete e-invoicing setup from ZATCA settings page.' }}</p>
        </div>
        @if(auth()->user() && in_array(auth()->user()->role, ['owner', 'admin', 'accountant']))
            <a href="{{ url('/settings/zatca') }}" class="btn btn-warning flex-shrink-0" style="text-decoration: none; white-space: nowrap;">{{ app()->getLocale() === 'ar' ? 'إعدادات الضريبة / ZATCA' : 'Tax / ZATCA Settings' }}</a>
        @else
            <span class="badge bg-secondary flex-shrink-0" style="font-size: 0.9rem;">{{ app()->getLocale() === 'ar' ? 'تواصل مع المالك أو المدير للوصول' : 'Contact owner/admin for access' }}</span>
        @endif
    </div>
@endif
@if(isset($isMappingConfigured) && !$isMappingConfigured)
    <div class="alert alert-danger d-flex align-items-center flex-wrap gap-3 mb-4" style="border-radius: 12px;">
        <i class="bi bi-diagram-3 flex-shrink-0" style="font-size: 1.5rem;"></i>
        <div class="flex-grow-1" style="min-width: 200px;">
            <strong>{{ app()->getLocale() === 'ar' ? 'لا يمكن اعتماد الفاتورة قبل تكوين ربط الحسابات' : 'Cannot approve invoice until Account Mapping is configured' }}</strong>
            <p class="mb-0 mt-1">{{ app()->getLocale() === 'ar' ? 'يجب تحديد حساب الذمم المدينة، حساب الإيرادات، وحساب ضريبة المخرجات من المحاسبة → الإعدادات → ربط الحسابات.' : 'You must set AR Control, Sales Revenue, and VAT Payable accounts in Accounting → Settings → Account Mapping.' }}</p>
        </div>
        @if(auth()->user() && in_array(auth()->user()->role, ['owner', 'admin', 'accountant']))
            <a href="{{ url('/accounting/settings/account-mapping') }}" class="btn btn-danger flex-shrink-0" style="text-decoration: none; white-space: nowrap;">{{ app()->getLocale() === 'ar' ? 'ربط الحسابات' : 'Account Mapping' }}</a>
        @endif
    </div>
@endif

<div class="invoice-create-wrapper">
    <div class="card shadow-sm border-0" style="border-radius: 16px; overflow: hidden;">
        <div class="card-header py-4" style="background: linear-gradient(135deg, #1e3a5f 0%, #0f2744 100%); color: white; border: none;">
            <div class="d-flex align-items-center justify-content-between">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-plus-circle-fill me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'إنشاء فاتورة مبيعات جديدة' : 'Create New Sales Invoice' }}
                </h5>
                <span class="badge bg-light text-dark fs-6">{{ $invoiceNumber }}</span>
            </div>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('accounting.sales-invoice.store') }}" method="POST" id="invoiceForm">
                @csrf
                <input type="hidden" name="invoice_number" value="{{ $invoiceNumber }}">

                <!-- بيانات الفاتورة -->
                <div class="section-card mb-4">
                    <div class="section-header">
                        <i class="bi bi-info-circle-fill"></i>
                        {{ app()->getLocale() === 'ar' ? 'بيانات الفاتورة' : 'Invoice Details' }}
                    </div>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'التاريخ' : 'Date' }} <span class="text-danger">*</span></label>
                            <input type="date" name="invoice_date" class="form-control" value="{{ old('invoice_date', date('Y-m-d')) }}" required>
                            @error('invoice_date')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'تاريخ الاستحقاق' : 'Due Date' }}</label>
                            <input type="date" name="due_date" class="form-control" value="{{ old('due_date') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'نوع الفاتورة' : 'Invoice Type' }} <span class="text-danger">*</span></label>
                            <select name="invoice_type" id="invoice_type" class="form-select" required>
                                <option value="فاتورة_ضريبية" {{ old('invoice_type', 'فاتورة_ضريبية') === 'فاتورة_ضريبية' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'فاتورة ضريبية (B2B)' : 'Tax Invoice (B2B)' }}</option>
                                <option value="فاتورة_مبسطة" {{ old('invoice_type') === 'فاتورة_مبسطة' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'فاتورة مبسطة (B2C)' : 'Simplified (B2C)' }}</option>
                                <option value="فاتورة_تصدير" {{ old('invoice_type') === 'فاتورة_تصدير' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'فاتورة تصدير (0% ضريبة)' : 'Export (0% VAT)' }}</option>
                            </select>
                            <small class="text-muted d-block mt-1" id="invoiceTypeHelp">{{ app()->getLocale() === 'ar' ? 'الفاتورة الضريبية (B2B) تتطلب الرقم الضريبي للعميل (15 رقم)' : 'Tax invoice (B2B) requires customer VAT number (15 digits)' }}</small>
                        </div>
                    </div>
                </div>

                <!-- بيانات العميل -->
                <div class="section-card mb-4">
                    <div class="section-header d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-person-fill"></i> {{ app()->getLocale() === 'ar' ? 'بيانات العميل' : 'Customer Details' }}</span>
                        <a href="{{ url('/accounting/customers') }}" class="btn btn-sm btn-outline-secondary me-2" target="_blank">{{ app()->getLocale() === 'ar' ? 'إدارة العملاء' : 'Manage Customers' }}</a>
                        <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#addCustomerModal" id="btnAddCustomer">
                            <i class="bi bi-person-plus-fill"></i> {{ app()->getLocale() === 'ar' ? 'إضافة عميل جديد' : 'Add Customer' }}
                        </button>
                    </div>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'اختر عميلاً (اختياري)' : 'Select Customer (optional)' }}</label>
                            <select id="customer_select" class="form-select select-searchable">
                                <option value="">{{ app()->getLocale() === 'ar' ? '— أو أدخل بيانات يدوياً —' : '— Or enter manually —' }}</option>
                                @foreach($customers ?? [] as $c)
                                    <option value="{{ $c->id }}" data-account-id="{{ $c->accounting_account_id ?? '' }}"
                                        data-name="{{ $c->name }}"
                                        data-vat="{{ $c->vat_number ?? '' }}"
                                        data-email="{{ $c->email ?? '' }}"
                                        data-phone="{{ $c->phone ?? '' }}"
                                        data-address="{{ $c->address ?? '' }}">
                                        {{ $c->name }}{{ $c->accountingAccount ? ' (' . $c->accountingAccount->code . ')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <input type="hidden" name="customer_id" id="customer_id" value="{{ old('customer_id') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'حساب الذمم المدينة' : 'Receivable Account' }} <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <select name="receivable_account_id" id="receivable_account_id" class="form-select select-searchable" required>
                                    <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الحساب' : 'Select Account' }}</option>
                                    @foreach($receivableAccounts as $account)
                                        <option value="{{ $account->id }}" {{ old('receivable_account_id') == $account->id ? 'selected' : '' }}>
                                            {{ $account->code }} - {{ app()->getLocale() === 'ar' ? ($account->name_ar ?? $account->name_en) : ($account->name_en ?? $account->name_ar) }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#addCustomerModal" title="{{ app()->getLocale() === 'ar' ? 'إضافة عميل' : 'Add Customer' }}">
                                    <i class="bi bi-plus-lg"></i>
                                </button>
                            </div>
                            @error('receivable_account_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'اسم العميل' : 'Customer Name' }} <span class="text-danger">*</span></label>
                            <input type="text" name="customer_name" id="customer_name" class="form-control" value="{{ old('customer_name') }}" required placeholder="{{ app()->getLocale() === 'ar' ? 'اسم العميل' : 'Customer name' }}">
                            @error('customer_name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الرقم الضريبي' : 'Tax Number' }} <span id="taxNumberRequired" class="text-danger d-none">*</span></label>
                            <input type="text" name="customer_tax_number" id="customer_tax_number" class="form-control" value="{{ old('customer_tax_number') }}" placeholder="{{ app()->getLocale() === 'ar' ? '15 رقم - يبدأ وينتهي بـ 3 (للفاتورة الضريبية)' : '15 digits, starts and ends with 3 (for tax invoice)' }}" maxlength="15">
                            <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'مطلوب للفاتورة الضريبية (B2B)' : 'Required for tax invoice (B2B)' }}</small>
                            @error('customer_tax_number')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الهاتف' : 'Phone' }}</label>
                            <input type="text" name="customer_phone" id="customer_phone" class="form-control" value="{{ old('customer_phone') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني' : 'Email' }}</label>
                            <input type="email" name="customer_email" id="customer_email" class="form-control" value="{{ old('customer_email') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'العنوان' : 'Address' }}</label>
                            <input type="text" name="customer_address" id="customer_address" class="form-control" value="{{ old('customer_address') }}">
                        </div>
                    </div>
                </div>

                <!-- الحسابات المحاسبية -->
                <div class="section-card mb-4">
                    <div class="section-header"><i class="bi bi-diagram-3-fill"></i> {{ app()->getLocale() === 'ar' ? 'الحسابات المحاسبية' : 'Linked Accounts' }}</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'حساب الإيرادات' : 'Revenue Account' }} <span class="text-danger">*</span></label>
                            <select name="revenue_account_id" id="revenue_account_id" class="form-select select-searchable" required>
                                <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الحساب' : 'Select Account' }}</option>
                                @foreach($revenueAccounts as $account)
                                    <option value="{{ $account->id }}" {{ old('revenue_account_id') == $account->id ? 'selected' : '' }}>
                                        {{ $account->code }} - {{ app()->getLocale() === 'ar' ? $account->name_ar : $account->name_en }}
                                    </option>
                                @endforeach
                            </select>
                            @error('revenue_account_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'حساب ضريبة القيمة المضافة' : 'VAT Account' }}</label>
                            <select name="vat_account_id" id="vat_account_id" class="form-select select-searchable">
                                <option value="">{{ app()->getLocale() === 'ar' ? 'اختياري - يختار تلقائياً عند وجود ضريبة' : 'Optional - auto-select when VAT > 0' }}</option>
                                @foreach($vatAccounts as $account)
                                    <option value="{{ $account->id }}" {{ old('vat_account_id', $defaultVatAccountId ?? '') == $account->id ? 'selected' : '' }}>
                                        {{ $account->code }} - {{ app()->getLocale() === 'ar' ? $account->name_ar : $account->name_en }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'مطلوب عند وجود ضريبة (فاتورة ضريبية أو مبسطة)' : 'Required when VAT applies' }}</small>
                        </div>
                    </div>
                </div>

                <!-- بنود الفاتورة -->
                <div class="section-card mb-4">
                    <div class="section-header d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-list-ul"></i> {{ app()->getLocale() === 'ar' ? 'بنود الفاتورة' : 'Invoice Items' }}</span>
                        <button type="button" class="btn btn-sm btn-primary" id="addItemBtn">
                            <i class="bi bi-plus-lg"></i> {{ app()->getLocale() === 'ar' ? 'إضافة بند' : 'Add Item' }}
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle" id="itemsTable">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 40%;">{{ app()->getLocale() === 'ar' ? 'الوصف' : 'Description' }}</th>
                                    <th style="width: 12%;">{{ app()->getLocale() === 'ar' ? 'الكمية' : 'Qty' }}</th>
                                    <th style="width: 12%;">{{ app()->getLocale() === 'ar' ? 'الوحدة' : 'Unit' }}</th>
                                    <th style="width: 15%;">{{ app()->getLocale() === 'ar' ? 'السعر' : 'Price' }}</th>
                                    <th style="width: 12%;">{{ app()->getLocale() === 'ar' ? 'الإجمالي' : 'Total' }}</th>
                                    <th style="width: 9%;"></th>
                                </tr>
                            </thead>
                            <tbody id="itemsBody">
                                <tr class="item-row" data-index="0">
                                    <td><input type="text" name="items[0][description]" class="form-control form-control-sm" required placeholder="{{ app()->getLocale() === 'ar' ? 'وصف البند' : 'Item description' }}"></td>
                                    <td><input type="number" name="items[0][quantity]" class="form-control form-control-sm item-qty" step="0.01" min="0.01" value="1" required></td>
                                    <td><input type="text" name="items[0][unit]" class="form-control form-control-sm" placeholder="{{ app()->getLocale() === 'ar' ? 'قطعة' : 'pcs' }}"></td>
                                    <td><input type="number" name="items[0][unit_price]" class="form-control form-control-sm item-price" step="0.01" min="0" value="0" required></td>
                                    <td><input type="text" class="form-control form-control-sm item-total bg-light" readonly value="0.00"></td>
                                    <td><button type="button" class="btn btn-sm btn-outline-danger remove-item-btn" disabled><i class="bi bi-trash"></i></button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- المجاميع والملاحظات -->
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'ملاحظات' : 'Notes' }}</label>
                        <textarea name="notes" id="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <div class="totals-box p-4 rounded-3 bg-light border">
                            <div class="d-flex justify-content-between mb-2">
                                <span>{{ app()->getLocale() === 'ar' ? 'المجموع الفرعي' : 'Subtotal' }}:</span>
                                <strong id="subtotalVal">0.00</strong>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span>{{ app()->getLocale() === 'ar' ? 'الخصم' : 'Discount' }}:</span>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="number" name="discount_amount" id="discountAmount" class="form-control form-control-sm" style="width: 90px;" step="0.01" min="0" value="0">
                                    <strong id="discountVal">0.00</strong>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span>{{ app()->getLocale() === 'ar' ? 'ضريبة القيمة المضافة' : 'VAT' }} (%):</span>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="number" name="vat_rate" id="vatRate" class="form-control form-control-sm" style="width: 70px;" step="0.01" min="0" max="100" value="{{ old('vat_rate', config('merp.vat.rate', 15)) }}" data-default-rate="{{ config('merp.vat.rate', 15) }}">
                                    <strong id="vatVal">0.00</strong>
                                </div>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between fs-5 fw-bold text-primary">
                                <span>{{ app()->getLocale() === 'ar' ? 'الإجمالي' : 'Total' }}:</span>
                                <span id="grandTotalVal">0.00</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('accounting.sales-invoices') }}" class="btn btn-secondary px-4">{{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}</a>
                    <button type="submit" class="btn btn-primary px-4" style="background: linear-gradient(135deg, #00A89C 0%, #0d9488 100%); border: none;">
                        <i class="bi bi-check-lg me-2"></i>{{ app()->getLocale() === 'ar' ? 'حفظ الفاتورة' : 'Save Invoice' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal إضافة عميل -->
<div class="modal fade" id="addCustomerModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #1e3a5f 0%, #0f2744 100%); color: white;">
                <h5 class="modal-title">
                    <i class="bi bi-person-plus-fill me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'إضافة عميل جديد' : 'Add New Customer' }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-3">{{ app()->getLocale() === 'ar' ? 'يتم إضافة العميل كحساب فرعي في شجرة الحسابات (الذمم المدينة) لمعرفة الأرصدة.' : 'Customer will be added as a sub-account under receivables in the chart of accounts.' }}</p>
                <form id="addCustomerForm">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الحساب الأب (الذمم المدينة)' : 'Parent Account' }} <span class="text-danger">*</span></label>
                        <select name="parent_account_id" id="modal_parent_account" class="form-select select-searchable" required>
                            <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الحساب' : 'Select' }}</option>
                            @foreach($parentReceivableAccounts ?? [] as $acc)
                                <option value="{{ $acc->id }}">{{ $acc->code }} - {{ app()->getLocale() === 'ar' ? ($acc->name_ar ?? $acc->name_en) : ($acc->name_en ?? $acc->name_ar) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'اسم العميل' : 'Customer Name' }} <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="modal_customer_name" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الرقم الضريبي' : 'Tax Number' }}</label>
                            <input type="text" name="tax_number" id="modal_tax" class="form-control">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الهاتف' : 'Phone' }}</label>
                            <input type="text" name="phone" id="modal_phone" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني' : 'Email' }}</label>
                        <input type="email" name="email" id="modal_email" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'العنوان' : 'Address' }}</label>
                        <input type="text" name="address" id="modal_address" class="form-control">
                    </div>
                    <div id="addCustomerError" class="alert alert-danger d-none"></div>
                    <div id="addCustomerSuccess" class="alert alert-success d-none"></div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}</button>
                <button type="button" class="btn btn-success" id="submitAddCustomer">
                    <i class="bi bi-check-lg me-1"></i>{{ app()->getLocale() === 'ar' ? 'إضافة العميل' : 'Add Customer' }}
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.section-card { background: #f8fafc; border-radius: 12px; padding: 20px; border: 1px solid #e2e8f0; }
.section-header { font-weight: 700; color: #1e3a5f; margin-bottom: 15px; font-size: 1rem; }
.section-header i { color: #00A89C; margin-left: 8px; }
[dir="rtl"] .section-header i { margin-left: 0; margin-right: 8px; }
.totals-box { min-height: 180px; }
#itemsTable input.form-control { min-width: 60px; }
</style>
@endsection

@section('scripts')
<script>
(function() {
    let itemIndex = 1;
    const itemsBody = document.getElementById('itemsBody');
    const addItemBtn = document.getElementById('addItemBtn');
    const discountInput = document.getElementById('discountAmount');
    const vatInput = document.getElementById('vatRate');

    function calcRowTotal(row) {
        const qty = parseFloat(row.querySelector('.item-qty').value) || 0;
        const price = parseFloat(row.querySelector('.item-price').value) || 0;
        const total = (qty * price).toFixed(2);
        row.querySelector('.item-total').value = total;
        return qty * price;
    }

    function calcTotals() {
        let subtotal = 0;
        document.querySelectorAll('#itemsBody .item-row').forEach(row => {
            subtotal += calcRowTotal(row);
        });
        const discount = parseFloat(discountInput.value) || 0;
        const vatRate = parseFloat(vatInput.value) || 0;
        const vatAmount = (subtotal - discount) * (vatRate / 100);
        const grand = subtotal - discount + vatAmount;

        document.getElementById('subtotalVal').textContent = subtotal.toFixed(2);
        document.getElementById('discountVal').textContent = discount.toFixed(2);
        document.getElementById('vatVal').textContent = vatAmount.toFixed(2);
        document.getElementById('grandTotalVal').textContent = grand.toFixed(2);
    }

    function updateRemoveButtons() {
        const rows = document.querySelectorAll('#itemsBody .item-row');
        rows.forEach((row, i) => {
            const btn = row.querySelector('.remove-item-btn');
            if (btn) btn.disabled = rows.length <= 1;
        });
    }

    function addRow() {
        const tpl = `
            <tr class="item-row" data-index="${itemIndex}">
                <td><input type="text" name="items[${itemIndex}][description]" class="form-control form-control-sm" required placeholder="{{ app()->getLocale() === 'ar' ? 'وصف البند' : 'Item description' }}"></td>
                <td><input type="number" name="items[${itemIndex}][quantity]" class="form-control form-control-sm item-qty" step="0.01" min="0.01" value="1" required></td>
                <td><input type="text" name="items[${itemIndex}][unit]" class="form-control form-control-sm" placeholder="{{ app()->getLocale() === 'ar' ? 'قطعة' : 'pcs' }}"></td>
                <td><input type="number" name="items[${itemIndex}][unit_price]" class="form-control form-control-sm item-price" step="0.01" min="0" value="0" required></td>
                <td><input type="text" class="form-control form-control-sm item-total bg-light" readonly value="0.00"></td>
                <td><button type="button" class="btn btn-sm btn-outline-danger remove-item-btn"><i class="bi bi-trash"></i></button></td>
            </tr>
        `;
        itemsBody.insertAdjacentHTML('beforeend', tpl);
        const newRow = itemsBody.lastElementChild;
        newRow.querySelector('.item-qty').addEventListener('input', () => { calcTotals(); });
        newRow.querySelector('.item-price').addEventListener('input', () => { calcTotals(); });
        itemIndex++;
        updateRemoveButtons();
        calcTotals();
    }

    addItemBtn.addEventListener('click', addRow);

    itemsBody.addEventListener('click', function(e) {
        const btn = e.target.closest('.remove-item-btn');
        if (!btn || btn.disabled) return;
        const row = btn.closest('.item-row');
        if (row && document.querySelectorAll('#itemsBody .item-row').length > 1) {
            row.remove();
            updateRemoveButtons();
            calcTotals();
        }
    });

    document.querySelectorAll('#itemsBody .item-row').forEach(row => {
        row.querySelector('.item-qty')?.addEventListener('input', calcTotals);
        row.querySelector('.item-price')?.addEventListener('input', calcTotals);
    });
    discountInput.addEventListener('input', calcTotals);
    vatInput.addEventListener('input', calcTotals);
    calcTotals();

    // تحديث نسبة الضريبة وبيانات العميل حسب نوع الفاتورة (ZATCA/Saudi)
    const invoiceTypeEl = document.getElementById('invoice_type');
    const vatRateEl = document.getElementById('vatRate');
    const taxNumberInput = document.getElementById('customer_tax_number');
    const taxNumberRequired = document.getElementById('taxNumberRequired');
    const defaultVatRate = parseFloat(vatRateEl.dataset.defaultRate || '15');

    function updateByInvoiceType() {
        const type = invoiceTypeEl.value;
        if (type === 'فاتورة_تصدير') {
            vatRateEl.value = 0;
            vatRateEl.readOnly = true;
            taxNumberRequired.classList.add('d-none');
            taxNumberInput.removeAttribute('required');
        } else {
            vatRateEl.readOnly = false;
            if (!vatRateEl.value || parseFloat(vatRateEl.value) === 0) vatRateEl.value = defaultVatRate;
            if (type === 'فاتورة_ضريبية') {
                taxNumberRequired.classList.remove('d-none');
                taxNumberInput.setAttribute('required', 'required');
            } else {
                taxNumberRequired.classList.add('d-none');
                taxNumberInput.removeAttribute('required');
            }
        }
        calcTotals();
    }
    updateByInvoiceType();
    invoiceTypeEl.addEventListener('change', updateByInvoiceType);

    // اختيار عميل - ملء الحقول تلقائياً
    const customerSelect = document.getElementById('customer_select');
    if (customerSelect) {
        customerSelect.addEventListener('change', function() {
            const opt = this.options[this.selectedIndex];
            if (!opt || !opt.value) {
                document.getElementById('customer_id').value = '';
                return;
            }
            document.getElementById('customer_id').value = opt.value;
            document.getElementById('receivable_account_id').value = opt.dataset.accountId || '';
            document.getElementById('customer_name').value = opt.dataset.name || '';
            document.getElementById('customer_tax_number').value = opt.dataset.vat || '';
            document.getElementById('customer_email').value = opt.dataset.email || '';
            document.getElementById('customer_phone').value = opt.dataset.phone || '';
            document.getElementById('customer_address').value = opt.dataset.address || '';
        });
    }

    // Sync receivable select with customer name
    document.getElementById('receivable_account_id').addEventListener('change', function() {
        const sel = this.options[this.selectedIndex];
        if (sel && sel.value && !document.getElementById('customer_name').value) {
            document.getElementById('customer_name').value = sel.text.split(' - ').slice(1).join(' - ').trim() || '';
        }
    });

    // Modal: Add Customer
    document.getElementById('submitAddCustomer').addEventListener('click', function() {
        const form = document.getElementById('addCustomerForm');
        const errEl = document.getElementById('addCustomerError');
        const successEl = document.getElementById('addCustomerSuccess');
        errEl.classList.add('d-none');
        successEl.classList.add('d-none');

        const fd = new FormData(form);
        const token = form.querySelector('input[name="_token"]')?.value || document.querySelector('meta[name="csrf-token"]')?.content || '';

        fetch('{{ url("/accounting/customers/quick-add") }}', {
            method: 'POST',
            body: fd,
            credentials: 'same-origin',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token
            }
        })
        .then(async r => {
            const text = await r.text();
            let data = {};
            try { data = JSON.parse(text); } catch(e) { console.error('Response not JSON:', text.slice(0, 200)); }
            if (!r.ok) {
                const msg = (data && data.message) || (r.status === 419 ? '{{ app()->getLocale() === "ar" ? "انتهت صلاحية الجلسة. حدّث الصفحة وحاول مرة أخرى." : "Session expired. Refresh the page and try again." }}' : ('HTTP ' + r.status));
                console.error('Quick-add error:', r.status, data);
                return { success: false, message: msg };
            }
            return data;
        })
        .then(data => {
            if (data && data.success && data.account) {
                const opt = document.createElement('option');
                opt.value = data.account.id;
                opt.textContent = data.account.code + ' - ' + (document.documentElement.lang === 'ar' ? data.account.name_ar : data.account.name_en);
                opt.selected = true;
                document.getElementById('receivable_account_id').appendChild(opt);
                document.getElementById('receivable_account_id').value = data.account.id;
                document.getElementById('customer_name').value = form.querySelector('[name="name"]').value;
                document.getElementById('customer_tax_number').value = form.querySelector('[name="tax_number"]').value || '';
                document.getElementById('customer_phone').value = form.querySelector('[name="phone"]').value || '';
                document.getElementById('customer_email').value = form.querySelector('[name="email"]').value || '';
                document.getElementById('customer_address').value = form.querySelector('[name="address"]').value || '';
                if (data.customer && document.getElementById('customer_select')) {
                    const custOpt = document.createElement('option');
                    custOpt.value = data.customer.id;
                    custOpt.dataset.accountId = data.account.id;
                    custOpt.dataset.name = data.customer.name;
                    custOpt.dataset.vat = form.querySelector('[name="tax_number"]').value || '';
                    custOpt.dataset.email = form.querySelector('[name="email"]').value || '';
                    custOpt.dataset.phone = form.querySelector('[name="phone"]').value || '';
                    custOpt.dataset.address = form.querySelector('[name="address"]').value || '';
                    custOpt.textContent = data.customer.name + ' (' + data.account.code + ')';
                    custOpt.selected = true;
                    document.getElementById('customer_select').appendChild(custOpt);
                    document.getElementById('customer_id').value = data.customer.id;
                }
                successEl.textContent = data.message || '{{ app()->getLocale() === "ar" ? "تمت الإضافة بنجاح" : "Added successfully" }}';
                successEl.classList.remove('d-none');
                setTimeout(() => { bootstrap.Modal.getInstance(document.getElementById('addCustomerModal')).hide(); form.reset(); successEl.classList.add('d-none'); }, 1200);
            } else {
                errEl.textContent = (data && data.message) || '{{ app()->getLocale() === "ar" ? "حدث خطأ. تحقق من البيانات." : "Error. Please check the data." }}';
                errEl.classList.remove('d-none');
            }
        })
        .catch((e) => {
            errEl.textContent = '{{ app()->getLocale() === "ar" ? "حدث خطأ في الاتصال. تحقق من الاتصال بالإنترنت." : "Connection error. Check your connection." }}';
            errEl.classList.remove('d-none');
        });
    });
})();
</script>
@endsection
