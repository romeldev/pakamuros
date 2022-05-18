<?php

namespace Modules\Laboratorio\Http\Controllers\Reports;

use App\Classes\MPDFClass;
use App\Exports\Laboratorio\ProductionPerServiceExport;
use App\Helpers\PeriodoHelper;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ProductionPerServiceController extends Controller
{
    public function filter(Request $request)
    {
        //dd('paso');
    }
    public function records(Request $request)
    {
        $records = $this->getRecords($request->all());
        return paginate($records,$request->per_page);
    }
    public function getRecords($request)
    {

        $periodo = (new PeriodoHelper($request))->getPeriod();
        $d_start = $periodo->start;
        $d_end = $periodo->end;
        $values = DB::connection("sqlsrv")->select("EXEC lab_produccion_servicio_per_dates ?,?", [$d_start, $d_end]);
        dd($values);
        return $values;
    }
    public function pdf(Request $request)
    {
        set_time_limit(1800); // Maximo 30 minutos
        $reports = $this->getRecords($request->all());

        $pdf = new MPDFClass(
            [
                'margin_top'   => 10,
                'margin_bottom' => 20,
                'margin_header'        => 5,
                'margin_footer'        => 5,
            ]
        );
        $user = auth()->user()->Apellidos ." ".auth()->user()->Nombres;
        $pdf->getMpdf()->SetFooter('Generado el: {DATE d-m-Y h:i A}|' . $user . '|Página {PAGENO} de {nbpg}');
        $pdf->loadView('tenant.reports.promoters.report_pdf', compact("reports", "company"));

        $filename = 'Reporte_Deudas_Pendientes' . date('YmdHis');
        return $pdf->stream($filename . '.pdf');
    }

    public function excel(Request $request)
    {
        $records = $this->getRecords($request->all());

        return (new ProductionPerServiceExport)
            ->records($records)
            ->download('ProduccionPerService' . Carbon::now() . '.xlsx');
    }
}
