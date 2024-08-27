<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\CentroQuirurgico\Http\Requests\RQCardioRequest;
use Modules\CentroQuirurgico\Http\Resources\RQSeguimientoListResource;
use Modules\CentroQuirurgico\Http\Resources\RQCardioShowResource;
use Modules\CentroQuirurgico\Models\RQOtro;

class RQOtroController extends Controller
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
            $record = (new RQOtro())->saveData($request->all());
            DB::commit();
            return response()->json(['message' => 'Registro creado con éxito'], 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public function show(RQOtro $seguimiento)
    {
        return response()->json(RQCardioShowResource::make($seguimiento));
    }

    public function update(Request $request, RQOtro $seguimiento)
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

    public function destroy(RQOtro $seguimiento)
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

    public function export(RQOtro $seguimiento, $format)
    {
        dd($seguimiento->toArray());
        $data = RQCardioShowResource::make($seguimiento);
        return $data;
    }

    private function getData($request)
    {
        $query = RQOtro::with([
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
