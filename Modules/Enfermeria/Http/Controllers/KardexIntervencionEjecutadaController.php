<?php

namespace Modules\Enfermeria\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Enfermeria\Http\Resources\KardexIntervencionesEjecutadaResource;
use Modules\Enfermeria\Http\Requests\KardexIntervencionEjecutadaRequest;
use Modules\Enfermeria\Models\KardexIntervencionEjecutada;

class KardexIntervencionEjecutadaController extends Controller
{
    public function store(KardexIntervencionEjecutadaRequest $request)
    {
        DB::connection()->beginTransaction();
        try {
            $kardexRegistro = (new KardexIntervencionEjecutada())->saveData($request);
            DB::connection()->commit();
            $kardexRegistro = $kardexRegistro->fresh(['Turno', 'Estado', 'Tipo', 'Frecuencia']);
            return new KardexIntervencionesEjecutadaResource($kardexRegistro);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(KardexIntervencionEjecutada $ejecucion)
    {
        $ejecucion->load('Turno', 'Estado');
        return new KardexIntervencionesEjecutadaResource($ejecucion);
    }

    public function update(KardexIntervencionEjecutadaRequest $request, KardexIntervencionEjecutada $ejecucion)
    {
        DB::connection()->beginTransaction();
        try {
            $ejecucion->saveData($request);
            DB::connection()->commit();
            $ejecucion->load('Turno', 'Estado');
            return new KardexIntervencionesEjecutadaResource($ejecucion);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(KardexIntervencionEjecutada $ejecucion)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $ejecucion->deleteData();
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
