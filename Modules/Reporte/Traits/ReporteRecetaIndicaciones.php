<?php
namespace Modules\Reporte\Traits;

use Modules\Firma\Models\Doc;
use Modules\Reporte\Services\TicketHeight;

trait ReporteRecetaIndicaciones
{
    public function reporteRecetaIndicaciones()
    {
        return $this->hasOne(Doc::class, 'IdReporte', 'idReceta')
            ->where('TipoReporte', Doc::RECETA_INDICACIONES)
            ->withDefault(['TipoReporte' => Doc::RECETA_INDICACIONES]);
    }

    public function saveReporteRecetaIndicaciones()
    {
        $this->deleteReporteRecetaIndicaciones();
        $this->reporteRecetaIndicaciones->Original = base64_encode($this->reporteRecetaIndicacionesPdf());
        $this->reporteRecetaIndicaciones->save();
    }

    public function deleteReporteRecetaIndicaciones()
    {
        if($this->reporteRecetaIndicaciones->IdDoc) {
            $this->reporteRecetaIndicaciones->delete();
            $this->load('reporteRecetaIndicaciones');
        }
    }

    public function reporteRecetaIndicacionesPdf()
    {
        if($this->reporteRecetaIndicaciones->IdDoc) {
            return $this->reporteRecetaIndicaciones->inline();
        }

        $receta = $this;
        $receta->load([
            'Detalles.Item',
            'Detalles.Via',
        ]);
        
        $html = view('reporte::receta-indicaciones.index', compact('receta'))->render();

        if(request()->format=='html') return $html;

        $pdfOptions = [
            'page-width' => "80mm",
            'page-height' => "80mm",
            'margin-top' => '5mm',
            'margin-left' => '5mm',
            'margin-right' => '5mm',
            'margin-bottom' => '5mm',
            'footer-line' => false,
            'footer-html' => "<div></div>",
        ];

        // $pdf = \App::make('snappy.pdf.wrapper');
        // $pdf->setOptions($pdfOptions);
        // $pdf->loadHtml($html);
        // return $pdf->inline("RECETA - INDICACIONES.pdf");
        
        $pdfOptions['page-height'] = TicketHeight::calculate($html, $pdfOptions);

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOptions($pdfOptions);
        $pdf->loadHtml($html);
        return $pdf->inline("RECETA - INDICACIONES.pdf");
    }
}
