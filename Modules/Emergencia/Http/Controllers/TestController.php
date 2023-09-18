<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Events\GenericEvent;
use App\Models\TipoFinanciamiento;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\DiagnosticoHis;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Evolucion;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\RecetaDetalleFarm;
use App\SIGH\Models\Common\RecetaDetalleServ;
use App\SIGH\Models\Common\RecetaFarm;
use App\SIGH\Models\Common\RecetaServ;
use App\SIGH\Models\Common\Servicio;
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
use Modules\SISPRO\Models\Fua;
use Modules\SISPRO\Models\FuaAtencion;
use Modules\SISPRO\Models\GeneradorPaquete;
use Modules\SISPRO\Models\GeneradorTrama;
use Modules\SISPRO\Models\Maestra\Cpms;
use Modules\SISPRO\Models\Maestra\Cpt;
use Modules\SISPRO\Models\Maestra\DiccionarioTrama;
use Modules\SISPRO\Models\Maestra\EstadoEnvio;
use Modules\SISPRO\Models\Maestra\EstadoPaquete;
use Modules\SISPRO\Models\Paquete;

use PhpOffice\PhpWord\TemplateProcessor;

class TestController extends Controller
{



    public function index(Request $request)
    {
        // $data = Atencion::where('IdTipoServicio', 1)
        // ->whereHas('RecetasFarm', function($q){
        //     return $q->whereHas('Items', function($q){
        //         return $q->where('TipoProducto', 1); //insumo
        //     });
        // })
        // //que tengas mas de 5 RecetasServ
        // ->whereHas('RecetasServ', function($q){
        //     return $q->whereHas('Items', function($q){
        //         return $q->where('TipoProducto', 0); //medicamento
        //     });
        // })
        // ->limit(10)
        // ->get()
        // ;

        // dd($data->toArray());


        // $this->generateWordDocument($request);
    }

    public function fillPdf()
    {
        // Cargar el PDF base
        $pdf = new PDF();
        $pdf->setSourceFile(public_path('plantilla.pdf')); // Reemplaza 'plantilla.pdf' con tu PDF base
        $tplIdx = $pdf->importPage(1);
        $pdf->AddPage();

        // Agregar un campo de texto rellenable
        $pdf->SetFont('helvetica', '', 12);
        $pdf->SetFillColor(255, 255, 255);
        $pdf->SetXY(50, 50); // Posición del campo de texto
        $pdf->Cell(100, 10, 'Nombre:', 0, 0, 'L', 1); // Etiqueta
        $pdf->TextField('nombre', 80, 8, array('border' => 1), array('v' => 'John Doe')); // Campo de texto

        // Puedes agregar más campos de la misma manera

        // Generar el PDF
        return $pdf->Output('formulario.pdf');
    }

    public function contrasteCatServWithCptCpms()
    {
        $detalles = RecetaDetalleServ::whereHas('Receta.Atencion', function($q){
            return $q->where('IdTipoServicio', TipoServicio::CONSULTA_EXTERNA)
                ->where('IdFuenteFinanciamiento', FuenteFinanciamiento::SIS)
                ;
        })->with('Item')->get();

        $codigos = $detalles->pluck('Item.Codigo')->unique();

        // dd($codigos);

        $servicios = CatalogoServicio::whereIn('Codigo', $codigos)->get();
        $cpts = Cpt::whereIn('Codigo', $codigos)->get();
        $cpms = Cpms::whereIn('Codigo', $codigos)->get();

        echo "<table border='1'>";
        echo "<tr>";
        echo "<th>CODIGO</th>";
        echo "<th>PRODUCTO</th>";
        echo "<th>CPT</th>";
        echo "<th>CPMS</th>";
        echo "</tr>";

        foreach ($servicios as $servicio) {

            $cpm = $cpms->where('Codigo', $servicio->Codigo)->first();
            $cpt = $cpts->where('Codigo', $servicio->Codigo)->first();
            echo "<tr>";
            echo "<td>".$servicio->Codigo."</td>";
            echo "<td>".$servicio->Nombre."</td>";
            echo "<td>".($cpt? $cpt->Descripcion: null)."</td>";
            echo "<td>".($cpm? $cpm->Descripcion: null)."</td>";
            echo "</tr>";
        }

        echo "</table>";
    }

    public function generateWordDocument(Request $request)
    {
        // Carga la plantilla
        $template = new TemplateProcessor('C:/Users/ADMINISTRADOR/Documents/ROMEL/documentos/Hola.docx');

        // Reemplaza las variables en la plantilla
        $template->setValue('cliente', 'Diaz Ramos, Romel');
        $template->setValue('comentario', 'mi comentario');

        // Genera un nombre único para el archivo
        $filename = 'documento_' . time() . '.docx';

        // Guarda el documento generado en la carpeta de almacenamiento público
        $template->saveAs(storage_path('app/public/' . $filename));

        // Devuelve una respuesta para descargar el archivo
        return response()->download(storage_path('app/public/' . $filename))->deleteFileAfterSend(true);
    }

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

    public function reconstruirIdRecetaServEmergencia()
    {
        $recetas = RecetaServ::whereNotNull('IdEvolucion')
        ->has('Evolucion')
        ->get()
        ;

        foreach($recetas as $receta)
        {
            $receta->idServicioReceta = $receta->Evolucion->IdServicio;
            // $receta->save();
            // dd($receta->idServicioReceta, $receta->Evolucion->IdServicio);
        }

        dd('oki');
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
