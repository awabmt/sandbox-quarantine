<?php

namespace App\Models\HR;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmploymentContract extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'hr_employment_contracts';

    protected $fillable = [
        'tenant_id',
        'employee_id',
        'contract_number',
        'contract_type',
        'start_date',
        'end_date',
        'probation_period_days',
        'notice_period_days',
        'basic_salary',
        'housing_allowance',
        'transport_allowance',
        'food_allowance',
        'other_allowances',
        'total_salary',
        'gosi_salary',
        'gosi_employee_contribution',
        'gosi_employer_contribution',
        'annual_leave_days',
        'sick_leave_days',
        'working_hours_per_day',
        'working_days_per_week',
        'status',
        'signed_date',
        'contract_file_path',
        'terms_conditions',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'signed_date' => 'date',
        'basic_salary' => 'decimal:2',
        'housing_allowance' => 'decimal:2',
        'transport_allowance' => 'decimal:2',
        'food_allowance' => 'decimal:2',
        'other_allowances' => 'decimal:2',
        'total_salary' => 'decimal:2',
        'gosi_salary' => 'decimal:2',
        'gosi_employee_contribution' => 'decimal:2',
        'gosi_employer_contribution' => 'decimal:2',
    ];

    // Boot
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($contract) {
            // Calculate total salary
            $contract->total_salary = $contract->basic_salary + 
                                     $contract->housing_allowance + 
                                     $contract->transport_allowance + 
                                     $contract->food_allowance + 
                                     $contract->other_allowances;

            // Calculate GOSI salary (usually basic + housing)
            $contract->gosi_salary = $contract->basic_salary + $contract->housing_allowance;

            // Calculate GOSI contributions
            $employee = $contract->employee;
            if ($employee) {
                $gosiPercentage = $employee->gosi_percentage / 100;
                $contract->gosi_employee_contribution = $contract->gosi_salary * $gosiPercentage;
                
                // Employer contribution (9.75% for Saudis, 2% for non-Saudis)
                $employerPercentage = $employee->is_saudi ? 0.0975 : 0.02;
                $contract->gosi_employer_contribution = $contract->gosi_salary * $employerPercentage;
            }
        });
    }

    // Relationships
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function payrolls(): HasMany
    {
        return $this->hasMany(Payroll::class, 'contract_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeExpiringSoon($query, int $days = 30)
    {
        return $query->where('status', 'active')
                    ->whereNotNull('end_date')
                    ->whereBetween('end_date', [now(), now()->addDays($days)]);
    }

    // Methods
    public function isActive(): bool
    {
        return $this->status === 'active' &&
               $this->start_date->isPast() &&
               ($this->end_date === null || $this->end_date->isFuture());
    }

    public function activate(): bool
    {
        if ($this->status !== 'draft') {
            return false;
        }

        $this->update(['status' => 'active']);
        
        // Update employee status
        $this->employee->update(['employment_status' => 'probation']);

        return true;
    }
}







