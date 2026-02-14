<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'attendances';

    protected $fillable = [
        'tenant_id',
        'user_id',
        'site_id',
        'checkin_at',
        'checkout_at',
        'checkin_lat',
        'checkin_lng',
        'checkout_lat',
        'checkout_lng',
        'checkin_distance_meters',
        'checkout_distance_meters',
        'status',
        'device_id',
        'ip_address',
    ];

    protected $casts = [
        'checkin_at' => 'datetime',
        'checkout_at' => 'datetime',
        'checkin_lat' => 'decimal:7',
        'checkin_lng' => 'decimal:7',
        'checkout_lat' => 'decimal:7',
        'checkout_lng' => 'decimal:7',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(CompanySite::class, 'site_id');
    }

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeClosed($query)
    {
        return $query->where('status', 'closed');
    }
}
