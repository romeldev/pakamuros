<?php

namespace Modules\CentroQuirurgico\Http\Controllers\deprecated;

use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AsistenteController extends Controller
{
    public function listar()
    {
        $asistentes = User::select(
            'Empleados.IdEmpleado',
            DB::raw("ApellidoPaterno + ' ' + ApellidoMaterno + ' ' + Nombres AS ApellidosNombres"))
           ->join('EmpleadosCargos', 'Empleados.IdEmpleado', '=', 'EmpleadosCargos.idEmpleado')
           ->join('TiposCargo', 'EmpleadosCargos.idCargo', '=', 'TiposCargo.idTipoCargo')
           ->where("TiposCargo.Cargo","Asistente (Centro Quirurgico)")
           ->get();

        if (!$asistentes->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'respuesta' => $asistentes];
        } else {
            return ['status' => 200, 'message' => 'No se encontro asistentes'];
        }
    }
}
