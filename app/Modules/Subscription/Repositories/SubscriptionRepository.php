<?php

namespace App\Modules\Subscription\Repositories;

use App\Models\Subscription;
use App\Modules\Subscription\Contracts\SubscriptionRepositoryInterface;

class SubscriptionRepository implements SubscriptionRepositoryInterface
{
    public function getByOrganization(int $orgId)
    {
        return Subscription::where('organization_id', $orgId)
            ->where('is_active', true)
            ->first();
    }
}
