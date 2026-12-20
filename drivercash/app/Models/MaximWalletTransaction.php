<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int $id
 * @property int $user_id
 * @property Carbon $date
 * @property string $type
 * @property int $amount
 * @property string|null $notes
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read User $user
 * @property-read Expense|null $expense
 */
class MaximWalletTransaction extends Model
{
    public const TYPE_INITIAL = 'initial';
    public const TYPE_TOPUP = 'topup';
    public const TYPE_EXPENSE = 'expense';
    public const TYPE_REFUND = 'refund';
    public const TYPE_ADJUSTMENT = 'adjustment';

    protected $fillable = [
        'user_id',
        'platform_id',
        'date',
        'type',
        'amount',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'amount' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function platform(): BelongsTo
    {
        return $this->belongsTo(DriverPlatform::class, 'platform_id');
    }

    public function expense(): HasOne
    {
        return $this->hasOne(Expense::class, 'wallet_transaction_id');
    }

    public function isIncoming(): bool
    {
        return in_array($this->type, [self::TYPE_INITIAL, self::TYPE_TOPUP, self::TYPE_REFUND]);
    }
}
