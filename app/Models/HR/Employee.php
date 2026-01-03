<?php

namespace App\Models\HR;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'hr_employees';

    protected $fillable = [
        'tenant_id',
        'employee_number',
        'user_id',
        'job_offer_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'national_id',
        'birth_date',
        'gender',
        'nationality',
        'marital_status',
        'address',
        'city',
        'photo_path',
        'department_id',
        'position_id',
        'manager_id',
        'hire_date',
        'probation_end_date',
        'employment_status',
        'employment_type',
        'gosi_number',
        'is_saudi',
        'gosi_percentage',
        'bank_name',
        'bank_account_number',
        'iban',
        'emergency_contact_name',
        'emergency_contact_phone',
        'emergency_contact_relationship',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'hire_date' => 'date',
        'probation_end_date' => 'date',
        'is_saudi' => 'boolean',
        'gosi_percentage' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Accessors
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getNameAttribute(): string
    {
        return $this->getFullNameAttribute();
    }

    public function getStatusAttribute(): string
    {
        return $this->is_active ? 'active' : 'inactive';
    }

    public function getAgeAttribute(): int
    {
        return $this->birth_date->age;
    }

    public function getServiceYearsAttribute(): int
    {
        return $this->hire_date->diffInYears(now());
    }

    // Relationships
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jobOffer(): BelongsTo
    {
        return $this->belongsTo(JobOffer::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'manager_id');
    }

    public function subordinates(): HasMany
    {
        return $this->hasMany(Employee::class, 'manager_id');
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(EmploymentContract::class);
    }

    public function activeContract(): HasOne
    {
        return $this->hasOne(EmploymentContract::class)
                    ->where('status', 'active')
                    ->latest();
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function leaves(): HasMany
    {
        return $this->hasMany(Leave::class);
    }

    public function payrolls(): HasMany
    {
        return $this->hasMany(Payroll::class);
    }

    public function mudad(): HasMany
    {
        return $this->hasMany(Mudad::class);
    }

    public function muqeem(): HasMany
    {
        return $this->hasMany(Muqeem::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                    ->whereIn('employment_status', ['active', 'probation']);
    }

    public function scopeDepartment($query, $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }

    public function scopeSaudi($query)
    {
        return $query->where('is_saudi', true);
    }

    // Methods
    public function isOnProbation(): bool
    {
        return $this->employment_status === 'probation' &&
               $this->probation_end_date &&
               $this->probation_end_date->isFuture();
    }

    public function hasActiveContract(): bool
    {
        return $this->activeContract()->exists();
    }
}

