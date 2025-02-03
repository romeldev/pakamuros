<?php

namespace Modules\Enfermeria\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Enfermeria\Http\Resources\KardexSolicitudEjecutadaResource;
use Modules\Enfermeria\Http\Requests\KardexSolicitudEjecutadaRequest;
use Modules\Enfermeria\Models\KardexSolicitudEjecutada;

class KardexSolicitudEjecutadaController extends Controller
{
    public function store(KardexSolicitudEjecutadaRequest $request)
    {
        DB::connection()->beginTransaction();
        try {
            $ejecutada = (new KardexSolicitudEjecutada())->saveData($request);
            DB::connection()->commit();
            $ejecutada = $ejecutada->fresh(['Item', 'Turno', 'Estado']);
            return new KardexSolicitudEjecutadaResource($ejecutada);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(KardexSolicitudEjecutada $ejecutada)
    {
        $ejecutada->load('Item', 'Turno', 'Estado');
        return new KardexSolicitudEjecutadaResource($ejecutada);
    }

    public function update(KardexSolicitudEjecutadaRequest $request, KardexSolicitudEjecutada $ejecutada)
    {
        DB::connection()->beginTransaction();
        try {
            $ejecutada->saveData($request);
            DB::connection()->commit();
            $ejecutada->load('Item', 'Turno', 'Estado');
            return new KardexSolicitudEjecutadaResource($ejecutada);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(KardexSolicitudEjecutada $ejecutada)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $ejecutada->deleteData();
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
