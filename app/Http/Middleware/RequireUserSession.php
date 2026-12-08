<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireUserSession
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->has('user.id')) {
            if ($request->expectsJson()) {
                abort(401);
            }

            return redirect()->guest(route('login'));
        }

        return $next($request);
    }
}