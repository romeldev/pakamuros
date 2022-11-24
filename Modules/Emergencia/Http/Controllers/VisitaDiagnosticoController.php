<?php

namespace Modules\Emergencia\Http\Controllers;

use App\SIGH\Models\Common\VisitaDiagnostico;
use App\SIGH\Models\Common\VisitaMedica;
use App\SIGH\Models\Maestra\SubClasificacionDx;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\VisitaDiagnosticoRequest;
use Modules\Emergencia\Http\Resources\VisitaDiagnosticoResource;
use Illuminate\Support\Facades\Validator;

class VisitaDiagnosticoController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdVisitaMedica' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $data = VisitaDiagnostico::where('IdVisitaMedica', $request->IdVisitaMedica)
        ->with(['diagnostico', 'subClasificacionDx', 'OrdenDx'])
        ->get();

        return VisitaDiagnosticoResource::collection($data);
    }

    public function store(VisitaDiagnosticoRequest $request)
    {
        DB::beginTransaction();
        try {
            $subClasificacionDx = SubClasificacionDx::find($request->IdSubClasificacionDx);
            $visitaDiagnostico = new VisitaDiagnostico();
            $visitaDiagnostico->IdVisitaMedica = $request->IdVisitaMedica;
            $visitaDiagnostico->IdDiagnostico = $request->IdDiagnostico;
            $visitaDiagnostico->IdSubClasificacionDx = $request->IdSubClasificacionDx;
            $visitaDiagnostico->IdOrdenDx = $request->IdOrdenDx;
            $visitaDiagnostico->IdClasificacionDx = $subClasificacionDx->IdClasificacionDx;
            $visitaDiagnostico->save();
            DB::commit();
            return new VisitaDiagnosticoResource($visitaDiagnostico);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(VisitaDiagnosticoRequest $visitaDiagnostico)
    {
        return new VisitaDiagnosticoResource($visitaDiagnostico);
    }

    public function update(VisitaDiagnosticoRequest $request, VisitaDiagnostico $visitaDiagnostico)
    {
        DB::beginTransaction();
        try {
            $subClasificacionDx = SubClasificacionDx::find($request->IdSubClasificacionDx);
            $visitaDiagnostico->IdDiagnostico = $request->IdDiagnostico;
            $visitaDiagnostico->IdSubClasificacionDx = $request->IdSubClasificacionDx;
            $visitaDiagnostico->IdOrdenDx = $request->IdOrdenDx;
            $visitaDiagnostico->IdClasificacionDx = $subClasificacionDx->IdClasificacionDx;
            $visitaDiagnostico->save();
            // return new VisitaDiagnosticoResource($visitaDiagnostico);
            DB::commit();
            return new VisitaDiagnosticoResource($visitaDiagnostico);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(VisitaDiagnostico $visitaDiagnostico)
    {
        DB::beginTransaction();
        try {
            $deleted = $visitaDiagnostico->delete();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
