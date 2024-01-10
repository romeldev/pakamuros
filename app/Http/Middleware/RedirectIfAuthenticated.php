<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $guard
     * @return mixed
     */
    public function handle($request, Closure $next, $guard = null)
    {
        if (Auth::guard($guard)->check()) {
            // $user = Auth::user();
            // $grupos = $user->BarGroups()->pluck('Clave')->toArray();
            // if (in_array("LA", $grupos)) {
            //     return redirect('/spa/laboratorio/orden');
            // }else{
            //     return redirect(route('spa.index'));
            // }
            return redirect(route('spa.index'));
        }
        return $next($request);
    }
}
