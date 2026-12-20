<?php

namespace App\Policies;

use App\Models\MoneyAllocation;
use App\Models\User;

class MoneyAllocationPolicy
{
    public function update(User $user, MoneyAllocation $model): bool
    {
        return $user->id === $model->user_id;
    }

    public function delete(User $user, MoneyAllocation $model): bool
    {
        return $user->id === $model->user_id;
    }
}

