<?php

namespace App\Http\Controllers\Laboratorio;
use App\Http\Controllers\Controller;

use App\Models\Servicio;
use Illuminate\Http\Request;

class ServicioController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function listar()
    {
        $servicios = Servicio::select('IdServicio', 'Servicios.Nombre', 'Servicios.IdTipoServicio', 'Especialidades.IdEspecialidad','DepartamentosHospital.IdDepartamento')
        ->join('Especialidades', 'Especialidades.IdEspecialidad', '=', 'Servicios.IdEspecialidad')
        ->join('DepartamentosHospital', 'DepartamentosHospital.IdDepartamento', '=', 'Especialidades.IdDepartamento')
        ->orderBy('Servicios.Nombre')
        ->get();

        if (!$servicios->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'servicios' => $servicios];
        } else {
            return ['status' => 200, 'message' => 'No se encuentran registros', 'servicios' => $servicios];
        }
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function listarPorIdProcedenciaSelect(Request $request)
    {
        $id = $request->IdDepartamento;
        $servicios = Servicio::select('IdServicio', 'Servicios.Nombre', 'Servicios.IdTipoServicio')
        ->join('Especialidades', 'Especialidades.IdEspecialidad', '=', 'Servicios.IdEspecialidad')
        ->join('DepartamentosHospital', 'DepartamentosHospital.IdDepartamento', '=', 'Especialidades.IdDepartamento')
        ->orderBy('Servicios.Nombre')
        ->whereRaw("Especialidades.IdDepartamento =" . $id)
        ->get();

        if (!$servicios->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'servicios' => $servicios];
        } else {
            return ['status' => 200, 'message' => 'No se encuentran registros', 'servicios' => $servicios];
        }
    }
}
