<?php

namespace Modules\Emergencia\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\EgresoRequest;
use Modules\Emergencia\Http\Resources\EgresoResource;
use Modules\Emergencia\Http\Requests\EgresoDeleteRequest;
use Modules\Emergencia\Models\Egreso;

class EgresoController extends Controller
{
    public function store(EgresoRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $egreso = Egreso::find($request->IdAtencion);
            $egreso->saveData($request);
            // return new EgresoResource($egreso);
            DB::connection('sigh')->commit();
            return new EgresoResource($egreso);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show($IdAtencion)
    {
        $egreso = Egreso::firstOrCreate(['IdAtencion' => $IdAtencion]);
        return new EgresoResource($egreso);
    }

    public function update(EgresoRequest $request, Atencion $atencion)
    {
        DB::beginTransaction();
        try {
            $subClasificacionDx = SubClasificacionDx::find($request->IdSubClasificacionDx);
            $egreso->IdDiagnostico = $request->IdDiagnostico;
            $egreso->IdSubClasificacionDx = $request->IdSubClasificacionDx;
            $egreso->IdOrdenDx = $request->IdOrdenDx;
            $egreso->IdClasificacionDx = $subClasificacionDx->IdClasificacionDx;
            $egreso->save();
            // return new EgresoResource($egreso);
            DB::commit();
            return new EgresoResource($egreso);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(EgresoDeleteRequest $request, Egreso $egreso)
    {
        DB::beginTransaction();
        try {
            $deleted = $egreso->delete();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
