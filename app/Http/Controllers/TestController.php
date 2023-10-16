<?php
namespace App\Http\Controllers;

use App\Core\ImageTool;
use App\Core\MediaTool;
use App\Events\GenericEvent;
use App\Models\TipoFinanciamiento;
use App\Services\JReport;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\DiagnosticoHis;
use App\SIGH\Models\Common\Empleado;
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
use App\SIGH\Models\ConsultaExterna\TriajeCe;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use App\SIGH\Models\Facturacion\CatalogoServicioHosp;
use App\SIGH\Models\Facturacion\OrdenServicio;
use App\SIGH\Models\Facturacion\OrdenServicioPago;
use App\SIGH\Models\Facturacion\PuntoCarga;
use App\SIGH\Models\Facturacion\ServicioDespacho;
use App\SIGH\Models\Facturacion\ServicioFinanciamiento;
use App\SIGH\Models\Facturacion\ServicioPago;
use App\SIGH\Models\Laboratorio\ResultadoItem;
use App\SIGH\Models\Maestra\ClasificacionDx;
use App\SIGH\Models\Maestra\Especialidad;
use App\SIGH\Models\Maestra\EstadoCuenta;
use App\SIGH\Models\Maestra\FuenteFinanciamiento;
use App\SIGH\Models\Maestra\TipoServicio;
use App\SIGH\Models\SIS\SISFuaAtencion;


use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use App\SIGH\Models\Maestra\Etnia;
use App\System;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Modules\Common\Models\Identidad;
use Modules\Common\Models\Rol;
use Modules\SIS\Models\FuaAtencion;
use Modules\SISPRO\Models\Generador;
use setasign\Fpdi\Tcpdf\Fpdi;
use TCPDF;

class TestController extends Controller
{


    public function index(Request $request){

        $IdServicio = 160;
        $IdMedico = 140; // Empleado: 1963

        $atenciones = Atencion::where('IdServicioIngreso', $IdServicio)
            ->where('IdMedicoIngreso', $IdMedico)
            ->whereDate('FechaIngreso', '19-09-2023')
            ->with([
                'Paciente.DistritoProcedencia.Provincia.Departamento',
            ])
            ->get();

        // dd($atenciones->toArray());

        return view('consultaexterna::reports.his.index', compact('atenciones'));
    }

    public function index3(Request $request){

        $IdServicio = 160;
        $IdMedico = 140; // Empleado: 1963

        $atenciones = Atencion::where('IdServicioIngreso', $IdServicio)
            ->where('IdMedicoIngreso', $IdMedico)
            ->whereDate('FechaIngreso', '19-09-2023')
            ->with([
                'Paciente.DistritoProcedencia.Provincia.Departamento',
            ])
            ->get();

        // dd($atenciones->toArray());

        return view('consultaexterna::reports.his.index', compact('atenciones'));
    }

    public function testRecetaJasper(Request $request)
    {

        $receta = RecetaFarm::with([
            'Detalles.Item',
            'Detalles.Diagnostico',
        ])->find(86859);



        $input = "C:\Users\ADMINISTRADOR\Documents\ROMEL\IReport\RecetaFarm.jasper";

        $params = [
            'IdReceta' => $receta->idReceta,
            'ApellidosNombres' => $receta->Atencion->Paciente->ApellidosNombres,
            'FechaNacimiento' => $receta->Atencion->Paciente->FechaNacimiento->format('d/m/Y'),
            'DocIdentidad' => $receta->Atencion->Paciente->DocIdentidad->Descripcion,
            'NroDocumento' => $receta->Atencion->Paciente->NroDocumento,
            'NroHistoria' => $receta->Atencion->Paciente->NroHistoria,
            'Cuenta' => $receta->Atencion->IdCuenta,
            'Financiamiento' => $receta->Atencion->TipoFinanciamiento->Descripcion,
            'TipoAtencion' => $receta->Atencion->TipoServicio->Descripcion,
            'Consultorio' => $receta->Atencion->ServicioIngreso->Nombre,
            'SisFiliacion' => $receta->Atencion->DatosAdicionales->SisFiliacion->CodigoAsegurado,
            'NroFua' => "",


            // 'LOGO_HOSPITAL' => public_path('img/pig.png'),
        ];

        // dd($params);

        $options = [
            'format' => ['pdf'],
            'locale' => 'en',
            'params' => $params,
            'db_connection' => JReport::conn('sigh'),
        ];

        // dd($options);

        $report = new JReport();
        $report->setInput($input);
        $report->setOptions($options);
        $file = $report->make();
        return JReport::response($file.'.pdf', 'Receta', true);
    }

