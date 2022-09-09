<?php

namespace Modules\Laboratorio\Http\Controllers\Reports;

use App\Classes\MPDFClass;
use App\Exports\Laboratorio\ProductionPerServiceExport;
use App\Helpers\PeriodoHelper;
use App\Models\OrdenLaboratorio;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Modules\Laboratorio\Http\Resources\AtencionDiariaResources;

class AtencionDiariaController extends Controller
{
    public function filter(Request $request)
    {
        //dd('paso');
    }
    public function records(Request $request)
    {
        $records = $this->getRecords($request->all());
        $per_page = $request->per_page ?? 6;
        return AtencionDiariaResources::collection($records->paginate($per_page));
    }
    public function getRecords($request)
    {
        $periodo = (new PeriodoHelper($request))->getPeriod('Y-m-d');
        $d_start = $periodo->start;
        $d_end = $periodo->end;
        /*$query = OrdenLaboratorio::whereBetween(DB::Raw("CONVERT(date, OrdenesLaboratorio.FechaCreacion)"), [$d_start, $d_end])
            ->leftJoin('Examenes as exam', 'OrdenesLaboratorio.IdOrdenLaboratorio', '=', 'exam.IdOrdenLaboratorio')
            ->leftJoin('AreasLaboratorio AS al', 'exam.IdAreaLaboratorio', '=', 'al.IdAreaLaboratorio')
            ->orderBy('OrdenesLaboratorio.FechaCreacion', 'DESC')
            ->orderBy('ApellidosNombres', 'DESC')
            ->orderBy('al.Nombre', 'DESC');*/
        $query = DB::table('Examenes as exam')
            ->selectRaw("ts.Descripcion AS tipo_servicio, s.Nombre AS servicio, exam.Descripcion AS examen, COUNT(exam.Descripcion) AS cant")
            ->join('AreasLaboratorio AS al', 'exam.IdAreaLaboratorio', '=', 'al.IdAreaLaboratorio')
            ->join('OrdenesLaboratorio AS ol', 'exam.IdOrdenLaboratorio', '=', 'ol.IdOrdenLaboratorio')
            ->join(DB::Raw("SIGH.dbo.Servicios AS s"), 'ol.IdServicio', '=', 's.IdServicio')
            ->join(DB::Raw("SIGH.dbo.TiposServicio AS ts"), 's.IdTipoServicio', '=', 'ts.IdTipoServicio')
            ->whereNull('exam.examen_id')
            ->whereBetween(DB::Raw("CONVERT(date, exam.FechaCreacion)"), [$d_start, $d_end])
            ->orderBy('ol.FechaCreacion', 'DESC')
            ->orderBy('ol.ApellidosNombres', 'DESC')
            ->orderBy('al.Nombre', 'DESC');
        /*$query = DB::table('OrdenesLaboratorio as ol')
            ->selectRaw("e.IdOrdenLaboratorio, ol.TipoReferencia,ol.EstadoImpresion,ol.NroDocumento,ol.NroHistoriaClinica,ol.ApellidosNombres,ol.id_atencion,
                                    ol.Sexo,ol.Edad, ol.FechaCreacion,ol.TipoSeguro,ol.IdProcedencia,ol.DescripcionProcedencia,ts.Descripcion AS TIPO_SERVICIO,
                                    ol.IdServicio,ol.DescripcionServicio,ol.DescripcionMedicoTratante,e.Descripcion AS examen,al.Nombre AS area_lab")
            ->join('Examenes AS e', 'ol.IdOrdenLaboratorio', '=', 'e.IdOrdenLaboratorio')
            ->join('AreasLaboratorio AS al', 'e.IdAreaLaboratorio', '=', 'al.IdAreaLaboratorio')
            ->join(DB::Raw("SIGH.dbo.Servicios AS s"), 'ol.IdServicio', '=', 's.IdServicio')
            ->join(DB::Raw("SIGH.dbo.TiposServicio AS ts"), 's.IdTipoServicio', '=', 'ts.IdTipoServicio')
            ->whereNull('e.examen_id')
            ->whereRaw("ol.FechaCreacion BETWEEN {ts'$d_start'} AND {ts'$d_end'}")
            ->orderBy('ol.FechaCreacion', 'DESC')
            ->orderBy('ol.ApellidosNombres', 'DESC')
            ->orderBy('al.Nombre', 'DESC');*/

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
        $resources = [];
        $resources['records'] = $this->getRecords($request->all())->get();
        $resources['headers'] = [];
        if (count($resources['records']) > 0) {
            $resources['headers'] = array_keys((array)$resources['records']->first());
            //dd(array_values($resources['headers']) );
        }

        return commonExport()
            ->resources($resources)
            ->download('AtencionDiaria' . Carbon::now() . '.xlsx');
    }
}
