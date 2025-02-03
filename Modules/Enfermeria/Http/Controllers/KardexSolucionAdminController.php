<?php

namespace Modules\Enfermeria\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Enfermeria\Http\Resources\KardexSolucionAdministracionResource;
use Modules\Enfermeria\Http\Requests\KardexSolucionAdminRequest;
use Modules\Enfermeria\Models\KardexSolucionAdministracion as Administracion;

class KardexSolucionAdminController extends Controller
{
    public function store(KardexSolucionAdminRequest $request)
    {
        DB::connection()->beginTransaction();
        try {
            $kardexRegistro = (new Administracion())->saveData($request);
            DB::connection()->commit();
            $kardexRegistro = $kardexRegistro->fresh(['Turno', 'Estado']);
            return new KardexSolucionAdministracionResource($kardexRegistro);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Administracion $administracion)
    {
        $administracion->load('Turno', 'Estado');
        return new KardexSolucionAdministracionResource($administracion);
    }

    public function update(KardexSolucionAdminRequest $request, Administracion $administracion)
    {
        DB::connection()->beginTransaction();
        try {
            $administracion->saveData($request);
            DB::connection()->commit();
            $administracion->load('Turno', 'Estado');
            return new KardexSolucionAdministracionResource($administracion);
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
