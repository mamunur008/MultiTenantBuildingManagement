<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Bill;

class BillPolicy
{
    public function viewAny(User $user)
    {
        return in_array(strtolower($user->role), ['admin', 'owner']);
        // return $user->role === 'owner';
    }

    public function view(User $user, Bill $bill)
    {

        return strtolower($user->role) === 'admin'
            || $bill->owner_id === $user->id;
    }

    public function create(User $user)
    {
        return in_array(strtolower($user->role), ['admin', 'owner']);
        // return $user->role === 'owner';
    }

    public function update(User $user, Bill $bill)
    {
        return strtolower($user->role) === 'admin'
            || $bill->owner_id === $user->id;
    }

    public function delete(User $user, Bill $bill)
    {
        return strtolower($user->role) === 'admin'
            || $bill->owner_id === $user->id;
    }
}
