<?php

namespace App\Http\Controllers\Farmacia;
use App\Http\Controllers\Controller;

use App\Models\Atencion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AtencionController extends Controller
{
    public function buscarPorPacienteId(Request $request)
    {
        $idPaciente = $request->parametro;
        $atenciones = DB::connection("sqlsrv_sigh")->select("exec HGJ_SP_ATENCIONES_FARMACIA_PORIDPACIENTE ?", [$idPaciente]);

        if (count($atenciones)>0) {
            return ['status' => 200, 'message' => 'OK', 'atenciones' => $atenciones];
        } else {
            return ['status' => 200, 'message' => 'No se encuentran atenciones registrado', 'atenciones' => $atenciones];
        }
    }

    public static function descripcionCorta($idCuenta)
    {
        return DB::connection("sqlsrv_sigh")->select("exec HGJ_SP_DESCRIPCION_ATENCION ?", [$idCuenta])[0];
    }
}
