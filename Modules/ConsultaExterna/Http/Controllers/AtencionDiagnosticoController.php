<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use App\SIGH\Models\Common\AtencionDiagnostico;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\ConsultaExterna\Http\Requests\AtencionDiagnosticoDeleteRequest;
use Modules\ConsultaExterna\Http\Requests\AtencionDiagnosticoRequest;
use Modules\ConsultaExterna\Http\Resources\AtencionDiagnosticoResource;

class AtencionDiagnosticoController extends Controller
{
    public function store(AtencionDiagnosticoRequest $request)
    {   
        DB::connection('sigh')->beginTransaction();
        try {
            $atencionDiagnostico = (new AtencionDiagnostico())->saveData($request);
            // return new AtencionDiagnosticoResource($atencionDiagnostico);
            DB::connection('sigh')->commit();
            return new AtencionDiagnosticoResource($atencionDiagnostico);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(AtencionDiagnosticoRequest $request, AtencionDiagnostico $atencionDiagnostico)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $atencionDiagnostico->saveData($request);
            // return new AtencionDiagnosticoResource($atencionDiagnostico);
            DB::connection('sigh')->commit();
            return new AtencionDiagnosticoResource($atencionDiagnostico);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(AtencionDiagnosticoDeleteRequest $request, AtencionDiagnostico $atencionDiagnostico)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $atencionDiagnostico->deleteData();
            // return response()->json(['data' => $deleted]);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function updateSubClasificacion(Request $request, AtencionDiagnostico $atencionDiagnostico)
    {
        $atencionDiagnostico->update([
            'IdSubclasificacionDx' => $request->IdSubClasificacionDx
        ]);
        return new AtencionDiagnosticoResource($atencionDiagnostico);
    }
}
