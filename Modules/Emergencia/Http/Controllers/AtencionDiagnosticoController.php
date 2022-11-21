<?php

namespace Modules\Emergencia\Http\Controllers;

use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Maestra\SubClasificacionDx;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\AtencionDiagnosticoRequest;
use Modules\Emergencia\Http\Resources\AtencionDiagnosticoResource;

class AtencionDiagnosticoController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'IdAtencion' => 'required'
        ]);

        $query = AtencionDiagnostico::with(['diagnostico', 'subClasificacionDx'])
            ->where('IdAtencion', $request->IdAtencion);

        if($request->IdVisitaMedica){
            $query->where('IdVisitaMedica', $request->IdVisitaMedica);
        }else {
            $query->whereNull('IdVisitaMedica');
        }

        $data = $query->orderBy('IdAtencionDiagnostico', 'desc')->get();

        return AtencionDiagnosticoResource::collection($data);
    }

    public function store(AtencionDiagnosticoRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $subClasificacionDx = SubClasificacionDx::find($request->IdSubClasificacionDx);
            $atencionDiagnostico = new AtencionDiagnostico();
            $atencionDiagnostico->IdVisitaMedica = $request->IdVisitaMedica;
            $atencionDiagnostico->IdAtencion = $request->IdAtencion;
            $atencionDiagnostico->IdDiagnostico = $request->IdDiagnostico;
            $atencionDiagnostico->IdSubclasificacionDx = $request->IdSubClasificacionDx;
            $atencionDiagnostico->idordenDx = $request->IdOrdenDx;
            $atencionDiagnostico->IdClasificacionDx = $subClasificacionDx->IdClasificacionDx;
            $atencionDiagnostico->GrupoHIS = 0;
            $atencionDiagnostico->SubGrupoHIS = 0;
            $atencionDiagnostico->save();
            // return new AtencionDiagnosticoResource($atencionDiagnostico);
            DB::connection('sigh')->commit();
            return new AtencionDiagnosticoResource($atencionDiagnostico);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(AtencionDiagnosticoRequest $atencionDiagnostico)
    {
        return new AtencionDiagnosticoResource($atencionDiagnostico);
    }

    public function update(AtencionDiagnosticoRequest $request, AtencionDiagnostico $atencionDiagnostico)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $subClasificacionDx = SubClasificacionDx::find($request->IdSubClasificacionDx);
            $atencionDiagnostico->IdDiagnostico = $request->IdDiagnostico;
            $atencionDiagnostico->IdSubclasificacionDx = $request->IdSubClasificacionDx;
            $atencionDiagnostico->idordenDx = $request->IdOrdenDx;
            $atencionDiagnostico->IdClasificacionDx = $subClasificacionDx->IdClasificacionDx;
            $atencionDiagnostico->save();
            // return new AtencionDiagnosticoResource($atencionDiagnostico);
            DB::connection('sigh')->commit();
            return new AtencionDiagnosticoResource($atencionDiagnostico);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(AtencionDiagnostico $atencionDiagnostico)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $atencionDiagnostico->delete();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection('sigh')->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
