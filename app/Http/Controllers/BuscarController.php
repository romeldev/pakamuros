<?php

namespace App\Http\Controllers;

use App\Services\Procedure;
use Illuminate\Http\Request;

class BuscarController extends Controller
{
    public function buscarServicios(Request $request)
    {
        // exec ServiciosFiltrar ' where  Servicios.IdTipoServicio = 2 and  Servicios.Codigo = ''2438'' and  Servicios.Nombre like ''%TOPICO%'' and  Servicios.idEstado=1  order by Servicios.Nombre, Especialidades.Nombre'
        
        $conditions = [];
        if($request->id_tipo_servicio) $conditions[] = "Servicios.IdTipoServicio = $request->id_tipo_servicio";
        if($request->codigo) $conditions[] = "Servicios.Codigo = '$request->codigo'";
        if($request->nombre) $conditions[] = "Servicios.Nombre like ''%$request->nombre%''";

        $lcFiltro = "";
        if(count($conditions)){
            $lcFiltro .= "' where ". implode(" and ", $conditions);
            $lcFiltro .= " and  Servicios.idEstado=1  order by Servicios.Nombre, Especialidades.Nombre'";
        }


        // where  Servicios.IdTipoServicio = 2
        // and  Servicios.Codigo = ''2438''
        // and  Servicios.Nombre like ''%TOPICO DE CIRUGIA%''
        // and  Servicios.idEstado=1  order by Servicios.Nombre,
        // Especialidades.Nombre'

        
        $data = Procedure::ServiciosFiltrar($lcFiltro);
        return response()->json($data);
    }

    public function buscarMedicos(Request $request)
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

    public function buscarEstablecimientos(Request $request)
    {
        $data = [];
        return response()->json($data);
    }

    public function buscarDiagnosticos(Request $request)
    {
        $data = [];
        return response()->json($data);
    }
}
