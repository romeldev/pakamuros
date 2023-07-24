<?php

namespace Modules\Emergencia\Http\Controllers;

use App\SIGH\Models\Common\EvolucionDiagnostico;
use App\SIGH\Models\Common\VisitaMedica;
use App\SIGH\Models\Maestra\SubClasificacionDx;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\EvolucionDiagnosticoRequest;
use Modules\Emergencia\Http\Resources\EvolucionDiagnosticoResource;
use Illuminate\Support\Facades\Validator;
use Modules\Emergencia\Http\Requests\EvolucionDiagnosticoDeleteRequest;

class EvolucionDiagnosticoController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdEvolucion' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $data = EvolucionDiagnostico::where('IdEvolucion', $request->IdEvolucion)
        ->with(['diagnostico', 'subClasificacionDx', 'OrdenDx'])
        ->get();

        return EvolucionDiagnosticoResource::collection($data);
    }

    public function store(EvolucionDiagnosticoRequest $request)
    {
        DB::beginTransaction();
        try {
            $subClasificacionDx = SubClasificacionDx::find($request->IdSubClasificacionDx);
            $evolucionDiagnostico = new EvolucionDiagnostico();
            $evolucionDiagnostico->IdEvolucion = $request->IdEvolucion;
            $evolucionDiagnostico->IdDiagnostico = $request->IdDiagnostico;
            $evolucionDiagnostico->IdSubClasificacionDx = $request->IdSubClasificacionDx;
            $evolucionDiagnostico->IdOrdenDx = $request->IdOrdenDx;
            $evolucionDiagnostico->IdClasificacionDx = $subClasificacionDx->IdClasificacionDx;
            $evolucionDiagnostico->save();
            DB::commit();
            return new EvolucionDiagnosticoResource($evolucionDiagnostico);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(EvolucionDiagnosticoRequest $evolucionDiagnostico)
    {
        return new EvolucionDiagnosticoResource($evolucionDiagnostico);
    }

    public function update(EvolucionDiagnosticoRequest $request, EvolucionDiagnostico $evolucionDiagnostico)
    {
        DB::beginTransaction();
        try {
            $subClasificacionDx = SubClasificacionDx::find($request->IdSubClasificacionDx);
            $evolucionDiagnostico->IdDiagnostico = $request->IdDiagnostico;
            $evolucionDiagnostico->IdSubClasificacionDx = $request->IdSubClasificacionDx;
            $evolucionDiagnostico->IdOrdenDx = $request->IdOrdenDx;
            $evolucionDiagnostico->IdClasificacionDx = $subClasificacionDx->IdClasificacionDx;
            $evolucionDiagnostico->save();
            // return new EvolucionDiagnosticoResource($evolucionDiagnostico);
            DB::commit();
            return new EvolucionDiagnosticoResource($evolucionDiagnostico);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(EvolucionDiagnosticoDeleteRequest $request, EvolucionDiagnostico $evolucionDiagnostico)
    {
        DB::beginTransaction();
        try {
            $deleted = $evolucionDiagnostico->delete();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
