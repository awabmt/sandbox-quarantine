<?php

namespace App\Models;

use App\Models\Accounting\Account;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasUuids, SoftDeletes;

    protected $table = 'customers';

    protected $fillable = [
        'tenant_id',
        'name',
        'vat_number',
        'email',
        'phone',
        'address',
        'accounting_account_id',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function accountingAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'accounting_account_id');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(\App\Models\Accounting\Invoice::class, 'customer_id');
    }
}
