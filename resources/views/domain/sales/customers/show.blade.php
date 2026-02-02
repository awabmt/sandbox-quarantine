@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'عرض العميل' : 'View Customer')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">{{ $customer->name }}</h1>
        <div>
            <a href="{{ route('accounting.customers.edit', $customer->id) }}" class="btn btn-outline-primary">{{ app()->getLocale() === 'ar' ? 'تعديل' : 'Edit' }}</a>
            <a href="{{ url('/accounting/customers') }}" class="btn btn-secondary">{{ app()->getLocale() === 'ar' ? 'رجوع' : 'Back' }}</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-header">{{ app()->getLocale() === 'ar' ? 'البيانات' : 'Details' }}</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-4">{{ app()->getLocale() === 'ar' ? 'الرقم الضريبي' : 'VAT' }}</dt>
                        <dd class="col-8">{{ $customer->vat_number ?? '—' }}</dd>
                        <dt class="col-4">{{ app()->getLocale() === 'ar' ? 'البريد' : 'Email' }}</dt>
                        <dd class="col-8">{{ $customer->email ?? '—' }}</dd>
                        <dt class="col-4">{{ app()->getLocale() === 'ar' ? 'الهاتف' : 'Phone' }}</dt>
                        <dd class="col-8">{{ $customer->phone ?? '—' }}</dd>
                        <dt class="col-4">{{ app()->getLocale() === 'ar' ? 'الحساب' : 'Account' }}</dt>
                        <dd class="col-8">{{ $customer->accountingAccount ? $customer->accountingAccount->code . ' - ' . $customer->accountingAccount->name_ar : '—' }}</dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-header">{{ app()->getLocale() === 'ar' ? 'الرصيد الحالي' : 'Current Balance' }}</div>
                <div class="card-body">
                    <h4 class="text-primary">{{ number_format($balance, 2) }} ر.س</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header">{{ app()->getLocale() === 'ar' ? 'الفواتير' : 'Invoices' }}</div>
        <div class="card-body p-0">
            @if($customer->invoices->isEmpty())
                <p class="text-muted p-4 mb-0">{{ app()->getLocale() === 'ar' ? 'لا توجد فواتير' : 'No invoices' }}</p>
            @else
                <table class="table table-sm mb-0">
                    <thead><tr><th>{{ app()->getLocale() === 'ar' ? 'رقم الفاتورة' : 'Invoice' }}</th><th>{{ app()->getLocale() === 'ar' ? 'التاريخ' : 'Date' }}</th><th>{{ app()->getLocale() === 'ar' ? 'المبلغ' : 'Amount' }}</th></tr></thead>
                    <tbody>
                        @foreach($customer->invoices as $inv)
                            <tr>
                                <td><a href="{{ route('accounting.sales-invoice.show', $inv->id) }}">{{ $inv->invoice_number }}</a></td>
                                <td>{{ $inv->invoice_date->format('Y-m-d') }}</td>
                                <td>{{ number_format($inv->total, 2) }} ر.س</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>
@endsection
