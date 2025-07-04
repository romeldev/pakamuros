<?php
namespace Modules\Reporte\Traits;

use Modules\Firma\Models\Doc;

trait ReporteAcreditacion
{
    public function reporteAcreditacion()
    {
        return $this->hasOne(Doc::class, 'IdReporte', 'IdAtencion')
            ->where('TipoReporte', Doc::REPORTE_TOPICO)
            ->withDefault(['TipoReporte' => Doc::REPORTE_TOPICO]);
    }

    public function saveReporteAcreditacion()
    {
        $this->deleteReporteAcreditacion();
        $this->reporteAcreditacion->Original = base64_encode($this->reporteAcreditacionPdf(true));
        $this->reporteAcreditacion->save();
    }

    public function deleteReporteAcreditacion()
    {
        if($this->reporteAcreditacion->IdDoc) {
            $this->reporteAcreditacion->delete();
            $this->load('reporteAcreditacion');
        }
    }

    public function reporteAcreditacionPdf($output = false)
    {
        if($this->reporteAcreditacion->IdDoc) {
            return $this->reporteAcreditacion->inline();
        }

        $acreditacion = $this;
        $acreditacion->load([
            'Transaction',
        ]);

        $pdf = \App::make('snappy.pdf.wrapper');

        $html = view('reporte::acreditacion-susalud.index', compact('acreditacion'))->render();
        $htmlHeader = view('reporte::historia-ce.header', compact('acreditacion'))->render();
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
