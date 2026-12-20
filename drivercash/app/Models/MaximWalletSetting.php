<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property int $initial_balance
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read User $user
 */
class MaximWalletSetting extends Model
{
    protected $fillable = [
        'user_id',
        'initial_balance',
    ];

    protected $casts = [
        'initial_balance' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
