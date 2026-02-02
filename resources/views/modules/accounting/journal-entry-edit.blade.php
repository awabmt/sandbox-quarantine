@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'تعديل قيد يومي' : 'Edit Journal Entry')
@section('module-color', '#10b981')
@section('module-icon', 'bi-journal-text')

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
                    <i class="bi bi-pencil-square me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'تعديل قيد يومي' : 'Edit Journal Entry' }}
                    <small class="text-muted">({{ $entry->entry_number }})</small>
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('accounting.journal-entry.update', $entry->id) }}" method="POST" id="journalEntryForm">
                    @csrf
                    @method('PUT')
                    
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'تاريخ القيد' : 'Entry Date' }} <span class="text-danger">*</span></label>
                            <input type="date" name="entry_date" class="form-control" value="{{ old('entry_date', $entry->entry_date->format('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'المرجع' : 'Reference' }}</label>
                            <input type="text" name="reference" class="form-control" value="{{ old('reference', $entry->reference) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الوصف' : 'Description' }}</label>
                            <input type="text" name="description" class="form-control" value="{{ old('description', $entry->description) }}">
                        </div>
                    </div>

                    <h6 class="mb-3">{{ app()->getLocale() === 'ar' ? 'بنود القيد' : 'Entry Lines' }}</h6>
                    
                    <div id="entryLines">
                        @foreach($entry->lines as $index => $line)
                        <div class="entry-line" data-line="{{ $index }}">
                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الحساب' : 'Account' }} <span class="text-danger">*</span></label>
                                    <select name="lines[{{ $index }}][account_id]" class="form-select select-searchable" required>
                                        <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الحساب' : 'Select Account' }}</option>
                                        @foreach($accounts as $account)
                                            <option value="{{ $account->id }}" {{ old('lines.'.$index.'.account_id', $line->account_id) == $account->id ? 'selected' : '' }}>
                                                {{ $account->code }} - {{ $account->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">{{ app()->getLocale() === 'ar' ? 'مدين' : 'Debit' }}</label>
                                    <input type="number" step="0.01" name="lines[{{ $index }}][debit]" class="form-control debit-input" value="{{ old('lines.'.$index.'.debit', $line->debit) }}" min="0">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">{{ app()->getLocale() === 'ar' ? 'دائن' : 'Credit' }}</label>
                                    <input type="number" step="0.01" name="lines[{{ $index }}][credit]" class="form-control credit-input" value="{{ old('lines.'.$index.'.credit', $line->credit) }}" min="0">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">{{ app()->getLocale() === 'ar' ? 'إجراءات' : 'Actions' }}</label>
                                    <button type="button" class="btn btn-danger btn-sm w-100 remove-line" {{ $entry->lines->count() <= 2 ? 'style="display: none;"' : '' }}>
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-12">
                                    <label class="form-label">{{ app()->getLocale() === 'ar' ? 'وصف البند' : 'Line Description' }}</label>
                                    <input type="text" name="lines[{{ $index }}][description]" class="form-control" value="{{ old('lines.'.$index.'.description', $line->description) }}">
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="mb-3">
                        <button type="button" class="btn btn-outline-secondary" id="addLine">
                            <i class="bi bi-plus-circle"></i>
                            {{ app()->getLocale() === 'ar' ? 'إضافة بند' : 'Add Line' }}
                        </button>
                    </div>

                    <div class="alert alert-info">
                        <strong>{{ app()->getLocale() === 'ar' ? 'إجمالي المدين:' : 'Total Debit:' }} <span id="totalDebit">{{ number_format($entry->total_debit, 2) }}</span> ر.س</strong><br>
                        <strong>{{ app()->getLocale() === 'ar' ? 'إجمالي الدائن:' : 'Total Credit:' }} <span id="totalCredit">{{ number_format($entry->total_credit, 2) }}</span> ر.س</strong><br>
                        <strong id="balanceStatus"></strong>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i>
                            {{ app()->getLocale() === 'ar' ? 'حفظ التعديلات' : 'Save Changes' }}
                        </button>
                        <a href="{{ route('accounting.journal-entry.show', $entry->id) }}" class="btn btn-secondary">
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
    let lineIndex = {{ $entry->lines->count() }};
    
    document.getElementById('addLine').addEventListener('click', function() {
        const linesContainer = document.getElementById('entryLines');
        const firstLine = linesContainer.children[0];
        const newLine = firstLine.cloneNode(true);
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
                input.name = name.replace(/\[\d+\]/g, `[${lineIndex}]`);
            }
            if (input.type !== 'button') {
                if (input.type === 'number') {
                    input.value = '0';
                } else if (input.type === 'text') {
                    input.value = '';
                } else if (input.tagName === 'SELECT') {
                    input.selectedIndex = 0;
                }
            }
        });
        newLine.querySelector('.remove-line').style.display = 'block';
        linesContainer.appendChild(newLine);
        lineIndex++;
        updateTotals();
    });

    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-line')) {
            if (document.getElementById('entryLines').children.length > 2) {
                e.target.closest('.entry-line').remove();
                updateTotals();
            } else {
                alert('{{ app()->getLocale() === "ar" ? "يجب أن يحتوي القيد على بندين على الأقل" : "Entry must have at least 2 lines" }}');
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


