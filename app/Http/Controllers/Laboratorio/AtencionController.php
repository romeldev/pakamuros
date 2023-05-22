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
            "Atenciones.IdCuentaAtencion",
            "Edad",
            DB::raw("CONVERT(VARCHAR(10), FechaIngreso, 103) as FechaIngreso"),
            "HoraIngreso",
            DB::raw("CONVERT(VARCHAR(10), FechaEgreso, 103) as FechaEgreso"),
            "HoraEgreso",
            "Atenciones.IdTipoServicio",
            "IdServicioIngreso",
            "IdMedicoIngreso",
            "IdFuenteFinanciamiento",
            'estCuen.Descripcion as estado_cuenta',
            'fca.IdEstado as id_estado_cuenta',
            'tip_serv.Descripcion as tipo_servicio',
            'tip_serv.Color as tipo_servicio_color',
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
        ])
        ->leftJoin('FacturacionCuentasAtencion AS fca','Atenciones.IdCuentaAtencion','fca.IdCuentaAtencion')
        ->leftJoin('EstadosCuenta AS estCuen','fca.IdEstado','estCuen.IdEstado')
        ->leftJoin('TiposServicio AS tip_serv', 'Atenciones.IdTipoServicio','tip_serv.IdTipoServicio')
        ->where("Atenciones.IdPaciente", $paramBusqueda)
        //->whereRaw("datediff(day,Atenciones.FechaIngreso,getdate())<=30")
            ->orderBy('Atenciones.IdAtencion', 'desc')
            ->take(10)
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
