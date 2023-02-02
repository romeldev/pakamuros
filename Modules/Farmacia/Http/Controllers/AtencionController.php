<?php

namespace Modules\Farmacia\Http\Controllers;
use App\Http\Controllers\Controller;

use App\Models\Atencion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AtencionController extends Controller
{
    public function buscarPorPacienteId(Request $request)
    {
        $idPaciente = $request->parametro;
        $atenciones = DB::select("exec HGJ_FARM_ATENCIONES_POR_IDPACIENTE ?", [$idPaciente]);

        if (count($atenciones)>0) {
            return ['status' => 200, 'message' => 'OK', 'atenciones' => $atenciones];
        } else {
            return ['status' => 200, 'message' => 'No se encuentran atenciones registrado', 'atenciones' => $atenciones];
        }
    }

    public static function descripcionCorta($idCuenta)
    {
        return DB::select("exec HGJ_SP_DESCRIPCION_ATENCION ?", [$idCuenta])[0];
    }
}
