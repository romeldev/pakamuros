<?php

namespace Tests\Feature;

use App\Core\JPKTool;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PdfWriteTextTest extends TestCase
{
    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function test_pdf_write_text()
    {
        // Preparar los parámetros
        $inputPath = base_path("example/FIRMA_GRC_SERVICIO.pdf");
        $text = 'Este documento está firmado digitalmente, para verificar su autenticidad ingrese a la siguiente dirección: https://www.gob.pe/autoridad-nacional-de-certificacion-digital';
        $fontSize = '6';
        $posY = '-10';

        // Verificar que el archivo de entrada existe
        $this->assertFileExists($inputPath);

        // Ejecutar el comando
        $result = JPKTool::exec('pdf:write-text', [
            'input' => $inputPath,
            'text' => $text,
            'fontSize' => $fontSize,
            'posY' => $posY,
        ]);

        // Verificar el resultado esperado
        // Aquí depende de lo que JPKTool::exec devuelva. 
        // Supongamos que devuelve true en caso de éxito.
        $this->assertTrue($result['success']);
    }
}
