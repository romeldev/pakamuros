<?php

namespace Modules\BancoSangre\Http\Controllers;

use App\Helpers\PeriodoHelper;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\ArchivoClinico\Models\Archivero;
use Modules\BancoSangre\Events\SolicitudDonacionEvent;
use Modules\BancoSangre\Http\Requests\SolicitudReq;
use Modules\BancoSangre\Http\Resources\BSSolicitudListResource;
use Modules\BancoSangre\Models\Postulante;
use Modules\BancoSangre\Models\Solicitud;
use Modules\BancoSangre\Http\Resources\BSSolicitudResource;
use Modules\BancoSangre\Http\Resources\SolicitudShowResource;
use Modules\BancoSangre\Models\Viaje;

class SeleccionController extends Controller
{
    public function filter()
    {
        $meta = array();
        $filter = "idTipoLocales='F' and idEstado=1";
        $meta["almacenes"] = DB::connection("sqlsrv_sigh")->select("exec FarmAlmacenFiltrar ?", [$filter]);
        return $meta;
    }

    public function index(Request $request)
    {
        $records = $this->getRecords($request);
        return BSSolicitudListResource::collection($records->paginate($request->per_page ?? 10));
    }

    public function store(SolicitudReq $request){
        DB::beginTransaction();
        try {
            $solicitud = Solicitud::find($request->id) ?? new Solicitud();
            $solicitud->storeOrUpdate($request->all());
            DB::commit();
            return response()->json(BSSolicitudResource::make($solicitud));
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json($th->getMessage(), 500);
        }
    }

    public function show(Solicitud $solicitud)
    {
        return response()->json(SolicitudShowResource::make($solicitud));
    }

    private function getRecords($request)
    {
        $query = Solicitud::with(['estadoExamenFisico', 'preCalificacion'])
            ->orderBy("fechaSolicitud", "DESC")
            ->orderBy("horaSolicitud", "DESC");
        isset($request->fechaInicio) && $query->whereDate('fechaSolicitud', '>=', $request->fechaInicio);
        isset($request->fechaFin) && $query->whereDate('fechaSolicitud', '<=', $request->fechaFin);
        isset($request->hc) && $query->whereHas('postulante', function ($q) use ($request) {
            $q->where('NroHistoriaClinica', $request->hc);
        });
        return $query;
    }
}
