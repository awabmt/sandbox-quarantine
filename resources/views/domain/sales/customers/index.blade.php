@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'العملاء' : 'Customers')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">
            <i class="bi bi-people-fill text-primary"></i>
            {{ app()->getLocale() === 'ar' ? 'العملاء' : 'Customers' }}
        </h1>
        <a href="{{ route('accounting.customers.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> {{ app()->getLocale() === 'ar' ? 'إضافة عميل' : 'Add Customer' }}
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>{{ app()->getLocale() === 'ar' ? 'الاسم' : 'Name' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'الرقم الضريبي' : 'VAT' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'الحساب' : 'Account' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'الرصيد' : 'Balance' }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $c)
                            <tr>
                                <td>{{ $c->name }}</td>
                                <td>{{ $c->vat_number ?? '—' }}</td>
                                <td>{{ $c->accountingAccount ? $c->accountingAccount->code . ' - ' . (app()->getLocale() === 'ar' ? $c->accountingAccount->name_ar : $c->accountingAccount->name_en) : '—' }}</td>
                                <td>{{ number_format($balances[$c->id] ?? 0, 2) }} ر.س</td>
                                <td>
                                    <a href="{{ route('accounting.customers.show', $c->id) }}" class="btn btn-sm btn-outline-primary">{{ app()->getLocale() === 'ar' ? 'عرض' : 'View' }}</a>
                                    <a href="{{ route('accounting.customers.edit', $c->id) }}" class="btn btn-sm btn-outline-secondary">{{ app()->getLocale() === 'ar' ? 'تعديل' : 'Edit' }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">{{ app()->getLocale() === 'ar' ? 'لا يوجد عملاء' : 'No customers' }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
