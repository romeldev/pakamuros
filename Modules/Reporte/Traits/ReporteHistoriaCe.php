<?php
namespace Modules\Reporte\Traits;

use Modules\Firma\Models\Doc;

trait ReporteHistoriaCe
{
    public function reporteHistoriaCe()
    {
        return $this->hasOne(Doc::class, 'IdReporte', 'IdAtencion')
            ->where('TipoReporte', Doc::HISTORIA_CE)
            ->withDefault(['TipoReporte' => Doc::HISTORIA_CE]);
    }

    public function saveReporteHistoriaCe()
    {
        $this->deleteReporteHistoriaCe();
        $this->reporteHistoriaCe->Original = base64_encode($this->reporteHistoriaCePdf(true));
        $this->reporteHistoriaCe->save();
    }

    public function deleteReporteHistoriaCe()
    {
        if($this->reporteHistoriaCe->IdDoc) {
            $this->reporteHistoriaCe->delete();
            $this->load('reporteHistoriaCe');
        }
    }

    public function reporteHistoriaCePdf($output = false)
    {
        if($this->reporteHistoriaCe->IdDoc) {
            return $this->reporteHistoriaCe->inline();
        }

        $atencion = $this;
        $atencion->load([
            'AtencionDiagnosticos.Diagnostico',
            'AtencionDiagnosticos.SubClasificacionDx',
            'Procedimientos',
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

        $html = view('reporte::historia-ce.index', compact('atencion'))->render();
        $htmlHeader = view('reporte::historia-ce.header', compact('atencion'))->render();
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
            return $pdf->inline("HISTORIA - CE.pdf");
        }else {
            return $pdf->output();
        }
    }
}
