<?php

namespace App\Modules\Subscription\Contracts;

use Illuminate\Support\Collection;

interface PlanRepositoryInterface
{
    public function allActive(): Collection;
    public function find(int $id);
}
