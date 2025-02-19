<?php
namespace Modules\Reporte\Traits;

use Modules\Firma\Models\Doc;

trait ReporteHojaContrareferencia
{
    public function reporteHojaContrareferencia()
    {
        return $this->hasOne(Doc::class, 'IdReporte', 'IdSolicitud')
            ->where('TipoReporte', Doc::CONTRAREFERENCIA)
            ->withDefault(['TipoReporte' => Doc::CONTRAREFERENCIA]);
    }

    public function saveReporteHojaContrareferencia()
    {
        $this->deleteReporteHojaContrareferencia();
        $this->reporteHojaContrareferencia->Original = base64_encode($this->reporteHojaContrareferenciaPdf());
        $this->reporteHojaContrareferencia->save();
    }

    public function deleteReporteHojaContrareferencia()
    {
        if($this->reporteHojaContrareferencia->IdDoc) {
            $this->reporteHojaContrareferencia->delete();
            $this->load('reporteHojaContrareferencia');
        }
    }

    public function reporteHojaContrareferenciaPdf($output = false)
    {
        if($this->reporteHojaContrareferencia->IdDoc) {
            return $this->reporteHojaContrareferencia->inline();
        }

        $contrareferencia = $this;
        $contrareferencia->load([
            'SolicitudCita',
            'SolicitudPaciente',
            'SolicitudDiagnosticos',
            'SolicitudTratamientos',
            'solicitudTransportes',
            'ResponsableSolicitud',
        ]);

        $pdf = \App::make('snappy.pdf.wrapper');

        $html = view('reporte::hoja-contrareferencia.index', compact('contrareferencia'))->render();
        $htmlHeader = view('reporte::hoja-contrareferencia.header', compact('contrareferencia'))->render();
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
            return $pdf->inline("HISTORIA - CE.pdf");
        }else {
            return $pdf->output();
        }
    }
}
