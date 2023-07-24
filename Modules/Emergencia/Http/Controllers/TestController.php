<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Events\GenericEvent;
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
use App\SIGH\Models\Maestra\FuenteFinanciamiento;
use App\SIGH\Models\Maestra\TipoServicio;
use App\SIGH\Models\SIS\SISFuaAtencion;


use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Modules\SISPRO\Models\FuaResumen;
use ZipArchive;

use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request as GuzzleRequest;
use Modules\SISPRO\Http\Resources\ResumenResource;
use Modules\SISPRO\Jobs\EnviarPaqueteFua;
use Modules\SISPRO\Models\FuaAtencion;
use Modules\SISPRO\Models\GeneradorPaquete;
use Modules\SISPRO\Models\GeneradorTrama;
use Modules\SISPRO\Models\Maestra\DiccionarioTrama;
use Modules\SISPRO\Models\Maestra\EstadoEnvio;
use Modules\SISPRO\Models\Maestra\EstadoPaquete;
use Modules\SISPRO\Models\Paquete;

class TestController extends Controller
{

    public function convertirExcelToPdf()
    {
        $excelFile = 'C:\laragon\www\sgh\storage\app\sis\fuas\FUA-6.xlsx';
        $pdfFile  = 'C:\laragon\www\sgh\storage\app\sis\fuas\FUA-6.pdf';

        try {
            // Crear una instancia de Excel
            $excel = new \COM('Excel.Application');

            // Ocultar la interfaz de Excel para que no se muestre durante la conversión
            $excel->Visible = false;

            // Abrir el archivo Excel
            $workbook = $excel->Workbooks->Open(realpath($excelFile));

            // Seleccionar todas las hojas del archivo
            $worksheets = $workbook->Worksheets;
            $worksheets->Select();

            // Guardar el archivo en formato PDF
            $workbook->ExportAsFixedFormat(0, $pdfFile, 0, true, true);

            // Cerrar el archivo Excel sin guardar cambios
            $workbook->Close(false);

            // Cerrar la instancia de Excel
            $excel->Quit();

            // Liberar la memoria
            unset($excel);

            // Muestra un mensaje de éxito
            echo 'El archivo Excel se ha convertido correctamente a PDF.';
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }


        dd('ok');
    }

    public function index(Request $request)
    {

        $fuaAtencion = FuaAtencion::find(6);

        $x = $fuaAtencion->generateExcel();

        dd($x);



        $paquete = Paquete::find(2);
        dd($paquete->enviar());


        $paquetes = Paquete::query()
            ->where('IdEstadoEnvio', EstadoEnvio::DATOS_EXITOSOS)
            ->where(function($q) {
                $q->where('IdEstado', EstadoPaquete::PROCESANDO)
                    ->orWhere('IdEstado', EstadoPaquete::LOCAL);
            })
            ->get();

        dd($paquetes->toArray());

        $resumen = FuaResumen::find(18);
        $data = new ResumenResource($resumen);
        GenericEvent::dispatch('auth', 'paquete-consultado', $data);

        dd('ok');


        dd($resumen->paquete->consulta());

        if($request->action=='decode'){
            $resumen = FuaAtencion::find(20);
            $this->decode();
        }

        if($request->action=='generate'){
            $resumen = FuaResumen::find(20);
            dd('Generado', $resumen->generaZip());
        }

        // if($request->action=='send'){
        //     $paquete = Paquete::firstWhere('IdResumen', $resumen->IdResumen);
        //     $paquete->send();
        // }

        // if($request->action=='consulta'){
        //     $paquete = Paquete::firstWhere('IdResumen', $resumen->IdResumen);
        //     $paquete->consulta();
        // }

        if($request->action=='queue'){
            $paquete = Paquete::with('FuaResumen')->firstWhere('IdResumen', 1);
            // dd($paquete->toArray());
            $x = RegistroPaquete::dispatch($paquete->IdResumen)
                ->onQueue('fua')
                // ->delay(now()->addMinutes(5))
                ;
            dd('paquete en cola', $x);
        }
    }

    public function consultaAtencionesFull()
    {
        // Consultar una atencion de consulta extyerna que tenga recetas de farmacia y estudios
        $atenciones = Atencion::where('IdTipoServicio', TipoServicio::CONSULTA_EXTERNA)
        ->where('idFuenteFinanciamiento', FuenteFinanciamiento::SIS)
        ->whereHas('AtencionDiagnosticos')
        ->has('RecetasFarm.Detalles', '>', 2)
        ->has('RecetasServ.Detalles', '>', 2)
        ->with([
            'AtencionDiagnosticos.Diagnostico',
            'RecetasFarm.Detalles.Item',
            'RecetasServ.Detalles.Item',
        ])
        ->limit(10)
        ->get()
        ;

        dd($atenciones->toArray());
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

    public function decode()
    {
        $atenciones = file_get_contents('C:\fake-sis-zip\0000421020230700002\ATENCION.TXT');
        $atenciones = explode("\n", trim($atenciones));


        $trama = new GeneradorTrama('Atencion');

        foreach ($atenciones as $atencion) {

            $struct = $trama->decode($atencion);

            dd($trama->print());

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
