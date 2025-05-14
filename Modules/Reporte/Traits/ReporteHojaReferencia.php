<?php
namespace Modules\Reporte\Traits;

use Modules\Firma\Models\Doc;

trait ReporteHojaReferencia
{
    public function reporteHojaReferencia()
    {
        return $this->hasOne(Doc::class, 'IdReporte', 'IdSolicitud')
            ->where('TipoReporte', Doc::REFERENCIA)
            ->withDefault(['TipoReporte' => Doc::REFERENCIA]);
    }

    public function saveReporteHojaReferencia()
    {
        $this->deleteReporteHojaReferencia();
        $this->reporteHojaReferencia->Original = base64_encode($this->reporteHojaReferenciaPdf());
        $this->reporteHojaReferencia->save();
    }

    public function deleteReporteHojaReferencia()
    {
        if($this->reporteHojaReferencia->IdDoc) {
            $this->reporteHojaReferencia->delete();
            $this->load('reporteHojaReferencia');
        }
    }

    public function reporteHojaReferenciaPdf($output = false)
    {
        if($this->reporteHojaReferencia->IdDoc) {
            return $this->reporteHojaReferencia->inline();
        }

        $referencia = $this;
        $referencia->load([
            'SolicitudCita',
            'SolicitudPaciente',
            'SolicitudDiagnosticos',
            'SolicitudTratamientos',
            'solicitudTransportes',
            'ResponsableSolicitud',
        ]);

        $pdf = \App::make('snappy.pdf.wrapper');

        $html = view('reporte::hoja-referencia.index', compact('referencia'))->render();
        $htmlHeader = view('reporte::hoja-referencia.header', compact('referencia'))->render();
        // $htmlFooter = view('reporte::contrareferencia.footer', compact('contrareferencia'))->render();
        $htmlFooter = '<div></div>';

        if(request()->format=='html') return $html;
        if(request()->format=='html-header') return $htmlHeader;
        // if(request()->format=='html-footer') return $htmlFooter;

        $htmlHeader && $pdf->setOption('header-html', $htmlHeader);
        $htmlFooter && $pdf->setOption('footer-html', $htmlFooter);

        $pdf->setOption('margin-top', '20mm');
        $pdf->setOption('margin-left', '10mm');
        $pdf->setOption('margin-right', '10mm');
        $pdf->setOption('margin-bottom', '10mm');

        $pdf->setOption('header-line', false);
        $pdf->setOption('footer-line', false);
        $pdf->setOption('footer-left', '');

        $pdf->loadHTML($html);

        if(!$output) {
            return $pdf->inline("REFERENCIA.pdf");
        }else {
            return $pdf->output();
        }
    }
}
