<?php

namespace Modules\Laboratorio\Http\Controllers\Reports;

use App\Classes\MPDFClass;
use App\Exports\Laboratorio\ProductionPerServiceExport;
use App\Helpers\PeriodoHelper;
use App\Models\Examen;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Modules\Laboratorio\Http\Resources\ExamPerServResources;

class ProductionPerServiceController extends Controller
{
    public function filter(Request $request)
    {
        //dd('paso');
    }
    public function records(Request $request)
    {
        $records = $this->getRecords($request->all());
        $per_page = $request->per_page ?? 6;
        return ExamPerServResources::collection($records->paginate($per_page));
        return paginate($records, $request->per_page);
    }
    public function getRecords($request)
    {

        $periodo = (new PeriodoHelper($request))->getPeriod();
        $d_start = $periodo->start;
        $d_end = $periodo->end;
        $query = DB::table('Examenes as exam')
            ->selectRaw("ts.Descripcion AS tipo_servicio, s.Nombre AS servicio, exam.Descripcion AS examen, COUNT(exam.Descripcion) AS cant")
            ->join('OrdenesLaboratorio AS ol', 'exam.IdOrdenLaboratorio', '=', 'ol.IdOrdenLaboratorio')
            ->join(DB::Raw("SIGH.dbo.Servicios AS s"), 'ol.IdServicio', '=', 's.IdServicio')
            ->join(DB::Raw("SIGH.dbo.TiposServicio AS ts"), 's.IdTipoServicio', '=', 'ts.IdTipoServicio')
            ->whereNull('exam.examen_id')
            ->whereBetween(DB::Raw("CONVERT(date, exam.FechaCreacion)"), [$d_start, $d_end])
            ->groupByRaw("ts.Descripcion, s.Nombre, exam.Descripcion");
        return $query;
    }
    public function pdf(Request $request)
    {
        set_time_limit(1800); // Maximo 30 minutos
        $reports = $this->getRecords($request->all());
        $reports = $reports->get();

        $pdf = new MPDFClass(
            [
                'margin_top'   => 10,
                'margin_bottom' => 20,
                'margin_header'        => 5,
                'margin_footer'        => 5,
            ]
        );
        $user = auth()->user()->Apellidos . " " . auth()->user()->Nombres;
        $pdf->getMpdf()->SetFooter('Generado el: {DATE d-m-Y h:i A}|' . $user . '|Página {PAGENO} de {nbpg}');
        $pdf->loadView('tenant.reports.promoters.report_pdf', compact("reports", "company"));

        $filename = 'Reporte_Deudas_Pendientes' . date('YmdHis');
        return $pdf->stream($filename . '.pdf');
    }

    public function excel(Request $request)
    {
        $records = $this->getRecords($request->all());
        $records = $records->get();

        return (new ProductionPerServiceExport)
            ->records($records)
            ->download('ProduccionPerService' . Carbon::now() . '.xlsx');
    }
}
