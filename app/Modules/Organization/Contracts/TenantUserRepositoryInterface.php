<?php

namespace App\Modules\Organization\Contracts;

use Illuminate\Support\Collection;

interface TenantUserRepositoryInterface
{
    public function allByTenant(int $tenantId): Collection;
}
