<?php

namespace Modules\Almacen\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Almacen\Http\Resources\SaldoResources;
use Modules\Almacen\Models\Inventario;
use Modules\Almacen\Models\Saldo;

class SaldoController extends Controller
{
    const nElementosPagina = 10;
    public function filter()
    {
        $inventories = Inventario::/*ByUserAuth()->*/select('id', 'numero_inventario', 'almacen_id')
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
        return SaldoResources::collection($records->paginate($per_page));
    }
    private function getRecords($request)
    {
        $records = Saldo::/*ByUserAuth()->*/with(['bien', 'inventario']);
        if ($request->inventario_id != null) {
            $records->where('inventario_id', $request->inventario_id);
        }
        if ($request->nombre_item != null) {
            $records->WhereByItemName($request->nombre_item);
        }
        if ($request->codigo_bien) {
            $records->WhereCodigoFlatten($request->codigo_bien);
        }
        return $records;
    }

    public function saldoSearchRecords(Request $request)
    {
        $per_page = $request->per_page ?? self::nElementosPagina;
        $records = $this->getSaldoSearchRecords($request);
        return $records->paginate($per_page);
    }

    public function getSaldoSearchRecords(Request $request)
    {
        $records =  Saldo::with(['inventario','bien' => function ($query) {
            return $query->defaultSelect();
        }]);

        $only_with_stock = strtolower($request->only_with_stock) == 'true';

        if ($only_with_stock) {
            $records->HaveStock();
        }

        if ($request->inventario_id != null) {
            $records->where('inventario_id', $request->inventario_id);
        }
        if ($request->centro_costo_id != null) {
            $records->WhereCentroCostoId($request->centro_costo_id);
        }
        if ($request->NOMBRE_ITEM != null) {
            $records->WhereByItemName($request->NOMBRE_ITEM);
        }
        if ($request->codigo_bien) {
            $records->WhereCodigoFlatten($request->codigo_bien);
        }
        return $records;
    }
}
