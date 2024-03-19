<?php

namespace Modules\Firma\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthFirma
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
        $authorization = $request->header('authorization');

        $token = substr($authorization, 7);
        dd('aki', $request->header('authorization'));

        return $next($request);
    }
}
