<?php

namespace App\Models\HR;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Muqeem extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'hr_muqeem';

    protected $fillable = [
        'tenant_id',
        'employee_id',
        'type',
        'iqama_number',
        'iqama_expiry_date',
        'new_expiry_date',
        'request_date',
        'submission_date',
        'approval_date',
        'status',
        'rejection_reason',
        'document_path',
        'reference_number',
        'notes',
    ];

    protected $casts = [
        'iqama_expiry_date' => 'date',
        'new_expiry_date' => 'date',
        'request_date' => 'date',
        'submission_date' => 'datetime',
        'approval_date' => 'datetime',
    ];

    // Type constants
    const TYPE_IQAMA_RENEWAL = 'iqama_renewal';
    const TYPE_EXIT_REENTRY = 'exit_reentry';
    const TYPE_FINAL_EXIT = 'final_exit';

    // Status constants
    const STATUS_PENDING = 'pending';
    const STATUS_SUBMITTED = 'submitted';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';
    const STATUS_COMPLETED = 'completed';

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
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopeType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeIqamaRenewal($query)
    {
        return $query->where('type', self::TYPE_IQAMA_RENEWAL);
    }

    public function scopeExitReentry($query)
    {
        return $query->where('type', self::TYPE_EXIT_REENTRY);
    }

    public function scopeFinalExit($query)
    {
        return $query->where('type', self::TYPE_FINAL_EXIT);
    }

    // Methods
    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            self::TYPE_IQAMA_RENEWAL => 'تجديد الإقامة',
            self::TYPE_EXIT_REENTRY => 'تأشيرة خروج وعودة',
            self::TYPE_FINAL_EXIT => 'تأشيرة خروج نهائي',
            default => $this->type,
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            self::STATUS_PENDING => 'قيد الانتظار',
            self::STATUS_SUBMITTED => 'تم الإرسال',
            self::STATUS_APPROVED => 'معتمد',
            self::STATUS_REJECTED => 'مرفوض',
            self::STATUS_COMPLETED => 'مكتمل',
            default => $this->status,
        };
    }
}

