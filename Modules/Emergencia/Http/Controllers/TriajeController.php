<?php

namespace Modules\Emergencia\Http\Controllers;

use App\SIGH\SIGHCommon\Paciente;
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
            'tipo_servicio_id' => 'required'
        ]);
        
        $itemsPerPage = $request->itemsPerPage?? -1;
        
        $query = Triaje::with(['paciente', 'empleado'])->where('tipo_servicio_id', $request->tipo_servicio_id);

        if( $request->triaje_id ) $query->where('id', $request->triaje_id);
        if( $request->fecha ) $query->whereDate('created_at', $request->fecha);

        $hayFiltroPaciente = $request->nro_documento || $request->historia || $request->ap_paterno || $request->ap_materno;
        $pacienteIds = [];
        if($hayFiltroPaciente) {
            $queryPacientes = Paciente::query();
            if( $request->nro_documento ) $queryPacientes->where('NroDocumento', $request->nro_documento);
            if( $request->historia ) $queryPacientes->where('NroHistoriaClinica', $request->historia);
            if( $request->ap_paterno ) $queryPacientes->where('ApellidoPaterno', $request->ap_paterno);
            if( $request->ap_materno ) $queryPacientes->where('ApellidoMaterno', $request->ap_materno);
            $pacienteIds = $queryPacientes->select('IdPaciente')->get()->pluck('IdPaciente');
        }
        
        if( count($pacienteIds) ) $query->whereIn('paciente_id', $pacienteIds);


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
            return response()->json([ 'deleted' => $deleted ]);
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
