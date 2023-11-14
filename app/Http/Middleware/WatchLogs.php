<?php

namespace App\Http\Middleware;

use Closure;
use Modules\Common\Models\Empleado;

class WatchLogs
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $canWatchLogs = Empleado::where('IdEmpleado', auth()->id())->whereHas('roles.permisos', function($query){
            return $query->where('Permisos.IdPermiso', 1001);
        })->count()==1;

        if(!$canWatchLogs) abort(403, 'No tiene permisos para ver los logs del sistema');

        return $next($request);
    }
}
