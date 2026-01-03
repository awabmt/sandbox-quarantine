<?php

namespace App\Models\HR;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Candidate extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'hr_candidates';

    protected $fillable = [
        'tenant_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'national_id',
        'birth_date',
        'gender',
        'nationality',
        'address',
        'cv_path',
        'position_applied_id',
        'status',
        'notes',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    // Accessors
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    // Relationships
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function positionApplied(): BelongsTo
    {
        return $this->belongsTo(Position::class, 'position_applied_id');
    }

    public function jobOffers(): HasMany
    {
        return $this->hasMany(JobOffer::class, 'candidate_id');
    }

    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class, 'job_offer_id');
    }

    // Scopes
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    // Methods
    public function canReceiveOffer(): bool
    {
        return in_array($this->status, ['screening', 'interview']);
    }
}







