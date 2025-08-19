<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Validation\ValidationException;
use Modules\Common\Http\Requests\InterconsultaDiagnosticoRequest;
use Modules\Common\Models\Interconsulta;
use Modules\Common\Models\InterconsultaDiagnostico;

class InterconsultaRespuestaController extends Controller
{

    public function saveDiagnostico(InterconsultaDiagnosticoRequest $request, Interconsulta $interconsulta)
    {

        $exists = $interconsulta->interconsultaDiagnosticos()
            ->where('IdDiagnostico', $request->IdDiagnostico)
            ->where('Tipo', InterconsultaDiagnostico::TIPO_RESPUESTA)
            ->exists();

        if($exists) {
            throw ValidationException::withMessages([
                'IdDiagnostico' => ['El diagnóstico ya ha sido registrado.'],
            ]);
        }

        $diagnostico = InterconsultaDiagnostico::create([
            'IdDiagnostico' => $request->IdDiagnostico,
            'Tipo' => InterconsultaDiagnostico::TIPO_RESPUESTA,
        ]);



        
        return response()->json($request->all());
        
    }
}
