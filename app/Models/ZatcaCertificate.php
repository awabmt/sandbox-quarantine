<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ZatcaCertificate extends Model
{
    use HasUuids;

    protected $table = 'zatca_certificates';

    protected $fillable = [
        'tenant_id',
        'type', // compliance | production
        'binary_security_token',
        'secret',
        'request_id',
        'requested_at',
        'expires_at',
        'is_active',
    ];

    protected $casts = [
        'requested_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    protected $hidden = [
        'secret',
        'binary_security_token',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function scopeCompliance($query)
    {
        return $query->where('type', 'compliance')->where('is_active', true);
    }

    public function scopeProduction($query)
    {
        return $query->where('type', 'production')->where('is_active', true);
    }
}
