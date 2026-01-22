<?php

namespace App\Modules\Organization\Services;

use App\Modules\Organization\Contracts\OrganizationRepositoryInterface;

class OrganizationService
{
    protected $repository;

    public function __construct(OrganizationRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getCurrentOrganization()
    {
        return app('tenant');
    }
}
