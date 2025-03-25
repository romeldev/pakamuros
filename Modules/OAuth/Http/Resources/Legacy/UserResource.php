<?php

namespace Modules\OAuth\Http\Resources\Legacy;

use App\System;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Common\Models\Empleado;
use Modules\Repo\Models\Repo;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        // $user->IdMedico = $user->medico? $user->medico->IdMedico: null;

        // $maestras = Repo::maestras();

        // $empleado = Empleado::find($user->IdEmpleado);

        // $roles = $empleado->roles->map(function($x) {
        //     return [
        //         'IdRol' => $x->IdRol,
        //         'Nombre' => $x->Nombre,
        //     ];
        // });

        // $config = System::config();

        return [
            'user' => [...$this],
            // 'roles' => $roles,
            // 'items' => $user->BarItems()->get(),
            // 'groups' => $user->BarGroups()->pluck('Clave')->toArray(),
            // 'cargos' => $user->cargos->pluck('Cargo')->toArray(),
            // 'specials' => $user->SpecialPermissions()->get(),
            // 'reportes' => $user->ReportPermissions()->get(),
            // 'env' => config("app.env"),
            // 'maestras' => $maestras,
            // 'config' => $config,
        ];
    }
}
