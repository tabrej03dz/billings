<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Ya to login ho, ya link par sahi signature ho. */
class SignedOrAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() || $request->hasValidSignature()) {
            return $next($request);
        }

        return redirect()->guest(route('login'));
    }
}
