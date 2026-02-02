<?php

namespace App\Models;

use App\Models\Accounting\Account;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaxSetting extends Model
{
    use HasUuids;

    protected $table = 'tax_settings';

    protected $fillable = [
        'tenant_id',
        'is_vat_enabled',
        'default_rate_id',
        'vat_payable_account_id',
        'vat_receivable_account_id',
    ];

    protected $casts = [
        'is_vat_enabled' => 'boolean',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function defaultRate(): BelongsTo
    {
        return $this->belongsTo(TaxRate::class, 'default_rate_id');
    }

    public function vatPayableAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'vat_payable_account_id');
    }

    public function vatReceivableAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'vat_receivable_account_id');
    }

    public static function forTenant(string $tenantId): ?self
    {
        return static::where('tenant_id', $tenantId)->first();
    }
}
