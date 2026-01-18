<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ app()->getLocale() === 'ar' ? 'طباعة القيد اليومي' : 'Print Journal Entry' }} - {{ $entry->entry_number }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        @media print {
            body {
                margin: 0;
                padding: 20px;
                font-size: 12px;
            }
            .no-print {
                display: none !important;
            }
            .page-break {
                page-break-after: always;
            }
            @page {
                margin: 1cm;
                size: A4;
            }
        }
        
        body {
            font-family: 'Cairo', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        
        * {
            font-family: 'Cairo', sans-serif !important;
        }
        
        .print-container {
            background: white;
            max-width: 210mm;
            margin: 0 auto;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        
        .header {
            border-bottom: 3px solid #00A89C;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .company-info {
            text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};
        }
        
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #1e3a5f;
            margin-bottom: 5px;
        }
        
        .document-title {
            font-size: 20px;
            font-weight: bold;
            color: #00A89C;
            text-align: center;
            margin: 20px 0;
        }
        
        .entry-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e9ecef;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: bold;
            color: #495057;
        }
        
        .info-value {
            color: #212529;
        }
        
        .table-print {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        .table-print thead {
            background: #00A89C;
            color: white;
        }
        
        .table-print th,
        .table-print td {
            padding: 12px;
            border: 1px solid #dee2e6;
            text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};
        }
        
        .table-print th {
            font-weight: bold;
        }
        
        .table-print tbody tr:nth-child(even) {
            background: #f8f9fa;
        }
        
        .table-print .text-end {
            text-align: {{ app()->getLocale() === 'ar' ? 'left' : 'right' }};
        }
        
        .total-row {
            background: #e9ecef !important;
            font-weight: bold;
            font-size: 14px;
        }
        
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #dee2e6;
            text-align: center;
            color: #6c757d;
            font-size: 11px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 12px;
        }
        
        .status-مراجع {
            background: #d4edda;
            color: #155724;
        }
        
        .status-مسودة {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-ملغى {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="print-container">
        <!-- Header -->
        <div class="header">
            <div class="company-info">
                <div class="company-name">{{ $entry->tenant->name ?? 'شركة MERP' }}</div>
                <div style="color: #6c757d; font-size: 14px;">
                    {{ app()->getLocale() === 'ar' ? 'نظام إدارة الموارد المؤسسية' : 'Enterprise Resource Management System' }}
                </div>
            </div>
        </div>
        
        <!-- Document Title -->
        <div class="document-title">
            {{ app()->getLocale() === 'ar' ? 'قيد يومي' : 'Journal Entry' }}
        </div>
        
        <!-- Entry Information -->
        <div class="entry-info">
            <div class="info-row">
                <span class="info-label">{{ app()->getLocale() === 'ar' ? 'رقم القيد:' : 'Entry Number:' }}</span>
                <span class="info-value">{{ $entry->entry_number }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">{{ app()->getLocale() === 'ar' ? 'التاريخ:' : 'Date:' }}</span>
                <span class="info-value">{{ $entry->entry_date->format('Y-m-d') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">{{ app()->getLocale() === 'ar' ? 'الحالة:' : 'Status:' }}</span>
                <span class="info-value">
                    <span class="status-badge status-{{ $entry->status }}">
                        @if(in_array($entry->status, ['مراجع', 'posted']))
                            {{ app()->getLocale() === 'ar' ? 'مراجع' : 'Posted' }}
                        @elseif(in_array($entry->status, ['مسودة', 'draft']))
                            {{ app()->getLocale() === 'ar' ? 'مسودة' : 'Draft' }}
                        @elseif(in_array($entry->status, ['ملغى', 'cancelled']))
                            {{ app()->getLocale() === 'ar' ? 'ملغى' : 'Cancelled' }}
                        @else
                            {{ $entry->status }}
                        @endif
                    </span>
                </span>
            </div>
            @if($entry->reference)
            <div class="info-row">
                <span class="info-label">{{ app()->getLocale() === 'ar' ? 'المرجع:' : 'Reference:' }}</span>
                <span class="info-value">{{ $entry->reference }}</span>
            </div>
            @endif
            @if($entry->description)
            <div class="info-row">
                <span class="info-label">{{ app()->getLocale() === 'ar' ? 'الوصف:' : 'Description:' }}</span>
                <span class="info-value">{{ $entry->description }}</span>
            </div>
            @endif
            @if($entry->posted_at)
            <div class="info-row">
                <span class="info-label">{{ app()->getLocale() === 'ar' ? 'تاريخ الترحيل:' : 'Posted At:' }}</span>
                <span class="info-value">
                    {{ $entry->posted_at->format('Y-m-d H:i') }}
                    @if($entry->poster)
                        - {{ $entry->poster->name }}
                    @endif
                </span>
            </div>
            @endif
        </div>
        
        <!-- Entry Lines Table -->
        <table class="table-print">
            <thead>
                <tr>
                    <th style="width: 5%;">{{ app()->getLocale() === 'ar' ? '#' : '#' }}</th>
                    <th style="width: 35%;">{{ app()->getLocale() === 'ar' ? 'الحساب' : 'Account' }}</th>
                    <th style="width: 30%;">{{ app()->getLocale() === 'ar' ? 'الوصف' : 'Description' }}</th>
                    <th class="text-end" style="width: 15%;">{{ app()->getLocale() === 'ar' ? 'مدين' : 'Debit' }}</th>
                    <th class="text-end" style="width: 15%;">{{ app()->getLocale() === 'ar' ? 'دائن' : 'Credit' }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($entry->lines as $index => $line)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $line->account->code }} - {{ $line->account->name }}</td>
                    <td>{{ $line->description ?? '-' }}</td>
                    <td class="text-end">{{ $line->debit > 0 ? number_format($line->debit, 2) . ' ر.س' : '-' }}</td>
                    <td class="text-end">{{ $line->credit > 0 ? number_format($line->credit, 2) . ' ر.س' : '-' }}</td>
                </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="3" class="text-end"><strong>{{ app()->getLocale() === 'ar' ? 'الإجمالي' : 'Total' }}</strong></td>
                    <td class="text-end"><strong>{{ number_format($entry->total_debit, 2) }} ر.س</strong></td>
                    <td class="text-end"><strong>{{ number_format($entry->total_credit, 2) }} ر.س</strong></td>
                </tr>
            </tbody>
        </table>
        
        <!-- Footer -->
        <div class="footer">
            <div>{{ app()->getLocale() === 'ar' ? 'تم الطباعة في:' : 'Printed at:' }} {{ now()->format('Y-m-d H:i:s') }}</div>
            <div style="margin-top: 5px;">{{ app()->getLocale() === 'ar' ? 'صفحة 1 من 1' : 'Page 1 of 1' }}</div>
        </div>
    </div>
    
    <!-- Print Button (Hidden when printing) -->
    <div class="no-print text-center mt-4">
        <button onclick="window.print()" class="btn btn-primary btn-lg">
            <i class="bi bi-printer me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'طباعة' : 'Print' }}
        </button>
        <a href="{{ route('accounting.journal-entry.show', $entry->id) }}" class="btn btn-secondary btn-lg ms-2">
            <i class="bi bi-arrow-left me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'العودة' : 'Back' }}
        </a>
    </div>
</body>
</html>

