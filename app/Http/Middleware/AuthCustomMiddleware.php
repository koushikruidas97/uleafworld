<?php

namespace App\Http\Middleware;

use Closure;

class AuthCustomMiddleware
{
    public function handle($request, Closure $next)
    {
        if (!session()->has('user')) {
            return redirect('/login');
        }

        return $next($request);
    }
}
