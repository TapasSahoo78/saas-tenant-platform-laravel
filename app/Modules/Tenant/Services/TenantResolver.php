<?php

namespace App\Modules\Tenant\Services;

use App\Models\Organization;

class TenantResolver
{
    public function resolve(string $subdomain): ?Organization
    {
        return Organization::where('subdomain', $subdomain)
            ->where('is_active', true)
            ->first();
    }
}
