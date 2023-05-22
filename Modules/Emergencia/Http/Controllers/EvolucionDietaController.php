<?php

namespace Modules\Emergencia\Http\Controllers;

use App\SIGH\Models\Common\EvolucionDieta;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\EvolucionDietaRequest;
use Modules\Emergencia\Http\Resources\EvolucionDietaResource;
use Illuminate\Support\Facades\Validator;

class EvolucionDietaController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdAtencion' => 'required',
            'IdEvolucion' => 'nullable',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $data = EvolucionDieta::whereHas('evolucion', function ($query) use ($request) {
            $query->where('IdAtencion', $request->IdAtencion);
        })
        ->when($request->IdEvolucion, function ($query) use ($request) {
            $query->where('IdEvolucion', $request->IdEvolucion);
        })
        ->with([
            'evolucion.medico.empleado',
            'tipoRacion',
            'consistencia',
            'dietaTipo1',
            'dietaTipo2',
        ])
        ->get();

        return EvolucionDietaResource::collection($data);
    }

    public function store(EvolucionDietaRequest $request)
    {
        DB::beginTransaction();
        try {
            $evolucionDieta = (new EvolucionDieta())->saveData($request);
            DB::commit();
            return new EvolucionDietaResource($evolucionDieta);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(EvolucionDieta $evolucionDieta)
    {
        return new EvolucionDietaResource($evolucionDieta);
    }

    public function update(EvolucionDietaRequest $request, EvolucionDieta $evolucionDieta)
    {
        DB::beginTransaction();
        try {
            $evolucionDieta->saveData($request);
            // return new EvolucionDietaResource($evolucionDieta);
            DB::commit();
            return new EvolucionDietaResource($evolucionDieta);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(EvolucionDieta $evolucionDieta)
    {
        DB::beginTransaction();
        try {
            $deleted = $evolucionDieta->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
