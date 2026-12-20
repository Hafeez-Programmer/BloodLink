<?php

namespace App\Policies;

use App\Models\BloodBank;
use App\Models\User;

class BloodBankPolicy
{
    public function manageInventory(User $user, BloodBank $bloodBank): bool
    {
        return $user->isAdmin() || ($user->isBloodBank() && $bloodBank->user_id === $user->id);
    }

    public function verify(User $user): bool
    {
        return $user->isAdmin();
    }
}
