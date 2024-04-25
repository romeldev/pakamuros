<?php

namespace Modules\Firma\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Modules\Firma\Models\Orden;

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

        $token = explode(' ', $authorization)[1]?? null;

        if($token == null) {
            return response()->json(['error' => 'Token no enviado'], 401);
        }else {

            $orden = Orden::where('Token', $token)->first();
    
            if($orden == null) {
                return response()->json(['error' => 'Token inválido'], 401);
            }else {
                return $next($request);
            }
        }

    }
}
