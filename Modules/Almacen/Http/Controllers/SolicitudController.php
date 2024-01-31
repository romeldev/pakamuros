<?php

namespace Modules\Almacen\Http\Controllers;

use App\User;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Almacen\Http\Requests\SolicitudRespRequest;
use Modules\Almacen\Http\Requests\SolicitudStoreRequest;
use Modules\Almacen\Models\Almacen;
use Modules\Almacen\Models\CentroCosto;
use Modules\Almacen\Models\EstadoSolicitud;
use Modules\Almacen\Models\Inventario;
use Modules\Almacen\Models\Saldo;
use Modules\Almacen\Models\Solicitud;
use Modules\Almacen\Models\SolicitudDetalleCab;
use Modules\Almacen\Models\TipoSolicitud;
use SebastianBergmann\Environment\Console;

class SolicitudController extends Controller
{
    const nElementosPagina = 10;
    public function filter()
    {
        $almacenes =  Almacen::ByUserAuth()->select('id as value', 'nombre as text', 'centro_costo_id')->get()->transform(function ($item) {
            return ['value' => intval($item->value), 'text' => "$item->text - " . $item->centro_costo->nombre];
        });

        $inventories =  Inventario::where('estado_inventario_id', '!=', 4)
            ->OrIsHidden()
            ->DisplaySelect();
        return compact('almacenes', 'inventories');
    }
    public function formSolMeans()
    {
        $centro_costo_sol =  CentroCosto::where('estado', '=', true)
            ->ByUserAuth()
            ->orWhere('id', 1)
            ->orderBy('nombre')
            ->get()
            ->transform(function ($item) {
                return [
                    'value' => $item->id,
                    'text'  => $item->nombre
                ];
            });
        $responsables =  User::orderBy('ApellidoPaterno')
            ->get()
            ->transform(function ($item) {
                return [
                    'value' => $item->IdEmpleado,
                    'text'  => $item->full_name
                ];
            });

        $centro_costo_resp =  CentroCosto::where('estado', '=', true)
            ->orWhere('id', 1)
            ->orderBy('nombre')
            ->get()->transform(function ($item) {
                return [
                    'value' => $item->id,
                    'text'  => $item->nombre
                ];
            });

        $estados_sol =  EstadoSolicitud::orderBy('nombre')->get()->transform(function ($item) {
            return [
                'value'      => $item->id,
                'text'       => $item->nombre,
                'is_option'  => $item->id == 2 ? true : $item->is_option,
            ];
        });
        $inventories =  Inventario::ByUserAuth()->where('estado_inventario_id', '!=', 3)
            ->orderBy('numero_inventario')
            ->get()->transform(function ($item) {
                return [
                    'value'             => $item->id,
                    'text'              => $item->full_name,
                    'centro_coste_id'   => $item->almacen->centro_costo->id
                ];
            });
        $tipos_sol =  TipoSolicitud::orderBy('nombre')->get()->transform(function ($item) {
            return [
                'value' => $item->id,
                'text'  => $item->nombre
            ];
        });

        return compact('centro_costo_sol', 'centro_costo_resp', 'estados_sol', 'tipos_sol', 'inventories','responsables');
    }
    public function records(Request $request)
    {
        $per_page = $request->per_page ?? self::nElementosPagina;
        $records = $this->getRecords($request);
        return tap($records->paginate($per_page))->append(['inv_requiere_text','inv_requerido_text','emp_solicita_text','emp_responde_text']);
    }
    public function search(Request $request)
    {
        $per_page = $request->per_page ?? self::nElementosPagina;
        $records = $this->getRecords($request);
        $records->with('detalles');
        $data = $records->paginate($per_page);
        tap($data)->map(function ($solicitud) use ($request) {
            $tempSol = $solicitud->toArray();
            $tempSol['detalles'] = $solicitud->detalles->transform(function ($det) use ($request) {
                $tempDet = $det->toArray();
                $tempDet['saldo'] = Saldo::find([$request->inventario_id, $det->TIPO_BIEN, $det->GRUPO_BIEN, $det->CLASE_BIEN, $det->FAMILIA_BIEN, $det->ITEM_BIEN]);
                return $tempDet;
            });
            return $tempSol;
        });
        return $data;
    }
    public function detalle(Request $request)
    {
        $id = $request->id;
        $detalles = SolicitudDetalleCab::with('detalles')->where('solicitud_id', $id)->get()->transform(function ($item) use ($request) {
            $tempDet = $item->toArray();
            if (isset($request->inventario_id)) {
                $tempDet['max_saldo'] = Saldo::where([
                    ['TIPO_BIEN', $item->TIPO_BIEN],
                    ['GRUPO_BIEN', $item->GRUPO_BIEN],
                    ['CLASE_BIEN', $item->CLASE_BIEN],
                    ['FAMILIA_BIEN', $item->FAMILIA_BIEN],
                    ['ITEM_BIEN', $item->ITEM_BIEN],
                    ['inventario_id', $request->inventario_id]
                ])->sum('cantidad');
            }
            return $tempDet;
        });
        return compact('detalles');
    }
    public function store(SolicitudStoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $maxId =  Solicitud::max('id');
            $detalles = [];
            $is_devolucion = $request->tipo_solicitud_id == 2;
            if ($is_devolucion) {
                if (isset(Solicitud::find($request->solicitud_id)->solicitud_devolucion)) {
                    throw new \Exception("YA TIENE UNA SOLICITUD DE DEVOLUCIÓN REGISTRADA");
                }
                $detalles = $this->detalle(new Request(['id' => $request->solicitud_id]));
                $detalles = $detalles['detalles']->toArray();
            } else {
                $detalles = $request['detalles'];
            }
            $request->request->remove('id');
            $invReq = Inventario::find($request->inventario_requiere_id);
            $cc_requiere_id = $invReq->almacen->centro_costo->id;
            $maxSolNro =  Solicitud::where('centro_costo_requiere_id', $cc_requiere_id)
                ->max('nro_solicitud_por_centro_costo');
            $request->merge([
                'id'                              => (int) $maxId + 1,
                'empleado_solicita_id'            => (int) Auth()->user()->IdEmpleado,
                'nro_solicitud_por_centro_costo'  => (int) $maxSolNro + 1,
                'tipo_solicitud'                  => 'P',
                'centro_costo_requiere_id'        => $cc_requiere_id,
            ]);
            DB::unprepared('SET IDENTITY_INSERT alm_solicitudes ON');
            $solicitud = Solicitud::create($request->all());
            DB::unprepared('SET IDENTITY_INSERT alm_solicitudes OFF');
            foreach ($detalles as $key => $value) {
                $SolDetailMaxId        =  SolicitudDetalleCab::max('id');
                $value['id']           = (int) $SolDetailMaxId + 1;
                $value['solicitud_id'] = $solicitud->id;
                if ($is_devolucion) {
                    $value['cantidad_solicitada']  = $value['cantidad_atendida'];
                    $value['cantidad_atendida'] = 0;
                }
                DB::unprepared('SET IDENTITY_INSERT alm_solicitud_detalles_cab ON');
                $detail = SolicitudDetalleCab::create($value);
                DB::unprepared('SET IDENTITY_INSERT alm_solicitud_detalles_cab OFF');
            }
            DB::commit();
            return ['status' => 200, 'message' => "Operación realizada satisfactoriamente"];
        } catch (\Exception $e) {
            DB::rollBack();
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }
    public function respuestaStore(SolicitudRespRequest $request)
    {
        DB::beginTransaction();
        $data = $request->all();
        try {
            $solicitud = Solicitud::find($data['id']);
            $solicitud->AddRespuesta($data);
            DB::commit();
            return ['status' => 200, 'message' => "Operación realizada satisfactoriamente"];
        } catch (\Exception $e) {
            DB::rollBack();
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }
    public function respuestaUpdate(SolicitudRespRequest $request)
    {
        DB::beginTransaction();
        $data = $request->all();
        try {
            $solicitud = Solicitud::find($data['id']);
            $solicitud->UpdateRespuesta($data);
            DB::commit();
            return ['status' => 200, 'message' => "Operación realizada satisfactoriamente"];
        } catch (\Exception $e) {
            DB::rollBack();
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }
    public function update(Request $request)
    {
        DB::beginTransaction();
        try {
            $solicitud = Solicitud::find($request->id);
            $current_detalles = $solicitud->detalles;
            $new_detalles      = collect($request->detalles);
            /* Actualiza y crea nuevos detalles */
            $new_detalles->contains(function ($value, $key) use ($current_detalles, $solicitud) {
                $value = (object)$value;
                if ($value->id == null) {
                    $value = (array) $value;
                    $SolDetailMaxId        =  SolicitudDetalleCab::max('id');
                    $value['id']           = (int) $SolDetailMaxId + 1;
                    $value['solicitud_id'] = $solicitud->id;
                    DB::unprepared('SET IDENTITY_INSERT alm_solicitud_detalles_cab ON');
                    $detail = SolicitudDetalleCab::create($value);
                    DB::unprepared('SET IDENTITY_INSERT alm_solicitud_detalles_cab OFF');
                } else {
                    if ($current_detalles->contains('id', $value->id)) {
                        $current_detail = $current_detalles->firstWhere('id', $value->id);
                        $current_detail->cantidad_solicitada = $value->cantidad_solicitada;
                        $current_detail->save();
                    }
                }
            });
            /**Elimina detalles */
            $current_detalles->contains(function ($value, $key) use ($new_detalles) {
                if (!$new_detalles->contains('id', $value->id)) {
                    $value->delete();
                }
            });
            DB::commit();
            return ['status' => 200, 'message' => "Operación realizada satisfactoriamente"];
        } catch (\Throwable $th) {
            DB::rollback();
            return ['status' => 500, 'message' => $th->getMessage()];
        }
    }
    public function nullify(Request $request)
    {
        DB::beginTransaction();
        try {
            $solicitud = Solicitud::find($request->id);
            $solicitud->estado_solicitud_id = 6;
            $solicitud->save();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            return ['status' => 500, 'message' => $th->getMessage()];
        }
        return ['status' => 200, 'message' => "Operación realizada satisfactoriamente"];
    }
    private function getRecords($request)
    {
        $records = Solicitud::query();
        if ($request->almacen_id) {
            $records->where('almacen_id', $request->almacen_id);
        }
        if ($request->inventario_id != null) {
            /*$centro_costo_id = DB::table('alm_centros_costo AS cc')
                ->join('alm_almacenes AS alm', 'alm.centro_costo_id', 'cc.id')
                ->join('alm_Inventarios AS inv', 'alm.id', 'inv.almacen_id')
                ->where('inv.id', $request->inventario_id)->pluck('cc.id')->first();
            $records->where('centro_costo_requerido_id', $centro_costo_id);*/
            $records->where('inventario_requiere_id', $request->inventario_id);
        }
        return $records;
    }
}
