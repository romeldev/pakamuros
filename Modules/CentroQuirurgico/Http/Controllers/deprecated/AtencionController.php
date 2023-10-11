<?php

namespace Modules\CentroQuirurgico\Http\Controllers\deprecated;
use App\Http\Controllers\Controller;

use App\Models\Atencion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AtencionController extends Controller
{
    public function buscarPorPacienteId(Request $request)
    {
        $paramBusqueda = $request->parametro;
        $atenciones = Atencion::select(
            "IdAtencion",
            "IdCuentaAtencion",
            "Edad",
            DB::raw("CONVERT(VARCHAR(10), FechaIngreso, 103) as FechaIngreso"),
            "HoraIngreso",
            DB::raw("CONVERT(VARCHAR(10), FechaEgreso, 103) as FechaEgreso"),
            "HoraEgreso",
            "IdTipoServicio",
            "IdServicioIngreso",
            "IdMedicoIngreso",
            "IdFuenteFinanciamiento"
        )->with([
            'servicio',
        ])->where("IdPaciente", $paramBusqueda)
            ->orderBy('FechaIngreso', 'desc')
            ->take(4)
            ->get();

        if (!$atenciones->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'atenciones' => $atenciones];
        } else {
            return ['status' => 200, 'message' => 'No se encuentran atenciones registrado', 'atenciones' => $atenciones];
        }
    }
}
