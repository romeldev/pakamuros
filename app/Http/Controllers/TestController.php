<?php
namespace App\Http\Controllers;

use App\Models\Ups;
use App\Services\ConsultaSis;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Maestra\Impresora;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Common\Models\TipoEmpleado;
use Modules\Facturacion\Models\CatalogoServicio;
use Modules\Facturacion\Models\OrdenServicio;
use Modules\Firma\Models\Paquete as FirmaPaquete;
use Modules\Firma\Models\Documento as FirmaDocumento;
use Modules\SISPRO\Models\Fua;

class TestController extends Controller
{
    public function index(Request $request)
    {

        $contents = file_get_contents('C:\Users\romel\OneDrive\Documentos\dummy.pdf');

        $documento = FirmaDocumento::find(24);

        // $documento->update(['demosdfa' => 'hoa']);

        // $contents = 'uno';

        $documento->updateColumn([
            'Original' => "CONVERT(VARBINARY(MAX), \"$contents\")",
        ]);

        return;



        $this->insertPdf2();
        return;

        if($request->resource=='pdf') {
            $contents = file_get_contents('C:\Users\romel\OneDrive\Documentos\dummy.pdf'); 
            return response()->make($contents, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="dummy.pdf"',
            ]);
        }

        $documento = FirmaDocumento::find(26);
        return response()->make($documento->Original, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="dummy.pdf"',
        ]);

        $documento->updateColumn('Original', '<content>');
        
        
        
        // $contents = file_get_contents('C:\Users\romel\OneDrive\Documentos\dummy.pdf');


        // $x = FirmaDocumento::create([
        //     'Original' => $contents
        // ]);

        dd('aki', $documento->Original);

        dd($contents);

        // $x= DB::statement("
        //     INSERT INTO FirmaDocumentos (FechaCreacion, Original)
        //     VALUES (CURRENT_TIMESTAMP, CONVERT(VARBINARY(MAX), '$contents'))
        // ");

        $x = DB::insert("
            INSERT INTO FirmaDocumentos (FechaCreacion, Original)
            VALUES (CURRENT_TIMESTAMP, ?)
        ", [$contents]);

    

        
    }

    public function readFile($path)
    {
        $pdfFilePath = "C:\\Users\\romel\\OneDrive\\Documentos\\dummy.pdf";

        $pdfHandle = fopen($pdfFilePath, "rb");

        if ($pdfHandle === false) {
            die("No se pudo abrir el archivo PDF.");
        }

        // Leer el contenido binario del archivo
        $pdfContent = fread($pdfHandle, filesize($pdfFilePath));

        if ($pdfContent === false) {
            fclose($pdfHandle);
            die("No se pudo leer el contenido del archivo PDF.");
        }
        
        // Cerrar el archivo
        fclose($pdfHandle);

        return $pdfContent;
    }

    public function insertPdf3()
    {
        $pdfContent = $this->readFile("C:\\Users\\romel\\OneDrive\\Documentos\\dummy.pdf");

        // $x= DB::statement("INSERT INTO FirmaDocumentos (Original) VALUES (CONVERT(VARBINARY(MAX), ?))", [$pdfContent]);
        

        $x = DB::table('FirmaDocumentos')->insert([
            'Original' => DB::raw("CONVERT(VARBINARY(MAX), ?)"),
            'pdfContent' => $pdfContent,
        ]);


        // $x = DB::insert("
        //     INSERT INTO FirmaDocumentos (Original)
        //     VALUES ((CONVERT(VARBINARY(MAX), ?))
        // ", [$pdfContent]);

        dd($x);
    }

    public function insertPdf2()
    {
        $params = config('database.connections.sigh');

        dd($params);

        // Configuración de la conexión a la base de datos
        $serverName = $params['host'];
        $connectionOptions = array(
            "Database" => $params['database'],
            "Uid" => $params['username'],
            "PWD" => $params['password'],
        );
        $conn = sqlsrv_connect($serverName, $connectionOptions);

        if ($conn === false) {
            die(print_r(sqlsrv_errors(), true));
        }


        $pdfContent = $this->readFile("C:\\Users\\romel\\OneDrive\\Documentos\\dummy.pdf");

        // Query para insertar el archivo PDF en la base de datos
        $sql = "INSERT INTO FirmaDocumentos (Original) VALUES (CONVERT(VARBINARY(MAX), ?))";
        $params = array($pdfContent);
        $stmt = sqlsrv_query($conn, $sql, $params);

        if ($stmt === false) {
            die(print_r(sqlsrv_errors(), true));
        } else {
            echo "Archivo PDF insertado correctamente en la base de datos.";
        }

        // Cerrar la conexión
        sqlsrv_close($conn);

    }

    public function insertPdf()
    {
        // Configuración de la conexión a la base de datos
        $serverName = "172.16.100.90";
        $connectionOptions = array(
            "Database" => "SISJAEN",
            "Uid" => "sgh_web",
            "PWD" => "Galenhos_1"
        );
        $conn = sqlsrv_connect($serverName, $connectionOptions);

        if ($conn === false) {
            die(print_r(sqlsrv_errors(), true));
        }


        // // Ruta del archivo PDF
        $pdfFilePath = "C:\\Users\\romel\\OneDrive\\Documentos\\dummy.pdf";

        // // Leer el contenido del archivo PDF
        $pdfContent = file_get_contents($pdfFilePath);

        // dd($pdfContent);

        // // Convertir el contenido a una cadena binaria
        $pdfBinary = base64_encode($pdfContent);

        // dd($pdfBinary);

        // // Query para insertar el archivo PDF en la base de datos
        $sql = "INSERT INTO FirmaDocumentos (Original) VALUES ( CONVERT(VARBINARY(MAX), ?))";
        $params = array($pdfBinary);
        $stmt = sqlsrv_query($conn, $sql, $params);

        if ($stmt === false) {
            die(print_r(sqlsrv_errors(), true));
        } else {
            echo "Archivo PDF insertado correctamente en la base de datos.";
        }

        // // Cerrar la conexión
        // sqlsrv_close($conn);
    }

    public function generaTramaFirmaRc()
    {
        
    }

    public function migrarUps()
    {
        $path = "C:\\Users\\romel\\Downloads\\UPS - Unidad Productora de Servicios-SETIIPRESS_04_08_2021.xlsx";
        $data = Excel::toCollection(null, $path)[0]->toArray();
        unset($data[0]);
        $data = array_values($data);


        foreach ($data as $key => $value) {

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
