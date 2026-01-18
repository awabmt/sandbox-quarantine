@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'تفاصيل القيد اليومي' : 'Journal Entry Details')
@section('module-color', '#10b981')
@section('module-icon', 'bi-journal-text')

@section('content')
<div class="row g-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-journal-text me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'تفاصيل القيد اليومي' : 'Journal Entry Details' }}
                </h5>
                <div class="d-flex gap-2">
                    @if(in_array($entry->status, ['مسودة', 'draft']))
                        <a href="{{ route('accounting.journal-entry.edit', $entry->id) }}" class="btn btn-warning">
                            <i class="bi bi-pencil"></i>
                            {{ app()->getLocale() === 'ar' ? 'تعديل' : 'Edit' }}
                        </a>
                        <form action="{{ route('accounting.journal-entry.post', $entry->id) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle"></i>
                                {{ app()->getLocale() === 'ar' ? 'ترحيل القيد' : 'Post Entry' }}
                            </button>
                        </form>
                    @elseif(in_array($entry->status, ['مراجع', 'posted']))
                        @if(!$entry->reversingEntries()->exists())
                        <form action="{{ route('accounting.journal-entry.reverse', $entry->id) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-warning" onclick="return confirm('{{ app()->getLocale() === 'ar' ? 'هل أنت متأكد من عكس هذا القيد؟ سيتم إنشاء قيد عكسي جديد.' : 'Are you sure you want to reverse this entry? A reversal entry will be created.' }}')">
                                <i class="bi bi-arrow-counterclockwise"></i>
                                {{ app()->getLocale() === 'ar' ? 'عكس القيد' : 'Reverse Entry' }}
                            </button>
                        </form>
                        @else
                        <span class="badge bg-info">
                            {{ app()->getLocale() === 'ar' ? 'تم عكسه' : 'Reversed' }}
                        </span>
                        @endif
                    @endif
                    <a href="{{ route('accounting.journal-entry.print', $entry->id) }}" target="_blank" class="btn btn-primary">
                        <i class="bi bi-printer"></i>
                        {{ app()->getLocale() === 'ar' ? 'طباعة' : 'Print' }}
                    </a>
                    <a href="{{ route('accounting.journal-entries') }}" class="btn btn-secondary">
                        {{ app()->getLocale() === 'ar' ? 'العودة' : 'Back' }}
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-3">
                        <strong>{{ app()->getLocale() === 'ar' ? 'رقم القيد:' : 'Entry Number:' }}</strong>
                        <p>{{ $entry->entry_number }}</p>
                    </div>
                    <div class="col-md-3">
                        <strong>{{ app()->getLocale() === 'ar' ? 'التاريخ:' : 'Date:' }}</strong>
                        <p>{{ $entry->entry_date->format('Y-m-d') }}</p>
                    </div>
                    <div class="col-md-3">
                        <strong>{{ app()->getLocale() === 'ar' ? 'الحالة:' : 'Status:' }}</strong>
                        <p>
                            @if(in_array($entry->status, ['مراجع', 'posted']))
                                <span class="badge bg-success">{{ app()->getLocale() === 'ar' ? 'مراجع' : 'Posted' }}</span>
                            @elseif(in_array($entry->status, ['مسودة', 'draft']))
                                <span class="badge bg-warning">{{ app()->getLocale() === 'ar' ? 'مسودة' : 'Draft' }}</span>
                            @elseif(in_array($entry->status, ['ملغى', 'cancelled']))
                                <span class="badge bg-danger">{{ app()->getLocale() === 'ar' ? 'ملغى' : 'Cancelled' }}</span>
                            @else
                                <span class="badge bg-secondary">{{ $entry->status }}</span>
                            @endif
                        </p>
                    </div>
                    <div class="col-md-3">
                        <strong>{{ app()->getLocale() === 'ar' ? 'المرجع:' : 'Reference:' }}</strong>
                        <p>{{ $entry->reference ?? '-' }}</p>
                    </div>
                </div>

                @if($entry->description)
                <div class="mb-4">
                    <strong>{{ app()->getLocale() === 'ar' ? 'الوصف:' : 'Description:' }}</strong>
                    <p>{{ $entry->description }}</p>
                </div>
                @endif

                <h6 class="mb-3">{{ app()->getLocale() === 'ar' ? 'بنود القيد' : 'Entry Lines' }}</h6>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>{{ app()->getLocale() === 'ar' ? 'الحساب' : 'Account' }}</th>
                                <th>{{ app()->getLocale() === 'ar' ? 'الوصف' : 'Description' }}</th>
                                <th class="text-end">{{ app()->getLocale() === 'ar' ? 'مدين' : 'Debit' }}</th>
                                <th class="text-end">{{ app()->getLocale() === 'ar' ? 'دائن' : 'Credit' }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($entry->lines as $line)
                            <tr>
                                <td>{{ $line->account->code }} - {{ $line->account->name }}</td>
                                <td>{{ $line->description ?? '-' }}</td>
                                <td class="text-end">{{ $line->debit > 0 ? number_format($line->debit, 2) . ' ر.س' : '-' }}</td>
                                <td class="text-end">{{ $line->credit > 0 ? number_format($line->credit, 2) . ' ر.س' : '-' }}</td>
                            </tr>
                            @endforeach
                            <tr class="table-secondary fw-bold">
                                <td colspan="2" class="text-end">{{ app()->getLocale() === 'ar' ? 'الإجمالي' : 'Total' }}</td>
                                <td class="text-end">{{ number_format($entry->total_debit, 2) }} ر.س</td>
                                <td class="text-end">{{ number_format($entry->total_credit, 2) }} ر.س</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                @if($entry->posted_at)
                <div class="mt-4">
                    <small class="text-muted">
                        {{ app()->getLocale() === 'ar' ? 'تم الترحيل في:' : 'Posted at:' }} 
                        {{ $entry->posted_at->format('Y-m-d H:i') }}
                        @if($entry->poster)
                            {{ app()->getLocale() === 'ar' ? 'بواسطة:' : 'by:' }} {{ $entry->poster->name }}
                        @endif
                    </small>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

