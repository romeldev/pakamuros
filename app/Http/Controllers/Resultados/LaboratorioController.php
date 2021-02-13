<?php

namespace App\Http\Controllers\Resultados;

use App\Http\Controllers\Controller;
use App\Models\OrdenLaboratorio;
use Illuminate\Http\Request;

class LaboratorioController extends Controller
{
    //Buscar ordenes de laboratorio
    public function buscar(Request $request)
    {
        $paramBusqueda = $request->parametro;
        $idProcedencia = $request->idProcedencia;
        $idServicio    = $request->idServicio   ;
        $tipoBusqueda = $request->tipo;
        $pagesize = $request->pagesize;
        $ordenes = "";
        if ($idProcedencia === null) {
            $ordenes = OrdenLaboratorio::orderBy('IdOrdenLaboratorio', 'desc')->whereRaw("upper(" . $tipoBusqueda . ") like upper('%' +'" . $paramBusqueda . "' + '%')")
                ->paginate($pagesize);
        }else{
            if ($idServicio === null) {
                $ordenes = OrdenLaboratorio::orderBy('IdOrdenLaboratorio', 'desc')->whereRaw("upper(" . $tipoBusqueda . ") like upper('%' +'" . $paramBusqueda . "' + '%') and IdProcedencia = ".$idProcedencia)
                ->paginate($pagesize);
            }else{
            $ordenes = OrdenLaboratorio::orderBy('IdOrdenLaboratorio', 'desc')->whereRaw("upper(" . $tipoBusqueda . ") like upper('%' +'" . $paramBusqueda . "' + '%') and IdServicio =".$idServicio)
            ->paginate($pagesize);
            }
        }
        if (!$ordenes->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'ordenes' => $ordenes];
        } else {
            return ['status' => 200, 'message' => 'No se encuentran registros', 'ordenes' => $ordenes];
        }
    }
}
