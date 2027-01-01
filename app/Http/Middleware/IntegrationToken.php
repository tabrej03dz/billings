<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Cron aur doosre software ke link. Token .env me: INTEGRATION_TOKEN
 * Link ke end me ?token=... lagaiye, ya X-Integration-Token header bhejiye.
 *
 * 'strict' : token set na ho tab bhi band. 'soft' : token set hote hi band, warna purana kaam chalta rahe.
 */
class IntegrationToken
{
    public function handle(Request $request, Closure $next, string $mode = 'strict'): Response
    {
        $token = (string) config('services.integration.token');

        if ($token === '' && $mode === 'soft') {
            return $next($request);
        }

        $sent = (string) ($request->header('X-Integration-Token') ?: $request->query('token', ''));
        abort_unless($token !== '' && hash_equals($token, $sent), 401, 'Token galat hai ya nahi mila.');

        return $next($request);
    }
}
