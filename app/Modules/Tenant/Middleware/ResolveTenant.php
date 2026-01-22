<?php

namespace App\Modules\Tenant\Middleware;

use Closure;
use App\Modules\Tenant\Services\TenantResolver;

class ResolveTenant
{
    public function handle($request, Closure $next)
    {
        $host = $request->getHost();
        $subdomain = explode('.', $host)[0];

        if ($subdomain === 'www' || $subdomain === 'localhost') {
            return $next($request);
        }

        $tenant = app(TenantResolver::class)->resolve($subdomain);

        abort_if(!$tenant, 404, 'Tenant not found');

        app()->instance('tenant', $tenant);

        return $next($request);
    }
}
