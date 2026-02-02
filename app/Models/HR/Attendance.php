<?php

namespace App\Models\HR;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Attendance extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'hr_attendance';

    protected $fillable = [
        'tenant_id',
        'employee_id',
        'date',
        'check_in',
        'check_out',
        'scheduled_in',
        'scheduled_out',
        'working_hours',
        'late_minutes',
        'overtime_minutes',
        'early_leave_minutes',
        'status',
        'overtime_approved',
        'check_in_lat',
        'check_in_lng',
        'check_out_lat',
        'check_out_lng',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'check_in_lat' => 'decimal:7',
        'check_in_lng' => 'decimal:7',
        'check_out_lat' => 'decimal:7',
        'check_out_lng' => 'decimal:7',
    ];

    // Boot
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($attendance) {
            if ($attendance->check_in && $attendance->check_out) {
                $checkIn = Carbon::parse($attendance->check_in);
                $checkOut = Carbon::parse($attendance->check_out);
                $attendance->working_hours = $checkIn->diffInMinutes($checkOut);

                $scheduledIn = $attendance->scheduled_in !== null && $attendance->scheduled_in !== ''
                    ? Carbon::parse($attendance->scheduled_in)
                    : Carbon::parse('09:00:00');
                if ($checkIn->greaterThan($scheduledIn)) {
                    $attendance->late_minutes = $scheduledIn->diffInMinutes($checkIn);
                    $attendance->status = 'late';
                }

                $scheduledOut = $attendance->scheduled_out !== null && $attendance->scheduled_out !== ''
                    ? Carbon::parse($attendance->scheduled_out)
                    : Carbon::parse('17:00:00');
                if ($checkOut->greaterThan($scheduledOut)) {
                    $attendance->overtime_minutes = $scheduledOut->diffInMinutes($checkOut);
                }
                if ($checkOut->lessThan($scheduledOut)) {
                    $attendance->early_leave_minutes = $checkOut->diffInMinutes($scheduledOut);
                }
            } elseif ($attendance->check_in === null) {
                $attendance->status = 'absent';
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

    // Scopes
    public function scopeForMonth($query, int $year, int $month)
    {
        return $query->whereYear('date', $year)
                    ->whereMonth('date', $month);
    }

    public function scopeForEmployee($query, string $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    // Methods
    public function checkIn(float $lat = null, float $lng = null): bool
    {
        if ($this->check_in !== null) {
            return false;
        }

        $this->update([
            'check_in' => now()->format('H:i:s'),
            'check_in_lat' => $lat,
            'check_in_lng' => $lng,
        ]);

        return true;
    }

    public function checkOut(float $lat = null, float $lng = null): bool
    {
        if ($this->check_in === null || $this->check_out !== null) {
            return false;
        }

        $this->update([
            'check_out' => now()->format('H:i:s'),
            'check_out_lat' => $lat,
            'check_out_lng' => $lng,
        ]);

        return true;
    }
}







