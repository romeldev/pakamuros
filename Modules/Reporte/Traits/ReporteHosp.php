<?php
namespace Modules\Reporte\Traits;

use Modules\Firma\Models\Doc;
use Modules\Hospitalizacion\Http\Resources\HospSolicResource;

trait ReporteHosp
{
    public function reporteSolicitudHosp()
    {
        return $this->hasOne(Doc::class, 'IdReporte', 'id')
            ->where('TipoReporte', Doc::SOLICITUD_HOSP)
            ->withDefault(['TipoReporte' => Doc::SOLICITUD_HOSP]);
    }

    public function saveReporteSolicitudHosp()
    {
        $this->deleteSolicitudHosp();
        $this->reporteSolicitudHosp->Original = base64_encode($this->reporteSolicitudHospPdf(true));
        $this->reporteSolicitudHosp->save();
    }

    public function deleteSolicitudHosp()
    {
        if($this->reporteSolicitudHosp->IdDoc) {
            $this->reporteSolicitudHosp->delete();
            $this->load('reporteSolicitudHosp');
        }
    }

    public function reporteSolicitudHospPdf($output = false)
    {
        if($this->reporteSolicitudHosp->IdDoc) {
            return $this->reporteSolicitudHosp->inline();
        }

        $solicitud = $this;
        $solicitud = (new HospSolicResource($solicitud))->resolve();
        //$fechaImpresion = date('d/m/Y').' '.  date('H:i A');
        $pdf_config = ["margin_top" => 25, "margin_bottom" => 15];

        $pdf = \App::make('snappy.pdf.wrapper');

        $htmlHeader = view('reporte::historia-ce.header')->render();
        $html = view('reporte::solicitud-hosp.index', compact('solicitud'))->render();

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
        $pdf->setOption('footer-left', '');
        //$pdf->setOption('footer-center', $fechaImpresion );
        $pdf->loadHTML($html);

        if(!$output) {
            return $pdf->inline("Solicitud - HOSP.pdf");
        }else {
            return $pdf->output();
        }
        //return $pdf->stream();
    }

}
