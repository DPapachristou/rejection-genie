<?php

/*
|--------------------------------------------------------------------------
| Trusted proxies
|--------------------------------------------------------------------------
|
| Read by Laravel's TrustProxies middleware. Only requests coming from these
| addresses may set the client IP (X-Forwarded-For) and the scheme, host and
| port (X-Forwarded-Proto/-Host/-Port). The per-IP throttles key on that IP.
|
| TRUSTED_PROXIES:
| - empty (default): no proxy is trusted; the client IP is the connecting
|   address. Right when the API is reached directly.
| - comma-separated IPs or CIDR ranges of your load balancer, reverse proxy
|   or CDN, e.g. "10.0.0.0/8,192.168.1.10".
| - "*": trust whatever address connects. Only safe when the API can't be
|   reached except through the proxy, since anyone connecting directly could
|   then send any X-Forwarded-For.
|
*/

return [

    'proxies' => env('TRUSTED_PROXIES') ?: null,

];
