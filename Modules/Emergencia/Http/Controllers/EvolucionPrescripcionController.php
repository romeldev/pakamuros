<?php

namespace Modules\Emergencia\Http\Controllers;

use App\SIGH\Models\Common\EvolucionPrescripcion;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\EvolucionPrescripcionRequest;
use Modules\Emergencia\Http\Resources\EvolucionPrescripcionResource;
use Illuminate\Support\Facades\Validator;

class EvolucionPrescripcionController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdEvolucion' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $data = EvolucionPrescripcion::where('IdEvolucion', $request->IdEvolucion)
        ->with(['evolucion'])
        ->get();

        return EvolucionPrescripcionResource::collection($data);
    }

    public function store(EvolucionPrescripcionRequest $request)
    {
        DB::beginTransaction();
        try {
            $evolucionPrescripcion = new EvolucionPrescripcion();
            $evolucionPrescripcion->IdEvolucion = $request->IdEvolucion;
            $evolucionPrescripcion->Descripcion = $request->Descripcion;
            $evolucionPrescripcion->save();
            DB::commit();
            return new EvolucionPrescripcionResource($evolucionPrescripcion);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(EvolucionPrescripcionRequest $evolucionPrescripcion)
    {
        return new EvolucionPrescripcionResource($evolucionPrescripcion);
    }

    public function update(EvolucionPrescripcionRequest $request, EvolucionPrescripcion $evolucionPrescripcion)
    {
        DB::beginTransaction();
        try {
            $evolucionPrescripcion->IdEvolucion = $request->IdEvolucion;
            $evolucionPrescripcion->Descripcion = $request->Descripcion;
            $evolucionPrescripcion->save();
            $evolucionPrescripcion->save();
            // return new EvolucionPrescripcionResource($evolucionPrescripcion);
            DB::commit();
            return new EvolucionPrescripcionResource($evolucionPrescripcion);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(EvolucionPrescripcion $evolucionPrescripcion)
    {
        DB::beginTransaction();
        try {
            $deleted = $evolucionPrescripcion->delete();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
