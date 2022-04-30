<?php

namespace Modules\BancoSangre\Http\Controllers;

use App\Helpers\PeriodoHelper;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\BancoSangre\Entities\Solicitud;

class SolcicitudDonacionController extends Controller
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
        $periodo = (new PeriodoHelper($request->all()))->getPeriod();
        $records = $this->getRecords($request->almacen_id, $periodo);
        return $records->paginate($per_page);
    }

    private function getRecords($almacen_id, $periodo)
    {
        $d_start     = $periodo->start;
        $d_end       = $periodo->end;

        $solicitud = Solicitud::whereBetween('created_at', [$d_start, $d_end]);
        return $solicitud;
    }
    public function store(Request $request)
    {
        $filtered = $request->except(['id_estadoExamenFisico','obser_examenFisico']);
        $solicitud = Solicitud::create($filtered);
        dd($solicitud);
    }
}
