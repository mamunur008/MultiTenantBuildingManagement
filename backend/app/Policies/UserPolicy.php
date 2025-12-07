<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user)
    {
        // dd($user->role);
        // dd(strtolower($user->role) === 'admin');
        return strtolower($user->role) === 'admin';
    }

    public function view(User $user, User $model)
    {
        return strtolower($user->role) === 'admin';
    }

    public function create(User $user)
    {
        return strtolower($user->role) === 'admin';
    }

    public function update(User $user, User $model)
    {
        return strtolower($user->role) === 'admin';
    }

    public function delete(User $user, User $model)
    {
        return strtolower($user->role) === 'admin';
    }
}
