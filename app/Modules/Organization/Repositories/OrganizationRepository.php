<?php

namespace App\Modules\Organization\Repositories;

use App\Modules\Organization\Contracts\OrganizationRepositoryInterface;
use App\Models\Organization;

class OrganizationRepository implements OrganizationRepositoryInterface
{
    public function findById(int $id): ?Organization
    {
        return Organization::find($id);
    }
}
