<?php

namespace Modules\Laboratorio\Http\Controllers\Reports;

use App\Classes\MPDFClass;
use App\Helpers\PeriodoHelper;
use App\Models\Auditoria;
use App\Models\Laboratorio\AreaLaboratorio;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Laboratorio\Exports\ProductionDiariaExport;

class ProduccionDiariaController extends Controller
{
    public function filter(Request $request)
    {
        $meta['areas'] = AreaLaboratorio::get()->transform(function ($item) {
            return [
                'value' => $item->IdAreaLaboratorio,
                'text' => $item->Nombre,
            ];
        });
        return response()->json($meta);
    }
    public function records(Request $request)
    {
        $periodo = new PeriodoHelper($request->all());
        $records = $this->getRecords($request->all(), $periodo->getPeriod('Y-m-d H:i:s'));
        return paginate($records, $request->per_page);
    }
    public function getRecords($request, $periodo)
    {
        $d_start = $periodo->start;
        $d_end =   $periodo->end;
        $area_id =   $request['area_id'] ?? '';
        $query = DB::connection("sqlsrv")->select("EXEC HGJ_SP_LABORATORIO_PROD_RANG_FECHA_HORA ?,?,?", [$d_start, $d_end, $area_id]);

        return $query;
    }

    public function excel(Request $request)
    {
        $periodo = new PeriodoHelper($request->all());
        $records = $this->getRecords($request->all(), $periodo->getPeriod('Y-m-d H:i:s'));
        Auditoria::Registrar(auth()->user()->IdEmpleado, 'Examenes', 'Genero_Produccion_Diaria', '');


        return (new ProductionDiariaExport)
            ->records($records)
            ->download('ProduccionPerService' . Carbon::now() . '.xlsx');
    }
}
