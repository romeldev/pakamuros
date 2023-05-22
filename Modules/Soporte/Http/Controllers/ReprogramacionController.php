<?php

namespace Modules\Soporte\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReprogramacionController extends Controller
{
    public function reprogramacion_cita(Request $request)
    {
        $idEmpleado    = $request->id_empleado;
        $idMedico      = $request->id_medico;
        $nroCuenta     = $request->nro_cuenta;
        $fechaCita     = $request->fecha_cita;
        $horaIncio      = $request->hora_inicio;
        $horaFin        = $request->hora_fin;
        $tipoProducto   = $request->tipo_producto;

        $rpta =DB::connection("sqlsrv_sigh")->select(DB::raw("SET NOCOUNT ON; EXEC HGJ_SP_REPROGRAMACION_CITA_CORREGIR $idMedico, $nroCuenta, '$fechaCita', '$horaIncio', '$horaFin', '$tipoProducto', $idEmpleado"));
        return $rpta[0]->mensaje;
    }
}
