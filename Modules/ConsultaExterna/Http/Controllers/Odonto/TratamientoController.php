<?php

namespace Modules\ConsultaExterna\Http\Controllers\Odonto;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\ConsultaExterna\Http\Requests\Odonto\TratamientoRequest;
use Modules\ConsultaExterna\Http\Resources\Odonto\PreProcDienteResource;
use Modules\ConsultaExterna\Http\Resources\Odonto\TratamientoResource;
use Modules\ConsultaExterna\Models\Odonto\CondicionDiente;
use Modules\ConsultaExterna\Models\Odonto\DiagnosticoTratamiento;
use Modules\ConsultaExterna\Models\Odonto\Evaluacion;
use Modules\ConsultaExterna\Models\Odonto\FactCatTratamientoTratamiento;
use Modules\ConsultaExterna\Models\Odonto\Tratamiento;

class TratamientoController extends Controller
{

    public function records(Evaluacion $evaluacion)
    {
        $records = Tratamiento::with(['especialista'])->where('evaluacion_id', $evaluacion->id)->get();
        return TratamientoResource::collection($records);
    }

    public function store(TratamientoRequest $request, Evaluacion $evaluacion)
    {
        DB::beginTransaction();
        try {
            $diagnosticos = $request->diagnosticos;
            $tratamientos = $request->tratamientos;
            $userId = auth()->user()->IdEmpleado;
            $request->merge(['especialista_id' => $userId]);
            $tratamiento = new Tratamiento($request->all());
            $tratamiento->evaluacion()->associate($evaluacion);
            $tratamiento->save();
            $tratamiento->syncDiagnosticos($diagnosticos);
            $tratamiento->syncFactCatTratamientos($tratamientos);
            $dientes = $request->dientes;
            CondicionDiente::storeCondicionesDientes($dientes, $evaluacion->id, $tratamiento->id);
            auditStore('ce_odont_tratamientos','Registrar', $tratamiento->id, $tratamiento->toJson(), false);
            DB::commit();
            return new TratamientoResource($tratamiento);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function lastCondDental(Evaluacion $evaluacion)
    {
        $lastTratamiento = $evaluacion->tratamientos()->orderBy('created_at', 'desc')->first();
        $dientesIni = $evaluacion->dientesIniciales->groupBy('diente_id')->map(function ($item) {
            return new PreProcDienteResource($item);
        });
        $dientesActuales = (isset($lastTratamiento['condDientes'])) ?
            $lastTratamiento->condDientes->groupBy('diente_id')->map(function ($item) {
                return new PreProcDienteResource($item);
            }) : $dientesIni;
        return $dientesActuales;
    }
}
