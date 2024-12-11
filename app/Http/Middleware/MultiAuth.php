<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
// use Illuminate\Contracts\Auth\Factory as Auth;

class MultiAuth
{
    public function handle($request, Closure $next, ...$guards)
    {
        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                Auth::shouldUse($guard); // Establece el guard autenticado
                return $next($request);
            }
        }

        return response()->json(['error' => 'No autorizado'], 401);
    }
}