    public function getMedicoConPasswordUser()
    {
        $medicos = Medico::limit(10)->get();

        foreach($medicos as $medico) {
            $usuario = $medico->Empleado->Usuario;
            $password = $medico->Empleado->password;

            //comparar si passwordDemo hace patch con el password(hash)
            if (Hash::check($usuario, $password)) {
                dd($usuario);
                break;
            }
        }
    }





    public function images()
    {
        $file = 'C:\\Users\\ADMINISTRADOR\\Downloads\\DEMO\\PDF_EXAMPLE.pdf';
        // $file = 'C:\\Users\\ADMINISTRADOR\\Downloads\\DEMO\\TICKET.pdf';
        $images = MediaTool::pdfToImage($file, [150, 150]);

        $watermarkB64 = MediaTool::makeWatermark("ROMEL HAMMERLIN DIAZ RAMOS", 14, 0.2);
        // die("<img src='data:image/png;base64,$watermarkB64'>");

        $markedImages = [];

        foreach($images as $image) $markedImages[] = MediaTool::putWatermark($image, $watermarkB64);

        return $pdf = MediaTool::imageToPdf3($markedImages);
        die("<iframe src='data:application/pdf;base64, $pdf' width='100%' height='500px'></iframe>");

        foreach($markedImages as $markedImage)
        {
            // dd($markedImage);
            echo "<img src='data:image/png;base64,$markedImage'> <hr>";
        }


        // return view('images-pdf', compact('images', 'markedImages'));


    }

    public function demoImage64()
    {
        return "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";
    }

