<?php
namespace Modules\Reporte\Traits;

use Modules\CentroQuirurgico\Http\Resources\SOPSolicitudShowResource;
use Modules\Firma\Models\Doc;

trait ReporteSop
{
    public function reporteSolicitudSop()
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

    public function reporteSolicitudSopPdf($output = false)
    {
        if($this->reporteSolicitudSop->IdDoc) {
            return $this->reporteSolicitudSop->inline();
        }

        $solicitud = $this;
        $solicitud = (new SOPSolicitudShowResource($solicitud))->resolve();
        // $diagnosticos = $solicitud['Diagnosticos'];
        $fechaImpresion = date('d/m/Y').' '.  date('H:i A');
        $pdf_config = ["margin_top" => 25, "margin_bottom" => 15];

        $pdf = \App::make('snappy.pdf.wrapper');

        $htmlHeader = view('reporte::historia-ce.header')->render();
        $html = view('centroquirurgico::pdf.salaOperacion.solicitud', compact('solicitud'))->render();

        $htmlHeader && $pdf->setOption('header-html', $htmlHeader);

        $pdf->setOption('page-size', 'A5');
        $pdf->setOption('orientation', 'Landscape');
        $pdf->setOption('margin-top', '25mm');
        $pdf->setOption('margin-left', '10mm');
        $pdf->setOption('margin-right', '10mm');
        $pdf->setOption('header-line', true);
        $pdf->setOption('footer-line', true);
        $pdf->setOption('enable-smart-shrinking', true);
        $pdf->setOption('margin-bottom', '20mm');
        $pdf->setOption('footer-left', $fechaImpresion );
        $pdf->loadHTML($html.'<div style="page-break-before: always;"></div>'.$html);

        if(!$output) {
            return $pdf->inline("Solicitud - SOP.pdf");
        }else {
            return $pdf->output();
        }
        //return $pdf->stream();

        
    }
}
