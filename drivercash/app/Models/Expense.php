<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property int $expense_category_id
 * @property Carbon $date
 * @property int $amount
 * @property string $payment_method
 * @property string|null $notes
 * @property int|null $wallet_transaction_id
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read User $user
 * @property-read ExpenseCategory $category
 * @property-read MaximWalletTransaction|null $walletTransaction
 */
class Expense extends Model
{
    public const PAYMENT_CASH = 'cash';
    public const PAYMENT_SALDO_MAXIM = 'saldo_maxim';
    public const PAYMENT_BANK = 'bank';

    protected $fillable = [
        'user_id',
        'expense_category_id',
        'date',
        'amount',
        'payment_method',
        'notes',
        'wallet_transaction_id',
    ];

    protected $casts = [
        'date' => 'date',
        'amount' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }

    public function walletTransaction(): BelongsTo
    {
        return $this->belongsTo(MaximWalletTransaction::class, 'wallet_transaction_id');
    }
}
