<?php
namespace Modules\Reporte\Traits;

use Modules\Firma\Models\Doc;

trait ReporteHojaContrareferencia
{
    public function reporteHojaContrareferencia()
    {
        return $this->hasOne(Doc::class, 'IdReporte', 'idReceta')
            ->where('TipoReporte', Doc::RECETA_MEDICAMENTOS)
            ->withDefault(['TipoReporte' => Doc::RECETA_MEDICAMENTOS]);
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

    public function reporteHojaContrareferenciaPdf()
    {
        if($this->reporteHojaContrareferencia->IdDoc) {
            return $this->reporteHojaContrareferencia->inline();
        }

        $receta = $this;
        $receta->load([
            'Atencion.AtencionDiagnosticos.Diagnostico',
            'Atencion.AtencionDiagnosticos.SubClasificacionDx',
            'Detalles.Diagnostico',
            'Detalles.Item',
        ]);

        $pdf = \App::make('snappy.pdf.wrapper');

        $html = view('reporte::receta-medicamentos.body', compact('receta'))->render();
        $htmlHeader = view('reporte::receta-medicamentos.header', compact('receta'))->render();
        $htmlFooter = view('reporte::receta-medicamentos.footer', compact('receta'))->render();

        if(request()->format=='html') return $view;
        if(request()->format=='html-header') return $htmlHeader;
        if(request()->format=='html-footer') return $htmlFooter;

        $htmlHeader && $pdf->setOption('header-html', $htmlHeader);
        $htmlFooter && $pdf->setOption('footer-html', $htmlFooter);

        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '10mm');
        $pdf->setOption('margin-right', '10mm');
        $pdf->setOption('footer-line', false);
        $pdf->setOption('margin-bottom', '40mm');
        $pdf->loadHTML($html);
        return $pdf->inline("RECETA - MEDICAMENTOS.pdf");
    }
}
