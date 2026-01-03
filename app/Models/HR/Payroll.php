<?php

namespace App\Models\HR;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payroll extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'hr_payroll';

    protected $fillable = [
        'tenant_id',
        'employee_id',
        'contract_id',
        'year',
        'month',
        'payment_date',
        'basic_salary',
        'housing_allowance',
        'transport_allowance',
        'food_allowance',
        'other_allowances',
        'overtime_amount',
        'bonus',
        'commission',
        'gross_salary',
        'gosi_employee',
        'gosi_employer',
        'late_deduction',
        'absence_deduction',
        'loan_deduction',
        'other_deductions',
        'total_deductions',
        'net_salary',
        'working_days',
        'present_days',
        'absent_days',
        'leave_days',
        'late_minutes',
        'overtime_hours',
        'status',
        'calculated_at',
        'approved_at',
        'paid_at',
        'approved_by',
        'paid_by',
        'payment_method',
        'payment_reference',
        'notes',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'basic_salary' => 'decimal:2',
        'housing_allowance' => 'decimal:2',
        'transport_allowance' => 'decimal:2',
        'food_allowance' => 'decimal:2',
        'other_allowances' => 'decimal:2',
        'overtime_amount' => 'decimal:2',
        'bonus' => 'decimal:2',
        'commission' => 'decimal:2',
        'gross_salary' => 'decimal:2',
        'gosi_employee' => 'decimal:2',
        'gosi_employer' => 'decimal:2',
        'late_deduction' => 'decimal:2',
        'absence_deduction' => 'decimal:2',
        'loan_deduction' => 'decimal:2',
        'other_deductions' => 'decimal:2',
        'total_deductions' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'calculated_at' => 'datetime',
        'approved_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    // Relationships
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(EmploymentContract::class, 'contract_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function payer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_by');
    }

    // Scopes
    public function scopeForMonth($query, int $year, int $month)
    {
        return $query->where('year', $year)
                    ->where('month', $month);
    }

    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeForEmployee($query, string $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    // Methods
    public function approve(User $approver): bool
    {
        if ($this->status !== 'calculated') {
            return false;
        }

        $this->update([
            'status' => 'approved',
            'approved_by' => $approver->id,
            'approved_at' => now(),
        ]);

        return true;
    }

    public function pay(User $payer, string $method, string $reference = null): bool
    {
        if ($this->status !== 'approved') {
            return false;
        }

        $this->update([
            'status' => 'paid',
            'paid_by' => $payer->id,
            'paid_at' => now(),
            'payment_method' => $method,
            'payment_reference' => $reference,
        ]);

        return true;
    }

    public function cancel(): bool
    {
        if ($this->status === 'paid') {
            return false;
        }

        $this->update(['status' => 'cancelled']);

        return true;
    }
}







