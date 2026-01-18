<?php

namespace App\Models\Accounting;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class NumberSequence extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'accounting_number_sequences';

    protected $fillable = [
        'tenant_id',
        'sequence_type',
        'prefix',
        'suffix',
        'current_number',
        'min_length',
        'include_year',
        'include_month',
        'reset_yearly',
        'format',
        'is_active',
    ];

    protected $casts = [
        'current_number' => 'integer',
        'min_length' => 'integer',
        'include_year' => 'boolean',
        'include_month' => 'boolean',
        'reset_yearly' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * الحصول على الرقم التالي بشكل آمن (بدون فجوات)
     */
    public static function getNextNumber($tenantId, $sequenceType, $prefix = null, $suffix = null): string
    {
        $cacheKey = "number_sequence_{$tenantId}_{$sequenceType}";
        
        return Cache::lock($cacheKey, 10)->block(5, function () use ($tenantId, $sequenceType, $prefix, $suffix) {
            DB::beginTransaction();
            
            try {
                $sequence = self::where('tenant_id', $tenantId)
                    ->where('sequence_type', $sequenceType)
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->first();

                if (!$sequence) {
                    // إنشاء تسلسل جديد
                    $sequence = self::create([
                        'tenant_id' => $tenantId,
                        'sequence_type' => $sequenceType,
                        'prefix' => $prefix ?? '',
                        'suffix' => $suffix ?? '',
                        'current_number' => 0,
                        'min_length' => 6,
                        'include_year' => true,
                        'include_month' => false,
                        'reset_yearly' => true,
                        'is_active' => true,
                    ]);
                }

                // التحقق من إعادة التعيين السنوية
                if ($sequence->reset_yearly && $sequence->include_year) {
                    $lastReset = Cache::get("sequence_reset_{$sequence->id}", null);
                    $currentYear = date('Y');
                    
                    if ($lastReset !== $currentYear) {
                        $sequence->current_number = 0;
                        Cache::put("sequence_reset_{$sequence->id}", $currentYear, now()->addYear());
                    }
                }

                // زيادة الرقم
                $sequence->current_number++;
                $sequence->save();

                // بناء الرقم
                $number = $sequence->buildNumber();

                DB::commit();
                return $number;
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        });
    }

    /**
     * بناء الرقم حسب التنسيق
     */
    public function buildNumber(): string
    {
        $number = str_pad($this->current_number, $this->min_length, '0', STR_PAD_LEFT);
        
        $parts = [];
        
        if ($this->prefix) {
            $parts[] = $this->prefix;
        }
        
        if ($this->include_year) {
            $parts[] = date('Y');
        }
        
        if ($this->include_month) {
            $parts[] = date('m');
        }
        
        $parts[] = $number;
        
        if ($this->suffix) {
            $parts[] = $this->suffix;
        }
        
        return implode('-', $parts);
    }
}
