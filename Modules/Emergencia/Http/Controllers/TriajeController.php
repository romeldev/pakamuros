<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Services\Ticket;
use App\SIGH\Models\Common\Parametro;
use App\SIGH\Models\Maestra\Impresora;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\Emergencia\Http\Requests\TriajeRequest;
use Modules\Emergencia\Http\Resources\TriajeAdmisionResource;
use Modules\Emergencia\Http\Resources\TriajeResource;
use Modules\Emergencia\Models\Triaje;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Mike42\Escpos\Printer;
use Illuminate\Support\Facades\Validator;


use Dompdf\Dompdf;
use Dompdf\Options;
use Mike42\Escpos\EscposImage;

class TriajeController extends Controller
{
    public function index(Request $request)
    {
        return 'NO_IMPLEMENTED';
    }

    public function store(TriajeRequest $request)
    {
        DB::beginTransaction();
        try {
            $triaje = new Triaje();
            $triaje->saveData($request);
            // return new TriajeResource($triaje);
            DB::commit();
            return new TriajeResource($triaje);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(TriajeRequest $request, Triaje $triaje)
    {
        DB::beginTransaction();
        try {
            $triaje->saveData($request);
            // return new TriajeResource($triaje);
            DB::commit();
            return new TriajeResource($triaje);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Triaje $triaje)
    {
        // $triaje->load([
        //     'triajeDiagnosticos.diagnostico',
        //     'triajeDiagnosticos.subclasificacionDx',
        //     'triajeDiagnosticos.ordenDx',
        // ]);

        // dd($triaje->toArray());


        return new TriajeResource($triaje);
    }

    public function destroy(Triaje $triaje)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $triaje->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function impresionDirecta($triaje)
    {
        // dd($triaje->toArray());
        $ingreso = $triaje->ingreso;
        $sv = $ingreso->signosVitales;


        $datosGenerales = Parametro::where('Tipo', 'DATOS_GENERALES')->get();
        $nombre = $datosGenerales->firstWhere('Codigo', 'NOMBRE')->ValorTexto;
        $direccion = $datosGenerales->firstWhere('Codigo', 'DIRECCION')->ValorTexto;
        $telefono = $datosGenerales->firstWhere('Codigo', 'TELEFONO')->ValorTexto;
        $ruc = $datosGenerales->firstWhere('Codigo', 'RUC_EESS')->ValorTexto;
        // dd($nombre, $direccion, $telefono, $ruc);

        $FechaNacimiento = $ingreso->FechaNacimiento? $ingreso->FechaNacimiento->format('d/m/Y'): "";

        // $connector = new WindowsPrintConnector("smb://Hgj0363/epsondev");
        // $connector = new WindowsPrintConnector("smb://Hgj0363/EPSON TM-U220 Receipt");

        // dd($connector);

        // $connector = Impresora::connector('emergencia.triaje');
        // $printer = new Printer($connector);

        $impresora = Impresora::firstWhere('Nombre', 'emergencia.triaje');
        // $impresora = Impresora::firstWhere('Nombre', 'emergencia.triaje2');



        // dd($impresora->toArray());

        $printer = new Printer($impresora->connector);


        // $printer->textRaw(str_repeat(chr(196), $impresora->Puntos).PHP_EOL);
        $printer->textRaw(str_repeat('-', $impresora->Puntos).PHP_EOL);

        // CABECERA
        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->text("$nombre\n");
        $printer->text("RUC: $ruc\n");
        $printer->text("$direccion\n");
        $printer->text("TEL: $telefono\n");
        $printer->setJustification();
        $printer->textRaw(str_repeat('-', $impresora->Puntos).PHP_EOL);

        // TITULO
        $printer->feed();
        $printer->setEmphasis(true);
        $printer->setJustification(Printer::JUSTIFY_CENTER);
        // $printer->setTextSize(2, 2);
        // $printer->setFont(Printer::FONT_B);
        $printer->text("TRIAJE DE EMERGENCIA Nro $triaje->IdTriaje\n");
        // $printer->setFont(Printer::FONT_A);
        // $printer->setTextSize(1, 1);
        $printer->setJustification();
        $printer->setEmphasis(false);

        // $printer->cut();
        // $printer->close();
        // dd('end');


        $printer->feed();
        $printer->setEmphasis(true);
        $printer->text("1. DATOS DEL PACIENTE\n");
        $printer->setEmphasis(false);
        $printer->text("$ingreso->NombresApellidos $ingreso->NombresApellidos $ingreso->NombresApellidos \n");
        $printer->text("F.Nacimiento: $FechaNacimiento\n");
        $printer->text("Edad: ".$ingreso->EdadDescripcion."\n");
        $printer->text("Sexo: ".$ingreso->tipoSexo->Descripcion."\n");
        $printer->text($ingreso->docIdentidad->Descripcion.": ".$ingreso->NroDocumento."\n");

        $printer->feed();
        $printer->setEmphasis(true);
        $printer -> text("2. SIGNOS VITALES\n");
        $printer->setEmphasis(false);
        $printer->text("Temp: $sv->Temp °C\n");
        $printer->text("FC: $sv->Fc l.p.m\n");
        $printer->text("FR: $sv->Fr r.p.m\n");
        $printer->text("PA: $sv->Presion mmHg\n");

        $printer->text("SpO2: $sv->Sato2 %\n");
        $printer->text("Peso: $sv->Peso kg\n");
        $printer->text("Talla: $sv->Talla cm\n");

        $printer->feed();
        $printer->setEmphasis(true);
        $printer->text("3. IMPRESION DIAGNOSTICA\n");
        $printer->setEmphasis(false);
        foreach ($triaje->triajeDiagnosticos as $item)
        {
            $diagnostico = $item->diagnostico->Codigo.'-'.$item->diagnostico->Descripcion.' - '.$item->subclasificacionDx->Descripcion;
            $printer->text($diagnostico."\n");
            // ({{ $item->subclasificacionDx->Descripcion }})
        }

        $printer->feed();
        $printer->setEmphasis(true);
        $printer->text("4. PRIORIDAD\n");
        $printer->setEmphasis(false);
        $printer->text($triaje->tipoGravedad->Descripcion."\n");

        $printer->feed();
        $printer->setEmphasis(true);
        $printer->text("5. CAUSA DE MORBILIDAD\n");
        $printer->setEmphasis(false);
        $printer->text($triaje->causaEM->Descripcion."\n");

        $printer->feed();
        $printer->setEmphasis(true);
        $printer->text("6. SERVICIO\n");
        $printer->setEmphasis(false);
        $printer->text($triaje->servicio->Nombre."\n");

        if($triaje->cama->Codigo){
            $printer->text("Cama: ".$triaje->servicio->Nombre."\n");
        }

        $printer->textRaw(str_repeat('-', $impresora->Puntos).PHP_EOL);
        // $printer->textRaw(str_repeat('-', $impresora->Puntos));
        $printer->feed();



        $printer->setJustification(Printer::JUSTIFY_RIGHT);
        $printer->text($triaje->FechaCreacion->format('d/m/Y')."\n");
        $printer->setJustification();
        $printer->feed(5);

        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->text("Firma y Sello\n");
        $printer->setJustification();
        $printer->feed();

        $printer->cut();
        $printer->close();
    }

    public function ficha(Request $request, Triaje $triaje)
    {
        $validator = Validator::make($request->all(), [
            'format' => 'required|in:pdf,html',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $format = $request->format?? 'pdf';

        $autoPrint = $request->autoPrint?? false;

        if($autoPrint == 'true' || $autoPrint=='1'){
            $url = $request->url().'?format=pdf';
            $printer = Impresora::firstWhere('Nombre', 'emergencia.triaje');
            $status = $printer->send($url);
            return response()->json(['status' => $status]);
        }

        $triaje->load(['servicio', 'usuario', 'triajeDiagnosticos.diagnostico']);

        $view = view('emergencia::reports.triaje.ficha_ticket', compact('triaje'));

        if($format=="html"){
            return $view;
        }

        if($format=="pdf"){
            return $this->generarConDomPdf($view, $triaje);
        }

        if($format=='pdf-a4'){
            // $view = view('emergencia::reports.triaje.ficha', compact('triaje'));
            // $options = [
            //     'footer-left' => null,
            //     'footer-line' => false,
            //     'no-footer-line' => null,
            //     'footer-right' => null,
            //     'margin-top' => 10,
            // ];
            // $snappy = SnappyPdf::setOptions($options);
            // $snappy->loadHTML($view->render());
            // return $snappy->inline();
        }
    }

    public function generarConWkhtmltopdf($view)
    {
        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->loadHTML($view);
        $x =  $pdf->inline();
        return $pdf->inline();
    }

    public function generarConMpdf($view, $triaje)
    {
        $pdf = \MPDF::loadView('emergencia::reports.triaje.ficha_ticket2', compact('triaje') );
        // $x = $pdf->output('document.pdf');
        $pdf->stream('document.pdf');
    }

    public function generarConDomPdf($view)
    {
        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($view);

        // factor milimetro a puntos
        $fp = "2.8452755906";

        $width = 58;
        $heigth = 180;
        // $size = [0, 0, 80*$fp, 250*$fp];
        // $size = [0, 0, 76*$fp, 250*$fp];
        $size = [0, 0, $width*$fp, $heigth*$fp];

        $dompdf->setPaper($size);
        // Render the HTML as PDF
        $dompdf->render();
        $dompdf->stream("FichaTriaje.pdf", array("Attachment" => false));
    }

    public function admision(Triaje $triaje)
    {
        $triaje->load(['triajeDiagnosticos.diagnostico','ingreso']);
        return new TriajeAdmisionResource($triaje);
    }
}
