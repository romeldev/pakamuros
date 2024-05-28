<?php

namespace App\Http\Middleware;

use Closure;
use Modules\Common\Models\Empleado;

class PkPermissions
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  String $type Tipo de permiso a validar (can, special, report)
     * @param  String $clave Clave del permiso a validar
     * @param  String $accion Accion a realizar (opcional) (Agregar, Modificar, Eliminar, Consultar)
     * @return mixed
     */
    public function handle($request, Closure $next, $type, $clave, $accion = null)
    {
        $user = auth()->user();
        if (empty($user)) abort(401, 'No tiene permisos para acceder a esta ruta');
        $can = false;
        $user->load('roles.permisos');
        if ($type == 'can') {
            $user->load('roles.items');
            $can = $user->roles->pluck('items')->flatten()->where('Clave', $clave)->where("pivot.$accion", 1)->count() > 0;
        } else if ($type == 'special') {
            $user->load('roles.permisos');
            $can = $user->roles->pluck('permisos')->flatten()->where('Descripcion', $clave)->count() > 0;
        } else if ($type == 'report') {
            $user->load('roles.reportes');
            $can = $user->roles->pluck('reportes')->flatten()->where('Reporte', $clave)->count() > 0;
        }

        if (!$can) abort(403, 'No tiene permisos para acceder a esta ruta');

        return $next($request);
    }
}
