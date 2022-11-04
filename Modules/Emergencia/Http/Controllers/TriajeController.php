<?php

namespace Modules\Emergencia\Http\Controllers;

use App\SIGH\SIGHCommon\Paciente;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\TriajeRequest;
use Modules\Emergencia\Http\Resources\TriajeResource;
use Modules\Emergencia\Models\Triaje;

class TriajeController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'IdTipoServicio' => 'required'
        ]);

        $itemsPerPage = $request->itemsPerPage?? -1;

        $query = Triaje::with(['triajeDiagnosticos.diagnostico', 'servicioEnvio', 'empleado'])->where('IdTipoServicio', $request->IdTipoServicio);

        $request->IdTriaje && $query->where('IdTriaje', $request->IdTriaje);
        $request->Fecha && $query->whereDate('created_at', '=', Carbon::parse($request->Fecha)->format('d-m-Y'));
        $request->NroDocumento && $query->where('NroDocumento', $request->NroDocumento);
        $request->ApellidosNombres && $query->where('ApellidosNombres', 'like', "%$request->ApellidosNombres%");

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
        // if($triaje = Triaje::find($IdTriaje)){
        //     return new TriajeResource($triaje);
        // }else{
        //     return response()->json(['data' => null]);
        // }

        return new TriajeResource($triaje);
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
}
