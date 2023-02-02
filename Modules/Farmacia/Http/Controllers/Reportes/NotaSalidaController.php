<?php

namespace Modules\Farmacia\Http\Controllers\Reportes;

use App\Exports\Farmacia\NotaSalidaExport;
use App\Helpers\PeriodoHelper;
use App\Http\Controllers\Controller;

use App\Models\Atencion;
use App\Models\Farmacia\FarmAlmacen;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\Paginator;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class NotaSalidaController extends Controller
{
    public function filter()
    {
        $meta = array();
        $filter = "idTipoLocales='F' and idEstado=1";
        $meta["almacenes"] = DB::connection("sqlsrv_sigh")->select("exec FarmAlmacenFiltrar ?", [$filter]);
        $meta["conceptos"] = DB::connection("sqlsrv_sigh")->select("exec dbo.FarmTipoConceptosDevuelveTodos");
        return $meta;
    }
    public function records(Request $request)
    {
        $per_page = $request->per_page ?? 10;
        $periodo = (new PeriodoHelper($request->all()))->getPeriod();
        $records = $request->almacen_id != null ? $this->getRecords($request, $periodo) : [];
        return $this->paginate($records, $per_page);
    }
    public function download(String $type, Request $request)
    {
        $periodo = (new PeriodoHelper($request->all()))->getPeriod();
        $records = $this->getRecords($request, $periodo);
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

    private function getRecords($request, $periodo)
    {
        $d_start     = $periodo->start;
        $d_end       = $periodo->end;
        $almacen_id  = $request['almacen_id'];

        $collected =  DB::connection("sqlsrv_sigh")->select("exec DevuelveMovimientosDeNotaIngresos ?,?,?,?", ["$d_start 00:00:01", $almacen_id, "$d_end 23:59:59", 0]);

        $collected = collect($collected);
        if ($request['concepto_id']) {
            $collected = $collected->where('idTipoConcepto', $request['concepto_id']);
        }

        return $collected;
    }

    public function paginate($items, $perPage = 15, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator(array_values($items->forPage($page, $perPage)->toArray()), $items->count(), $perPage, $page, $options);
    }
}
