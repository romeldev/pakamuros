<?php

namespace Modules\Almacen\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Modules\Almacen\Models\EstadoMovimiento;
use Modules\Almacen\Models\Inventario;
use Modules\Almacen\Models\Movimiento;

class MovimientoController extends Controller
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
    public function formMeans()
    {

        $inventario_origen =  Inventario::where('estado_inventario_id', '!=', 3)
            ->ByUserAuth()
            ->get()->transform(function ($item) {
                return [
                    'value' => $item->id,
                    'text'  => $item->almacen->centro_costo->nombre . "-" . $item->almacen->nombre . "-INVENTARIO N° " . $item->numero_inventario
                ];
            });

        $inventario_destino =  Inventario::where('estado_inventario_id', '!=', 3)
            ->ByUserNotAuth()
            ->get()->transform(function ($item) {
                return [
                    'value' => $item->id,
                    'text'  => $item->almacen->centro_costo->nombre . "-" . $item->almacen->nombre . "- INVENTARIO N° " . $item->numero_inventario
                ];
            });
        $estados_mov = EstadoMovimiento::get()->transform(function ($item) {
            return [
                'value' => $item->id,
                'text'  => $item->nombre
            ];
        });
        /*
        $estados_sol =  EstadoSolicitud::orderBy('nombre')->get()->transform(function ($item) {
            return [
                'value' => $item->id,
                'text'  => $item->nombre
            ];
        });*/

        return compact('inventario_origen', 'inventario_destino','estados_mov');
    }
    public function records(Request $request)
    {
        $per_page = $request->per_page ?? self::nElementosPagina;
        $records = $this->getRecords($request);
        return $records->paginate($per_page);
    }
    private function getRecords($request)
    {
        $records = Movimiento::ByUserAuth()->with(['bien', 'inventario']);
        if ($request->inventario_id != null) {
            $records->where('inventario_id', $request->inventario_id);
        }
        if ($request->nombre_item != null) {
            $records->WhereByItemName($request->nombre_item);
        }
        return $records;
    }
}
