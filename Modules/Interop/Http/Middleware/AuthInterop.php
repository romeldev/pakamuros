<?php

namespace Modules\Interop\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Modules\Interop\Models\Interop;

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
            $interop = Interop::first();

            if($interop == null || trim($interop->estab_token)==='') {
                return response()->json(['error' => 'Token not configured'], 401);
            }

            // $tokenEstab = config('interop.token');
            $tokenEstab = $interop->estab_token;
            $math = password_verify($token, $tokenEstab);
            if($math===false) {
                return response()->json(['error' => 'Invalid Token'], 401);
            }else {
                return $next($request);
            }
        }
    }
}
