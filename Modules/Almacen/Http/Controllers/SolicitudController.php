<?php

namespace Modules\Almacen\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Almacen\Models\CentroCosto;
use Modules\Almacen\Models\EstadoSolicitud;
use Modules\Almacen\Models\Solicitud;
use Modules\Almacen\Models\SolicitudDetalle;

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
        DB::beginTransaction();
        try {
            $maxId =  Solicitud::max('id');
            $request->request->remove('id');
            $request->merge([
                'id'                    => (int) $maxId + 1,
                'empleado_solicita_id'  => (int) Auth()->user()->IdEmpleado,
                'tipo_solicitud'  => 'P',
            ]);
            DB::unprepared('SET IDENTITY_INSERT alm_solicitudes ON');
            $solicitud = Solicitud::create($request->all());
            foreach ($request['detalles'] as $key => $value) {
                $value['solicitud_id'] = $solicitud->id;
                $detail = SolicitudDetalle::create( $value);
            }

            dd($solicitud);
            DB::unprepared('SET IDENTITY_INSERT alm_solicitudes OFF');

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
