<?php
namespace App\Http\Controllers;

use mikehaertl\pdftk\Pdf;

class TestController extends Controller
{
    public function index()
    {
        // Fill form with data array
        // $pdf = new Pdf("C:\\Users\\romel.diaz\\Documents\\SolAtencionMedicaBlank.pdf");

        $pdf = new Pdf("C:\\Users\\romel.diaz\\Documents\\SolAtencionMedicaBlank.pdf", [
            'command' => 'C:\\Program Files (x86)\\PDFtk Server\\bin\\pdftk.exe'
        ]);


        // $result = $pdf->fillForm([
        //         'nuAsegurado'=>'123456',
        //     ])
        //     ->needAppearances()
        //     ->saveAs('filled.pdf');


        // Generar archivo temporal
        $tempPath = tempnam(sys_get_temp_dir(), 'pdf');

        $result = $pdf->fillForm([
            'nuAsegurado' => '2-71949473',

            'parentesco' => 'TITULAR',
            'nuDocumento' => '71949473',
            'finVigencia' => 'TITULAR',
            'estado' => 'VIGENTE',
            'marital' => 'SOLTERO',
            'poliza' => '2-71949473',
        ])
        ->needAppearances()
        ->flatten() // ⚠️ Este es el paso que lo hace no editable
        ->saveAs($tempPath);

        if (!$result) {
            return response("Error al generar el PDF: " . $pdf->getError(), 500);
        }

        return response()->file($tempPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="orden-atencion.pdf"',
        ]);
    }
}
