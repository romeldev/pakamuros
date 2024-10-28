<?php

namespace Modules\Enfermeria\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Enfermeria\Http\Resources\KardexMedicamentoAdministracionResource;
use Modules\Enfermeria\Http\Requests\KardexMedicamentoAdminRequest;
use Modules\Enfermeria\Models\KardexMedicamentoAdministracion as Administracion;

class KardexMedicamentoAdminController extends Controller
{
    public function store(KardexMedicamentoAdminRequest $request)
    {
        DB::connection()->beginTransaction();
        try {
            $kardexRegistro = (new Administracion())->saveData($request);
            DB::connection()->commit();
            $kardexRegistro = $kardexRegistro->fresh(['Turno', 'Estado']);
            return KardexMedicamentoAdministracionResource::make($kardexRegistro);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Administracion $administracion)
    {
        $administracion->load('Turno', 'Estado');
        return KardexMedicamentoAdministracionResource::make($administracion);
    }

    public function update(KardexMedicamentoAdminRequest $request, Administracion $administracion)
    {
        DB::connection()->beginTransaction();
        try {
            $administracion->saveData($request);
            DB::connection()->commit();
            $administracion->load('Turno', 'Estado');
            return KardexMedicamentoAdministracionResource::make($administracion);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(Administracion $administracion)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $administracion->deleteData();
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
