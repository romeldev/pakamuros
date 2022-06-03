<?php

namespace Modules\Almacen\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Almacen\Models\Inventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Almacen\Http\Requests\IngresoInvRequest;
use Modules\Almacen\Models\IngresoInventario;
use Modules\Almacen\Models\InventarioCabecera;
use Modules\Almacen\Models\InventarioDetalle;

class IngresosController extends Controller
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
    public function store(IngresoInvRequest $request)
    {
        DB::beginTransaction();
        try {
            $maxId =  IngresoInventario::max('id');
            $request->request->remove('id');
            $request->merge([
                'id'           => (int) $maxId + 1,
                'empleado_id'  => (int) Auth()->user()->IdEmpleado
            ]);
            DB::unprepared('SET IDENTITY_INSERT alm_ingresos_inv ON');
            $ingreso = IngresoInventario::create($request->all());
            DB::unprepared('SET IDENTITY_INSERT alm_ingresos_inv OFF');
            foreach ($request->detalles as $key => $detalle) {
                $detalle['ingreso_inv_id'] = $ingreso->id;
                $detalle['inventario_id']  = $ingreso->inventario_id;
                InventarioDetalle::AddNewDetail($detalle);
            }
            DB::commit();
            return ['status' => 200, 'message' => "Operación realizada con exito"];
        } catch (\Exception $e) {
            DB::rollBack();
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }
    public function nullify(Request $request)
    {
        DB::beginTransaction();
        try {
            InventarioDetalle::NullifyDetail($request->all());
            DB::commit();
            return ['status' => 200, 'message' => "Operación realizada con exito"];
        } catch (\Exception $e) {
            DB::rollBack();
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }
    private function getRecords($request)
    {
        $records = IngresoInventario::ByUserAuth();

        if ($request->inventario_id != null) {
            $records->where('inventario_id', $request->inventario_id);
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

    public function destroy(IngresoInventario $ingreso)
    {
        $ingreso->detalles->each(function ($detail) {
            InventarioDetalle::NullifyDetail($detail->toArray());
            $detail->delete();
        });
        $ingreso->delete();
        return response()->json("Eliminado con exito");
    }
}
