<?php

namespace App\Http\Controllers\Resultados;

use App\Http\Controllers\Controller;
use App\Models\DepartamentoHospital;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProcedenciaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function listarSelect()
    {
        $procedencias = DepartamentoHospital::select('DepartamentosHospital.IdDepartamento','DepartamentosHospital.Nombre')->
        join(DB::Raw('SISJAEN.dbo.OrdenesLaboratorio'), 'DepartamentosHospital.IdDepartamento', '=', DB::Raw('SISJAEN.dbo.OrdenesLaboratorio.IdProcedencia'))->
        groupByRaw('DepartamentosHospital.IdDepartamento,DepartamentosHospital.Nombre')->
        orderBy('Nombre')->get();

        if (!$procedencias->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'procedencias' => $procedencias];
        } else {
            return ['status' => 200, 'message' => 'No se encuentran registros', 'procedencias' => $procedencias];
        }
    }
}
