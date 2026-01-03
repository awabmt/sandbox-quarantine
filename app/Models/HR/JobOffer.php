<?php

namespace App\Models\HR;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobOffer extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'hr_job_offers';

    protected $fillable = [
        'tenant_id',
        'candidate_id',
        'position_id',
        'offered_salary',
        'housing_allowance',
        'transport_allowance',
        'other_allowances',
        'start_date',
        'contract_type',
        'probation_period_days',
        'status',
        'offer_expiry_date',
        'terms_conditions',
        'notes',
        'sent_at',
        'accepted_at',
        'rejected_at',
    ];

    protected $casts = [
        'offered_salary' => 'decimal:2',
        'housing_allowance' => 'decimal:2',
        'transport_allowance' => 'decimal:2',
        'other_allowances' => 'decimal:2',
        'start_date' => 'date',
        'offer_expiry_date' => 'date',
        'sent_at' => 'datetime',
        'accepted_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    // Accessors
    public function getTotalPackageAttribute(): float
    {
        return $this->offered_salary + 
               $this->housing_allowance + 
               $this->transport_allowance + 
               $this->other_allowances;
    }

    // Relationships
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class);
    }

    // Scopes
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeExpired($query)
    {
        return $query->where('offer_expiry_date', '<', now())
                    ->where('status', 'sent');
    }

    // Methods
    public function canAccept(): bool
    {
        return $this->status === 'sent' && 
               ($this->offer_expiry_date === null || $this->offer_expiry_date->isFuture());
    }

    public function accept(): bool
    {
        if (!$this->canAccept()) {
            return false;
        }

        $this->update([
            'status' => 'accepted',
            'accepted_at' => now(),
        ]);

        // Update candidate status
        $this->candidate->update(['status' => 'hired']);

        return true;
    }

    public function reject(string $reason = null): bool
    {
        if ($this->status !== 'sent') {
            return false;
        }

        $this->update([
            'status' => 'rejected',
            'rejected_at' => now(),
            'notes' => $reason,
        ]);

        return true;
    }
}







