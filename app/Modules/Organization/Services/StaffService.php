<?php

namespace App\Modules\Organization\Services;

use App\Modules\Organization\Contracts\TenantUserRepositoryInterface;

class StaffService
{
    protected $repo;

    public function __construct(TenantUserRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function listStaff()
    {
        $tenant = app('tenant');
        return $this->repo->allByTenant($tenant->id);
    }
}
