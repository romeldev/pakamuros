<?php

namespace Modules\Emergencia\Http\Controllers;

use App\SIGH\SIGHCommon\Visita;
use App\SIGH\SIGHMaster\SubClasificacionDx;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\VisitaRequest;
use Modules\Emergencia\Http\Resources\VisitaResource;

class VisitaController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'IdAtencion' => 'required'
        ]);

        $data = Visita::with(['diagnostico', 'subClasificacionDx'])
            ->where('IdAtencion', $request->IdAtencion)->get();

        return VisitaResource::collection($data);
    }

    public function store(VisitaRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $subClasificacionDx = SubClasificacionDx::find($request->IdSubclasificacionDx);
            $visita = new Visita();
            $visita->IdAtencion = $request->IdAtencion;
            $visita->IdDiagnostico = $request->IdDiagnostico;
            $visita->IdSubclasificacionDx = $subClasificacionDx->IdSubclasificacionDx;
            $visita->IdClasificacionDx = $subClasificacionDx->IdClasificacionDx;
            $visita->GrupoHIS = 0;
            $visita->SubGrupoHIS = 0;
            $visita->save();
            // return new VisitaResource($visita);
            DB::connection('sigh')->commit();
            return new VisitaResource($visita);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(VisitaRequest $visita)
    {
        return new VisitaResource($visita);
    }

    public function update(VisitaRequest $request, Visita $visita)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $subClasificacionDx = SubClasificacionDx::find($request->IdSubclasificacionDx);
            $visita->IdDiagnostico = $request->IdDiagnostico;
            $visita->IdSubclasificacionDx = $subClasificacionDx->IdSubclasificacionDx;
            $visita->IdClasificacionDx = $subClasificacionDx->IdClasificacionDx;
            $visita->save();
            // return new VisitaResource($visita);
            DB::connection('sigh')->commit();
            return new VisitaResource($visita);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(Visita $visita)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $visita->delete();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection('sigh')->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
