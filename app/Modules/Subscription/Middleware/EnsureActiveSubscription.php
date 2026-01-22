<?php

namespace App\Modules\Subscription\Middleware;

use Closure;
use App\Modules\Subscription\Services\SubscriptionService;

class EnsureActiveSubscription
{
    public function handle($request, Closure $next)
    {
        $service = app(SubscriptionService::class);

        if (!$service->isActive()) {
            abort(403, 'Subscription expired');
        }

        return $next($request);
    }
}
