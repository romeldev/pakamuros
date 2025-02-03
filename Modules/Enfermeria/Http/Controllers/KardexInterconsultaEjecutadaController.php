<?php

namespace Modules\Enfermeria\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Enfermeria\Http\Resources\KardexInterconsultaEjecutadaResource;
use Modules\Enfermeria\Http\Requests\KardexInterconsultaEjecutadaRequest;
use Modules\Enfermeria\Models\KardexInterconsultaEjecutada;

class KardexInterconsultaEjecutadaController extends Controller
{
    public function store(KardexInterconsultaEjecutadaRequest $request)
    {
        DB::connection()->beginTransaction();
        try {
            $ejecutada = (new KardexInterconsultaEjecutada())->saveData($request);
            DB::connection()->commit();
            $ejecutada = $ejecutada->fresh(['ServicioSolicitado', 'EspecialidadSolicitada', 'Turno', 'Estado']);
            return new KardexInterconsultaEjecutadaResource($ejecutada);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(KardexInterconsultaEjecutada $ejecutada)
    {
        $ejecutada->load('ServicioSolicitado', 'EspecialidadSolicitada', 'Turno', 'Estado');
        return new KardexInterconsultaEjecutadaResource($ejecutada);
    }

    public function update(KardexInterconsultaEjecutadaRequest $request, KardexInterconsultaEjecutada $ejecutada)
    {
        DB::connection()->beginTransaction();
        try {
            $ejecutada->saveData($request);
            DB::connection()->commit();
            $ejecutada->load('ServicioSolicitado', 'EspecialidadSolicitada', 'Turno', 'Estado');
            return new KardexInterconsultaEjecutadaResource($ejecutada);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(KardexInterconsultaEjecutada $ejecutada)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $ejecutada->deleteData();
            DB::connection()->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
