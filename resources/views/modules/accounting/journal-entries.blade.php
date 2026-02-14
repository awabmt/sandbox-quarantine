@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'القيود اليومية' : 'Journal Entries')
@section('module-color', '#10b981')
@section('module-icon', 'bi-journal-text')

@section('content')
<div class="container-fluid py-4">
    {{-- Page Header --}}
    <div class="page-header-merp">
        <h2 class="page-title-merp">
            <i class="bi bi-journal-text {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
            {{ app()->getLocale() === 'ar' ? 'القيود اليومية' : 'Journal Entries' }}
        </h2>
        <a href="{{ route('accounting.journal-entry.create') }}" class="btn btn-merp">
            <i class="bi bi-plus-circle {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
            {{ app()->getLocale() === 'ar' ? 'إضافة قيد جديد' : 'Add New Entry' }}
        </a>
    </div>

    {{-- Filters --}}
    <div class="card-merp-modern mb-4">
        <form method="GET" action="{{ route('accounting.journal-entries') }}" class="row g-3">
            <div class="col-md-5">
                <label class="form-label fw-semibold">
                    <i class="bi bi-funnel {{ app()->getLocale() === 'ar' ? 'ms-1' : 'me-1' }}" style="color: #17a2b8;"></i>
                    {{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}
                </label>
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">{{ app()->getLocale() === 'ar' ? 'جميع الحالات' : 'All Status' }}</option>
                    <option value="مسودة" {{ request('status') === 'مسودة' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'مسودة' : 'Draft' }}</option>
                    <option value="مراجع" {{ request('status') === 'مراجع' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'مراجع' : 'Posted' }}</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-merp w-100">
                    <i class="bi bi-funnel-fill {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
                    {{ app()->getLocale() === 'ar' ? 'بحث' : 'Search' }}
                </button>
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="card-merp-modern">
        @if($entries && $entries->count() > 0)
            <div class="table-responsive">
                <table class="table table-merp-modern table-hover">
                    <thead>
                        <tr>
                            <th>{{ app()->getLocale() === 'ar' ? 'رقم القيد' : 'Entry #' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'التاريخ' : 'Date' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'الوصف' : 'Description' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'المدين' : 'Debit' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'الدائن' : 'Credit' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'إجراءات' : 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($entries as $entry)
                        <tr>
                            <td><strong>{{ $entry->entry_number }}</strong></td>
                            <td>{{ $entry->entry_date->format('Y-m-d') }}</td>
                            <td>{{ Str::limit($entry->description ?? '-', 50) }}</td>
                            <td>{{ number_format($entry->total_debit, 2) }} ر.س</td>
                            <td>{{ number_format($entry->total_credit, 2) }} ر.س</td>
                            <td>
                                @if(in_array($entry->status, ['مراجع', 'posted']))
                                    <span class="badge bg-success">{{ app()->getLocale() === 'ar' ? 'مراجع' : 'Posted' }}</span>
                                @elseif(in_array($entry->status, ['مسودة', 'draft']))
                                    <span class="badge bg-warning">{{ app()->getLocale() === 'ar' ? 'مسودة' : 'Draft' }}</span>
                                @elseif(in_array($entry->status, ['ملغى', 'cancelled']))
                                    <span class="badge bg-danger">{{ app()->getLocale() === 'ar' ? 'ملغى' : 'Cancelled' }}</span>
                                @else
                                    <span class="badge bg-secondary">{{ $entry->status }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('accounting.journal-entry.show', $entry->id) }}" class="btn btn-merp-outline btn-sm" title="{{ app()->getLocale() === 'ar' ? 'عرض' : 'View' }}">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if(in_array($entry->status, ['مسودة', 'draft']))
                                    <a href="{{ route('accounting.journal-entry.edit', $entry->id) }}" class="btn btn-merp-outline btn-sm" title="{{ app()->getLocale() === 'ar' ? 'تعديل' : 'Edit' }}">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-4">
                {{ $entries->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 4rem; color: #94a3b8;"></i>
                <h5 class="mt-3" style="color: #1e3a5f; font-weight: 800;">
                    {{ app()->getLocale() === 'ar' ? 'لا توجد قيود يومية' : 'No Journal Entries' }}
                </h5>
                <p class="text-muted">{{ app()->getLocale() === 'ar' ? 'لم يتم العثور على أي قيود.' : 'No journal entries found.' }}</p>
                <a href="{{ route('accounting.journal-entry.create') }}" class="btn btn-merp mt-3">
                    <i class="bi bi-plus-circle {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
                    {{ app()->getLocale() === 'ar' ? 'إضافة قيد جديد' : 'Add New Entry' }}
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
