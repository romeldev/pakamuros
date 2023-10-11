<?php

namespace Modules\SISPRO\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\SISPRO\Http\Requests\PeriodoRequest;
use Modules\SISPRO\Http\Requests\PeriodoAbrirRequest;
use Modules\SISPRO\Http\Requests\PeriodoCerrarRequest;
use Modules\SISPRO\Http\Resources\PeriodoResource;
use Modules\SISPRO\Models\Periodo;

class PeriodoController extends Controller
{
    public function index(Request $request)
    {
        $data = Periodo::query()
            ->with(['UsuarioApertura', 'UsuarioCierre'])
            ->orderBy('Anio', 'desc')
            ->orderBy('Mes', 'desc')
            ->paginate($request->itemsPerPage?? 10)
            ;

        return PeriodoResource::collection($data);
    }

    public function store(PeriodoRequest $request)
    {
        DB::connection('sispro')->beginTransaction();
        try {
            $periodo = (new Periodo())->saveData($request);
            // return new PeriodoResource($periodo);
            DB::connection('sispro')->commit();
            return new PeriodoResource($periodo);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(PeriodoRequest $request, Periodo $periodo)
    {
        DB::connection('sispro')->beginTransaction();
        try {
            $periodo->saveData($request);
            // return new PeriodoResource($periodo);
            DB::connection('sispro')->commit();
            return new PeriodoResource($periodo);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(Periodo $periodo)
    {
        DB::connection('sispro')->beginTransaction();
        try {
            $deleted = $periodo->deleteData();
            // return response()->json(['data' => $deleted]);
            DB::connection('sispro')->commit();
            return response()->json(['data' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function abrir(PeriodoAbrirRequest $request, Periodo $periodo)
    {
        DB::connection('sispro')->beginTransaction();
        try {
            $periodo->abrir();
            // return new PeriodoResource($periodo);
            DB::connection('sispro')->commit();
            return new PeriodoResource($periodo);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function cerrar(PeriodoCerrarRequest $request, Periodo $periodo)
    {
        DB::connection('sispro')->beginTransaction();
        try {
            $periodo->cerrar();
            // return new PeriodoResource($periodo);
            DB::connection('sispro')->commit();
            return new PeriodoResource($periodo);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function reapertura(PeriodoAbrirRequest $request, Periodo $periodo)
    {
        DB::connection('sispro')->beginTransaction();
        try {
            $periodo->reapertura();
            // return new PeriodoResource($periodo);
            DB::connection('sispro')->commit();
            return new PeriodoResource($periodo);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}

