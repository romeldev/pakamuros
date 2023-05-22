<?php

namespace App\Http\Controllers\Resultados;

use App\Http\Controllers\Controller;
use App\Models\Servicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ServicioController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function listarPorIdProcedenciaSelect(Request $request)
    {
        /*$servicios = Servicio::select('IdServicio','Descripcion')->
        where("IdDepartamento",$request->IdDepartamento)
        ->get();*/
        $servicios = Servicio::select('Servicios.IdServicio', 'Servicios.Nombre')
            ->join(DB::Raw('SISJAEN.dbo.OrdenesLaboratorio'), 'Servicios.IdServicio', '=', DB::Raw('SISJAEN.dbo.OrdenesLaboratorio.IdServicio'))
            ->join('Especialidades', 'Especialidades.IdEspecialidad', '=', 'Servicios.IdEspecialidad')
            ->join('DepartamentosHospital', 'DepartamentosHospital.IdDepartamento', '=', 'Especialidades.IdDepartamento')
            ->groupByRaw('Servicios.IdServicio,Servicios.Nombre')
            ->orderBy('Servicios.Nombre')
            ->whereRaw("Especialidades.IdDepartamento =" . $request->IdDepartamento)
            ->get();

        if (!$servicios->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'servicios' => $servicios];
        } else {
            return ['status' => 200, 'message' => 'No se encuentran registros', 'servicios' => $servicios];
        }
    }
}
