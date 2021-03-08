<?php

namespace App\Http\Controllers\Laboratorio;
use App\Http\Controllers\Controller;

use App\Models\DepartamentoHospital;
use Illuminate\Http\Request;

class ProcedenciaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function listarSelect()
    {
        $procedencias = DepartamentoHospital::orderBy('Nombre')->get();

        if (!$procedencias->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'procedencias' => $procedencias];
        } else {
            return ['status' => 200, 'message' => 'No se encuentran registros', 'procedencias' => $procedencias];
        }
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function buscarPorIdServicio(Request $request)
    {
        $id = $request->IdServicio;
        $procedencias = DepartamentoHospital::select('DepartamentosHospital.IdDepartamento','DepartamentosHospital.Nombre')
        ->join('Especialidades', 'Especialidades.IdDepartamento', '=', 'DepartamentosHospital.IdDepartamento')
        ->join('Servicios', 'Servicios.IdEspecialidad', '=', 'Especialidades.IdEspecialidad')
        ->orderBy('DepartamentosHospital.Nombre')
        ->groupByRaw('DepartamentosHospital.idDepartamento, DepartamentosHospital.Nombre')
        ->whereRaw("Servicios.IdServicio =" . $id)
        ->get();

        if (!$procedencias->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'procedencia' => $procedencias];
        } else {
            return ['status' => 200, 'message' => 'No se encuentran registros', 'procedencia' => $procedencias];
        }
    }
}
