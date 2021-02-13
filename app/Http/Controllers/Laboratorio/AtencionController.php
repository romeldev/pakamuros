<?php

namespace App\Http\Controllers\Laboratorio;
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
            'servicio' => function ($query) {
                $query->select('servicios.IdServicio', 'servicios.Nombre', 'servicios.IdEspecialidad', 'servicios.IdTipoServicio');
            },
            'medico.empleado' => function ($query) {
                $query->select('IdEmpleado', 'ApellidoPaterno', 'ApellidoMaterno', 'Nombres');
            },
            'fuenteFinanciamiento' => function ($query) {
                $query->select('IdFuenteFinanciamiento', 'Descripcion');
            },
            'datosAdicionales' => function ($query) {
                $query->select('idAtencion', 'IdSiaSis','SisCodigo');
            },
            'sisFuaAtencion' => function ($query) {
                $query->select('idCuentaAtencion', 'FuaDisa','FuaLote','FuaNumero');
            },
        ])->where("IdPaciente", $paramBusqueda)
            ->orderBy('IdAtencion', 'desc')
            ->take(4)
            ->get();

        if (!$atenciones->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'atenciones' => $atenciones];
        } else {
            return ['status' => 200, 'message' => 'No se encuentran atenciones registrado', 'atenciones' => $atenciones];
        }
    }
    public function probar(Request $request)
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
                'medico.empleado',
                'fuenteFinanciamiento',
                'datosAdicionales',
                'sisFuaAtencion',
            ])->where("IdPaciente", $paramBusqueda)
            ->orderBy('FechaIngreso', 'desc')
            ->get();
        if (!$atenciones->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'atenciones' => $atenciones];
        } else {
            return ['status' => 200, 'message' => 'No se encuentran atenciones registrado', 'atenciones' => $atenciones];
        }
    }
}
