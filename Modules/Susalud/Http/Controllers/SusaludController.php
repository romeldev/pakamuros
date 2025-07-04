<?php

namespace Modules\Susalud\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Susalud\Http\Requests\ConsultaPacienteRegafiRequest;
use Modules\Susalud\Services\Siteds\ConsultaPacienteRegafiService;

class SusaludController extends Controller
{
    // consulta un paciente desde el registro de afiliados por numero de doucmento
    public function consultaPacienteRegafi(ConsultaPacienteRegafiRequest $request, ConsultaPacienteRegafiService $service)
    {
        $paciente =  $service->consultar($request->toArray());

        if(!$paciente) {
            return response()->json(['message' => 'Paciente no encontrado'], 404);
        }

        return response()->json([
            'data' => $paciente,
            'message' => 'Paciente encontrado exitosamente'
        ]);
    }
}
