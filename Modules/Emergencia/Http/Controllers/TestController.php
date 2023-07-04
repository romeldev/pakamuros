<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Models\TipoFinanciamiento;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\DiagnosticoHis;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use App\SIGH\Models\ConsultaExterna\ProgramacionMedica;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use App\SIGH\Models\Facturacion\CatalogoServicioHosp;
use App\SIGH\Models\Facturacion\OrdenServicio;
use App\SIGH\Models\Facturacion\OrdenServicioPago;
use App\SIGH\Models\Facturacion\ServicioDespacho;
use App\SIGH\Models\Facturacion\ServicioFinanciamiento;
use App\SIGH\Models\Facturacion\ServicioPago;
use App\SIGH\Models\Maestra\EstadoCuenta;

use App\SIGH\Models\Maestra\TipoServicio;
use App\SIGH\Models\SIS\SISFuaAtencion;


use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Modules\SIS\Models\FuaAtencion;
use Modules\SISPRO\Models\FuaResumen;
use ZipArchive;

use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request as GuzzleRequest;

class TestController extends Controller
{


    public function index()
    {
        $this->decode();
    }

    public function registrarFua(Request $request)
    {


        // Crear una instancia del cliente Guzzle
        $client = new Client();

        // URL del servicio SOAP
        $url = 'http://pruebaws01.sis.gob.pe/cxf/esb/negocio/registroFuaBatch/v2/';

        // Construir el cuerpo de la petición SOAP con el archivo adjunto
        $body = '
            <soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:v2="http://sis.gob.pe/esb/negocio/registroFuaBatch/v2/">
                <soapenv:Header>
                    <v2:requestHeader>
                        <v2:canal>OpenClinic</v2:canal>
                        <v2:usuario>HGJAEN</v2:usuario>
                        <v2:autorizacion>123456</v2:autorizacion>
                    </v2:requestHeader>
                </soapenv:Header>
                <soapenv:Body>
                    <v2:registrarFuaRequest>
                        <v2:nombreZip>0000421020230700001.zip</v2:nombreZip>
                        <v2:dataZip>cid:0000421020230700001.zip</v2:dataZip>
                    </v2:registrarFuaRequest>
                </soapenv:Body>
            </soapenv:Envelope>
        ';

        // Adjuntar el archivo al cuerpo de la petición
        $fileContents = file_get_contents('C:\fake-sis-zip\0000421020230700002\0000421020230700002.zip');

        $body = str_replace('cid:0000421020230700001.zip', base64_encode($fileContents), $body);

        // dd($body);

        // Configurar la petición HTTP con el cuerpo y las cabeceras adecuadas
        $request = new GuzzleRequest('POST', $url, [
            'Content-Type' => 'text/xml; charset=UTF8',
        ], $body);

        // Enviar la petición y obtener la respuesta
        $response = $client->send($request);

        // Obtener el cuerpo de la respuesta
        $responseBody = $response->getBody()->getContents();


        dd($responseBody);
    }

    public function createZipWithPassword2()
    {
        // Nombre del archivo zip
        $zipFilename = 'archivos.zip';

        $zipFilename = storage_path('app\\fua\\' . $zipFilename);


        // Contenido de los archivos
        $fileContents = [
            'ATENCION.TXT' => 'Contenido del archivo ATENCION.TXT',
            'ATENCIONDIA.TXT' => 'Contenido del archivo ATENCIONDIA.TXT',
            'ATENCIONINS.TXT' => 'Contenido del archivo ATENCIONINS.TXT',
            'ATENCIONMED.TXT' => 'Contenido del archivo ATENCIONMED.TXT',
            'ATENCIONPRO.TXT' => 'Contenido del archivo ATENCIONPRO.TXT',
            'ATENCIONRN.TXT' => 'Contenido del archivo ATENCIONRN.TXT',
            'ATENCIONSER.TXT' => 'Contenido del archivo ATENCIONSER.TXT',
            'ATENCIONSMI.TXT' => 'Contenido del archivo ATENCIONSMI.TXT',
            'RESUMEN.TXT' => 'Contenido del archivo RESUMEN.TXT',
        ];

        // Crea una nueva instancia de ZipStream
        $zip = new ZipStream($zipFilename);

        // Establece la contraseña para el archivo zip
        $zip->setPassword('123456');

        // Agrega los archivos al zip
        foreach ($fileContents as $filename => $content) {
            $zip->addFile($filename, $content);
        }

        // Finaliza la creación del archivo zip
        $zip->finish();
    }

