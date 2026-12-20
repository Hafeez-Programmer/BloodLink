<?php

namespace App\Policies;

use App\Models\Donor;
use App\Models\User;

class DonorPolicy
{
    public function update(User $user, Donor $donor): bool
    {
        return $user->isAdmin() || $donor->user_id === $user->id;
    }
}
