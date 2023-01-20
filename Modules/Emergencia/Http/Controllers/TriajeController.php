<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Services\Ticket;
use App\SIGH\Models\Common\Parametro;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\Emergencia\Http\Requests\TriajeRequest;
use Modules\Emergencia\Http\Resources\TriajeAdmisionResource;
use Modules\Emergencia\Http\Resources\TriajeResource;
use Modules\Emergencia\Models\Triaje;
use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;

use Dompdf\Dompdf;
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

        $connector = new WindowsPrintConnector("smb://Hgj0363/epsondev");
        // $connector = new WindowsPrintConnector("smb://Hgj0363/EPSON TM-U220 Receipt");
        $printer = new Printer($connector);

        // $path = public_path('youtube.png');
        // $tux = EscposImage::load($path, false);
        // $printer->setJustification(Printer::JUSTIFY_CENTER);
        // $printer->bitImage($tux, Printer::IMG_DOUBLE_WIDTH);
        // $printer->setJustification();
        // $printer->feed(2);

        // cabecera
        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->text("$nombre\n");
        $printer->text("RUC: $ruc\n");
        $printer->text("$direccion\n");
        $printer->text("TEL: $telefono\n");
        $printer->setJustification();



        $printer->setEmphasis(true);
        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->setTextSize(2, 2);
        $printer->setFont(Printer::FONT_B);
        $printer->text("TRIAJE DE EMERGENCIA N° $triaje->IdTriaje\n");
        $printer->setFont(Printer::FONT_A);
        $printer->setTextSize(1, 1);
        $printer->feed();

        $printer->cut();
        $printer->close();
        return;

        $printer->setJustification();
        $printer->setEmphasis(false);

        $printer->setEmphasis(true);
        $printer->text("1. DATOS DEL PACIENTE\n");
        $printer->setEmphasis(false);
        $printer->text("$ingreso->NombresApellidos\n");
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
        $printer->text(' '.$triaje->tipoGravedad->Descripcion."\n");

        $printer->feed();
        $printer->setEmphasis(true);
        $printer->text("5. CAUSA DE MORBILIDAD\n");
        $printer->setEmphasis(false);
        $printer->text(' '.$triaje->causaEM->Descripcion."\n");

        $printer->feed();
        $printer->setEmphasis(true);
        $printer->text("6. SERVICIO\n");
        $printer->setEmphasis(false);
        $printer->text(' '.$triaje->servicio->Nombre."\n");
        $printer->cut();
        $printer->close();
    }

    public function ficha(Request $request, Triaje $triaje)
    {
        $format = $request->format?? 'pdf';
        $triaje->load(['servicio', 'usuario', 'triajeDiagnosticos.diagnostico']);
        return $this->impresionDirecta($triaje);


        if($format=='pdf'){
            $view = view('emergencia::reports.triaje.ficha', compact('triaje'));
            $options = [
                'footer-left' => null,
                'footer-line' => false,
                'no-footer-line' => null,
                'footer-right' => null,
                'margin-top' => 10,
            ];
            $snappy = SnappyPdf::setOptions($options);
            $snappy->loadHTML($view->render());
            return $snappy->inline();
        }

        if($format=='76mm'){
            $view = view('emergencia::reports.triaje.ficha_ticket', compact('triaje'));
            // return $view;
            return Ticket::generate($view, 76, null, 'Triaje.pdf');
        }

        if($format=='html'){
            $view = view('emergencia::reports.triaje.ficha_ticket2', compact('triaje'));
            // return $view;


            // $pdf = \App::make('dompdf.wrapper');
            // $pdf->loadHTML($view->render());
            // return $pdf->stream(); // screenshot #2


            $dompdf = new Dompdf();

            // $dompdf->set_base_path( public_path('bootstrap336/css/bootstrap.min.css') );
            $dompdf->setBasePath( public_path('bootstrap336/css/bootstrap.min.css') );
            $dompdf->loadHtml($view->render());

            // (Optional) Setup the paper size and orientation
            $dompdf->setPaper('A4');

            // Render the HTML as PDF
            $dompdf->render();

            // Output the generated PDF to Browser
            // return $dompdf->stream();
            return $dompdf->stream("FichaTriaje.pdf", array("Attachment" => false));

            // return Ticket::generate($view, 76, null, 'Triaje.pdf');
        }

        return "INVALID_FORMAT";
    }


    public function admision(Triaje $triaje)
    {
        $triaje->load(['triajeDiagnosticos.diagnostico','ingreso']);
        return new TriajeAdmisionResource($triaje);
    }
}
