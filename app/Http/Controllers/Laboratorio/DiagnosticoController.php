<?php

namespace App\Http\Controllers\Laboratorio;
use App\Http\Controllers\Controller;

use App\Models\Diagnostico;
use Illuminate\Http\Request;

class DiagnosticoController extends Controller
{
    const nElementosPagina = 10;
    public function buscar(Request $request)
    {
        $paramBusqueda = $request->parametro;
        $tipoBusqueda = $request->tipo;
        $pagesize = $request->pagesize;
        $diagnosticos = Diagnostico::whereRaw("EsActivo = 1 and upper(".$tipoBusqueda.") like upper('%" . $paramBusqueda . "%')")
        ->paginate($pagesize);
        if (!$diagnosticos->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'diagnosticos' => $diagnosticos];
        } else {
            return ['status' => 200, 'message' => 'No se encuentran registros', 'diagnosticos' => $diagnosticos];
        }
    }
}
