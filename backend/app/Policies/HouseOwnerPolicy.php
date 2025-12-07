<?php

namespace App\Policies;

use App\Models\User;
use App\Models\HouseOwner;

class HouseOwnerPolicy
{
    public function viewAny(User $user)
    {
        return strtolower($user->role) === 'admin';
    }

    public function view(User $user, HouseOwner $owner)
    {
        return strtolower($user->role) === 'admin' || $user->id === $owner->user_id;
    }

    public function create(User $user)
    {
        return strtolower($user->role) === 'admin';
    }

    public function update(User $user, HouseOwner $owner)
    {
        return strtolower($user->role) === 'admin';
    }

    public function delete(User $user, HouseOwner $owner)
    {
        return strtolower($user->role) === 'admin';
    }
}
