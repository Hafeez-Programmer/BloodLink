<?php

namespace App\Policies;

use App\Models\BloodRequest;
use App\Models\User;

class BloodRequestPolicy
{
    public function create(User $user): bool
    {
        return $user->hasRole([User::ROLE_RECIPIENT, User::ROLE_BLOOD_BANK, User::ROLE_ADMIN]);
    }

    public function update(User $user, BloodRequest $bloodRequest): bool
    {
        return $user->isAdmin() || $bloodRequest->requester_id === $user->id;
    }

    public function delete(User $user, BloodRequest $bloodRequest): bool
    {
        return $user->isAdmin() || $bloodRequest->requester_id === $user->id;
    }

    public function respond(User $user, BloodRequest $bloodRequest): bool
    {
        return $user->isDonor() && $bloodRequest->status === 'open';
    }
}
