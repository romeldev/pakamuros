<?php

namespace Modules\Almacen\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Almacen\Helpers\MovimientoNeedle;
use Modules\Almacen\Http\Requests\MovStoreRequest;
use Modules\Almacen\Models\EstadoMovimiento;
use Modules\Almacen\Models\Inventario;
use Modules\Almacen\Models\Movimiento;
use Modules\Almacen\Models\MovimientoDetalle;
use Modules\Almacen\Models\TipoConcepto;
use Modules\Almacen\Models\TipoDocumento;

class MovimientoController extends Controller
{
    const nElementosPagina = 10;
    public function filter()
    {
        $inventario_origen =  Inventario::where('estado_inventario_id', '!=', 4)
            ->ByUserAuth()
            ->OrIsHidden()
            ->get()->transform(function ($item) {
                return [
                    'value' => $item->id,
                    'text'  => $item->full_name
                ];
            });

        $inventario_destino =  Inventario::where('estado_inventario_id', '!=', 4)
            ->OrIsHidden()
            ->get()->transform(function ($item) {
                return [
                    'value' => $item->id,
                    'text'  => $item->full_name
                ];
            });
        return compact('inventario_origen','inventario_destino');
    }
    public function formMeans()
    {

        $inventario_origen =  Inventario::where('estado_inventario_id', '!=', 4)
            ->ByUserAuth()
            ->OrIsHidden()
            ->get()->transform(function ($item) {
                return [
                    'value' => $item->id,
                    'text'  => $item->full_name
                ];
            });

        $inventario_destino =  Inventario::where('estado_inventario_id', '!=', 4)
            ->OrIsHidden()
            ->get()->transform(function ($item) {
                return [
                    'value' => $item->id,
                    'text'  => $item->full_name
                ];
            });
        $estados_mov = EstadoMovimiento::get()->transform(function ($item) {
            return [
                'value' => $item->id,
                'text'  => $item->nombre
            ];
        });
        $tipos_mov = Movimiento::TiposMovimiento();
        $conceptos_mov = TipoConcepto::NotReqSolicitud()->get()->transform(function ($item) {
            return [
                'value'           => $item->id,
                'text'            => $item->nombre,
                'es_entrada'      => $item->es_entrada,
                'es_salida'       => $item->es_salida,
                'req_solicitud'   => $item->req_solicitud,
                'text'            => $item->nombre,
            ];
        });
        $tipos_doc = TipoDocumento::get()->transform(function ($item) {
            return [
                'value' => $item->id,
                'text'  => $item->nombre
            ];
        });
        return compact('inventario_origen', 'inventario_destino', 'estados_mov', 'tipos_mov', 'conceptos_mov', 'tipos_doc');
    }
    public function records(Request $request)
    {
        $per_page = $request->per_page ?? self::nElementosPagina;
        $records = $this->getRecords($request);
        return $records->paginate($per_page);
    }

    public function store(MovStoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $request->merge(['empleado_id'  => (int) Auth()->user()->IdEmpleado]);
            Movimiento::AddNewMovimiento(new MovimientoNeedle($request->all()));
            DB::commit();
            return ['status' => 200, 'message' => "Operación realizada con exito"];
        } catch (\Exception $e) {
            DB::rollBack();
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }

    public function nullify(MovStoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $usuario_id = (int) Auth()->user()->IdEmpleado;
            $mov = Movimiento::find($request->id);
            $mov->Nullify();
        } catch (\Exception $e) {
            DB::rollBack();
            return ['status' => 500, 'message' => $e->getMessage()];
        }
        DB::commit();
        return ['status' => 200, 'message' => "Operación realizada con exito"];
    }

    public function detalle(Movimiento $movimiento)
    {
        $detalles = $movimiento->detalles;
        return compact('detalles');
    }

    private function getRecords($request)
    {
        $records = Movimiento::ByUserAuth()
            ->with(['detalles', 'inventario_origen', 'inventario_destino'])
            ->orderBy('id', 'desc');
        if ($request->inventario_origen_id != null) {
            $records->where('inventario_origen_id', $request->inventario_origen_id);
        }
        if ($request->inventario_destino_id != null) {
            $records->where('inventario_destino_id', $request->inventario_destino_id);
        }
        if ($request->nombre_item != null) {
            $records->WhereByItemName($request->nombre_item);
        }
        return $records;
    }
}
