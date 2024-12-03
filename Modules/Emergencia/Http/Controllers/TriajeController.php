<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Events\GenericEvent;
use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Maestra\Impresora;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\Emergencia\Http\Requests\TriajeRequest;
use Modules\Emergencia\Http\Resources\TriajeAdmisionResource;
use Modules\Emergencia\Http\Resources\TriajeResource;
use Modules\Emergencia\Models\Triaje;
use Illuminate\Support\Facades\Validator;

use Dompdf\Dompdf;
use Dompdf\Options;
use Modules\Emergencia\Http\Requests\BuscarTriajeAdminRequest;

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
            Auditoria::Agregar(auth()->id(), Auditoria::AGREGAR, $triaje->IdTriaje, Triaje::tableName(), deviceName(), Triaje::find($triaje->IdTriaje)->load('triajeDiagnosticos')->toArray());
            // return new TriajeResource($triaje);
            GenericEvent::dispatch('auth', 'nuevo-triaje', $triaje);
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
            Auditoria::Agregar(auth()->id(), Auditoria::MODIFICAR, $triaje->IdTriaje, Triaje::tableName(), deviceName(), Triaje::find($triaje->IdTriaje)->load('triajeDiagnosticos')->toArray());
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
            Auditoria::Agregar(auth()->id(), Auditoria::ELIMINAR, $triaje->IdTriaje, Triaje::tableName(), deviceName(), Triaje::find($triaje->IdTriaje)->load(['triajeDiagnosticos', 'ingreso.signosVitales'])->toArray());
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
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

        // return $view;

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
        $pdf = \MPDF::loadView('emergencia::reports.triaje.ficha_ticket', compact('triaje') );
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
        $heigth = 200;
        // $size = [0, 0, 80*$fp, 250*$fp];
        // $size = [0, 0, 76*$fp, 250*$fp];
        $size = [0, 0, $width*$fp, $heigth*$fp];

        $dompdf->setPaper($size);
        // Render the HTML as PDF
        $dompdf->render();
        $dompdf->stream("FichaTriaje.pdf", array("Attachment" => false));
    }

    public function admision(BuscarTriajeAdminRequest $request, Triaje $triaje)
    {
        $triaje->load(['triajeDiagnosticos.diagnostico','ingreso']);
        return new TriajeAdmisionResource($triaje);
    }

    public function test(Request $request, Triaje $triaje)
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

        // return $view;

        if($format=="html"){
            return $view;
        }

        if($format=="pdf"){
            return $this->generarConDomPdf($view, $triaje);
        }
    }
}
