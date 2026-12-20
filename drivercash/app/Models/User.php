<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Collection;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $locale
 * @property string $password
 * @property Carbon|null $email_verified_at
 * @property string|null $remember_token
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read Collection<int, IncomeEntry> $incomeEntries
 * @property-read Collection<int, ExpenseCategory> $expenseCategories
 * @property-read Collection<int, Expense> $expenses
 * @property-read MaximWalletSetting|null $maximWalletSetting
 * @property-read Collection<int, MaximWalletTransaction> $maximWalletTransactions
 * @property-read Collection<int, MoneyAllocation> $moneyAllocations
 * @property-read Collection<int, DriverPlatform> $driverPlatforms
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'locale',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function incomeEntries(): HasMany
    {
        return $this->hasMany(IncomeEntry::class);
    }

    public function expenseCategories(): HasMany
    {
        return $this->hasMany(ExpenseCategory::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    public function maximWalletSetting(): HasOne
    {
        return $this->hasOne(MaximWalletSetting::class);
    }

    public function maximWalletTransactions(): HasMany
    {
        return $this->hasMany(MaximWalletTransaction::class);
    }

    public function moneyAllocations(): HasMany
    {
        return $this->hasMany(MoneyAllocation::class);
    }

    public function driverPlatforms(): HasMany
    {
        return $this->hasMany(DriverPlatform::class);
    }

    public function allocationHistories(): HasMany
    {
        return $this->hasMany(AllocationHistory::class);
    }
}
