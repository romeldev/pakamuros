<?php

namespace Modules\Almacen\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
        $inventories = Inventario::ByUserAuth()->select('id', 'numero_inventario', 'almacen_id')
            ->where('estado_inventario_id', 1)->get()->transform(function ($item) {
                return ['value' => intval($item->id), 'text' => "N° $item->numero_inventario - " . $item->almacen->nombre . " - " . $item->almacen->centro_costo->nombre];
            });
        return compact('inventories');
    }
    public function formMeans()
    {

        $inventario_origen =  Inventario::where('estado_inventario_id', '!=', 4)
            ->ByUserAuth()
            ->OrIsHidden()
            ->get()->transform(function ($item) {
                return [
                    'value' => $item->id,
                    'text'  => $item->almacen->centro_costo->nombre . "-" . $item->almacen->nombre . "-INVENTARIO N° " . $item->numero_inventario
                ];
            });

        $inventario_destino =  Inventario::where('estado_inventario_id', '!=', 4)
            ->OrIsHidden()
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
        $tipos_mov = Movimiento::TiposMovimiento();
        $conceptos_mov = TipoConcepto::get()->transform(function ($item) {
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
        /*
        $estados_sol =  EstadoSolicitud::orderBy('nombre')->get()->transform(function ($item) {
            return [
                'value' => $item->id,
                'text'  => $item->nombre
            ];
        });*/

        return compact('inventario_origen', 'inventario_destino', 'estados_mov', 'tipos_mov', 'conceptos_mov', 'tipos_doc');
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
            $detalles = $request->detalles;
            $request->request->remove('detalles');
            $maxId =  Movimiento::max('id');
            $request->merge([
                'id'                        => (int) $maxId + 1,
                'empleado_id'               => (int) Auth()->user()->IdEmpleado
            ]);
            DB::unprepared('SET IDENTITY_INSERT alm_movimientos ON');
            $movimiento = Movimiento::create($request->all());
            DB::unprepared('SET IDENTITY_INSERT alm_movimientos OFF');
            foreach ($detalles as $key => $detalle) {
                $detalle['movimiento_id'] = $movimiento->id;
                MovimientoDetalle::AddNewDetail($detalle, $movimiento);
            }
            DB::commit();
            return ['status' => 200, 'message' => "Operación realizada con exito"];
        } catch (\Exception $e) {
            DB::rollBack();
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }

    private function getRecords($request)
    {
        $records = Movimiento::ByUserAuth()->with(['detalles', 'inventario_origen', 'inventario_destino']);
        if ($request->inventario_origen_id != null) {
            $records->where('inventario_id', $request->inventario_id);
        }
        if ($request->inventario_destino_id != null) {
            $records->where('inventario_id', $request->inventario_id);
        }
        if ($request->nombre_item != null) {
            $records->WhereByItemName($request->nombre_item);
        }
        return $records;
    }
}
