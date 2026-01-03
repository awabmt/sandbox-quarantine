@php
    $levelClass = '';
    if ($level === 0) {
        $levelClass = 'parent';
    } elseif ($level === 1) {
        $levelClass = 'child';
    } else {
        $levelClass = 'grandchild';
    }
    
    $accountName = app()->getLocale() === 'ar' ? ($account->name_ar ?? $account->name) : ($account->name_en ?? $account->name);
@endphp

<div class="account-item {{ $levelClass }}">
    <div class="account-info">
        <span class="account-code">{{ $account->code }}</span>
        <span class="account-name">{{ $accountName }}</span>
    </div>
    <span class="account-balance">{{ number_format($account->total_balance ?? $account->current_balance ?? 0, 2) }} <small>ر.س</small></span>
    
    @if($account->children && $account->children->count() > 0)
        @foreach($account->children as $child)
            @include('modules.accounting.partials.account-tree-item', ['account' => $child, 'level' => $level + 1])
        @endforeach
    @endif
</div>

