<?php

namespace Modules\BancoSangre\Http\Controllers;

use App\Helpers\PeriodoHelper;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\BancoSangre\Http\Requests\SolicitudReq;
use Modules\BancoSangre\Models\Postulante;
use Modules\BancoSangre\Models\Solicitud;
use Modules\BancoSangre\Http\Resources\BSSolicitudResource;
use Modules\BancoSangre\Models\Viaje;

class SolicitudDonacionController extends Controller
{
    public function filter()
    {
        $meta = array();
        $filter = "idTipoLocales='F' and idEstado=1";
        $meta["almacenes"] = DB::connection("sqlsrv_sigh")->select("exec FarmAlmacenFiltrar ?", [$filter]);
        return $meta;
    }
    public function records(Request $request)
    {
        $per_page = $request->per_page ?? 10;
        $periodo = (new PeriodoHelper($request->all()))->getPeriod('Y-m-d');
        $records = $this->getRecords($request->almacen_id, $periodo);
        return BSSolicitudResource::collection($records->paginate($per_page));
    }

    private function getRecords($almacen_id, $periodo)
    {
        $d_start     = $periodo->start;
        $d_end       = $periodo->end;
        $solicitud = Solicitud::query();
        //$solicitud = Solicitud::whereDate('created_at', '>=',$d_start)->whereDate('created_at', '<=',$d_end);
        return $solicitud;
    }
    public function store(SolicitudReq $request)
    {
        $filtered = $request->except(['estadoexamenfisico_id', 'obser_examenFisico', 'numGestaciones', 'id']);
        DB::beginTransaction();
        try {
            $postulante = Postulante::createOrGet((object)$request->postulante);
            if (needle($request->postulante)->isUpdated) {
                $postulante->updatePaciente((object)$request->postulante);
            }
            $solicitud = new Solicitud($filtered);
            $viajes = collect($request->viajes);
            $viajes = $viajes->where('id', '=', null);
            $viajes = $viajes->map(function ($viaje) {
                return new Viaje($viaje);
            });
            //$solicitud->
            $postulante->solicitudes()->save($solicitud);
            $postulante->viajes()->saveMany($viajes);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 501);
        }
        db::commit();
        return response()->json(new BSSolicitudResource($solicitud));
    }
}
