<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Illuminate\Http\Request;

class TrustProxies extends Middleware
{
    protected $headers =
        Request::HEADER_X_FORWARDED_FOR |
        Request::HEADER_X_FORWARDED_HOST |
        Request::HEADER_X_FORWARDED_PORT |
        Request::HEADER_X_FORWARDED_PROTO;

    /**
     * Proxies come from TRUSTED_PROXIES: "*" behind a load balancer (e.g. Render),
     * a comma-separated IP list, or empty to trust none (direct hosting).
     * Trusting every proxy on direct hosting lets clients spoof their IP via X-Forwarded-For.
     */
    protected function proxies()
    {
        $proxies = config('app.trusted_proxies');

        if ($proxies === null || $proxies === '') {
            return null;
        }

        return $proxies === '*' ? '*' : array_map('trim', explode(',', $proxies));
    }
}
