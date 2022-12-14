<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Models\Admision\TipoEdad;
use App\Services\Ticket;
use App\SIGH\Models\Maestra\Edad;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\Emergencia\Http\Requests\TriajeRequest;
use Modules\Emergencia\Http\Resources\TriajeHistorialResource;
use Modules\Emergencia\Http\Resources\TriajeResource;
use Modules\Emergencia\Http\Resources\TriajeShowResource;
use Modules\Emergencia\Models\Triaje;
use Modules\Emergencia\Models\TriajeValorNormal;

class TriajeController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'IdTipoServicio' => 'required'
        ]);

        $itemsPerPage = $request->itemsPerPage?? -1;

        $query = Triaje::with(['servicio', 'empleado'])->where('IdTipoServicio', $request->IdTipoServicio);

        $request->IdTriaje && $query->where('IdTriaje', $request->IdTriaje);
        // $request->Fecha && $query->whereDate('created_at', '=', Carbon::parse($request->Fecha)->format('d-m-Y'));
        $request->Fecha && $query->whereDate('created_at', '=', $request->Fecha);
        $request->NroDocumento && $query->where('NroDocumento', $request->NroDocumento);
        $request->ApellidosNombres && $query->whereRaw("REPLACE( CONCAT(ApellidoPaterno, ApellidoMaterno, Nombres), ' ', '') LIKE '%$request->ApellidosNombres%'");

        $data = $query->orderBy('created_at', 'desc')->paginate($itemsPerPage);

        return TriajeResource::collection($data);
    }

    public function store(TriajeRequest $request)
    {
        DB::connection()->beginTransaction();
        try {
            $triaje = new Triaje();
            $triaje->saveData($request);
            // return new TriajeResource($triaje);
            DB::connection()->commit();
            return new TriajeResource($triaje);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Triaje $triaje)
    {
        return new TriajeShowResource($triaje);
    }

    public function update(TriajeRequest $request, Triaje $triaje)
    {
        DB::connection()->beginTransaction();
        try {
            $triaje->saveData($request);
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
        // dd($triaje->docIdentidad->Descripcion);
        $view = view('emergencia::tickets.triaje', compact('triaje'));

        // return $view;

        return Ticket::generate($view, 80, null, 'Triaje.pdf');

        // return $view;
        // $factor = 2.845;
        // $customPaper = [ 0, 0, 80*$factor, 140*$factor ];
        // $pdf = \App::make('dompdf.wrapper');
        // $pdf->setPaper($customPaper);
        // $pdf->loadHTML($view);
        // return $pdf->stream();
    }

    public function valoresNormales(Request $request)
    {
        $data = TriajeValorNormal::valoresNormales($request->IdTipoSexo, $request->IdTipoEdad, $request->Edad);
        $data2 = TriajeValorNormal::all();
        return response()->json(['data' => $data, 'data2' => $data2]);
    }
}
