<?php

namespace App\Modules\Subscription\Repositories;

use App\Models\Plan;
use App\Modules\Subscription\Contracts\PlanRepositoryInterface;

class PlanRepository implements PlanRepositoryInterface
{
    public function allActive(): \Illuminate\Support\Collection
    {
        return Plan::where('is_active', true)->get();
    }

    public function find(int $id)
    {
        return Plan::findOrFail($id);
    }
}
