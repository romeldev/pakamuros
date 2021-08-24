<?php

namespace Modules\Oxigeno\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Oxigeno\Medico;
use Illuminate\Http\Request;

class MedicoController extends Controller
{
    const nElementosPagina = 10;

    public function search(Request $request)
    {
        $tipoBusqueda = $request->tipo;
        $paramBusqueda = $request->parametro;
        $pageSize = $request->pagesize ?? self::nElementosPagina;
        $condicional = '';
        $bindingParams = [];
        $medicos = null;

        if (empty($paramBusqueda)) {
            $medicos = Medico::orderBy('nombres', 'asc')->paginate($pageSize);
        } else {
            switch ($tipoBusqueda) {
                case 'colegiatura':
                    $condicional = "colegiatura like '%' + ? + '%'";
                    $bindingParams[] = $paramBusqueda;
                    break;
                case 'nombres':
                    $condicional = "nombres like '%' + ? + '%'";
                    $bindingParams[] = $paramBusqueda;
                    break;
            }

            $medicos = Medico::whereRaw($condicional, $bindingParams)->orderBy('nombres', 'asc')->paginate($pageSize);
        }

        if (!$medicos->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'output' => $medicos];
        } else {
            return ['status' => 200, 'message' => 'No se encontraron resultados', 'output' => $medicos];
        }
    }
}
