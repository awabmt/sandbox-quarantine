@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'إضافة قيد يومي جديد' : 'Create Journal Entry')
@section('module-color', '#10b981')
@section('module-icon', 'bi-journal-plus')

@section('styles')
<style>
    .entry-line {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 15px;
        border: 1px solid #e9ecef;
    }
</style>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-journal-plus me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'إضافة قيد يومي جديد' : 'Create New Journal Entry' }}
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('accounting.journal-entry.store') }}" method="POST" id="journalEntryForm">
                    @csrf
                    
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'تاريخ القيد' : 'Entry Date' }} <span class="text-danger">*</span></label>
                            <input type="date" name="entry_date" class="form-control" value="{{ old('entry_date', now()->format('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'المرجع' : 'Reference' }}</label>
                            <input type="text" name="reference" class="form-control" value="{{ old('reference') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الوصف' : 'Description' }}</label>
                            <input type="text" name="description" class="form-control" value="{{ old('description') }}">
                        </div>
                    </div>

                    <h6 class="mb-3">{{ app()->getLocale() === 'ar' ? 'بنود القيد' : 'Entry Lines' }}</h6>
                    
                    <div id="entryLines">
                        <div class="entry-line" data-line="0">
                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الحساب' : 'Account' }} <span class="text-danger">*</span></label>
                                    <select name="lines[0][account_id]" class="form-select select-searchable" required>
                                        <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الحساب' : 'Select Account' }}</option>
                                        @foreach($accounts as $account)
                                            <option value="{{ $account->id }}">{{ $account->code }} - {{ $account->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">{{ app()->getLocale() === 'ar' ? 'مدين' : 'Debit' }}</label>
                                    <input type="number" step="0.01" name="lines[0][debit]" class="form-control debit-input" value="0" min="0">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">{{ app()->getLocale() === 'ar' ? 'دائن' : 'Credit' }}</label>
                                    <input type="number" step="0.01" name="lines[0][credit]" class="form-control credit-input" value="0" min="0">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">{{ app()->getLocale() === 'ar' ? 'إجراءات' : 'Actions' }}</label>
                                    <button type="button" class="btn btn-danger btn-sm w-100 remove-line" style="display: none;">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-12">
                                    <label class="form-label">{{ app()->getLocale() === 'ar' ? 'وصف البند' : 'Line Description' }}</label>
                                    <input type="text" name="lines[0][description]" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <button type="button" class="btn btn-outline-secondary" id="addLine">
                            <i class="bi bi-plus-circle"></i>
                            {{ app()->getLocale() === 'ar' ? 'إضافة بند' : 'Add Line' }}
                        </button>
                    </div>

                    <div class="alert alert-info">
                        <strong>{{ app()->getLocale() === 'ar' ? 'إجمالي المدين:' : 'Total Debit:' }} <span id="totalDebit">0.00</span> ر.س</strong><br>
                        <strong>{{ app()->getLocale() === 'ar' ? 'إجمالي الدائن:' : 'Total Credit:' }} <span id="totalCredit">0.00</span> ر.س</strong><br>
                        <strong id="balanceStatus"></strong>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i>
                            {{ app()->getLocale() === 'ar' ? 'حفظ' : 'Save' }}
                        </button>
                        <a href="{{ route('accounting.journal-entries') }}" class="btn btn-secondary">
                            {{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let lineIndex = 1;
    
    document.getElementById('addLine').addEventListener('click', function() {
        const linesContainer = document.getElementById('entryLines');
        const newLine = linesContainer.children[0].cloneNode(true);
        newLine.setAttribute('data-line', lineIndex);
        newLine.querySelectorAll('input, select').forEach(input => {
            const wrapper = input.closest('.select-search-wrapper');
            if (wrapper) {
                const searchInput = wrapper.querySelector('.select-search-input');
                if (searchInput) searchInput.value = '';
                const sel = wrapper.querySelector('select');
                if (sel) [].forEach.call(sel.options, opt => { opt.hidden = false; });
            }
            const name = input.name;
            if (name) {
                input.name = name.replace(/\[0\]/g, `[${lineIndex}]`);
            }
            if (input.type !== 'button') {
                input.value = input.type === 'number' ? '0' : '';
            }
        });
        newLine.querySelector('.remove-line').style.display = 'block';
        linesContainer.appendChild(newLine);
        lineIndex++;
        updateTotals();
    });

    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-line')) {
            if (document.getElementById('entryLines').children.length > 1) {
                e.target.closest('.entry-line').remove();
                updateTotals();
            }
        }
    });

    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('debit-input') || e.target.classList.contains('credit-input')) {
            // منع إدخال مدين ودائن في نفس البند
            const line = e.target.closest('.entry-line');
            const debitInput = line.querySelector('.debit-input');
            const creditInput = line.querySelector('.credit-input');
            
            if (e.target.classList.contains('debit-input') && parseFloat(e.target.value) > 0) {
                creditInput.value = '0';
            } else if (e.target.classList.contains('credit-input') && parseFloat(e.target.value) > 0) {
                debitInput.value = '0';
            }
            
            updateTotals();
        }
    });

    function updateTotals() {
        let totalDebit = 0;
        let totalCredit = 0;
        
        document.querySelectorAll('.debit-input').forEach(input => {
            totalDebit += parseFloat(input.value) || 0;
        });
        
        document.querySelectorAll('.credit-input').forEach(input => {
            totalCredit += parseFloat(input.value) || 0;
        });
        
        document.getElementById('totalDebit').textContent = totalDebit.toFixed(2);
        document.getElementById('totalCredit').textContent = totalCredit.toFixed(2);
        
        const diff = Math.abs(totalDebit - totalCredit);
        const balanceStatus = document.getElementById('balanceStatus');
        
        if (diff < 0.01) {
            balanceStatus.textContent = '{{ app()->getLocale() === "ar" ? "✓ القيد متوازن" : "✓ Entry is balanced" }}';
            balanceStatus.className = 'text-success';
        } else {
            balanceStatus.textContent = '{{ app()->getLocale() === "ar" ? "⚠ القيد غير متوازن (الفرق: " : "⚠ Entry is not balanced (Difference: " }}' + diff.toFixed(2) + ' ر.س)';
            balanceStatus.className = 'text-danger';
        }
    }

    document.getElementById('journalEntryForm').addEventListener('submit', function(e) {
        updateTotals();
        const totalDebit = parseFloat(document.getElementById('totalDebit').textContent);
        const totalCredit = parseFloat(document.getElementById('totalCredit').textContent);
        
        if (Math.abs(totalDebit - totalCredit) > 0.01) {
            e.preventDefault();
            alert('{{ app()->getLocale() === "ar" ? "القيد غير متوازن. يجب أن يتساوى المدين والدائن." : "Entry is not balanced. Debit and Credit must be equal." }}');
            return false;
        }
    });

    updateTotals();
</script>
@endsection

