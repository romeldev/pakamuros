<?php

namespace App\Http\Controllers\Oxigeno;

use App\Http\Controllers\Controller;
use App\Http\Requests\TrasiegoRequest;
use App\Models\Oxigeno\Trasiego;
use Illuminate\Http\Request;

class TrasiegoController extends Controller
{
    const defaultPageSize = 9;

    public function search(Request $request)
    {
        $tipoBusqueda = $request->tipo;
        $paramBusqueda = $request->parametro;
        $pageSize = $request->pagesize ?? self::defaultPageSize;
        $resultados = null;
        $condicional = "1 = 1";

        if (isset($paramBusqueda)) {
            switch ($tipoBusqueda) {
                case 'fecha':
                    {
                        $condicional = "fecha = '$paramBusqueda'";
                    };
                    break;
                default:
                    {
                        $condicional = "1 = 1";
                    };
            }
        }

        $resultados = Trasiego::whereRaw($condicional)->orderBy('fecha', 'desc')->paginate($pageSize);

        if (!$resultados->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'respuesta' => $resultados];
        } else {
            return ['status' => 200, 'message' => 'No se encontraron registros', 'respuesta' => []];
        }
    }

    public function store(Request $request)
    {
        $request->merge($request->trasiego);
        $this->validate($request, TrasiegoRequest::rulesStore(), [], TrasiegoRequest::attributesTrasiego());
        $idEmpleado = $request->IdEmpleado;
        Trasiego::registrar($request->toArray());

    }
}
