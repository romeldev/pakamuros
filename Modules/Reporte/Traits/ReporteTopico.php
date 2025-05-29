<?php
namespace Modules\Reporte\Traits;

use Modules\Firma\Models\Doc;

trait ReporteTopico
{
    public function reporteTopico()
    {
        return $this->hasOne(Doc::class, 'IdReporte', 'IdAtencion')
            ->where('TipoReporte', Doc::REPORTE_TOPICO)
            ->withDefault(['TipoReporte' => Doc::REPORTE_TOPICO]);
    }

    public function saveReporteTopico()
    {
        $this->deleteReporteTopico();
        $this->reporteTopico->Original = base64_encode($this->reporteTopicoPdf(true));
        $this->reporteTopico->save();
    }

    public function deleteReporteTopico()
    {
        if($this->reporteTopico->IdDoc) {
            $this->reporteTopico->delete();
            $this->load('reporteTopico');
        }
    }

    public function reporteTopicoPdf($output = false)
    {
        if($this->reporteTopico->IdDoc) {
            return $this->reporteTopico->inline();
        }

        $atencion = $this;
        $atencion->load([
            'AtencionDiagnosticos.Diagnostico',
            'AtencionDiagnosticos.SubClasificacionDx',
            'Procedimientos',
            'topicoMotivo',
            'RecetasFarm.Detalles.Item',
            'RecetasServ.Detalles.Item',
            'AtencionInterconsultas.InterconsultaDiagnosticos.Diagnostico',
            'AtencionInterconsultas.EspecialidadSolicitada',
            'AtencionInterconsultas.MotivoInterconsulta',
            'SolicitudesEspecialidades.Especialidad', // interconsultas (old)
            'SolicitudesEspecialidades.Diagnostico', // interconsultas (old)
            'SolicitudesProcedimientos.Producto', // sisgalen (old)
        ]);

        $pdf = \App::make('snappy.pdf.wrapper');

        $html = view('topico::reports.topico', compact('atencion'))->render();
        $htmlHeader = view('emergencia::reports.common.header', compact('atencion'))->render();
        // $htmlFooter = view('reporte::historia-ce.footer', compact('atencion'))->render();

        if(request()->format=='html') return $html;
        if(request()->format=='html-header') return $htmlHeader;
        // if(request()->format=='html-footer') return $htmlFooter;

        $htmlHeader && $pdf->setOption('header-html', $htmlHeader);
        // $htmlFooter && $pdf->setOption('footer-html', $htmlFooter);

        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '10mm');
        $pdf->setOption('margin-right', '10mm');
        $pdf->setOption('header-line', true);
        $pdf->setOption('footer-line', true);
        $pdf->setOption('margin-bottom', '20mm');
        $pdf->setOption('footer-left', '');
        $pdf->loadHTML($html);

        if(!$output) {
            return $pdf->inline("REPORTE - TOPICO.pdf");
        }else {
            return $pdf->output();
        }
    }
}
