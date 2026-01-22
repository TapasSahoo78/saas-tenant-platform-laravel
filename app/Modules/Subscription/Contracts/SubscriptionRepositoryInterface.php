<?php

namespace App\Modules\Subscription\Contracts;

interface SubscriptionRepositoryInterface
{
    public function getByOrganization(int $orgId);
}
