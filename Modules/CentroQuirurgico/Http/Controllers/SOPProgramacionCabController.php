<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\CentroQuirurgico\Http\Requests\SOPProgramacionCabRequest;
use Modules\CentroQuirurgico\Http\Resources\SOPProgramacionCabFormResource;
use Modules\CentroQuirurgico\Http\Resources\SOPProgramacionCabListResource;
use Modules\CentroQuirurgico\Models\SOPProgramacionCab;

class SOPProgramacionCabController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->getData($request);
        $data = SOPProgramacionCabListResource::collection($query->get());
        return response()->json($data);
    }

    public function store(SOPProgramacionCabRequest $request)
    {
        $userId = auth()->user()->IdEmpleado;
        $request->merge(['empleado_reg_id' => $userId]);
        DB::beginTransaction();
        try {
            $data = SOPProgramacionCab::create($request->all());
            $turnos = collect($request->turnos)->mapWithKeys(function ($item) {
                return [$item['turno_id'] => [
                    'turno_id'  => $item['turno_id'],
                    'empleado_id' => $item['empleado_id'],
                ]];
            });
            $data->turnos()->sync($turnos);
            auditStore($data);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
        return response()->json('Ok');
    }

    public function update(SOPProgramacionCab $programacionCab, SOPProgramacionCabRequest $request)
    {
        DB::beginTransaction();
        try {
            $programacionCab->update($request->all());
            $turnos = collect($request->turnos)->mapWithKeys(function ($item) {
                return [$item['turno_id'] => [
                    'turno_id'              => $item['turno_id'],
                    'empleado_id'           => $item['empleado_id'],
                ]];
            });
            $programacionCab->turnos()->sync($turnos);
            auditStore($programacionCab, 'ACTUALIZO');
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
        return response()->json('Ok');
    }

    public function show($id)
    {
        $data = SOPProgramacionCab::find($id);
        $data = new SOPProgramacionCabFormResource($data);
        return response()->json($data);
    }

    private function getData($request)
    {
        $query = SOPProgramacionCab::orderBy('fecha', 'desc');
        if (isset($request->fecha)) {
            $periodo = perdiodohelper([
                'period' => 'month',
                'month_start' => $request->fecha,
                'month_end' => $request->fecha
            ]);
            $d_start = $periodo->start;
            $d_end = $periodo->end;
        }

        isset($request->fecha) && $query->whereBetween('fecha', [$d_start, $d_end]);

        return $query;
    }
}
