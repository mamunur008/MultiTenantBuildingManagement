<?php

namespace App\Policies;

use App\Models\User;
use App\Models\BillCategory;

class BillCategoryPolicy
{
    public function viewAny(User $user)
    {
        return in_array(strtolower($user->role), ['admin', 'owner']);
    }

    public function create(User $user)
    {
        //  dd(in_array(strtolower($user->role), ['admin', 'owner']));
        return in_array(strtolower($user->role), ['admin', 'owner']);
    }
    public function view(User $user, BillCategory $category)
    {
        return in_array(strtolower($user->role), ['admin', 'owner'])
            || $user->id === $category->owner->user_id;
    }
    public function update(User $user, BillCategory $category)
    {
        return strtolower($user->role) === 'admin'
            || $user->id === $category->owner->user_id;
    }

    public function delete(User $user, BillCategory $category)
    {
        return strtolower($user->role) === 'admin'
            || $user->id === $category->owner->user_id;
    }
}
