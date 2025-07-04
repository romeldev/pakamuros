<?php

namespace Modules\Procedimiento\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Procedimiento\Http\Requests\AtencionDiagnosticoDeleteRequest;
use Modules\Procedimiento\Http\Requests\AtencionDiagnosticoRequest;
use Modules\Procedimiento\Http\Resources\AtencionDiagnosticoResource;
use Modules\Procedimiento\Models\OrdenDiagnostico;

class AtencionDiagnosticoController extends Controller
{
    public function store(AtencionDiagnosticoRequest $request)
    {   
        DB::beginTransaction();
        try {
            $atencionDiagnostico = (new OrdenDiagnostico())->saveData($request);
            // return new AtencionDiagnosticoResource($atencionDiagnostico);
            DB::commit();
            return new AtencionDiagnosticoResource($atencionDiagnostico);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(AtencionDiagnosticoRequest $request, OrdenDiagnostico $atencionDiagnostico)
    {
        DB::beginTransaction();
        try {
            $atencionDiagnostico->saveData($request);
            // return new AtencionDiagnosticoResource($atencionDiagnostico);
            DB::commit();
            return new AtencionDiagnosticoResource($atencionDiagnostico);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(AtencionDiagnosticoDeleteRequest $request, OrdenDiagnostico $atencionDiagnostico)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $atencionDiagnostico->deleteData();
            // return response()->json(['data' => $deleted]);
            DB::commit();
            return response()->json(['data' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function updateSubClasificacion(Request $request, OrdenDiagnostico $atencionDiagnostico)
    {   
        $atencionDiagnostico->update([
            'IdSubclasificacionDx' => $request->IdSubClasificacionDx,
        ]);

        return new AtencionDiagnosticoResource($atencionDiagnostico);
    }
}
