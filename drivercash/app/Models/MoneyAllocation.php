<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $user_id
 * @property string $name
 * @property string $allocation_type  // percentage, fixed
 * @property float $percentage
 * @property int|null $target_amount
 * @property int $current_amount
 * @property string|null $notes
 * @property string $color
 * @property bool $is_active
 * @property-read float $progress_percent
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read User $user
 */
class MoneyAllocation extends Model
{
    public const TYPE_PERCENTAGE = 'percentage';
    public const TYPE_FIXED = 'fixed';

    // Kategori bawaan (preset names)
    public const PRESET_CATEGORIES = [
        'Kebutuhan Sehari-hari',
        'Bensin',
        'Saldo Platform',
        'Tabungan',
        'Dana Darurat',
        'Investasi',
        'Lainnya',
    ];

    protected $fillable = [
        'user_id',
        'name',
        'allocation_type',
        'percentage',
        'target_amount',
        'current_amount',
        'notes',
        'color',
        'is_active',
    ];

    protected $casts = [
        'allocation_type' => 'string',
        'percentage' => 'decimal:2',
        'target_amount' => 'integer',
        'current_amount' => 'integer',
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(AllocationHistory::class, 'money_allocation_id');
    }

    public function getProgressPercentAttribute(): float
    {
        if (!$this->target_amount || $this->target_amount <= 0) {
            return 0;
        }
        return min(100, round(($this->current_amount / $this->target_amount) * 100, 1));
    }

    /**
     * Hitung alokasi berdasarkan pendapatan bulanan (untuk type percentage)
     */
    public function getCalculatedAmount(int $monthlyIncome): int
    {
        if ($this->allocation_type === self::TYPE_FIXED) {
            return $this->target_amount ?? 0;
        }
        return (int) round(($monthlyIncome * (float) $this->percentage) / 100);
    }
}
