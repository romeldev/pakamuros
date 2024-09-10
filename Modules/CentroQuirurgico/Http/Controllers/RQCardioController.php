<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\CentroQuirurgico\Http\Requests\RQCardioRequest;
use Modules\CentroQuirurgico\Http\Resources\RQSeguimientoListResource;
use Modules\CentroQuirurgico\Http\Resources\RQCardioShowResource;
use Modules\CentroQuirurgico\Models\RQCardiologico;

class RQCardioController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->getData($request);
        $perPage = $request->per_page ?? 10;

        return RQSeguimientoListResource::collection($query->paginate($perPage));
    }

    public function store(RQCardioRequest $request)
    {
        try {
            DB::beginTransaction();
            $record = (new RQCardiologico())->saveData($request->all());
            DB::commit();
            return response()->json(['message' => 'Registro creado con éxito'], 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public function show(RQCardiologico $seguimiento)
    {
        return response()->json(RQCardioShowResource::make($seguimiento));
    }

    public function update(Request $request, RQCardiologico $seguimiento)
    {
        try {
            DB::beginTransaction();
            $record = $seguimiento->saveData($request->all());
            DB::commit();
            return response()->json(['message' => 'Registro actualizado con éxito'], 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public function destroy(RQCardiologico $seguimiento)
    {
        try {
            DB::beginTransaction();
            $seguimiento->fisico()->delete();
            $seguimiento->laboratorio()->delete();
            $seguimiento->antecedente()->delete();
            $seguimiento->delete();
            DB::commit();
            return response()->json(['message' => 'Registro eliminado con éxito'], 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public function export(RQCardiologico $seguimiento, $format)
    {
        dd($seguimiento->toArray());
        $data = RQCardioShowResource::make($seguimiento);
        return $data;
    }

    private function getData($request)
    {
        $query = RQCardiologico::with([
            'Tipo',
            'Paciente',
            'EspecialidadMedica',
            'EspecialidadQX',
            'Diagnostico',
            'Procedimiento',
            'TipoRiesgo'
        ]);

        isset($request->fechaInicio) && $query->whereDate('created_at', '>=', $request->fechaInicio);
        isset($request->fechaFin) && $query->whereDate('created_at', '<=', $request->fechaFin);
        isset($request->idCuenta) && $query->where('IdCuenta', $request->idCuenta);
        isset($request->hc) && $query->whereHas('Paciente', function ($q) use ($request) {
            $q->where('NroDocumento', 'like', "%$request->hc%");
        });
        return $query;
    }
}
