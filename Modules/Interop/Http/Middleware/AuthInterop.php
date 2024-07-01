<?php

namespace Modules\Interop\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthInterop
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
        // otener el token bearer del header
        $token = $request->bearerToken();

        if($token == null) {
            return response()->json(['error' => 'Required Token'], 401);
        }else {
            $math = password_verify($token, config('interop.token'));
            if($math===false) {
                return response()->json(['error' => 'Invalid Token'], 401);
            }else {
                return $next($request);
            }
        }
    }
}
