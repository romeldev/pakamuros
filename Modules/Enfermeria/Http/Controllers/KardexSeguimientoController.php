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
    public function index(Request $request)
    {
        $kardexRegistros =$this->getData($request)->get();
        return KardexSeguimientoResource::collection($kardexRegistros);
    }

    public function store(KardexSeguimientoRequest $request)
    {
        DB::connection()->beginTransaction();
        try {
            $kardexRegistro = (new KardexSeguimiento())->saveData($request);
            DB::connection()->commit();
            return new KardexSeguimientoResource($kardexRegistro);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(KardexSeguimiento $kardexRegistro) {}

    public function update(KardexSeguimientoRequest $request, KardexSeguimiento $seguimiento)
    {
        DB::connection()->beginTransaction();
        try {
            $seguimiento->saveData($request);
            DB::connection()->commit();
            return new KardexSeguimientoResource($seguimiento);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(KardexSeguimiento $seguimiento)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $seguimiento->deleteData();
            DB::connection()->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    private function getData($request)
    {
        return KardexSeguimiento::with([
            'Empleado',
            'SolucionAdministraciones',
            'MedicamentoAdministraciones',
            'SolicitudesEjecutadas',
            'InterconsultasEjecutadas',
            'IntervencionesEjecutadas',
        ])
            ->when($request->IdKardex, function ($query, $IdKardex) {
                return $query->where('IdKardex', $IdKardex);
            })
            ->orderBy('FechaApertura', 'desc');
    }
}
