<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Exports\ViewExport;
use App\Services\Ticket;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\Emergencia\Http\Requests\TriajeRequest;
use Modules\Emergencia\Http\Resources\TriajeResource;
use Modules\Emergencia\Http\Resources\TriajeShowResource;
use Modules\Emergencia\Models\Triaje;
use Modules\Emergencia\Models\TriajeValorNormal;
use Barryvdh\Snappy\Facades\SnappyPdf;
use Carbon\Carbon;

class TriajeController extends Controller
{
    public function index(Request $request)
    {
        dd('NO IMPLEMENTED INDEX');
    }

    public function store(TriajeRequest $request)
    {
        dd('NO IMPLEMENTED STORE');
    }

    public function show(Triaje $triaje)
    {
        $triaje->load(['triajeDiagnosticos.diagnostico']);
        return new TriajeResource($triaje);
    }

    public function update(TriajeRequest $request, Triaje $triaje)
    {
        DB::connection()->beginTransaction();
        try {
            $triaje->saveTriaje($request);
            $triaje->load(['triajeDiagnosticos.diagnostico']);
            // return new TriajeResource($triaje);
            DB::connection()->commit();
            return new TriajeResource($triaje);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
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

    public function historial(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdDocIdentidad' => 'required',
            'NroDocumento' => 'required|numeric',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $triajes = Triaje::where([
            'IdDocIdentidad' => $request->IdDocIdentidad,
            'NroDocumento' => $request->NroDocumento,
        ])
        ->with([
            'empleado',
            'servicio',
            'triajeDiagnosticos.subclasificacionDx',
            'origenAtencion',
            'tipoGravedad',
        ])
        ->orderBy('created_at', 'desc')
        ->get();

        return TriajeShowResource::collection($triajes);
    }

    public function ticket(Triaje $triaje)
    {
        $triaje->load(['servicio', 'empleado']);
        $view = view('emergencia::tickets.triaje', compact('triaje'));
        // return $view;
        return Ticket::generate($view, 76, null, 'Triaje.pdf');
    }

    public function ficha(Request $request, Triaje $triaje)
    {
        $format = $request->format?? 'pdf';
        if($format=='pdf'){
            $triaje->load(['servicio', 'empleado', 'triajeDiagnosticos.diagnostico']);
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
            $triaje->load(['servicio', 'empleado', 'triajeDiagnosticos.diagnostico']);
            $view = view('emergencia::reports.triaje.ficha_ticket', compact('triaje'));
            // return $view;
            return Ticket::generate($view, 76, null, 'Triaje.pdf');
        }

        return "INVALID_FORMAT";
    }

    public function valoresNormales(Request $request)
    {
        $data = TriajeValorNormal::valoresNormales($request->IdTipoSexo, $request->IdTipoEdad, $request->Edad);
        $data2 = TriajeValorNormal::all();
        return response()->json(['data' => $data, 'data2' => $data2]);
    }

    public function reporteGeneral(Request $request)
    {
        $triajes = Triaje::with([
            'triajeDiagnosticos.diagnostico',
            'triajeDiagnosticos.subclasificacionDx',
        ])
        ->latest()->get();

        $view = view('emergencia::reports.triaje.general', compact('triajes'));
        // return $view;
        $viewExport = new ViewExport($view);
        return $viewExport->download('Triajes' . Carbon::now()->format('U') . '.xlsx');
    }
}
