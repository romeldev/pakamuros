<?php
namespace Modules\Reporte\Traits;

trait ReporteRecetaMedicamentos
{
    public function reporteRecetaMedicamentosPdf()
    {
        $receta = $this;
        $receta->load([
            'Atencion.AtencionDiagnosticos.Diagnostico',
            'Atencion.AtencionDiagnosticos.SubClasificacionDx',
            'Detalles.Diagnostico',
            'Detalles.Item',
        ]);

        $pdf = \App::make('snappy.pdf.wrapper');

        $html = view('common::reports.receta-unica.index', compact('receta'))->render();
        $htmlHeader = view('common::reports.receta-unica.header', compact('receta'))->render();
        $htmlFooter = view('common::reports.receta-unica.footer', compact('receta'))->render();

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
        return $pdf->inline("RECETA.pdf");
    }
}
