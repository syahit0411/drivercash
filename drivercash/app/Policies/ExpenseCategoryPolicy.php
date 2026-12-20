<?php

namespace App\Policies;

use App\Models\ExpenseCategory;
use App\Models\User;

class ExpenseCategoryPolicy
{
    public function update(User $user, ExpenseCategory $model): bool
    {
        return $user->id === $model->user_id;
    }

    public function delete(User $user, ExpenseCategory $model): bool
    {
        return $user->id === $model->user_id;
    }
}

