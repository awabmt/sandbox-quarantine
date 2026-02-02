<?php

namespace App\Models\Accounting;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvoiceItem extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'accounting_invoice_items';

    protected $fillable = [
        'invoice_id',
        'line_number',
        'item_name',
        'item_description',
        'item_code',
        'unit',
        'quantity',
        'unit_price',
        'discount_rate',
        'discount_amount',
        'subtotal',
        'vat_rate',
        'vat_amount',
        'total',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
        'unit_price' => 'decimal:2',
        'discount_rate' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'vat_rate' => 'decimal:2',
        'vat_amount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    /**
     * الوصف (للتوافق)
     */
    public function getDescriptionAttribute(): ?string
    {
        return $this->item_description ?? $this->item_name;
    }

    /**
     * الفاتورة
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }
}
