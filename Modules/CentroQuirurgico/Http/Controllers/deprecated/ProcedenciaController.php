<?php

namespace Modules\CentroQuirurgico\Http\Controllers\deprecated;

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
}
