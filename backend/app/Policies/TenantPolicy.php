<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Tenant;

class TenantPolicy
{
    public function viewAny(User $user)
    {

        return in_array(strtolower($user->role), ['admin', 'owner']);
    }

    public function view(User $user, Tenant $tenant)
    {
        return strtolower($user->role) === 'admin' || $tenant->owner_id === $user->id;
    }

    public function create(User $user)
    {
        return in_array(strtolower($user->role), ['admin', 'owner']);
    }

    public function update(User $user, Tenant $tenant)
    {
        return strtolower($user->role) === 'admin' || $tenant->owner_id === $user->id;
    }

    public function delete(User $user, Tenant $tenant)
    {
        return strtolower($user->role) === 'admin';
    }
}
