<?php

namespace Modules\Reporte\Services;
use Smalot\PdfParser\Parser;

class TicketHeight {

    public static function calculate($html, $pdfOptions)
    {
        // Construir pdf a partir del html
        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOptions($pdfOptions);
        $pdf->loadHtml($html);
        $content = $pdf->output();

        // Contar paginas del pdf generado
        $parser = new Parser();
        $pdf = $parser->parseContent($content);
        $pageCount = count($pdf->getPages());


        // Calcular altura total del pdf
        $pageHeight = str_replace("mm", "", $pdfOptions['page-height']?? "");
        $marginTop = str_replace("mm", "", $pdfOptions['margin-top']?? "");
        $marginBottom = str_replace("mm", "", $pdfOptions['margin-bottom']?? "");
        $marginBottomTop = $marginBottom + $marginTop;

        $compensar = ($pageCount - 1) * $marginBottomTop;
        $totalHeight = ($pageHeight * $pageCount) - $compensar;
        return $totalHeight."mm";
    }
}