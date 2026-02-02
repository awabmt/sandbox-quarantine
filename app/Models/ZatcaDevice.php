<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ZatcaDevice extends Model
{
    use HasUuids;

    protected $table = 'zatca_devices';

    protected $fillable = [
        'tenant_id',
        'common_name',
        'serial_number',
        'invoice_type',
        'location',
        'private_key_path',
        'csr_path',
        'csr_base64_path',
        'csr_base64',
        'compliance_csid',
        'compliance_secret',
        'compliance_request_id',
        'production_csid',
        'production_secret',
        'status',
        'csr_generated_at',
        'compliance_requested_at',
        'production_requested_at',
        'last_error_message',
    ];

    protected $casts = [
        'csr_generated_at' => 'datetime',
        'compliance_requested_at' => 'datetime',
        'production_requested_at' => 'datetime',
    ];

    protected $hidden = [
        'compliance_secret',
        'production_secret',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function isComplianceIssued(): bool
    {
        return in_array($this->status, ['compliance_issued', 'production_issued']);
    }

    public function isProductionIssued(): bool
    {
        return $this->status === 'production_issued';
    }

    /**
     * الجهاز الافتراضي للشركة (للإنتاج أو الامتثال حسب البيئة)
     */
    public static function defaultForTenant(string $tenantId, bool $production = false): ?self
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('zatca_devices')) {
            return null;
        }

        $query = static::where('tenant_id', $tenantId);
        if ($production) {
            $query->where('status', 'production_issued');
        } else {
            $query->whereIn('status', ['compliance_issued', 'production_issued']);
        }
        return $query->first();
    }
}
