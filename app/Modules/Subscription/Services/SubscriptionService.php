<?php

namespace App\Modules\Subscription\Services;

use Carbon\Carbon;
use App\Modules\Subscription\Contracts\SubscriptionRepositoryInterface;

class SubscriptionService
{
    protected $repo;

    public function __construct(SubscriptionRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function current()
    {
        $tenant = app('tenant');
        return $this->repo->getByOrganization($tenant->id);
    }

    public function isActive(): bool
    {
        $subscription = $this->current();

        if (!$subscription) return false;

        return Carbon::now()->between(
            $subscription->starts_at,
            $subscription->ends_at
        );
    }
}
