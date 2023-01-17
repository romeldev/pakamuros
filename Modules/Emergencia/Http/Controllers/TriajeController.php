<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Services\Ticket;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\Emergencia\Http\Requests\TriajeRequest;
use Modules\Emergencia\Http\Resources\TriajeAdmisionResource;
use Modules\Emergencia\Http\Resources\TriajeResource;
use Modules\Emergencia\Models\Triaje;

use Dompdf\Dompdf;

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

    public function ficha(Request $request, Triaje $triaje)
    {

        $format = $request->format?? 'pdf';
        $triaje->load(['servicio', 'usuario', 'triajeDiagnosticos.diagnostico']);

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