    public function watermark()
    {
        // Source file and watermark config
        $file = 'C:\\Users\\ADMINISTRADOR\\Downloads\\HojaTerapia.pdf';
        $text =  strtoupper('Romel Hammerlin Diaz Ramos');
        // parse to upper


        // Text font settings
        $name = uniqid();
        $font_size = 18;
        $opacity = 100;
        $ts = explode("\n", $text);
        $width = 0;
        foreach($ts as $k=>$string){
            $width = max($width, strlen($string));
        }
        $width  = imagefontwidth($font_size)*$width;
        $height = imagefontheight($font_size)*count($ts);
        $el = imagefontheight($font_size);
        $em = imagefontwidth($font_size);
        $img = imagecreatetruecolor($width, $height);

        // Background color
        $bg = imagecolorallocate($img, 255, 255, 255);
        imagefilledrectangle($img, 0, 0, $width, $height, $bg);

        // Font color settings
        $color = imagecolorallocate($img, 156, 0, 40);
        foreach($ts as $k=>$string){
            $len = strlen($string);
            $ypos = 0;
            for($i=0;$i<$len;$i++){
                $xpos = $i * $em;
                $ypos = $k * $el;
                imagechar($img, $font_size, $xpos, $ypos, $string, $color);
                $string = substr($string, 1);
            }
        }
        imagecolortransparent($img, $bg);
        $blank = imagecreatetruecolor($width, $height);
        $tbg = imagecolorallocate($blank, 255, 255, 255);
        imagefilledrectangle($blank, 0, 0, $width, $height, $tbg);
        imagecolortransparent($blank, $tbg);
        $op = !empty($opacity)?$opacity:100;
        if ( ($op < 0) OR ($op >100) ){
            $op = 100;
        }


        $imagePath = storage_path("app/watermark/{$name}.png");

        // Create watermark image
        imagecopymerge($blank, $img, 0, 0, 0, 0, $width, $height, $op);
        imagepng($blank, $imagePath);
        // dd($imagePath);

        // Set source PDF file
        $pdf = new Fpdi();
        // if(file_exists("./".$file)){
        if(file_exists($file)){
            $pagecount = $pdf->setSourceFile($file);
        }else{
            die('Source PDF not found!');
        }

        // Add watermark to PDF pages
        for($i=1;$i<=$pagecount;$i++){
            $tpl = $pdf->importPage($i);
            $size = $pdf->getTemplateSize($tpl);
            $pdf->addPage();
            $pdf->useTemplate($tpl, 1, 1, $size['width'], $size['height'], TRUE);

            //Put the watermark
            $xxx_final = ($size['width']-120);
            $yyy_final = ($size['height']-220);
            $pdf->Image($imagePath, $xxx_final, $yyy_final, 0, 0, 'png');
        }
        // @unlink($imagePath);

        // Output PDF with watermark
        $pdf->Output();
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

            $hoja->setCellValue('B'.$fila, $key+1);
            $hoja->setCellValue('D'.$fila, $dx->Diagnostico->Descripcion);

            if( $dx->DxTipoIE=='I'){
                $hoja->setCellValue('AM'.$fila, $dx->DxTipoDPR=='P'? 'X': null);
                $hoja->setCellValue('AO'.$fila, $dx->DxTipoDPR=='D'? 'X': null);
                $hoja->setCellValue('AQ'.$fila, $dx->DxTipoDPR=='R'? 'X': null);
                $hoja->setCellValue('AS'.$fila, $dx->DxCodigo);

            }

            if($dx->DxTipoIE=='E') {
                $hoja->setCellValue('AV'.$fila, $dx->DxTipoDPR=='D'? 'X': null);
                $hoja->setCellValue('AX'.$fila, $dx->DxTipoDPR=='R'? 'X': null);
                $hoja->setCellValue('AZ'.$fila, $dx->DxCodigo);
            }

            // $hoja1->fromArray($datos, null, \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($inicioColumna) . $fila);
            $fila++;
        }
    }

    public function agreagarInsumos($items, $hoja)
    {
        $nroFilas = (int) ceil($items->count()/2);

        $fila = $hoja->getCell('IndexIns')->getRow()+1;

        for ($i=0; $i <$nroFilas-1 ; $i++) {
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

        foreach($items as $item)
        {
            if($col == 1){
                $hoja->setCellValue('B'.($fila+$index), $item->Codigo);
                $hoja->setCellValue('E'.($fila+$index), $item->Producto->Nombre);
                $hoja->setCellValue('V'.($fila+$index), $item->CantidadPrescrita);
                $hoja->setCellValue('X'.($fila+$index), $item->CantidadEntregada);
                $hoja->setCellValue('Z'.($fila+$index), $item->DxNumero);
            }
            if($col == 2){
                $hoja->setCellValue('AB'.($fila+$index), $item->Codigo);
                $hoja->setCellValue('AE'.($fila+$index), $item->Producto->Nombre);
                $hoja->setCellValue('AV'.($fila+$index), $item->CantidadPrescrita);
                $hoja->setCellValue('AX'.($fila+$index), $item->CantidadEntregada);
                $hoja->setCellValue('AZ'.($fila+$index), $item->DxNumero);
            }

            $index++;
            if($index==$nroFilas){
                $index = 0;
                $col = 2;
            }
        }
    }

    public function agreagarProcedimientos($procedimientos, $hoja)
    {
        $nroFilas = (int) ceil($procedimientos->count()/2);

        $fila = $hoja->getCell('IndexProc')->getRow()+1;

        for ($i=0; $i <$nroFilas-1 ; $i++) {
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
        foreach($procedimientos as $item)
        {
            if($col == 1){
                $hoja->setCellValue('B'.($fila+$index), $item->Codigo);
                $hoja->setCellValue('E'.($fila+$index), $item->Producto->Nombre);
                $hoja->setCellValue('T'.($fila+$index), $item->CantidadPrescrita);
                $hoja->setCellValue('X'.($fila+$index), $item->DxNumero);
            }
            if($col == 2){
                $hoja->setCellValue('AB'.($fila+$index), $item->Codigo);
                $hoja->setCellValue('AE'.($fila+$index), $item->Producto->Nombre);
                $hoja->setCellValue('AT'.($fila+$index), $item->CantidadPrescrita);
                $hoja->setCellValue('AX'.($fila+$index), $item->DxNumero);
            }

            $index++;
            if($index==$nroFilas){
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
        $writer->save( __DIR__. '\\MiFua.xlsx');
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
