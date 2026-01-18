@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'إنشاء فاتورة مبيعات' : 'Create Sales Invoice')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card" style="border-radius: 20px; border: 1px solid rgba(30, 58, 95, 0.08);">
            <div class="card-header" style="background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%); border-bottom: 2px solid #f1f5f9; border-radius: 20px 20px 0 0; padding: 20px 25px;">
                <h5 class="mb-0" style="font-weight: 800; color: #1e3a5f;">
                    <i class="bi bi-plus-circle {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}" style="color: #00A89C;"></i>
                    {{ app()->getLocale() === 'ar' ? 'إنشاء فاتورة مبيعات جديدة' : 'Create New Sales Invoice' }}
                </h5>
            </div>
            <div class="card-body" style="padding: 25px;">
                <form action="{{ route('accounting.sales-invoice.store') }}" method="POST" id="invoiceForm">
                    @csrf
                    <input type="hidden" name="invoice_number" value="{{ $invoiceNumber }}">
                    
                    <!-- بيانات الفاتورة الأساسية -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="text-primary mb-3" style="font-weight: 700;">
                                <i class="bi bi-info-circle {{ app()->getLocale() === 'ar' ? 'ms-1' : 'me-1' }}"></i>
                                {{ app()->getLocale() === 'ar' ? 'بيانات الفاتورة' : 'Invoice Details' }}
                            </h6>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'رقم الفاتورة' : 'Invoice Number' }}</label>
                            <input type="text" class="form-control" value="{{ $invoiceNumber }}" disabled style="font-weight: 700;">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'تاريخ الفاتورة' : 'Invoice Date' }} <span class="text-danger">*</span></label>
                            <input type="date" name="invoice_date" class="form-control @error('invoice_date') is-invalid @enderror" value="{{ old('invoice_date', date('Y-m-d')) }}" required>
                            @error('invoice_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'تاريخ الاستحقاق' : 'Due Date' }}</label>
                            <input type="date" name="due_date" class="form-control @error('due_date') is-invalid @enderror" value="{{ old('due_date') }}">
                            @error('due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'نوع الفاتورة' : 'Invoice Type' }} <span class="text-danger">*</span></label>
                            <select name="invoice_type" class="form-select @error('invoice_type') is-invalid @enderror" required>
                                <option value="فاتورة_ضريبية" {{ old('invoice_type') === 'فاتورة_ضريبية' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'فاتورة ضريبية' : 'Tax Invoice' }}</option>
                                <option value="فاتورة_مبسطة" {{ old('invoice_type') === 'فاتورة_مبسطة' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'فاتورة مبسطة' : 'Simplified Invoice' }}</option>
                                <option value="فاتورة_تصدير" {{ old('invoice_type') === 'فاتورة_تصدير' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'فاتورة تصدير' : 'Export Invoice' }}</option>
                            </select>
                            @error('invoice_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <!-- بيانات العميل -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="text-primary mb-3" style="font-weight: 700;">
                                <i class="bi bi-person {{ app()->getLocale() === 'ar' ? 'ms-1' : 'me-1' }}"></i>
                                {{ app()->getLocale() === 'ar' ? 'بيانات العميل' : 'Customer Details' }}
                            </h6>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'اسم العميل' : 'Customer Name' }} <span class="text-danger">*</span></label>
                            <input type="text" name="customer_name" class="form-control @error('customer_name') is-invalid @enderror" value="{{ old('customer_name') }}" required>
                            @error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الرقم الضريبي' : 'Tax Number' }}</label>
                            <input type="text" name="customer_tax_number" class="form-control @error('customer_tax_number') is-invalid @enderror" value="{{ old('customer_tax_number') }}">
                            @error('customer_tax_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الهاتف' : 'Phone' }}</label>
                            <input type="text" name="customer_phone" class="form-control @error('customer_phone') is-invalid @enderror" value="{{ old('customer_phone') }}">
                            @error('customer_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'العنوان' : 'Address' }}</label>
                            <input type="text" name="customer_address" class="form-control @error('customer_address') is-invalid @enderror" value="{{ old('customer_address') }}">
                            @error('customer_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني' : 'Email' }}</label>
                            <input type="email" name="customer_email" class="form-control @error('customer_email') is-invalid @enderror" value="{{ old('customer_email') }}">
                            @error('customer_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <!-- الحسابات المحاسبية -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="text-primary mb-3" style="font-weight: 700;">
                                <i class="bi bi-diagram-3 {{ app()->getLocale() === 'ar' ? 'ms-1' : 'me-1' }}"></i>
                                {{ app()->getLocale() === 'ar' ? 'الحسابات المحاسبية' : 'Linked Accounts' }}
                            </h6>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'حساب العملاء (الذمم المدينة)' : 'Receivable Account' }} <span class="text-danger">*</span></label>
                            <select name="receivable_account_id" class="form-select @error('receivable_account_id') is-invalid @enderror" required>
                                <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الحساب' : 'Select Account' }}</option>
                                @foreach($receivableAccounts as $account)
                                    <option value="{{ $account->id }}" {{ old('receivable_account_id') == $account->id ? 'selected' : '' }}>
                                        {{ $account->code }} - {{ app()->getLocale() === 'ar' ? $account->name_ar : $account->name_en }}
                                    </option>
                                @endforeach
                            </select>
                            @error('receivable_account_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'حساب الإيرادات' : 'Revenue Account' }} <span class="text-danger">*</span></label>
                            <select name="revenue_account_id" class="form-select @error('revenue_account_id') is-invalid @enderror" required>
                                <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الحساب' : 'Select Account' }}</option>
                                @foreach($revenueAccounts as $account)
                                    <option value="{{ $account->id }}" {{ old('revenue_account_id') == $account->id ? 'selected' : '' }}>
                                        {{ $account->code }} - {{ app()->getLocale() === 'ar' ? $account->name_ar : $account->name_en }}
                                    </option>
                                @endforeach
                            </select>
                            @error('revenue_account_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'حساب ضريبة القيمة المضافة' : 'VAT Account' }}</label>
                            <select name="vat_account_id" class="form-select @error('vat_account_id') is-invalid @enderror">
                                <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الحساب (اختياري)' : 'Select Account (Optional)' }}</option>
                                @foreach($vatAccounts as $account)
                                    <option value="{{ $account->id }}" {{ old('vat_account_id') == $account->id ? 'selected' : '' }}>
                                        {{ $account->code }} - {{ app()->getLocale() === 'ar' ? $account->name_ar : $account->name_en }}
                                    </option>
                                @endforeach
                            </select>
                            @error('vat_account_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <!-- بنود الفاتورة -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="text-primary mb-3" style="font-weight: 700;">
                                <i class="bi bi-list-ul {{ app()->getLocale() === 'ar' ? 'ms-1' : 'me-1' }}"></i>
                                {{ app()->getLocale() === 'ar' ? 'بنود الفاتورة' : 'Invoice Items' }}
                            </h6>
                        </div>
                        <div class="col-12">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="itemsTable">
                                    <thead style="background: #f8fafc;">
                                        <tr>
                                            <th style="width: 40%;">{{ app()->getLocale() === 'ar' ? 'الوصف' : 'Description' }}</th>
                                            <th style="width: 15%;">{{ app()->getLocale() === 'ar' ? 'الكمية' : 'Quantity' }}</th>
                                            <th style="width: 15%;">{{ app()->getLocale() === 'ar' ? 'الوحدة' : 'Unit' }}</th>
                                            <th style="width: 15%;">{{ app()->getLocale() === 'ar' ? 'السعر' : 'Price' }}</th>
                                            <th style="width: 10%;">{{ app()->getLocale() === 'ar' ? 'الإجمالي' : 'Total' }}</th>
                                            <th style="width: 5%;"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="itemsBody">
                                        <tr class="item-row" data-index="0">
                                            <td><input type="text" name="items[0][description]" class="form-control" required placeholder="{{ app()->getLocale() === 'ar' ? 'وصف المنتج/الخدمة' : 'Product/Service description' }}"></td>
                                            <td><input type="number" name="items[0][quantity]" class="form-control item-quantity" step="0.01" min="0.01" value="1" required></td>
                                            <td><input type="text" name="items[0][unit]" class="form-control" placeholder="{{ app()->getLocale() === 'ar' ? 'قطعة' : 'piece' }}"></td>
                                            <td><input type="number" name="items[0][unit_price]" class="form-control item-price" step="0.01" min="0" value="0" required></td>
                                            <td><input type="text" class="form-control item-total" readonly value="0.00"></td>
                                            <td><button type="button" class="btn btn-sm btn-outline-danger remove-item" disabled><i class="bi bi-trash"></i></button></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <button type="button" class="btn btn-outline-primary" id="addItem">
                                <i class="bi bi-plus"></i>
                                {{ app()->getLocale() === 'ar' ? 'إضافة بند' : 'Add Item' }}
                            </button>
                        </div>
                    </div>

                    <!-- المجاميع والضريبة -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">{{ app()->getLocale() === 'ar' ? 'ملاحظات' : 'Notes' }}</label>
                                <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card" style="background: #f8fafc; border-radius: 12px;">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>{{ app()->getLocale() === 'ar' ? 'المجموع الفرعي' : 'Subtotal' }}:</span>
                                        <strong id="subtotal">0.00</strong>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <span>{{ app()->getLocale() === 'ar' ? 'الخصم' : 'Discount' }}:</span>
                                            <input type="number" name="discount_amount" id="discountAmount" class="form-control form-control-sm" style="width: 100px;" step="0.01" min="0" value="0">
                                        </div>
                                        <strong id="discountDisplay">0.00</strong>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <span>{{ app()->getLocale() === 'ar' ? 'ضريبة القيمة المضافة' : 'VAT' }} (%):</span>
                                            <input type="number" name="vat_rate" id="vatRate" class="form-control form-control-sm" style="width: 80px;" step="0.01" min="0" max="100" value="15">
                                        </div>
                                        <strong id="vatAmount">0.00</strong>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between">
                                        <span class="h5 mb-0">{{ app()->getLocale() === 'ar' ? 'الإجمالي' : 'Total' }}:</span>
                                        <strong class="h5 mb-0 text-primary" id="grandTotal">0.00</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('accounting.sales-invoices') }}" class="btn btn-secondary">
                            {{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}
                        </a>
                        <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #00A89C 0%, #3B82F6 100%); border: none;">
                            <i class="bi bi-save {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
                            {{ app()->getLocale() === 'ar' ? 'حفظ الفاتورة' : 'Save Invoice' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let itemIndex = 1;
    
    // Add new item row
    document.getElementById('addItem').addEventListener('click', function() {
        const tbody = document.getElementById('itemsBody');
        const newRow = document.createElement('tr');
        newRow.className = 'item-row';
        newRow.dataset.index = itemIndex;
        newRow.innerHTML = `
            <td><input type="text" name="items[${itemIndex}][description]" class="form-control" required placeholder="{{ app()->getLocale() === 'ar' ? 'وصف المنتج/الخدمة' : 'Product/Service description' }}"></td>
            <td><input type="number" name="items[${itemIndex}][quantity]" class="form-control item-quantity" step="0.01" min="0.01" value="1" required></td>
            <td><input type="text" name="items[${itemIndex}][unit]" class="form-control" placeholder="{{ app()->getLocale() === 'ar' ? 'قطعة' : 'piece' }}"></td>
            <td><input type="number" name="items[${itemIndex}][unit_price]" class="form-control item-price" step="0.01" min="0" value="0" required></td>
            <td><input type="text" class="form-control item-total" readonly value="0.00"></td>
            <td><button type="button" class="btn btn-sm btn-outline-danger remove-item"><i class="bi bi-trash"></i></button></td>
        `;
        tbody.appendChild(newRow);
        itemIndex++;
        updateRemoveButtons();
        attachItemListeners(newRow);
    });

    // Remove item row
    document.getElementById('itemsBody').addEventListener('click', function(e) {
        if (e.target.closest('.remove-item')) {
            e.target.closest('.item-row').remove();
            updateRemoveButtons();
            calculateTotals();
        }
    });

    function updateRemoveButtons() {
        const rows = document.querySelectorAll('.item-row');
        rows.forEach((row, index) => {
            const btn = row.querySelector('.remove-item');
            btn.disabled = rows.length <= 1;
        });
    }

    function attachItemListeners(row) {
        const quantity = row.querySelector('.item-quantity');
        const price = row.querySelector('.item-price');
        
        [quantity, price].forEach(input => {
            input.addEventListener('input', function() {
                const q = parseFloat(row.querySelector('.item-quantity').value) || 0;
                const p = parseFloat(row.querySelector('.item-price').value) || 0;
                row.querySelector('.item-total').value = (q * p).toFixed(2);
                calculateTotals();
            });
        });
    }

    function calculateTotals() {
        let subtotal = 0;
        document.querySelectorAll('.item-row').forEach(row => {
            const q = parseFloat(row.querySelector('.item-quantity').value) || 0;
            const p = parseFloat(row.querySelector('.item-price').value) || 0;
            subtotal += q * p;
        });

        const discount = parseFloat(document.getElementById('discountAmount').value) || 0;
        const vatRate = parseFloat(document.getElementById('vatRate').value) || 0;
        const vatAmount = (subtotal - discount) * (vatRate / 100);
        const total = subtotal - discount + vatAmount;

        document.getElementById('subtotal').textContent = subtotal.toFixed(2);
        document.getElementById('discountDisplay').textContent = discount.toFixed(2);
        document.getElementById('vatAmount').textContent = vatAmount.toFixed(2);
        document.getElementById('grandTotal').textContent = total.toFixed(2);
    }

    // Initialize listeners for first row
    attachItemListeners(document.querySelector('.item-row'));

    // Listen to discount and VAT changes
    document.getElementById('discountAmount').addEventListener('input', calculateTotals);
    document.getElementById('vatRate').addEventListener('input', calculateTotals);
});
</script>
@endsection

