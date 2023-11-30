<?php
namespace App\Http\Controllers;

use App\Core\ImageTool;
use App\Core\MediaTool;
use App\Events\GenericEvent;
use App\Exports\ExportExcel;
use App\Models\TipoFinanciamiento;
use App\Services\JReport;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\DiagnosticoHis;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Evolucion;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\Parametro;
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
use App\SIGH\Models\Maestra\Establecimiento;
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
use Modules\ConsultaExterna\Models\GestanteControl;
use Modules\ConsultaExterna\Models\GestantePeriodo;
use Modules\SIS\Models\FuaAtencion;
use Modules\SISPRO\Models\Generador;
use setasign\Fpdi\Tcpdf\Fpdi;
use TCPDF;
use Modules\General\Models\DiagnosticoCapitulo;
use Modules\General\Models\DiagnosticoCategoria;
use Modules\Programas\Models\ProTest;
use Modules\Programas\Models\TmpData;
use Modules\SISPRO\Models\Maestra\CondicionMaterna;
use Illuminate\Support\Facades\File;

class TestController extends Controller
{
    public function index(Request $request)
    {
        return $this->jasperCartilla();
    }


    public function jasperCartilla()
    {
        $paciente = Paciente::where('NroDocumento', '72918104')->first();
        $PacienteJson = $paciente->toJson();
        // $PacienteJson = addslashes($PacienteJson);
        // echo $PacienteJson;
        // return;

        $data = [
            'ApellidoPaterno' => 'Diaz',
            'ApellidoMaterno' => 'Ramos',
            'PrimerNombre' => 'Romel Hammerlin',
            'FechaNacimiento' => '1995-08-15',
            'Habilitado' => true,
            'Administrador' => false,
            'Antecedentes' => null,
            'Observacion' => 'Este "texto" incluye comillas(") dobles',
        ];

        echo addslashes(json_encode($data));
        return;

        

        $input = "C:\\Users\\romel\\OneDrive\\Documentos\\IReport\\ReporteJson.jasper";

        $params = [
            'PacienteJson' => $PacienteJson,
        ];

        $options = [
            'format' => ['pdf'],
            'locale' => 'en',
            'params' => $params,
            'db_connection' => JReport::conn('sigh'),
        ];

        $report = new JReport();
        $report->setInput($input);
        $report->setOptions($options);
        $file = $report->make();
        return JReport::response($file.'.pdf', 'ReporteJson.pdf', false);
    }

    public function generaControlesGestantesFake($IdPaciente)
    {
        $IdServicio = 74; //CE OBSTETRICO 1 - GESTANTES HGJ
        $atenciones = Atencion::where('IdServicioIngreso',$IdServicio)
            ->orderBy('FechaIngreso', 'asc')
            ->where('IdPaciente', $IdPaciente)
            ->limit(9)
            ->get();

        $periodo = GestantePeriodo::where('IdPaciente', $IdPaciente)->first();

        $pesoInicio = $periodo->PesoPreGestacional;


        // Eliminiar controles si ya existen
        $controles = GestanteControl::whereHas('Atencion', function($query) use($IdPaciente){
            $query->where('IdPaciente', $IdPaciente);
        })->get();
        foreach($controles as $control){
            $control->Atencion->update([
                'idCondicionMaterna' => null,
                'IdPeriodoGestante' => null,
            ]);
            $control->delete();
        }

        $semanaInicio = null;

        // Crear controles
        $controles = collect([]);
        foreach($atenciones as $key => $atencion)
        {
            $eg = $periodo->calEdadGestacional($atencion->FechaIngreso);
            $egSem = $eg['semanas']?? null;
            $egDia = $eg['dias']?? null;

            if($egSem > 9) {
                $incremento = $this->fnIncrementoPeso($egSem);
                $peso = $pesoInicio + $incremento;
            }else {
                $peso = $pesoInicio;
            }
         
            $peso = number_format($peso, 2, '.', '');


            $alturaUterina = $egSem>=20? number_format($this->fnAlturaUterina($egSem), 1, '.', ''): null;

            $control = GestanteControl::create([
                'Numero' => $key+1,
                'IdPeriodo' => $periodo->IdPeriodo,
                'IdAtencion' => $atencion->IdAtencion,
                'FechaHoraControl' => $atencion->FechaHoraIngreso,
                'EgSem' => $egSem,
                'EgDia' => $egDia,
                'PesoMadre' => $peso,
                'Temperatura' => '37',
                'PresionArterial' => '120/80',
                'PulsoMaterno' => '80',
                'AlturaUterina' => $alturaUterina
            ]);

            $control->Atencion->update([
                'idCondicionMaterna' => CondicionMaterna::GESTANTE,
                'IdPeriodoGestante' => $periodo->IdPeriodo,
            ]);

            $controles->push($control);
        }

        dd('Controles gestantes generados!');
    }

    public function fnAlturaUterina($x)
    {
        // y = 0.0005x3 - 0.048x2 + 2.3601x - 13.734
        $y = (0.0005 * pow($x, 3)) - (0.048 * pow($x, 2)) + (2.3601 * $x) - 13.734;
        return $y;
    }


    public function fnIncrementoPeso($x)
    {
        // y = -0.0004x3 + 0.0204x2 + 0.1434x - 2.0081
        $y = (-0.0004 * pow($x, 3)) + (0.0204 * pow($x, 2)) + (0.1434 * $x) - 2.0081;
        return $y;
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
