<?php

namespace Modules\Almacen\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Almacen\Models\CentroCosto;
use Modules\Almacen\Models\EstadoSolicitud;
use Modules\Almacen\Models\Solicitud;

class SolicitudController extends Controller
{
    const nElementosPagina = 10;
    public function filter()
    {
        $centro_costo =  CentroCosto::where('estado', '=', true)->orderBy('nombre')
            ->get();
        return compact('centro_costo');
    }
    public function formSolMeans()
    {
        $centro_costo_sol =  CentroCosto::where('estado', '=', true)
            ->ByUserAuth()
            ->orderBy('nombre')
            ->get()
            ->transform(function ($item) {
                return [
                    'value' => $item->id,
                    'text'  => $item->nombre
                ];
            });

        $centro_costo_resp =  CentroCosto::where('estado', '=', true)
            ->ByUserNotAuth()
            ->orderBy('nombre')
            ->get()->transform(function ($item) {
                return [
                    'value' => $item->id,
                    'text'  => $item->nombre
                ];
            });

        $estados_sol =  EstadoSolicitud::orderBy('nombre')->get()->transform(function ($item) {
            return [
                'value' => $item->id,
                'text'  => $item->nombre
            ];
        });

        return compact('centro_costo_sol','centro_costo_resp','estados_sol');
    }
    public function records(Request $request)
    {
        $per_page = $request->per_page ?? self::nElementosPagina;
        $records = $this->getRecords($request);
        return $records->paginate($per_page);
    }
    public function store(Request $request)
    {
        $almacen     = Almacen::find($request->almacen_id);
        $inventarios = $almacen->inventarios;
        $actives_inv = $inventarios->where('estado_inventario_id', 1);
        if (count($actives_inv) > 0) {
            throw new \Exception("El almacen seleccionado tiene un inventario abierto", 1);
        }
        DB::beginTransaction();
        try {
            Inventario::create($request->all());
            DB::commit();
            return ['status' => 200, 'message' => "Operación realizada satisfactoriamente"];
        } catch (\Exception $e) {
            DB::rollBack();
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }
    private function getRecords($request)
    {
        $records = Solicitud::query();
        if ($request->almacen_id) {
            $records->where('almacen_id',$request->almacen_id);
        }
        return $records;
    }
}
