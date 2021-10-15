<?php

namespace Modules\Almacen\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Almacen\Models\Inventario;
use Modules\Almacen\Models\InventarioCabecera;
use Modules\Almacen\Models\InventarioDetalle;

class InventarioCabeceraController extends Controller
{
    const nElementosPagina = 10;
    public function filter()
    {
        $inventories = Inventario::ByUserSelect()->select('id', 'numero_inventario', 'almacen_id')
            ->where('estado_inventario_id', 1)->get()->transform(function ($item) {
                return ['value' => intval($item->id), 'text' => "N° $item->numero_inventario - " . $item->almacen->nombre . " - " . $item->almacen->centro_costo->nombre];
            });
        return compact('inventories');
    }
    public function formBienMeans()
    {
        $inventories = Inventario::ByUserSelect()->select('id', 'numero_inventario', 'almacen_id')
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
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            InventarioDetalle::AddNewDetail($request->all());
            DB::commit();
            return ['status' => 200, 'message' => "Operación realizada con exito"];
        } catch (\Exception $e) {
            DB::rollBack();
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }
    public function update(Request $request)
    {
        DB::beginTransaction();
        try {
            InventarioDetalle::UpdateDetail($request->all());
            DB::commit();
            return ['status' => 200, 'message' => "Operación realizada con exito"];
        } catch (\Exception $e) {
            DB::rollBack();
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }
    private function getRecords($request)
    {
        $records = InventarioCabecera::ByUserSelect()->with(['bien','inventario']);
        if ($request->inventario_id != null) {
            $records->where('inventario_id',$request->inventario_id);
        }
        if ($request->nombre_item != null) {
            $records->WhereByItemName($request->nombre_item);
        }
        return $records;
    }

    public function detalle(Request $request)
    {
        $detalles = InventarioDetalle::Where([
            ['inventario_id', '=', $request->inventario_id],
            ['TIPO_BIEN', '=', $request->TIPO_BIEN],
            ['GRUPO_BIEN', '=', $request->GRUPO_BIEN],
            ['CLASE_BIEN', '=', $request->CLASE_BIEN],
            ['FAMILIA_BIEN', '=', $request->FAMILIA_BIEN],
            ['ITEM_BIEN', '=', $request->ITEM_BIEN]
        ])->get();
        return compact('detalles');
    }
}
