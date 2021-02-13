<?php

namespace App\Http\Controllers\Laboratorio;

use App\Http\Controllers\Controller;
use App\User;

class AutorizacionController extends Controller
{
    public function permisos($idEmpleado)
    {
        $empleado = User::find($idEmpleado);
        $items = $empleado->BarItems()->get();
        $groups = $empleado->BarGroups()->get();
        $permissions = $empleado->SpecialPermissions()->get();
        //dd( $items->toArray() );
        dd( $groups->toArray(), $items->toArray());
    }
}
