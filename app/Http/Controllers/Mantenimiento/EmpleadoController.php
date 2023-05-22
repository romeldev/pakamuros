<?php

namespace App\Http\Controllers\Mantenimiento;

use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmpleadoController extends Controller
{
    public function listar(Request $request)
    {
        $pagesize = $request->pagesize;

        $empleados = User::select(
            'IdEmpleado',
            DB::raw("ApellidoPaterno + ' ' + ApellidoMaterno + ' ' + Nombres AS ApellidosNombres"),
            'TiposCondicionTrabajo.Descripcion AS CondicionTrabajo',
            'TiposEmpleado.Descripcion AS TipoEmpleado',
            'DNI',
            'CodigoPlanilla',
           DB::raw("convert(varchar, FechaIngreso, 111) AS FechaIngreso"),
        )->join('TiposCondicionTrabajo', 'Empleados.IdCondicionTrabajo', '=', 'TiposCondicionTrabajo.IdCondicionTrabajo')
            ->join('TiposEmpleado', 'Empleados.IdTipoEmpleado', '=', 'TiposEmpleado.IdTipoEmpleado')->with('cargos')
            ->orderBy('Empleados.FechaIngreso', 'DESC')->paginate($pagesize);

        if (!$empleados->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'respuesta' => $empleados];
        } else {
            return ['status' => 200, 'message' => 'No se encontro el empleados buscado'];
        }
    }
    public function buscar(Request $request)
    {
        $tipoBusqueda = $request->tipo;
        $paramBusqueda = $request->parametro;
        $pagesize = $request->pagesize;
        $condicional = "";
        switch ($tipoBusqueda) {
            case 'ApeNom':
                $condicional = "upper(ApellidoPaterno + ' ' + ApellidoMaterno + ' '
                + COALESCE(Nombres,'')) like upper('%' +'" . $paramBusqueda . "' + '%')";
                break;
            case 'DNI':
                $condicional = $condicional = $tipoBusqueda . " = " . $paramBusqueda;
                break;
            case 'CodigoPlanilla':
                $condicional = $condicional = $tipoBusqueda . " = " . $paramBusqueda;
                break;
            default:
                $condicional = "upper(" . $tipoBusqueda . ") like upper('%'+'" . $paramBusqueda . "' + '%')";
                break;
        }

        $empleados = User::select(
            'IdEmpleado',
            DB::raw("ApellidoPaterno + ' ' + ApellidoMaterno + ' ' + Nombres AS ApellidosNombres"),
            'TiposCondicionTrabajo.Descripcion AS CondicionTrabajo',
            'TiposEmpleado.Descripcion AS TipoEmpleado',
            'DNI',
            'CodigoPlanilla',
            DB::raw("convert(varchar, FechaIngreso, 111) AS FechaIngreso"),
        )->join('TiposCondicionTrabajo', 'Empleados.IdCondicionTrabajo', '=', 'TiposCondicionTrabajo.IdCondicionTrabajo')
            ->join('TiposEmpleado', 'Empleados.IdTipoEmpleado', '=', 'TiposEmpleado.IdTipoEmpleado')->with('cargos')
            ->orderBy('Empleados.FechaIngreso', 'DESC')
            ->whereRaw($condicional)->paginate($pagesize);

        if (!$empleados->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'respuesta' => $empleados];
        } else {
            return ['status' => 200, 'message' => 'No se encontro el empleados buscado'];
        }
    }
}
