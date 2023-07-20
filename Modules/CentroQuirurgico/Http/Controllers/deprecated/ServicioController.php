<?php

namespace Modules\CentroQuirurgico\Http\Controllers\deprecated;

use App\Http\Controllers\Controller;
use App\Models\Oxigeno\Servicio;
use Illuminate\Http\Request;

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
        $servicios = Servicio::select('IdServicio', 'Servicios.Nombre')
            ->join('Especialidades', 'Especialidades.IdEspecialidad', '=', 'Servicios.IdEspecialidad')
            ->join('DepartamentosHospital', 'DepartamentosHospital.IdDepartamento', '=', 'Especialidades.IdDepartamento')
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
