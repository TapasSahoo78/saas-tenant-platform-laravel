<?php

namespace App\Modules\Organization\Contracts;

use App\Models\Organization;

interface OrganizationRepositoryInterface
{
    public function findById(int $id): ?Organization;
}
