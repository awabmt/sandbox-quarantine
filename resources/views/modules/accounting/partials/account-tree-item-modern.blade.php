@php
    $accountName = app()->getLocale() === 'ar' ? ($account->name_ar ?? $account->name) : ($account->name_en ?? $account->name);
    $hasChildren = $account->children && $account->children->count() > 0;
    $balanceData = $balances[$account->id] ?? null;
    $balance = $balanceData ? $balanceData['total_balance'] : ($account->total_balance ?? $account->current_balance ?? 0);
    $balanceClass = $balance >= 0 ? 'positive' : 'negative';
    
    // Get type icon
    $typeIcons = [
        'asset' => 'bi-wallet2',
        'liability' => 'bi-file-earmark-text',
        'equity' => 'bi-piggy-bank',
        'revenue' => 'bi-arrow-up-circle',
        'expense' => 'bi-arrow-down-circle'
    ];
    $typeIcon = $typeIcons[$account->account_type] ?? 'bi-circle';
    
    // Get type name
    $typeNames = [
        'asset' => app()->getLocale() === 'ar' ? 'أصل' : 'Asset',
        'liability' => app()->getLocale() === 'ar' ? 'خصم' : 'Liability',
        'equity' => app()->getLocale() === 'ar' ? 'حقوق ملكية' : 'Equity',
        'revenue' => app()->getLocale() === 'ar' ? 'إيراد' : 'Revenue',
        'expense' => app()->getLocale() === 'ar' ? 'مصروف' : 'Expense'
    ];
    $typeName = $typeNames[$account->account_type] ?? '';
@endphp

<li class="account-node">
    <div class="account-card level-{{ $level }}" data-type="{{ $account->account_type }}" data-account-id="{{ $account->id }}">
        <div class="tree-connector"></div>
        
        <div class="account-left">
            @if($hasChildren)
            <button type="button" class="account-toggle" data-toggle-id="children-{{ $account->id }}" onclick="toggleAccountChildren(event, 'children-{{ $account->id }}')">
                <i class="bi bi-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
            </button>
            @else
            <div style="width: 28px;"></div>
            @endif
            
            <div class="account-icon" data-type="{{ $account->account_type }}">
                <i class="bi {{ $typeIcon }}"></i>
            </div>
            
            <div class="account-details">
                <div style="display: flex; align-items: center; flex-wrap: wrap;">
                    <span class="account-code-badge">{{ $account->code }}</span>
                    <span class="account-name-text">{{ $accountName }}</span>
                    @if($account->is_customer_subaccount ?? false)
                        <span class="badge bg-info" style="font-size: 0.7rem; margin: 0 5px;">{{ app()->getLocale() === 'ar' ? 'عميل' : 'Customer' }}</span>
                    @endif
                    <span class="account-type-badge" data-type="{{ $account->account_type }}">{{ $typeName }}</span>
                </div>
            </div>
        </div>
        
        <div class="account-right">
            <div class="account-balance-modern {{ $balanceClass }}">
                {{ number_format(abs($balance), 2) }} <small>ر.س</small>
            </div>
            
            <div class="account-actions">
                @php
                    $accountData = [
                        "id" => $account->id,
                        "code" => $account->code,
                        "name_ar" => $account->name_ar ?? "",
                        "name_en" => $account->name_en ?? "",
                        "account_type" => $account->account_type,
                        "account_category" => $account->account_category ?? "",
                        "balance_type" => $account->balance_type,
                        "parent_id" => $account->parent_id ?? "",
                        "opening_balance" => $account->opening_balance ?? 0,
                        "notes" => $account->notes ?? "",
                        "is_active" => $account->is_active ? 1 : 0
                    ];
                @endphp
                <button type="button" class="account-action-btn edit" onclick="openEditModal({!! json_encode($accountData) !!})" title="{{ app()->getLocale() === 'ar' ? 'تعديل' : 'Edit' }}">
                    <i class="bi bi-pencil"></i>
                </button>
                @if(!$account->is_system)
                    @php
                        $hasChildren = $account->children && $account->children->count() > 0;
                        $hasTransactions = $account->journalEntryLines && $account->journalEntryLines->count() > 0;
                        $canDelete = !$hasChildren && !$hasTransactions;
                    @endphp
                    @if($canDelete)
                    <form action="{{ route('accounting.accounts.delete', $account->id) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ app()->getLocale() === 'ar' ? 'هل أنت متأكد من حذف هذا الحساب؟' : 'Are you sure you want to delete this account?' }}');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="account-action-btn delete" title="{{ app()->getLocale() === 'ar' ? 'حذف' : 'Delete' }}">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                    @else
                    <button type="button" class="account-action-btn delete" disabled title="{{ app()->getLocale() === 'ar' ? ($hasChildren ? 'لا يمكن الحذف: يحتوي على حسابات فرعية' : 'لا يمكن الحذف: يحتوي على معاملات') : ($hasChildren ? 'Cannot delete: has sub-accounts' : 'Cannot delete: has transactions') }}" style="opacity: 0.5; cursor: not-allowed;">
                        <i class="bi bi-trash"></i>
                    </button>
                    @endif
                @endif
            </div>
        </div>
    </div>
    
    @if($hasChildren)
    <ul class="account-children" id="children-{{ $account->id }}">
        @foreach($account->children as $child)
            @include('modules.accounting.partials.account-tree-item-modern', ['account' => $child, 'level' => $level + 1])
        @endforeach
    </ul>
    @endif
</li>

