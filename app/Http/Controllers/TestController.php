<?php
namespace App\Http\Controllers;

<<<<<<< HEAD
use App\Core\Pktool;
=======
use App\Exports\ProgramacionMedica;
use App\Models\Ups;
use App\Services\ConsultaSis;
use App\Services\OpenClinic;
use App\Services\PkCenter;
use App\Services\Reniec;
use App\Services\ServicioRefon;
use App\Services\SystemUpdate;
>>>>>>> 0dba03cd78a16ee9c26b2cac58c6b66829ef5417
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\CondicionPaciente;
use App\SIGH\Models\Common\Paciente;
<<<<<<< HEAD
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Firma\Models\Documento;
=======
use App\SIGH\Models\Common\VEmpleado;
use App\SIGH\Models\Maestra\EstadoAtencion;
use App\SIGH\Models\Maestra\Impresora;
use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Common\Models\Empleado;
use Modules\Common\Models\ListBarGrupo;
use Modules\Common\Models\TipoEmpleado;
use Modules\Facturacion\Models\OrdenServicio;
use Modules\Maestro\Models\TipoServicio as ModelsTipoServicio;
use Modules\OpenClinic\Models\SisTrama;
use Modules\SISPRO\Models\CatalogoManual;
use Modules\SISPRO\Models\Fua;
use Modules\SISPRO\Models\Paquete;
use setasign\Fpdi\Tcpdf\Fpdi;
use Mpdf\Mpdf;
>>>>>>> 0dba03cd78a16ee9c26b2cac58c6b66829ef5417

class TestController extends Controller
{

    public function index(Request $request)
    {
<<<<<<< HEAD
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
=======
        
        dd(VEmpleado::where('NroDocumento', '72918104')->first());
    }
    
    public function index2(Request $request)
    {
        
        $pdfPath = 'C:\\Users\\romel\\Desktop\\Reporte Anestesiologo 3.pdf';

        // Crear una nueva instancia de FPDI
        $pdf = new Fpdi();

        // Establecer el pie de página con el texto deseado
        $text = 'Este documento está firmado digitalmente.';

        // Importar la página existente
        $pageCount = $pdf->setSourceFile($pdfPath);

        // Añadir una nueva página fuera del bucle
        $pdf->AddPage();

        for ($pageNumber = 1; $pageNumber <= $pageCount; $pageNumber++) {
            $templateId = $pdf->importPage($pageNumber);
            $pdf->useTemplate($templateId);

            // Obtener las dimensiones de la página actual
            $pageSize = $pdf->getTemplateSize($templateId);
            $pageWidth = $pageSize['width'];
            $pageHeight = $pageSize['height'];

            // Establecer la posición XY del texto en el pie de página
            $textX = 5; // Coordenada X
            $textY = $pageHeight - 50; // Coordenada Y (10 unidades desde la parte inferior de la página)

            // Establecer la posición XY del texto
            $pdf->SetXY($textX, $textY);

            // Agregar el texto en el pie de página
            $pdf->Cell(0, 10, $text, 0, 0, 'L');

            // Si no es la última página, añadir una nueva página para la siguiente iteración
            // if ($pageNumber < $pageCount) {
            //     $pdf->AddPage();
            // }
        }

        // Generar el PDF
        return $pdf->Output('I');

    }

    public function copiarWindows()
    {
        // Configuración de la conexión Samba
        $smbServer = "//172.16.100.69"; // Cambia esto por la dirección IP o nombre del servidor Samba
        $smbShare = "shared"; // Cambia esto por el nombre del recurso compartido en el servidor Samba
        $username = "userarfsis"; // Cambia esto por tu nombre de usuario de Samba
        $password = "123456"; // Cambia esto por tu contraseña de Samba

        // Ruta del archivo que deseas transferir
        $localFilePath = "C:/Users/romel/OneDrive/Documentos/DIAGRAMA.pdf"; // Cambia esto por la ruta local del archivo que deseas transferir
        $remoteFilePath = "{$smbServer}/{$smbShare}/tmp/DIAGRAMA.pdf"; // Cambia esto por la ruta remota donde deseas guardar el archivo en el servidor Samba

        // Montar la ruta remota como una unidad de red
        exec("net use {$smbServer} {$password} /user:{$username}");

        // Copiar el archivo al recurso compartido
        if (copy($localFilePath, $remoteFilePath)) {
            echo "Archivo transferido con éxito.";
        } else {
            echo "Error al transferir el archivo.";
        }

        exec("net use {$smbServer} /delete");
    }

    public function copiarUbuntu()
    {
        // Configuración de la conexión Samba
        $smbServer = "172.16.100.69"; // Cambia esto por la dirección IP o nombre del servidor Samba
        $smbShare = "shared"; // Cambia esto por el nombre del recurso compartido en el servidor Samba
        $username = "userarfsis"; // Cambia esto por tu nombre de usuario de Samba
        $password = "123456"; // Cambia esto por tu contraseña de Samba

        // Ruta del archivo que deseas transferir
        $localFilePath = "C:/Users/romel/OneDrive/Documentos/DIAGRAMA.pdf"; // Cambia esto por la ruta local del archivo que deseas transferir
        $remoteFilePath = "DIAGRAMA.pdf"; // Cambia esto por la ruta remota donde deseas guardar el archivo en el servidor Samba

        // Comando para copiar el archivo a través de Samba
        $command = "smbclient //$smbServer/$smbShare $password -U $username -c 'put \"$localFilePath\" \"$remoteFilePath\"'";


        // Ejecutar el comando y obtener la salida
        $output = shell_exec($command);


        // Verificar si la transferencia fue exitosa
        if ($output === null) {
            echo "Archivo transferido con éxito.";
        } else {
            echo "Error al transferir el archivo: $output";
        }

>>>>>>> 0dba03cd78a16ee9c26b2cac58c6b66829ef5417
    }

    public function insertTextAtCoordinates($pdfPath, $x, $y, $text)
    {
        // Crear una instancia de TCPDF
        $pdf = new TCPDF();

        // Establecer las coordenadas
        $pdf->setXY($x, $y);

        // Agregar texto al PDF
        $pdf->Cell(0, 0, $text);

<<<<<<< HEAD
        // Salvar el PDF
        $pdf->Output($pdfPath, 'F');
=======
            // Limipar texto original
            $descripcion = trim($value[1]);
            if (substr($descripcion, -1) == '-') {
                $descripcion = trim(substr($descripcion, 0, -1));
            }
            $descripcion = preg_replace('/\s+/', ' ', $descripcion);

            $descripcionParts = explode('-', $descripcion);

            $codigo = $value[0];

            // dd($descripcionParts);

            $nivel = count($descripcionParts);

            if($nivel == 1){
                $padre = null;
                $nombre = trim($descripcionParts[0]);
            }

            if($nivel == 2){
                $padre = substr($codigo, 0, 2).'0000';
                $nombre = trim($descripcionParts[1]);
            }

            if($nivel == 3){
                $padre = substr($codigo, 0, 4).'00';
                $nombre = trim($descripcionParts[2]);
            }

            if($nivel == 4){
                $padre = substr($codigo, 0, 5).'0';
                $nombre = trim($descripcionParts[3]);
            }

            Ups::updateOrCreate(
                [ 'Codigo' => $codigo ],
                [
                    'Descripcion' => $descripcion,
                    'Nombre' => $nombre,
                    'Nivel' => count($descripcionParts),
                    'Padre' => $padre,
                ]
            );
        }
>>>>>>> 0dba03cd78a16ee9c26b2cac58c6b66829ef5417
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

    public function homologarCondicionPaciente2()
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
