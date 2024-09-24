<?php

namespace Modules\Laboratorio\Http\Controllers\Reports;

use App\Classes\MPDFClass;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Laboratorio\Models\v1\Examen;

class ResultadosController extends Controller
{
    public function export(Request $request)
    {
        ini_set('max_execution_time', -1);
        ini_set('memory_limit', -1);
        $records = $this->data($request)->get();
        $records = $records->groupBy(function ($item) {
            return $item->FechaCreacion->format('d-m-Y');
        });
        $records = $records->mapWithKeys(function ($item, $key) {
            $servicios = $item->groupBy(function ($item) {
                return $item->Orden->DescripcionServicio;
            });
            $servicios = $servicios->mapWithKeys(function ($item, $key) {
                $pacientes = $item->groupBy(function ($item) {
                    return $item->Orden->ApellidosNombres;
                });
                return [$key => $pacientes];
            });
            return [$key => $servicios];
        });
        $user = auth()->user();
        $usuarioGenera = $user->FullName;
        $pdf = new MPDFClass(['margin_top' => 20]);
        $watermark = $user->generateWatermark();
        $pdf->getMpdf()->SetWatermarkImage($watermark, 0.12, 'P', 'P');
        $filtros = eliminarNulos($request->all());
        $html = view('pdf.laboratorio.reports.header', compact('filtros'))->render();
        $pdf->loadHeaderHtml($html);
        $pdf->getMpdf()->SetFooter('Impreso el:{DATE d-m-Y h:i A}|' . $usuarioGenera . '|Página {PAGENO} de {nbpg}');
        $view = view('laboratorio::reports.pdf.orden.reports.laboratorioInmunologia', compact('records'))->render();
        $pcre = strlen($view) + 1000;
        ini_set('pcre.backtrack_limit', $pcre);
        $pdf->loadHTML($view);
        auditStore("OrdenesLaboratorio", "Reporte.Resultados", 0, json_encode($filtros));
        return $pdf->stream('reporte de laboratorio por inmunologia.pdf');
    }

    private function data($request)
    {
        $query = Examen::query()
            ->with([
                'Area',
                'Orden',
                'Pruebas',
                'Plantilla',
                'Childs.Pruebas',
            ])
            ->orderBy('FechaCreacion', 'desc');

        isset($request->IdExamenPlantilla) && $query->where('clave_e', $request->IdExamenPlantilla);
        isset($request->fechaInicio) && $query->whereDate('FechaCreacion', '>=', $request->fechaInicio);
        isset($request->fechaFin) && $query->whereDate('FechaCreacion', '<=', $request->fechaFin);
        isset($request->IdArea) && $query->where('IdAreaLaboratorio', $request->IdArea);
        isset($request->IdServicio) && $query->whereHas('Orden', function ($q) use ($request) {
            $q->where('IdServicio', $request->IdServicio);
        });
        isset($request->NroDocumento) && $query->whereHas('Orden', function ($q) use ($request) {
            $q->where('NroDocumento', $request->NroDocumento);
        });
        isset($request->Estado) && $query->whereHas('Orden', function ($q) use ($request) {
            $q->where('Estado', $request->Estado);
        });
        isset($request->hc) && $query->whereHas('Orden', function ($q) use ($request) {
            $q->where('NroHistoriaClinica', $request->hc);
        });
        isset($request->IdReceta) && $query->whereHas('Orden', function ($q) use ($request) {
            $q->where('IdReceta', $request->IdReceta);
        });
        isset($request->Cuenta) && $query->whereHas('Orden', function ($q) use ($request) {
            $q->where('id_atencion', $request->Cuenta);
        });
        isset($request->CodigoReferencia) && $query->whereHas('Orden', function ($q) use ($request) {
            $q->where('CodigoReferencia', $request->CodigoReferencia);
        });
        isset($request->ApellidosNombres) && $query->whereHas('Orden', function ($q) use ($request) {
            $q->where('ApellidosNombres', 'like', '%' . $request->ApellidosNombres . '%');
        });


        return $query;
    }
}
