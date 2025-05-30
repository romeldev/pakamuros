<?php

namespace Modules\Fhir\Http\Controllers;

use App\Http\Controllers\Controller;
use App\SIGH\Models\Common\Paciente;
use Illuminate\Support\Facades\DB;
use Modules\Fhir\Http\Requests\ConsentimientoRequest;
use Modules\Fhir\Http\Resources\ConsentimientoPacienteResource;
use Modules\Fhir\Http\Resources\ConsentimientoResource;
use Modules\Fhir\Models\Consentimiento;

class ConsentimientoController extends Controller
{
    public function getPaciente(Paciente $paciente)
    {
        return new ConsentimientoPacienteResource($paciente);
    }

    public function store(ConsentimientoRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $consentimiento = (new Consentimiento())->saveData($request);
            // return new ConsentimientoResource($consentimiento);
            DB::connection('sigh')->commit();
            return new ConsentimientoResource($consentimiento);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Consentimiento $consentimiento)
    {
        return new ConsentimientoResource($consentimiento);
    }
}
