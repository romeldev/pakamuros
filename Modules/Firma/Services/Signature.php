<?php

namespace Modules\Firma\Services;
use TCPDF;

class Signature {

    public static function extractOfPath($path)
    {
        // Cargar el archivo PDF
        $pdf = new TCPDF();
        $pdf->setSourceFile($path);
        $page = $pdf->importPage(1);

        // Crear un nuevo objeto TCPDF
        $pdf = new TCPDF();
        $pdf->AddPage();
        $pdf->useTemplate($page);

        // Obtener información sobre las firmas digitales
        $certificates = $pdf->getSignatureInfo();

        dd($certificates);
    }
}