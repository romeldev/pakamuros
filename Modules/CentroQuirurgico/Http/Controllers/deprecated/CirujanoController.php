<?php

namespace Modules\CentroQuirurgico\Http\Controllers\deprecated;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CirujanoController extends Controller
{
    public function listar()
    {
        $medicos =  DB::connection('sqlsrv_sigh')->table("Medicos as m")
            ->join("Empleados as e", "e.IdEmpleado", "=", "m.IdEmpleado")
            //->where('m.carpet_id', 2)
            ->select(
                "m.IdMedico",
                "m.Colegiatura",
                "m.IdEmpleado",
                "m.LoteHIS",
                "m.idColegioHIS",
                "m.rne",
                DB::raw("e.ApellidoPaterno + ' ' + e.ApellidoMaterno + ' '+ e.Nombres+' - '+m.Colegiatura AS ApellidosNombres")
            )
            ->get();

        if (!$medicos->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'respuesta' => $medicos];
        }

        return ['status' => 200, 'message' => 'No se encuentran registros'];
    }
}
