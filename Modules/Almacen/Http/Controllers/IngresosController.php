<?php

namespace Modules\Almacen\Http\Controllers;

use App\Models\Auditoria;
use Illuminate\Routing\Controller;
use Modules\Almacen\Models\Inventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Almacen\Http\Requests\IngresoInvRequest;
use Modules\Almacen\Http\Resources\IngInvDetResource;
use Modules\Almacen\Models\IngresoInventario;
use Modules\Almacen\Models\InventarioCabecera;
use Modules\Almacen\Models\InventarioDetalle;
use Illuminate\Support\Facades\Validator;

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
            Auditoria::Registrar(auth()->user()->IdEmpleado, 'alm_ingresos_inv', 'Registro', $ingreso->id, json_encode($request->detalles));
            DB::commit();
            return response()->json("Operación realizada con exito");
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
    public function update(Request $request)
    {
        $is_pecosa =  $request->input_type == 'pecosa';
        $rules = [
            'input_type' => 'required',
            'pecosa' => $is_pecosa ? 'required' : '',
            'ano_eje' => $is_pecosa ? 'required' : '',
            'ingreso_inventario' => $is_pecosa ? 'required' : '',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) return response()->json($validator->messages(), 422);
        if ($is_pecosa) {
            $count = DB::table('alm_ingresos_inv')->where('pecosa', $request->pecosa)
                ->where('ano_eje', $request->ano_eje)
                ->count();
            if ($count > 0) throw new \Exception("Pecosa ya registrada");

            $ingreso =  IngresoInventario::find($request->id);
            $ingreso->pecosa = $request->pecosa;
            $ingreso->save();
            Auditoria::Registrar(auth()->user()->IdEmpleado, 'alm_ingresos_inv', 'Actualizo',$ingreso->id);
        }

        return response()->json("Operación realizada con exito");
    }
    public function nullify(Request $request)
    {
        DB::beginTransaction();
        try {
            InventarioDetalle::NullifyDetail($request->all());
            Auditoria::Registrar(auth()->user()->IdEmpleado, 'alm_ingresos_inv', 'Anulo',$request->id);

            DB::commit();
            return ['status' => 200, 'message' => "Operación realizada con exito"];
        } catch (\Exception $e) {
            DB::rollBack();
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }
    private function getRecords($request)
    {
        $records = IngresoInventario::ByUserAuth()->orderByDesc('id');

        if ($request->inventario_id != null) {
            $records->where('inventario_id', $request->inventario_id);
        }

        return $records;
    }

    public function detalle(Request $request)
    {
        $detalles = [];
        if ($request->ITEM_BIEN) {
            $detalles = InventarioDetalle::Where([
                ['inventario_id', '=', $request->inventario_id],
                ['TIPO_BIEN', '=', $request->TIPO_BIEN],
                ['GRUPO_BIEN', '=', $request->GRUPO_BIEN],
                ['CLASE_BIEN', '=', $request->CLASE_BIEN],
                ['FAMILIA_BIEN', '=', $request->FAMILIA_BIEN],
                ['ITEM_BIEN', '=', $request->ITEM_BIEN]
            ])->get();
        } else {
            $detalles = IngInvDetResource::collection(InventarioDetalle::Where('ingreso_inv_id', $request->id)->get());
        }
        return compact('detalles');
    }

    public function destroy(IngresoInventario $ingreso)
    {
        $ingreso->detalles->each(function ($detail) {
            InventarioDetalle::NullifyDetail($detail->toArray());
            $detail->delete();
        });
        $ingreso->delete();
        Auditoria::Registrar(auth()->user()->IdEmpleado, 'alm_ingresos_inv', 'Elimino',$ingreso->id);
        return response()->json("Eliminado con exito");
    }
}
