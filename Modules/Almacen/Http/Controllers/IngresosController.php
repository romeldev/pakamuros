<?php

namespace Modules\Almacen\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Almacen\Models\Inventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Almacen\Models\InventarioCabecera;
use Modules\Almacen\Models\InventarioDetalle;

class IngresosController extends Controller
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
        $records = $this->getRecords($request->search);
        return $records->paginate($per_page);
    }
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            InventarioDetalle::AddNewDetail($request->all());
            DB::commit();
            return ['status' => 500, 'message' => "Migración satisfactoria - DEBUG"];
        } catch (\Exception $e) {
            DB::rollBack();
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }
    private function getRecords($request)
    {
        $records = InventarioCabecera::with('bien');
        return $records;
    }
}
