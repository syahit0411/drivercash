<?php

namespace App\Policies;

use App\Models\Expense;
use App\Models\User;

class ExpensePolicy
{
    public function update(User $user, Expense $model): bool
    {
        return $user->id === $model->user_id;
    }

    public function delete(User $user, Expense $model): bool
    {
        return $user->id === $model->user_id;
    }
}

