<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property Carbon $date
 * @property int $total_income
 * @property int $total_orders
 * @property string|null $notes
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read User $user
 */
class IncomeEntry extends Model
{
    protected $fillable = [
        'user_id',
        'platform_id',
        'date',
        'total_income',
        'total_orders',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'total_income' => 'integer',
        'total_orders' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function platform(): BelongsTo
    {
        return $this->belongsTo(DriverPlatform::class, 'platform_id');
    }
}
