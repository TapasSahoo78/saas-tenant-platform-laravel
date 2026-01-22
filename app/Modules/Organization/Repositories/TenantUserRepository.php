<?php

namespace App\Modules\Organization\Repositories;

use App\Models\TenantUser;
use App\Modules\Organization\Contracts\TenantUserRepositoryInterface;

class TenantUserRepository implements TenantUserRepositoryInterface
{
    public function allByTenant(int $tenantId): \Illuminate\Support\Collection
    {
        return TenantUser::where('tenant_id', $tenantId)->get();
    }
}
