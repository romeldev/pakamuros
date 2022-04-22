<?php

namespace Modules\BancoSangre\Http\Controllers;

use App\Helpers\PeriodoHelper;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\BancoSangre\Entities\Solicitud;

class DonacionController extends Controller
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
    public function download(String $type, Request $request)
    {
        $periodo = (new PeriodoHelper($request->all()))->getPeriod();
        $records = $this->getRecords($request->almacen_id, $periodo);
        $filters = [];
        $filters['periodo'] = $periodo;
        $filters['almacen'] = FarmAlmacen::findOrFail($request->almacen_id);
        switch ($type) {
            case 'excel':
                return (new NotaSalidaExport($records, (object)$filters))
                    //->records($records,$filters)
                    ->download('NotaSalida_' . Carbon::now() . '.xlsx');
                break;
            case 'pdf':
                dd($request->all());
                break;
        }
    }

    private function getRecords($almacen_id, $periodo)
    {
        $d_start     = $periodo->start;
        $d_end       = $periodo->end;

        $solicitud = Solicitud::whereBetween('created_at', [$d_start, $d_end]);
        return $solicitud;
    }
}
