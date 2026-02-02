<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ app()->getLocale() === 'ar' ? 'فاتورة ضريبية' : 'Tax Invoice' }} - {{ $invoice->invoice_number }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        @media print {
            body { margin: 0; padding: 10px; font-size: 11px; }
            .no-print { display: none !important; }
            @page { margin: 1cm; size: A4; }
        }
        body { font-family: 'Cairo', sans-serif; background: #f5f5f5; padding: 20px; }
        * { font-family: 'Cairo', sans-serif !important; }
        .print-container {
            background: white;
            max-width: 210mm;
            margin: 0 auto;
            padding: 25px;
            box-shadow: 0 0 15px rgba(0,0,0,0.08);
            border: 1px solid #dee2e6;
        }
        .zatca-header {
            border-bottom: 3px solid #1e3a5f;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .company-name { font-size: 22px; font-weight: 800; color: #1e3a5f; margin-bottom: 5px; }
        .invoice-title {
            font-size: 24px; font-weight: 800; color: #00A89C;
            text-align: center; margin: 15px 0;
        }
        .invoice-type-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            background: #1e3a5f;
            color: white;
        }
        .info-box {
            background: #f8fafc;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            border: 1px solid #e2e8f0;
        }
        .info-row { display: flex; justify-content: space-between; padding: 4px 0; font-size: 12px; }
        .info-label { font-weight: 600; color: #64748b; }
        .info-value { color: #1e293b; }
        .seller-buyer-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin: 20px 0;
        }
        .party-box {
            padding: 15px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #fafbfc;
        }
        .party-title { font-weight: 700; font-size: 13px; color: #1e3a5f; margin-bottom: 10px; border-bottom: 2px solid #00A89C; padding-bottom: 6px; }
        .table-invoice {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            font-size: 11px;
        }
        .table-invoice thead { background: #1e3a5f; color: white; }
        .table-invoice th, .table-invoice td { padding: 10px; border: 1px solid #e2e8f0; }
        .table-invoice th { font-weight: 700; }
        .table-invoice td { text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }}; }
        .table-invoice .num { text-align: {{ app()->getLocale() === 'ar' ? 'left' : 'right' }}; }
        .totals-box {
            margin-top: 15px;
            padding: 15px;
            background: #f8fafc;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
        }
        .total-row { display: flex; justify-content: space-between; padding: 6px 0; font-size: 13px; }
        .total-final { font-size: 16px; font-weight: 800; color: #1e3a5f; padding-top: 10px; border-top: 2px solid #00A89C; margin-top: 8px; }
        .zatca-footer {
            margin-top: 25px;
            padding-top: 15px;
            border-top: 2px solid #dee2e6;
            text-align: center;
            font-size: 10px;
            color: #64748b;
        }
        .qr-placeholder {
            width: 80px; height: 80px;
            border: 2px dashed #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 9px;
            color: #94a3b8;
        }
        @if($invoice->zatca_qr_code)
        .qr-code-img { max-width: 80px; max-height: 80px; }
        @endif
    </style>
</head>
<body>
    <div class="print-container">
        <!-- Header - متوافق مع ZATCA -->
        <div class="zatca-header">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="company-name">{{ $tenant->name ?? config('merp.name', 'MERP') }}</div>
                    <div class="text-muted" style="font-size: 11px;">
                        {{ $tenant->tax_number ? (app()->getLocale() === 'ar' ? 'الرقم الضريبي: ' . $tenant->tax_number : 'VAT: ' . $tenant->tax_number) : '' }}
                    </div>
                    <div class="text-muted" style="font-size: 11px;">{{ trim(($tenant->address ?? '') . ' ' . ($tenant->city ?? '') . ' ' . ($tenant->country ?? '')) }}</div>
                </div>
                <div class="text-{{ app()->getLocale() === 'ar' ? 'start' : 'end' }}">
                    @if($invoice->zatca_qr_code)
                        <img src="data:image/png;base64,{{ $invoice->zatca_qr_code }}" class="qr-code-img" alt="ZATCA QR">
                    @else
                        <div class="qr-placeholder">{{ app()->getLocale() === 'ar' ? 'QR ZATCA' : 'ZATCA QR' }}</div>
                    @endif
                </div>
            </div>
        </div>

        <!-- عنوان الفاتورة -->
        <div class="invoice-title">
            {{ app()->getLocale() === 'ar' ? 'فاتورة ضريبية' : 'Tax Invoice' }}
            <span class="invoice-type-badge ms-2">{{ str_replace('_', ' ', $invoice->invoice_type) }}</span>
        </div>

        <!-- بيانات الفاتورة -->
        <div class="info-box">
            <div class="row">
                <div class="col-6">
                    <div class="info-row">
                        <span class="info-label">{{ app()->getLocale() === 'ar' ? 'رقم الفاتورة:' : 'Invoice #:' }}</span>
                        <span class="info-value">{{ $invoice->invoice_number }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">{{ app()->getLocale() === 'ar' ? 'التاريخ:' : 'Date:' }}</span>
                        <span class="info-value">{{ $invoice->invoice_date->format('Y-m-d') }}</span>
                    </div>
                    @if($invoice->due_date)
                    <div class="info-row">
                        <span class="info-label">{{ app()->getLocale() === 'ar' ? 'تاريخ الاستحقاق:' : 'Due Date:' }}</span>
                        <span class="info-value">{{ $invoice->due_date->format('Y-m-d') }}</span>
                    </div>
                    @endif
                </div>
                <div class="col-6">
                    <div class="info-row">
                        <span class="info-label">{{ app()->getLocale() === 'ar' ? 'الحالة:' : 'Status:' }}</span>
                        <span class="info-value">{{ $invoice->status }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- البائع والمشتري -->
        <div class="seller-buyer-grid">
            <div class="party-box">
                <div class="party-title">{{ app()->getLocale() === 'ar' ? 'بيانات البائع (المنشأة)' : 'Seller Details' }}</div>
                <div><strong>{{ $invoice->seller_name ?? $tenant->name }}</strong></div>
                @if($invoice->seller_tax_number)<div class="mt-1">{{ app()->getLocale() === 'ar' ? 'الرقم الضريبي:' : 'VAT:' }} {{ $invoice->seller_tax_number }}</div>@endif
                @if($invoice->seller_address)<div class="mt-1">{{ $invoice->seller_address }}</div>@endif
            </div>
            <div class="party-box">
                <div class="party-title">{{ app()->getLocale() === 'ar' ? 'بيانات المشتري (العميل)' : 'Buyer Details' }}</div>
                <div><strong>{{ $invoice->customer_name }}</strong></div>
                @if($invoice->customer_tax_number)<div class="mt-1">{{ app()->getLocale() === 'ar' ? 'الرقم الضريبي:' : 'VAT:' }} {{ $invoice->customer_tax_number }}</div>@endif
                @if($invoice->customer_address)<div class="mt-1">{{ $invoice->customer_address }}</div>@endif
                @if($invoice->customer_phone)<div class="mt-1">{{ $invoice->customer_phone }}</div>@endif
            </div>
        </div>

        <!-- بنود الفاتورة -->
        <table class="table-invoice">
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 40%;">{{ app()->getLocale() === 'ar' ? 'الوصف' : 'Description' }}</th>
                    <th class="num" style="width: 12%;">{{ app()->getLocale() === 'ar' ? 'الكمية' : 'Qty' }}</th>
                    <th class="num" style="width: 10%;">{{ app()->getLocale() === 'ar' ? 'الوحدة' : 'Unit' }}</th>
                    <th class="num" style="width: 15%;">{{ app()->getLocale() === 'ar' ? 'السعر' : 'Price' }}</th>
                    <th class="num" style="width: 18%;">{{ app()->getLocale() === 'ar' ? 'الإجمالي' : 'Total' }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $item)
                <tr>
                    <td>{{ $item->line_number }}</td>
                    <td>{{ $item->item_description ?? $item->item_name }}</td>
                    <td class="num">{{ number_format($item->quantity, 2) }}</td>
                    <td class="num">{{ $item->unit ?? '-' }}</td>
                    <td class="num">{{ number_format($item->unit_price, 2) }} ر.س</td>
                    <td class="num">{{ number_format($item->total, 2) }} ر.س</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- المجاميع -->
        <div class="totals-box">
            <div class="total-row">
                <span>{{ app()->getLocale() === 'ar' ? 'المجموع الفرعي:' : 'Subtotal:' }}</span>
                <strong>{{ number_format($invoice->subtotal, 2) }} ر.س</strong>
            </div>
            @if($invoice->discount_amount > 0)
            <div class="total-row text-danger">
                <span>{{ app()->getLocale() === 'ar' ? 'الخصم:' : 'Discount:' }}</span>
                <strong>-{{ number_format($invoice->discount_amount, 2) }} ر.س</strong>
            </div>
            @endif
            <div class="total-row">
                <span>{{ app()->getLocale() === 'ar' ? 'ضريبة القيمة المضافة' : 'VAT' }} ({{ $invoice->vat_rate }}%):</span>
                <strong>{{ number_format($invoice->vat_amount, 2) }} ر.س</strong>
            </div>
            <div class="total-row total-final">
                <span>{{ app()->getLocale() === 'ar' ? 'الإجمالي:' : 'Total:' }}</span>
                <strong>{{ number_format($invoice->total, 2) }} ر.س</strong>
            </div>
        </div>

        @if($invoice->notes)
        <div class="mt-3" style="font-size: 11px; color: #64748b;">
            <strong>{{ app()->getLocale() === 'ar' ? 'ملاحظات:' : 'Notes:' }}</strong> {{ $invoice->notes }}
        </div>
        @endif

        <div class="zatca-footer">
            {{ app()->getLocale() === 'ar' ? 'هذه فاتورة إلكترونية معتمدة - متوافقة مع متطلبات هيئة الزكاة والضريبة والجمارك' : 'E-Invoice - ZATCA Compliant' }}<br>
            {{ app()->getLocale() === 'ar' ? 'تم الطباعة:' : 'Printed:' }} {{ now()->format('Y-m-d H:i:s') }}
        </div>
    </div>

    <div class="no-print text-center mt-4">
        <button onclick="window.print()" class="btn btn-primary btn-lg">
            <i class="bi bi-printer {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
            {{ app()->getLocale() === 'ar' ? 'طباعة' : 'Print' }}
        </button>
        <a href="{{ url('/accounting/sales-invoices/' . $invoice->id) }}" class="btn btn-secondary btn-lg {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}">
            <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }} {{ app()->getLocale() === 'ar' ? 'ms-2' : 'me-2' }}"></i>
            {{ app()->getLocale() === 'ar' ? 'العودة' : 'Back' }}
        </a>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
