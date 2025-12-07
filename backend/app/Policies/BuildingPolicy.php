<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Building;

class BuildingPolicy
{
    public function viewAny(User $user)
    {
        //    dd($user->role, 'inside flat policy', in_array($user->role, ['Admin', 'Owner']));

        return in_array(strtolower($user->role), ['admin', 'owner']);
    }

    public function view(User $user, Building $building)
    {

        return in_array(strtolower($user->role), ['admin', 'owner'])
            || $user->id === $building->owner->user_id;
    }

    public function create(User $user)
    {
        return in_array(strtolower($user->role), ['admin', 'owner']);
    }

    public function update(User $user, Building $building)
    {
        dd($building);
        return strtolower($user->role) === 'admin'
            || $user->id === $building->owner->user_id;
    }

    public function delete(User $user, Building $building)
    {
        return strtolower($user->role) === 'admin'
            || $user->id === $building->owner->user_id;
    }
}
