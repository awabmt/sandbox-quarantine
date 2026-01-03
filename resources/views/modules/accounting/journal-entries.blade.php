@extends('layouts.accounting-module')

@section('title', app()->getLocale() === 'ar' ? 'القيود اليومية' : 'Journal Entries')
@section('module-color', '#10b981')
@section('module-icon', 'bi-journal-text')

@section('content')
<div class="row g-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-journal-text me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'القيود اليومية' : 'Journal Entries' }}
                </h5>
                <a href="{{ route('accounting.journal-entry.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i>
                    {{ app()->getLocale() === 'ar' ? 'إضافة قيد جديد' : 'Add New Entry' }}
                </a>
            </div>
            <div class="card-body">
                <!-- Filters -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <select class="form-select" onchange="window.location.href=this.value">
                            <option value="{{ route('accounting.journal-entries') }}" {{ !request('status') ? 'selected' : '' }}>
                                {{ app()->getLocale() === 'ar' ? 'جميع الحالات' : 'All Status' }}
                            </option>
                            <option value="{{ route('accounting.journal-entries', ['status' => 'draft']) }}" {{ request('status') === 'draft' ? 'selected' : '' }}>
                                {{ app()->getLocale() === 'ar' ? 'مسودة' : 'Draft' }}
                            </option>
                            <option value="{{ route('accounting.journal-entries', ['status' => 'posted']) }}" {{ request('status') === 'posted' ? 'selected' : '' }}>
                                {{ app()->getLocale() === 'ar' ? 'مراجع' : 'Posted' }}
                            </option>
                        </select>
                    </div>
                </div>

                @if($entries && $entries->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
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
                                        @if($entry->status === 'posted')
                                            <span class="badge bg-success">{{ app()->getLocale() === 'ar' ? 'مراجع' : 'Posted' }}</span>
                                        @elseif($entry->status === 'draft')
                                            <span class="badge bg-warning">{{ app()->getLocale() === 'ar' ? 'مسودة' : 'Draft' }}</span>
                                        @else
                                            <span class="badge bg-danger">{{ app()->getLocale() === 'ar' ? 'ملغى' : 'Cancelled' }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('accounting.journal-entry.show', $entry->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $entries->links() }}
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        {{ app()->getLocale() === 'ar' ? 'لا توجد قيود يومية حالياً.' : 'No journal entries found.' }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

