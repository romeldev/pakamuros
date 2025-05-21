<?php

namespace Modules\Fhir\Http\Controllers;

use App\Http\Controllers\Controller;
use App\SIGH\Models\Common\Paciente;
use Modules\Fhir\Http\Resources\ConsentimientoResource;

class ConcentimientoController extends Controller
{
    public function getPaciente(Paciente $paciente)
    {
        return new ConsentimientoResource($paciente);
    }
}
