<?php

namespace Modules\Almacen\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Almacen\Models\Inventario;
use Modules\Almacen\Models\InventarioCabecera;
use Modules\Almacen\Models\InventarioDetalle;

class InventarioController extends Controller
{
    const nElementosPagina = 10;
    public function filter()
    {
        $inventories = Inventario::ByUserSelect()->select('alm_inventario.id as value','alm.nombre as text')
        ->join('alm_almacenes as alm','alm.id','alm_inventario.almacen_id')
        ->get()->transform(function ($inventory) {
            return ['value' => intval($inventory->value),'text' => $inventory->text];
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
