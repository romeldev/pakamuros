<?php

namespace Modules\Enfermeria\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Enfermeria\Http\Resources\KardexIntervencionResource;
use Modules\Enfermeria\Http\Requests\KardexIntervencionRequest;
use Modules\Enfermeria\Models\KardexIntervencion;

class KardexIntervencionController extends Controller
{
    public function store(KardexIntervencionRequest $request)
    {
        DB::connection()->beginTransaction();
        try {
            $kardexRegistro = (new KardexIntervencion())->saveData($request);
            DB::connection()->commit();
            $kardexRegistro = $kardexRegistro->fresh(['Tipo', 'Empleado', 'Frecuencia', 'Servicio']);
            return new KardexIntervencionResource($kardexRegistro);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(KardexIntervencion $intervencion)
    {
        $intervencion->load('Tipo', 'Empleado', 'Frecuencia', 'Servicio');
        return new KardexIntervencionResource($intervencion);
    }

    public function update(KardexIntervencionRequest $request, KardexIntervencion $intervencion)
    {
        DB::connection()->beginTransaction();
        try {
            $intervencion->saveData($request);
            DB::connection()->commit();
            $intervencion->load('Tipo', 'Empleado', 'Frecuencia', 'Servicio');
            return new KardexIntervencionResource($intervencion);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(KardexIntervencion $intervencion)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $intervencion->deleteData();
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
