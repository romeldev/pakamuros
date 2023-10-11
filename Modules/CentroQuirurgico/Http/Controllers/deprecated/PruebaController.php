<?php

namespace Modules\CentroQuirurgico\Http\Controllers\deprecated;

use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Http\Request;

class PruebaController extends Controller
{
    public function prueba(Request $request)
    {
        $idEmpleado = $request->IdEmpleado;
        $empleado = User::find($idEmpleado);
        $items = $empleado->Items()->get();
        dd( $items );
    }
}
