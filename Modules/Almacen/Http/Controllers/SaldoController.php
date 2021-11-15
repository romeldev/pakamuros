<?php

namespace Modules\Almacen\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Almacen\Models\Inventario;
use Modules\Almacen\Models\Saldo;

class SaldoController extends Controller
{
    const nElementosPagina = 10;
    public function filter()
    {
        $inventories = Inventario::ByUserAuth()->select('id', 'numero_inventario', 'almacen_id')
            ->where('estado_inventario_id', 1)->get()->transform(function ($item) {
                return ['value' => intval($item->id), 'text' => "N° $item->numero_inventario - " . $item->almacen->nombre . " - " . $item->almacen->centro_costo->nombre];
            });
        return compact('inventories');
    }
    public function formBienMeans()
    {
        $inventories = Inventario::ByUserAuth()->select('id', 'numero_inventario', 'almacen_id')
            ->where('estado_inventario_id', 1)->get()->transform(function ($item) {
                return ['value' => intval($item->id), 'text' => "N° $item->numero_inventario - " . $item->almacen->nombre . " - " . $item->almacen->centro_costo->nombre];
            });
        return compact('inventories');
    }
    public function records(Request $request)
    {
        $per_page = $request->per_page ?? self::nElementosPagina;
        $records = $this->getRecords($request);
        return $records->paginate($per_page);
    }
    private function getRecords($request)
    {
        $records = Saldo::ByUserAuth()->with(['bien', 'inventario']);
        if ($request->inventario_id != null) {
            $records->where('inventario_id', $request->inventario_id);
        }
        if ($request->nombre_item != null) {
            $records->WhereByItemName($request->nombre_item);
        }
        return $records;
    }

    public function saldoByInventarioRecords(Request $request)
    {
        $per_page = $request->per_page ?? self::nElementosPagina;
        $records = $this->getSaldoByInventarioRecords($request);
        return $records->paginate($per_page);
    }

    public function getSaldoByInventarioRecords(Request $request)
    {
        $records =  Saldo::with(['bien' => function ($query) {
            return $query->defaultSelect();
        }])->HaveStock()->where('inventario_id', $request->inventario_id);

        if ($request->TIPO_BIEN != null) {
            $records->where('TIPO_BIEN', $request->TIPO_BIEN);
        }
        if ($request->GRUPO_BIEN != null) {
            $records->where('GRUPO_BIEN', $request->GRUPO_BIEN);
        }
        if ($request->CLASE_BIEN != null) {
            $records->where('CLASE_BIEN', $request->CLASE_BIEN);
        }
        if ($request->FAMILIA_BIEN != null) {
            $records->where('FAMILIA_BIEN', $request->FAMILIA_BIEN);
        }
        if ($request->NOMBRE_ITEM != null) {
            $records->WhereByItemName($request->NOMBRE_ITEM);
        }
        return $records;
    }
}
