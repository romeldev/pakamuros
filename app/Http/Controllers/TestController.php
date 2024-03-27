<?php
namespace App\Http\Controllers;

use App\Core\Pktool;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Firma\Models\Documento;

class TestController extends Controller
{
    public function index(Request $request)
    {
        $input = "C:\\Users\\romel\\Desktop\\ReporteAnestesiologo.pdf";

        $mensajes[] = str_repeat(" ", 30).'Este documento esta firmado digitalmente puede verificar la firma en el siguiente enlace';
        $mensajes[] = str_repeat(" ", 50).'https://pkcenter.hospitaljaen.gob.pe/verify/signature/651023';

        $contentB64 = Pktool::writeLines($input, $mensajes, 10, 10);

        $content = base64_decode($contentB64);

        //mostrar pdf en el navegador
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="ReporteAnestesiologo.pdf"');
        header('Content-Length: '.strlen($content));
        echo $content;
        exit;
    }

    public function insertTextAtCoordinates($pdfPath, $x, $y, $text)
    {
        // Crear una instancia de TCPDF
        $pdf = new TCPDF();

        // Establecer las coordenadas
        $pdf->setXY($x, $y);

        // Agregar texto al PDF
        $pdf->Cell(0, 0, $text);

        // Salvar el PDF
        $pdf->Output($pdfPath, 'F');
    }

    public function execFirma()
    {
        $config = [
            'private_key_bits' => 2048,
        ];

        $privateKey = openssl_pkey_new($config);

        dd($privateKey);

        openssl_pkey_export($privateKey, $privateKeyPem);

        dd($privateKey, $privateKeyPem);
    }

    public function homologarCondicionPaciente()
    {
        // memory limit 1g
        ini_set('memory_limit', '-1');

        $atenciones = Atencion::whereNotNull('FechaEgreso')->get();

        foreach ($atenciones as $key => $atencion) {
            $IdPaciente = $atencion->IdPaciente;
            $FechaHora = $atencion->FechaIngreso->format('Y-m-d').' '.$atencion->HoraIngreso;
            $IdAtencion = $atencion->IdAtencion;
            $IdServicio = $atencion->IdServicioIngreso;

            $condEstab = Paciente::calCondEstab($IdPaciente, $FechaHora, $IdAtencion);
            $condServ = Paciente::calCondServ($IdPaciente, $FechaHora, $IdAtencion, $IdServicio);
            $atencion->CondEstab = $condEstab;
            $atencion->CondServ = $condServ;
            $atencion->save();
        }
        
        dd('Atenciones homologadas', $data->count());

       
    }
}
