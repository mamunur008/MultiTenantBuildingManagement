<?php

namespace App\Providers;

use App\Models\Bill;
use App\Models\BillCategory;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        \App\Models\Flat::class => \App\Policies\FlatPolicy::class,
        \App\Models\HouseOwner::class => \App\Policies\HouseOwnerPolicy::class,
        User::class => UserPolicy::class,
        Tenant::class => TenantPolicy::class,
        BillCategory::class => BillCategoryPolicy::class,
        Bill::class => BillPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
