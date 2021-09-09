<?php

namespace Modules\Inventario\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Inventario\InvProducto;
use Illuminate\Http\Request;

class InvProductoController extends Controller
{
    const nElementosPagina = 10;
    public function index(Request $request)
    {
        $pageSize = $request->pagesize ?? self::nElementosPagina;
        $search = (object) $request->all();
        $tipo = $search->tipo;
        $param = $search->param;
        $whereRaw = "1 = 1";

        if (strlen($param) > 0) {
            $whereRaw = " $tipo = '$param'";
        }

        $data = InvProducto::select('inv_productos.*', 'mar.nombre as marca', 'uni.nombre AS unidad_medida')
            ->join('inv_marcas AS mar', 'inv_productos.id_marca', 'mar.id')
            ->join('inv_unidades_medida AS uni', 'inv_productos.id_unidad_medida', 'uni.id')
            ->whereRaw($whereRaw)
            ->orderByRaw("inv_almacenes.nombre DESC")
            ->paginate($pageSize);
        return ['status' => 200, 'resultado' => $data];
    }
}
