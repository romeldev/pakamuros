<?php

namespace Modules\CentroQuirurgico\Http\Controllers\deprecated;

use App\Http\Controllers\Controller;
use App\Modules\CentroQuirurgico\Models\FactCatalogoServicios;
use Illuminate\Http\Request;

class FactCatalogoServicioController extends Controller
{
    public function listar(Request $request)
    {
        $paramBusqueda = $request->parametro;
        $tipoBusqueda = $request->tipo;
        $pagesize = $request->pagesize;
        $resultados = FactCatalogoServicios::select('IdProducto','Codigo','Nombre')->whereRaw("upper(".$tipoBusqueda.") like upper('%' + '" . $paramBusqueda . "' + '%')")
        ->paginate($pagesize);
        if (!$resultados->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'resultados' => $resultados];
        } else {
            return ['status' => 200, 'message' => 'No se encuentran registros', 'resultados' => $resultados];
        }
    }
}
