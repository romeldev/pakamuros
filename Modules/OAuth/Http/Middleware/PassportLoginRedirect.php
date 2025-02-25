<?php

namespace Modules\OAuth\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PassportLoginRedirect
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Detecta si la solicitud proviene de Passport y redirige a la nueva ruta de login
        if ($request->is('login') && $request->expectsJson() === false) {
            return redirect()->route('oauth.login');
        }

        return $next($request);
    }
}
