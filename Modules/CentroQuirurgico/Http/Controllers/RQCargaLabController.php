<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\CentroQuirurgico\Http\Resources\RQCardioShowResource;
use Modules\CentroQuirurgico\Http\Resources\RQCargaLabListResource;
use Modules\CentroQuirurgico\Models\RQCargaLab;

class RQCargaLabController extends Controller
{
    public function index(Request $request)
    {
        $records = $this->getData($request)->paginate($request->per_page ?? 10);
        return RQCargaLabListResource::collection($records);
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();
            $record = (new RQCargaLab())->saveData($request->all());
            DB::commit();
            return response()->json(['message' => 'Registro creado con éxito'], 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public function show(RQCargaLab $seguimiento)
    {
        return response()->json(RQCardioShowResource::make($seguimiento));
    }

    public function update(Request $request, RQCargaLab $seguimiento)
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

    public function destroy(RQCargaLab $seguimiento)
    {
        try {
            DB::beginTransaction();
            DB::commit();
            return response()->json(['message' => 'Registro eliminado con éxito'], 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    private function getData($request)
    {
        $query = RQCargaLab::query();

        // isset($request->fechaInicio) && $query->whereDate('created_at', '>=', $request->fechaInicio);
        // isset($request->fechaFin) && $query->whereDate('created_at', '<=', $request->fechaFin);
        // isset($request->idCuenta) && $query->where('IdCuenta', $request->idCuenta);
        // isset($request->hc) && $query->whereHas('Paciente', function ($q) use ($request) {
        //     $q->where('NroDocumento', 'like', "%$request->hc%");
        // });
        return $query;
    }
}
