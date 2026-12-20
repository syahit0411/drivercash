<?php

namespace App\Policies;

use App\Models\IncomeEntry;
use App\Models\User;

class IncomeEntryPolicy
{
    public function update(User $user, IncomeEntry $model): bool
    {
        return $user->id === $model->user_id;
    }

    public function delete(User $user, IncomeEntry $model): bool
    {
        return $user->id === $model->user_id;
    }
}

