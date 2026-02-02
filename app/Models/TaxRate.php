<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaxRate extends Model
{
    use HasUuids;

    protected $table = 'tax_rates';

    protected $fillable = [
        'tenant_id',
        'name',
        'rate',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'rate' => 'decimal:4',
        'is_active' => 'boolean',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function ratePercent(): float
    {
        return (float) $this->rate * 100;
    }
}
