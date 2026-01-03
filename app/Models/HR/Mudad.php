<?php

namespace App\Models\HR;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mudad extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'hr_mudad';

    protected $fillable = [
        'tenant_id',
        'employee_id',
        'payroll_id',
        'wps_file_number',
        'transfer_date',
        'salary_amount',
        'bank_name',
        'bank_account',
        'iban',
        'status',
        'submission_date',
        'approval_date',
        'rejection_reason',
        'notes',
    ];

    protected $casts = [
        'transfer_date' => 'date',
        'salary_amount' => 'decimal:2',
        'submission_date' => 'datetime',
        'approval_date' => 'datetime',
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

    public function payroll(): BelongsTo
    {
        return $this->belongsTo(Payroll::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeForMonth($query, int $year, int $month)
    {
        return $query->whereYear('transfer_date', $year)
                    ->whereMonth('transfer_date', $month);
    }
}