    public function createZipWithPassword()
    {
        // Nombre del archivo zip
        $zipFilename = 'archivos.zip';

        // Contenido de los archivos
        $fileContents = [
            'ATENCION.TXT' => 'Contenido del archivo ATENCION.TXT',
            'ATENCIONDIA.TXT' => 'Contenido del archivo ATENCIONDIA.TXT',
            'ATENCIONINS.TXT' => 'Contenido del archivo ATENCIONINS.TXT',
            'ATENCIONMED.TXT' => 'Contenido del archivo ATENCIONMED.TXT',
            'ATENCIONPRO.TXT' => 'Contenido del archivo ATENCIONPRO.TXT',
            'ATENCIONRN.TXT' => 'Contenido del archivo ATENCIONRN.TXT',
            'ATENCIONSER.TXT' => 'Contenido del archivo ATENCIONSER.TXT',
            'ATENCIONSMI.TXT' => 'Contenido del archivo ATENCIONSMI.TXT',
            'RESUMEN.TXT' => 'Contenido del archivo RESUMEN.TXT',
        ];

        // Ruta completa al archivo zip
        $pathToZip = public_path($zipFilename);

        // $pathToZip = storage_path('app\\fua\\' . $zipFilename);


        // Crea una nueva instancia de ZipArchive
        $zip = new ZipArchive();

        // Abre el archivo zip en modo creación
        if ($zip->open($pathToZip, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            // Establece la contraseña para el archivo zip
            $zip->setPassword('123456');

            // Agrega los archivos al zip
            foreach ($fileContents as $filename => $content) {
                $zip->addFromString($filename, $content);
            }

            // Cierra el archivo zip
            $zip->close();

            // Descarga el archivo zip
            return response()->download($pathToZip)->deleteFileAfterSend();
        } else {
            // Si no se pudo abrir el archivo zip, devuelve un mensaje de error
            return 'No se pudo crear el archivo zip.';
        }
    }

    public function decode()
    {
        $atenciones = file_get_contents('C:\fake-sis-zip\0000421020230700002\ATENCION.TXT');
        $atenciones = explode("\n", trim($atenciones));

        foreach ($atenciones as $atencion) {
            $parts = explode('|', $atencion);
            dd($parts);
        }
    }

    public function generarTramas()
    {

        $fuaAtencion = FuaAtencion::with([
            'FuaAtencionDiagnosticos',
            'FuaAtencionMedicamentos',
        ])->find(17);

        $tramaAtencion = $fuaAtencion->trama;

        $tramaDiagnosticos = [];
        $tramaMedicamentos = [];
        $tramaProcedimientos = [];

        foreach ($fuaAtencion->FuaAtencionDiagnosticos as $fuaAtencionDiagnostico) {
            $tramaDiagnosticos[] = $fuaAtencionDiagnostico->trama;
        }

        foreach ($fuaAtencion->FuaAtencionMedicamentos as $fuaAtencionMedicamento) {
            $tramaMedicamentos[] = $fuaAtencionMedicamento->trama;
        }

        foreach ($fuaAtencion->FuaAtencionInsumos as $fuaAtencionInsumo) {
            $tramaInsumos[] = $fuaAtencionInsumo->trama;
        }

        foreach ($fuaAtencion->FuaAtencionProcedimientos as $fuaAtencionProcedimiento) {
            $tramaProcedimientos[] = $fuaAtencionProcedimiento->trama;
        }

        dd(compact('tramaDiagnosticos', 'tramaMedicamentos', 'tramaInsumos', 'tramaProcedimientos'));
    }

    public function mostrarExcel()
    {
        $rutaArchivo = "C:\Users\ADMINISTRADOR\Documents\ROMEL\DiasSemana.xlsx";
        // Verificar si el archivo existe
        if (!file_exists($rutaArchivo)) {
            abort(404);
        }

        // Obtener el nombre del archivo
        $nombreArchivo = basename($rutaArchivo);

        // Obtener el tipo MIME del archivo
        $tipoMime = mime_content_type($rutaArchivo);

        // Devolver el archivo como respuesta HTTP al navegador
        return response()->file($rutaArchivo, [
            'Content-Type' => $tipoMime,
            'Content-Disposition' => 'inline; filename="' . $nombreArchivo . '"'
        ]);
    }

    public function indexFuaExcel(Request $request)
    {

        $atencion = Atencion::where('IdAtencion', 449294)
            ->with([
                'AtencionDiagnosticos.Diagnostico',
                'AtencionDiagnosticos.SubclasificacionDx',
                'DatosAdicionales.SisFiliacion',
                'DatosAdicionales.EstablecimientoOrigen',
                'FuaAtencion',
                'Origen',
                'FuaAtencionPros.Producto',
                'FuaAtencionInss.Producto',
                'fuaAtencionDias.Diagnostico',
            ])

            ->first();

        // dd($atencion->AtencionDiagnosticos->toArray());

        $fuaAtencion = $atencion->FuaAtencion;
        $establecimientoOrigen = $atencion->DatosAdicionales->EstablecimientoOrigen;

        $esRefencia = $atencion->Origen->Codigo == 'R';

        // dd($fuaAtencion->Etnia->toArray());
        // dd($fuaAtencion->toArray());

        $spreadsheet = IOFactory::load('C:/laragon/www/FormatoPrueba.xlsx');

        $hoja1 = $spreadsheet->getSheet(0);

        $hoja1->setCellValue('NroCuenta', $atencion->IdCuenta);

        $hoja1->setCellValue('FuaDisa', $fuaAtencion->FuaDisa);
        $hoja1->setCellValue('FuaLote', $fuaAtencion->FuaLote);
        $hoja1->setCellValue('FuaNumero', $fuaAtencion->FuaNumero);

        $hoja1->setCellValue('LugarAtencionIntramural', 'X');
        $hoja1->setCellValue('LugarAtencionExtramural', null);

        $hoja1->setCellValue('AtencionAmbulatoria', $atencion->IdTipoServicio == TipoServicio::CONSULTA_EXTERNA && !$esRefencia ? 'X' : null);
        $hoja1->setCellValue('AtencionReferencia', $esRefencia ? 'X' : null);
        $hoja1->setCellValue('AtencionEmergencia', $atencion->IdTipoServicio == TipoServicio::EMERGENCIA && !$esRefencia ? 'X' : null);

        if ($esRefencia) {
            $hoja1->setCellValue('ReferenciaOrigenCodigo', $fuaAtencion->FuaReferidoOrigenCodigoRenaes);
            $hoja1->setCellValue('ReferenciaOrigenNombre', $establecimientoOrigen->Nombre);
            $hoja1->setCellValue('ReferenciaOrigenNumero', $fuaAtencion->FuaReferidoOrigenNreferencia);
        }

        $hoja1->setCellValue('LugarAtencionIntramural', 'X');


        $hoja1->setCellValue('TipoDocumento', $fuaAtencion->DocIdentidad->Descripcion);
        $hoja1->setCellValue('NroDocumento', $fuaAtencion->DocumentoNumero);

        $hoja1->setCellValue('FiliacionDisa', $fuaAtencion->AfiliacionDisa);
        $hoja1->setCellValue('FiliacionFormato', $fuaAtencion->AfiliacionTipoFormato);
        $hoja1->setCellValue('FiliacionNumero', $fuaAtencion->AfiliacionNroFormato);

        $hoja1->setCellValue('APaterno', $fuaAtencion->Apaterno);
        $hoja1->setCellValue('AMaterno', $fuaAtencion->Amaterno);
        $hoja1->setCellValue('PNombre', $fuaAtencion->Pnombre);
        $hoja1->setCellValue('ONombres', $fuaAtencion->Onombre);

        $hoja1->setCellValue('SexoF', $fuaAtencion->Genero == 0 ? 'X' : null);
        $hoja1->setCellValue('SexoM', $fuaAtencion->Genero == 1 ? 'X' : null);

        $hoja1->setCellValue('FPartoDia', $fuaAtencion->FechaParto ? $fuaAtencion->FechaParto->format('d') : null);
        $hoja1->setCellValue('FPartoMes', $fuaAtencion->FechaParto ? $fuaAtencion->FechaParto->format('m') : null);
        $hoja1->setCellValue('FPartoAnio', $fuaAtencion->FechaParto ? $fuaAtencion->FechaParto->format('Y') : null);

        $hoja1->setCellValue('FNacDia', $fuaAtencion->FechaNacimiento->format('d'));
        $hoja1->setCellValue('FNacMes', $fuaAtencion->FechaNacimiento->format('m'));
        $hoja1->setCellValue('FNacAnio', $fuaAtencion->FechaNacimiento->format('Y'));

        $hoja1->setCellValue('NroHistoria', $fuaAtencion->FuaNrohistoria);
        $hoja1->setCellValue('Etnia', trim($fuaAtencion->Etnia->etnias));

        $hoja1->setCellValue('FAteDia', $fuaAtencion->FechaAtencion->format('d'));
        $hoja1->setCellValue('FAteMes', $fuaAtencion->FechaAtencion->format('m'));
        $hoja1->setCellValue('FAteAnio', $fuaAtencion->FechaAtencion->format('Y'));
        $hoja1->setCellValue('FAteHora', $fuaAtencion->FuaAtencionHora);


        $hoja1->setCellValue('CodPres', $fuaAtencion->FuaCodigoPrestacion);

        $hoja1->setCellValue('MedicoDni', $fuaAtencion->FuaMedicoDNI);
        $hoja1->setCellValue('MedicoNombre', $fuaAtencion->FuaMedico);
        $hoja1->setCellValue('MedicoColegiatura', $fuaAtencion->medicoAtiende->Colegiatura);
        $hoja1->setCellValue('PersonaAtiende', $fuaAtencion->FuaPersonalQatiende);


        $diagnosticos = $atencion->fuaAtencionDias;
        $this->agregarDiagnosticos($diagnosticos, $hoja1);

        $hoja2 = $spreadsheet->getSheet(1);
        $procedimientos = $atencion->FuaAtencionPros;
        $insumos = $atencion->FuaAtencionInss;

        $this->agreagarInsumos($insumos, $hoja2);
        $this->agreagarProcedimientos($procedimientos, $hoja2);


        // Guardar cambios en el archivo
        $writer = new Xlsx($spreadsheet);
        $writer->save(__DIR__ . '\\MiFua.xlsx');
        dd('ok');
    }

    public function agregarDiagnosticos($items, $hoja)
    {
        // Obtener la celda "InicioDx"
        $inicioDx = $hoja->getCell('InicioDx');

        // Obtener el número de fila y columna de la celda "InicioDx"
        $inicioFila = $inicioDx->getRow();
        $inicioColumna = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($inicioDx->getColumn());

        // Iterar a través de los diagnósticos y agregar cada uno en una nueva fila debajo de la celda "InicioDx"
        $fila = $inicioFila + 2;

        foreach ($items as $key => $dx) {

            $hoja->setCellValue('B' . $fila, $key + 1);
            $hoja->setCellValue('D' . $fila, $dx->Diagnostico->Descripcion);

            if ($dx->DxTipoIE == 'I') {
                $hoja->setCellValue('AM' . $fila, $dx->DxTipoDPR == 'P' ? 'X' : null);
                $hoja->setCellValue('AO' . $fila, $dx->DxTipoDPR == 'D' ? 'X' : null);
                $hoja->setCellValue('AQ' . $fila, $dx->DxTipoDPR == 'R' ? 'X' : null);
                $hoja->setCellValue('AS' . $fila, $dx->DxCodigo);
            }

            if ($dx->DxTipoIE == 'E') {
                $hoja->setCellValue('AV' . $fila, $dx->DxTipoDPR == 'D' ? 'X' : null);
                $hoja->setCellValue('AX' . $fila, $dx->DxTipoDPR == 'R' ? 'X' : null);
                $hoja->setCellValue('AZ' . $fila, $dx->DxCodigo);
            }

            // $hoja1->fromArray($datos, null, \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($inicioColumna) . $fila);
            $fila++;
        }
    }

    public function agreagarInsumos($items, $hoja)
    {
        $nroFilas = (int) ceil($items->count() / 2);

        $fila = $hoja->getCell('IndexIns')->getRow() + 1;

        for ($i = 0; $i < $nroFilas - 1; $i++) {
            $hoja->insertNewRowBefore($fila);

            $hoja->mergeCells("B$fila:D$fila");
            $hoja->mergeCells("E$fila:U$fila");
            $hoja->mergeCells("V$fila:W$fila");
            $hoja->mergeCells("X$fila:Y$fila");
            $hoja->mergeCells("Z$fila:AA$fila");

            $hoja->mergeCells("AB$fila:AD$fila");
            $hoja->mergeCells("AE$fila:AU$fila");
            $hoja->mergeCells("AV$fila:AW$fila");
            $hoja->mergeCells("AX$fila:AY$fila");
            $hoja->mergeCells("AZ$fila:BA$fila");
        }

        $index = 0;
        $col = 1; //1 o 2

        foreach ($items as $item) {
            if ($col == 1) {
                $hoja->setCellValue('B' . ($fila + $index), $item->Codigo);
                $hoja->setCellValue('E' . ($fila + $index), $item->Producto->Nombre);
                $hoja->setCellValue('V' . ($fila + $index), $item->CantidadPrescrita);
                $hoja->setCellValue('X' . ($fila + $index), $item->CantidadEntregada);
                $hoja->setCellValue('Z' . ($fila + $index), $item->DxNumero);
            }
            if ($col == 2) {
                $hoja->setCellValue('AB' . ($fila + $index), $item->Codigo);
                $hoja->setCellValue('AE' . ($fila + $index), $item->Producto->Nombre);
                $hoja->setCellValue('AV' . ($fila + $index), $item->CantidadPrescrita);
                $hoja->setCellValue('AX' . ($fila + $index), $item->CantidadEntregada);
                $hoja->setCellValue('AZ' . ($fila + $index), $item->DxNumero);
            }

            $index++;
            if ($index == $nroFilas) {
                $index = 0;
                $col = 2;
            }
        }
    }

    public function agreagarProcedimientos($procedimientos, $hoja)
    {
        $nroFilas = (int) ceil($procedimientos->count() / 2);

        $fila = $hoja->getCell('IndexProc')->getRow() + 1;

        for ($i = 0; $i < $nroFilas - 1; $i++) {
            $hoja->insertNewRowBefore($fila);

            $hoja->mergeCells("B$fila:D$fila");
            $hoja->mergeCells("E$fila:S$fila");
            $hoja->mergeCells("T$fila:U$fila");
            $hoja->mergeCells("V$fila:W$fila");
            $hoja->mergeCells("X$fila:Y$fila");
            $hoja->mergeCells("Z$fila:AA$fila");

            $hoja->mergeCells("AB$fila:AD$fila");
            $hoja->mergeCells("AE$fila:AS$fila");
            $hoja->mergeCells("AT$fila:AU$fila");
            $hoja->mergeCells("AV$fila:AW$fila");
            $hoja->mergeCells("AX$fila:AY$fila");
            $hoja->mergeCells("AZ$fila:BA$fila");
        }

        $index = 0;
        $col = 1; //1 o 2
        foreach ($procedimientos as $item) {
            if ($col == 1) {
                $hoja->setCellValue('B' . ($fila + $index), $item->Codigo);
                $hoja->setCellValue('E' . ($fila + $index), $item->Producto->Nombre);
                $hoja->setCellValue('T' . ($fila + $index), $item->CantidadPrescrita);
                $hoja->setCellValue('X' . ($fila + $index), $item->DxNumero);
            }
            if ($col == 2) {
                $hoja->setCellValue('AB' . ($fila + $index), $item->Codigo);
                $hoja->setCellValue('AE' . ($fila + $index), $item->Producto->Nombre);
                $hoja->setCellValue('AT' . ($fila + $index), $item->CantidadPrescrita);
                $hoja->setCellValue('AX' . ($fila + $index), $item->DxNumero);
            }

            $index++;
            if ($index == $nroFilas) {
                $index = 0;
                $col = 2;
            }
        }
    }

    public function llenarTemplate()
    {
        $spreadsheet = IOFactory::load('C:/laragon/www/FormatoPrueba.xlsx');

        $dignosticos = [
            [
                'Id' => 1,
                'Codigo' => 'A00',
                'Descripcion' => 'Cólera',
            ],
            [
                'Id' => 2,
                'Codigo' => 'A01',
                'Descripcion' => 'Fiebre tifoidea y paratifoidea',
            ],
        ];

        $hoja1 = $spreadsheet->getSheet(0);

        $hoja1->setCellValue('PersonaAtiende', 'Juan');

        $hoja1->setCellValue('InicioDx', "escribir los diagnosticos a partir de esta posicion");

        $writer = new Xlsx($spreadsheet);
        $writer->save(__DIR__ . '\\MiFua.xlsx');
    }


    public function esCampoTitulo($text)
    {
        $num = str_replace('.', '', explode(' ', $text)[0]);
        return is_numeric($num);
    }


    public function crearOrdenServicio($IdCuenta, $IdProducto, $IdServicioPaciente)
    {
        $atencion = Atencion::firstWhere('IdCuentaAtencion', $IdCuenta);

        $tipoFinanciamiento = TipoFinanciamiento::find($atencion->IdTipoFinanciamiento);

        $servicio = CatalogoServicio::find($IdProducto);

        $servicioHos = CatalogoServicioHosp::where([
            'IdProducto' => $IdProducto,
            // 'IdTipoFinanciamiento' => $atencion->IdTipoFinanciamiento,
        ])->first();

        if ($servicioHos->PrecioUnitario == 0 && $servicioHos->SeUsaSinPrecio == false) {
            $codigoNombre = $servicio->Codigo . " " . $servicio->Nombre;
            $errorMessage = "Tiene problemas con el ID SERVICIO: " . $codigoNombre . " para el PRODUCTO/PLAN: " . $this->IdTipoFinanciamiento . " ...consulte al ADMINISTRADOR DEL SISTEMA....";
            throw new \Exception($errorMessage);
        }

        $precioUnitario = $servicioHos->PrecioUnitario;

        $ordenServicio = OrdenServicio::create([
            'IdCuentaAtencion' => $atencion->IdCuenta,
            'IdPuntoCarga' => 10,
            'FechaCreacion' => now(),

            'IdServicioPaciente' => $IdServicioPaciente,
            'IdEstadoFacturacion' => 1, //Atendido
            'IdPaciente' => $atencion->IdPaciente,
            'idTipoFinanciamiento' => $atencion->IdTipoFinanciamiento,
            'idFuenteFinanciamiento' => $atencion->idFuenteFinanciamiento,
            'IdUsuario' => auth()->id(),
            'FechaDespacho' => now(),
            'IdUsuarioDespacho' => auth()->id(),
            'FechaHoraRealizaCpt' => now(),
        ]);
        // dd('ordenServicio', $ordenServicio->toArray());

        $servicioDespacho = ServicioDespacho::create([
            'idOrden' => $ordenServicio->IdOrden,
            'IdProducto' => $servicio->IdProducto,
            'Cantidad' => 1,
            'Precio' => $precioUnitario,
            'Total' => $precioUnitario,
            'idReceta' => 0,
            'labConfHIS' => '',
            'GrupoHIS' => 0,
            'SubGrupoHIS' => 0,
        ]);
        // dd('servicioDespacho', $servicioDespacho->toArray());

        // dd([
        //     'atencion' => $atencion->toArray(),
        //     'tipoFinanciamiento' => $tipoFinanciamiento->toArray(),
        //     'servicio' => $servicio->toArray(),
        //     'servicioHos' => $servicioHos->toArray(),
        //     'precioUnitario' => $precioUnitario,
        // ]);


        if ($tipoFinanciamiento->GeneraPago != 1) {

            $ordenServicioPago = OrdenServicioPago::create([
                'idOrden' => $ordenServicio->IdOrden,
                'FechaCreacion' => now(),
                'IdEstadoFacturacion' => 1,   //'Registrado
                'IdUsuario' => auth()->id(),
                'ImporteExonerado' => 0,
            ]);
            // dd('ordenServicioPago', $ordenServicioPago->toArray());

            // '***********Contado ***********
            $servicioPago = ServicioPago::create([
                'idOrdenPago' => $ordenServicioPago->idOrdenPago,
                'idProducto' => $servicio->IdProducto,
                'Cantidad' => 1,
                'Precio' => $precioUnitario,
                'Total' => $precioUnitario,
            ]);

            // dd('servicioPago', $servicioPago->toArray());

        } else {
            $servicioFinanciamiento = ServicioFinanciamiento::create([
                'idOrden' => $ordenServicio->IdOrden,
                'idProducto' => $servicio->IdProducto,
                'idFuenteFinanciamiento' => $atencion->idFuenteFinanciamiento,
                'IdTipoFinanciamiento' => $atencion->IdTipoFinanciamiento,
                'CantidadFinanciada' => 1,
                'FechaAutoriza' => now(),
                'IdUsuarioAutoriza' => auth()->id(),
                'PrecioFinanciado' => $precioUnitario,
                'TotalFinanciado' => $precioUnitario,
                'idEstadoFacturacion' => 1,
            ]);
            // dd('servicioFinanciamiento', $servicioFinanciamiento->toArray());
        }

        dd($servicio->toArray());

        $servicioHos = CatalogoServicioHosp::first();


        dd('crear orden servicio');
    }


    public function programacionCE(Request $request)
    {

        $programacion = ProgramacionMedica::with([
            'Medico.Empleado',
            'Especialidad',
        ])->whereDate('Fecha', '2023-02-02')->get();

        $medicos = $programacion->unique('Medico.IdMedico')->pluck('Medico')->sortBy('IdMedico')->values();

        $especialidades = $programacion->unique('Especialidad.IdEspecialidad')->pluck('Especialidad')->sortBy('IdEspecialidad')->values();

        foreach ($especialidades as $especialidad) {

            $medicos = $programacion->where('IdEspecialidad', $especialidad->IdEspecialidad);

            dd($medicos);

            $especialidad->medicos = $medicos;

            $especialidad->programaciones = $programacion->where('IdEspecialidad', $especialidad->IdEspecialidad);
        }


        return view('enfermeria::test', compact('especialidades'));
    }

    public function devFua(Request $request)
    {
        $fuaAtencion = SISFuaAtencion::with([
            'atencion',
            'fuaAtencionDIA',
            'fuaAtencionINS',
            'fuaAtencionMED',
            'FuaAtencionPRO',
            'fuaAtencionSMI',
        ])
            ->find('410388') // de emergencia cono todos datos fua
            // ->find('366029')
        ;

        dd($fuaAtencion->toArray());
    }

    public function buscarCuentasEmergSinAltaYVariasEstancias()
    {
        $atenciones = Atencion::where('IdTipoServicio', TipoServicio::CONSULTORIOS_EMERGENCIA)
            ->whereHas('Cuenta', function ($q) {
                $q->where('IdEstado', EstadoCuenta::ABIERTO);
            })
            ->with('Estancias')
            ->get()
            ->filter(function ($atencion) {
                return $atencion->Estancias->count() > 1;
            });

        dd($atenciones->toArray());
    }

    public function corregirDiagnosticosSegunHis()
    {
        $diagnosticoHis = DiagnosticoHis::limit(14000)->get();

        $match = 0;

        foreach ($diagnosticoHis as $diagnosticoHis) {
            $diagnostico = Diagnostico::where('CodigoCIE10', $diagnosticoHis->Codigo)->first();
            if ($diagnostico) {
                $match++;

                $datosOriginales = $diagnostico->CorreccionHis['original'] ?? [
                    'EdadMinDias' => $diagnostico->EdadMinDias,
                    'EdadMaxDias' => $diagnostico->EdadMaxDias,
                    'IdTipoSexo' => $diagnostico->IdTipoSexo,
                ];

                $correcion = [
                    'original' => $datosOriginales,
                    'his' => [
                        'EdadMinDias' => $diagnosticoHis->EdadMinDias,
                        'EdadMaxDias' => $diagnosticoHis->EdadMaxDias,
                        'IdTipoSexo' => $diagnosticoHis->IdTipoSexo,
                    ]
                ];

                $diagnostico->EdadMinDias = $diagnosticoHis->EdadMinDias;
                $diagnostico->EdadMaxDias = $diagnosticoHis->EdadMaxDias;
                $diagnostico->IdTipoSexo = $diagnosticoHis->IdTipoSexo;
                $diagnostico->CorreccionHis = $correcion;
                $diagnostico->save();
                // dd('diagnosticosCorregidos', $diagnostico->toArray());
            }
        }

        //12:29

        dd([
            'match' => $match
        ]);
    }

    public function revertirAlta()
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $atencion = Atencion::firstWhere('IdCuentaAtencion', 400060);
            $x = $atencion->revertirAlta("Prueba desde web", auth()->id());
            dd('reversion exitosa', $x);
            DB::connection('sigh')->commit();
            dd('reversion exitosa', $x);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
