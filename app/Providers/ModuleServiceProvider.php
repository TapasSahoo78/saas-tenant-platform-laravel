<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Modules\Organization\Contracts\OrganizationRepositoryInterface;
use App\Modules\Organization\Contracts\TenantUserRepositoryInterface;
use App\Modules\Organization\Repositories\OrganizationRepository;
use App\Modules\Organization\Repositories\TenantUserRepository;
use App\Modules\Subscription\Contracts\PlanRepositoryInterface;
use App\Modules\Subscription\Contracts\SubscriptionRepositoryInterface;
use App\Modules\Subscription\Repositories\PlanRepository;
use App\Modules\Subscription\Repositories\SubscriptionRepository;

class ModuleServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(OrganizationRepositoryInterface::class, OrganizationRepository::class);
        $this->app->bind(TenantUserRepositoryInterface::class, TenantUserRepository::class);
        $this->app->bind(PlanRepositoryInterface::class, PlanRepository::class);
        $this->app->bind(SubscriptionRepositoryInterface::class, SubscriptionRepository::class);
    }

    public function boot()
    {
        //
    }
}
