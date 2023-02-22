<?php

namespace Modules\Emergencia\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\InterconsultaRequest;
use Modules\Emergencia\Http\Resources\InterconsultaResource;
use Modules\Emergencia\Models\Interconsulta;
use Illuminate\Support\Facades\Validator;
use Modules\Emergencia\Http\Requests\InterconsultaRespuestaRequest;

class InterconsultaController extends Controller
{
    public function solicitudes(Request $request)
    {
        $data = Interconsulta::with([
            'Servicio',
            'EspecialidadSolicitante',
            'MedicoSolicitante.empleado',
            'EspecialidadSolicitada',
            'MedicoSolicitado.empleado',
            'MotivoInterconsulta',
            'TipoInterconsulta',
            'InterconsultaDiagnosticos.Diagnostico',
            'InterconsultaDiagnosticos.SubclasificacionDx',
        ])
        ->when($request->IdEspecialidad, function ($query) use ($request) {
            return $query->where('IdEspecialidadSolicitada', $request->IdEspecialidad);
        })
        ->when($request->Fecha, function ($query) use ($request) {
            return $query->whereDate('FechaSolicitud', $request->Fecha);
        })
        ->paginate($request->itemsPerPage?? 10);

        return InterconsultaResource::collection($data);
    }

    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdAtencion' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $data = Interconsulta::where('IdAtencion', $request->IdAtencion)
        ->with([
            'Servicio',
            'EspecialidadSolicitante',
            'MedicoSolicitante.empleado',
            'EspecialidadSolicitada',
            'MedicoSolicitado.empleado',
            'MotivoInterconsulta',
            'TipoInterconsulta',
            'InterconsultaDiagnosticos.Diagnostico',
            'InterconsultaDiagnosticos.SubclasificacionDx',
        ])
        ->get();

        return InterconsultaResource::collection($data);
    }

    public function store(InterconsultaRequest $request)
    {
        DB::connection()->beginTransaction();
        try {
            $interconsulta = (new Interconsulta())->saveData($request);
            // return new InterconsultaResource($interconsulta);
            DB::connection()->commit();
            return new InterconsultaResource($interconsulta);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Interconsulta $interconsulta)
    {
        $interconsulta->load(['triajeDiagnosticos.diagnostico']);
        return new InterconsultaResource($interconsulta);
    }

    public function update(InterconsultaRequest $request, Interconsulta $interconsulta)
    {
        DB::connection()->beginTransaction();
        try {
            $interconsulta->saveData($request);
            // return new InterconsultaResource($interconsulta);
            DB::connection()->commit();
            return new InterconsultaResource($interconsulta);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(Interconsulta $interconsulta)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $interconsulta->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function saveRespuesta(InterconsultaRespuestaRequest $request, Interconsulta $interconsulta)
    {
        DB::connection()->beginTransaction();
        try {
            $interconsulta->saveRespuesta($request);
            // return new InterconsultaResource($interconsulta);
            DB::connection()->commit();
            return new InterconsultaResource($interconsulta);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
