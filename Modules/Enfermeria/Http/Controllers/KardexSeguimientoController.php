<?php

namespace Modules\Enfermeria\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Enfermeria\Http\Resources\KardexSeguimientoResource;
use Modules\Enfermeria\Http\Requests\KardexSeguimientoRequest;
use Modules\Enfermeria\Models\KardexSeguimiento;

class KardexSeguimientoController extends Controller
{
    public function store(KardexSeguimientoRequest $request)
    {
        DB::connection()->beginTransaction();
        try {
            $kardexRegistro = (new KardexSeguimiento())->saveData($request);
            // return new KardexRegistroResource($kardexRegistro);
            DB::connection()->commit();
            return new KardexSeguimientoResource($kardexRegistro);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(KardexSeguimiento $kardexRegistro)
    {

    }

    public function update(KardexSeguimientoRequest $request, KardexSeguimiento $kardexRegistro)
    {
        DB::connection()->beginTransaction();
        try {
            $kardexRegistro->saveData($request);
            // return new KardexRegistroResource($kardexRegistro);
            DB::connection()->commit();
            return new KardexSeguimientoResource($kardexRegistro);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(KardexSeguimiento $kardexRegistro)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $kardexRegistro->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
