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
 * @property string $color
 * @property bool $has_wallet
 * @property int $initial_balance
 * @property bool $is_active
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read User $user
 */
class DriverPlatform extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'color',
        'has_wallet',
        'initial_balance',
        'is_active',
    ];

    protected $casts = [
        'has_wallet' => 'boolean',
        'initial_balance' => 'integer',
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function walletTransactions(): HasMany
    {
        return $this->hasMany(MaximWalletTransaction::class, 'platform_id');
    }

    public function incomeEntries(): HasMany
    {
        return $this->hasMany(IncomeEntry::class, 'platform_id');
    }

    /**
     * Pastikan platform default tersedia untuk user yang belum memiliki platform.
     */
    public static function ensureDefaultsForUser(User $user): void
    {
        if ($user->driverPlatforms()->exists()) {
            return;
        }

        $legacyInitial = (int) ($user->maximWalletSetting?->initial_balance ?? 0);

        $defaults = [
            ['name' => 'Maxim', 'color' => '#F59E0B', 'has_wallet' => true, 'initial_balance' => $legacyInitial],
            ['name' => 'Grab', 'color' => '#10B981', 'has_wallet' => true, 'initial_balance' => 0],
            ['name' => 'Gojek', 'color' => '#22C55E', 'has_wallet' => true, 'initial_balance' => 0],
            ['name' => 'ShopeeFood', 'color' => '#F97316', 'has_wallet' => true, 'initial_balance' => 0],
        ];

        foreach ($defaults as $item) {
            self::firstOrCreate(
                ['user_id' => $user->id, 'name' => $item['name']],
                [
                    'color' => $item['color'],
                    'has_wallet' => $item['has_wallet'],
                    'initial_balance' => $item['initial_balance'],
                    'is_active' => true,
                ]
            );
        }
    }
}

