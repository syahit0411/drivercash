<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property int $money_allocation_id
 * @property Carbon $allocation_date
 * @property int $amount
 * @property string $action  // add, withdraw, adjust
 * @property string|null $notes
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read User $user
 * @property-read MoneyAllocation $allocation
 */
class AllocationHistory extends Model
{
    public const ACTION_ADD = 'add';
    public const ACTION_WITHDRAW = 'withdraw';
    public const ACTION_ADJUST = 'adjust';

    protected $fillable = [
        'user_id',
        'money_allocation_id',
        'allocation_date',
        'amount',
        'action',
        'notes',
    ];

    protected $casts = [
        'allocation_date' => 'date',
        'amount' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function allocation(): BelongsTo
    {
        return $this->belongsTo(MoneyAllocation::class, 'money_allocation_id');
    }
}
