<?php

namespace Modules\Enfermeria\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Enfermeria\Http\Resources\KardexSolucionResource;
use Modules\Enfermeria\Http\Requests\KardexSolucionRequest;
use Modules\Enfermeria\Models\KardexSolucion;

class KardexSolucionController extends Controller
{
    public function store(KardexSolucionRequest $request)
    {
        DB::connection()->beginTransaction();
        try {
            $kardexRegistro = (new KardexSolucion())->saveData($request);
            DB::connection()->commit();
            $kardexRegistro = $kardexRegistro->fresh(['TipoFinanciamiento', 'Via', 'Frecuencia', 'Insumos.Insumo']);
            return new KardexSolucionResource($kardexRegistro);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(KardexSolucion $solucion)
    {
        $solucion->load('TipoFinanciamiento', 'Via', 'Frecuencia', 'Insumos.Insumo');
        return new KardexSolucionResource($solucion);
    }

    public function update(KardexSolucionRequest $request, KardexSolucion $solucion)
    {
        DB::connection()->beginTransaction();
        try {
            $solucion->saveData($request);
            DB::connection()->commit();
            $solucion->load('TipoFinanciamiento', 'Via', 'Frecuencia', 'Insumos.Insumo');
            return new KardexSolucionResource($solucion);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(KardexSolucion $solucion)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $solucion->deleteData();
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
