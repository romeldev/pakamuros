<?php

namespace App\Http\Controllers;

use App\Services\Procedure;
use Illuminate\Http\Request;

class BuscarController extends Controller
{
    public function searchServicios(Request $request)
    {
        // exec ServiciosFiltrar ' where  Servicios.IdTipoServicio = 2 and  Servicios.Codigo = ''2438'' and  Servicios.Nombre like ''%TOPICO%'' and  Servicios.idEstado=1  order by Servicios.Nombre, Especialidades.Nombre'
        
        $conditions = [];
        if($request->id_tipo_servicio) $conditions[] = "Servicios.IdTipoServicio = $request->id_tipo_servicio";
        if($request->codigo) $conditions[] = "Servicios.Codigo = '$request->codigo'";
        if($request->nombre) $conditions[] = "Servicios.Nombre like \"%$request->nombre%\"";

        $lcFiltro = "";
        if(count($conditions)){
            $lcFiltro .= " where ". implode(" and ", $conditions);
            $lcFiltro .= " and  Servicios.idEstado=1  order by Servicios.Nombre, Especialidades.Nombre";
        }
        $data = Procedure::ServiciosFiltrar($lcFiltro);
        return response()->json($data);
    }

    public function searchMedicos(Request $request)
    {
        $lcFiltro = "";
        $conditions = [];

        if($request->id_especialidad) $conditions[] = "MedicosEspecialidad.IdEspecialidad = $request->id_especialidad";
        if($request->codigo_planilla) $conditions[] = "Empleados.CodigoPlanilla = ''$request->codigo_planilla''";
        if($request->ap_paterno) $conditions[] = "Empleados.ApellidoPaterno like ''$request->ap_paterno%''";
        if($request->ap_materno) $conditions[] = "Empleados.ApellidoMaterno like ''$request->ap_materno%''";
        if($request->nombres) $conditions[] = "Empleados.Nombres like ''%$request->nombres%''";

        if(count($conditions)){
            $lcFiltro .= "' where ". implode(" and ", $conditions);
            $lcFiltro .= " order by Empleados.ApellidoPaterno, Empleados.ApellidoMaterno, Empleados.Nombres'";
        }

        $data = Procedure::MedicosFiltrar($lcFiltro);
        return response()->json($data);
    }

    public function searchEstablecimientos(Request $request)
    {
        // exec EstablecimientosFiltrar
        // where  Establecimientos.Codigo = ''04210''
        // and  Establecimientos.Nombre like ''%Gral%''
        // and  Establecimientos.IdDistrito = 60801
        // and  Departamentos.IdDepartamento = 6
        // and  Provincias.IdProvincia = 608

        $lcFiltro = "";
        $conditions = [];

        if($request->codigo) $conditions[] = "Establecimientos.Codigo = \"$request->codigo\"";
        if($request->nombre) $conditions[] = "Establecimientos.Nombre like \"%$request->nombre%\"";
        if($request->distrito_id) $conditions[] = "Establecimientos.IdDistrito = $request->distrito_id";
        if($request->provincia_id) $conditions[] = "Provincias.IdProvincia = $request->provincia_id";
        if($request->departamento_id) $conditions[] = "Departamentos.IdDepartamento = $request->departamento_id";

        if(count($conditions)){
            $lcFiltro .= " where ". implode(" and ", $conditions);
        }

        $data = Procedure::EstablecimientosFiltrar($lcFiltro);
        return response()->json($data);
    }

    public function searchDiagnosticos(Request $request)
    {
        $data = [];
        return response()->json($data);
    }

    public function searchCamasDisponibles(Request $request)
    {
        $data = Procedure::CamasSeleccionarDisponibilidadPorServicioUbicacionActual($request->servicio_id);
        return response()->json($data);
    }
}
