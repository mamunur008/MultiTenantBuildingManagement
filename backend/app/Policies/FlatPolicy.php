<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Flat;

class FlatPolicy
{
    public function viewAny(User $user)
    {
        //    dd($user->role, 'inside flat policy', in_array($user->role, ['Admin', 'Owner']));
        return in_array(strtolower($user->role), ['admin', 'owner']);
    }

    public function view(User $user, Flat $flat)
    {
        return in_array(strtolower($user->role), ['admin', 'owner'])
            || $user->id === $flat->owner->user_id;
    }

    public function create(User $user)
    {
        return in_array(strtolower($user->role), ['admin', 'owner']);
    }

    public function update(User $user, Flat $flat)
    {
        return strtolower($user->role) === 'admin'
            || $user->id === $flat->owner->user_id;
    }

    public function delete(User $user, Flat $flat)
    {
        return strtolower($user->role) === 'admin'
            || $user->id === $flat->owner->user_id;
    }
}
