<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Common\Http\Requests\InterconsultaDiagnosticoRequest;
use Modules\Common\Http\Resources\InterconsultaDiagnosticoResource;
use Modules\Common\Models\InterconsultaDiagnostico;

class InterconsultaDiagnosticoController extends Controller
{

    public function store(InterconsultaDiagnosticoRequest $request)
    {
        $interconsultaDiagnostico = new InterconsultaDiagnostico();
        $interconsultaDiagnostico->IdInterconsulta = $request->IdInterconsulta;
        $interconsultaDiagnostico->IdDiagnostico = $request->IdDiagnostico;
        $interconsultaDiagnostico->IdSubclasificacionDx = $request->IdSubclasificacionDx;
        $interconsultaDiagnostico->Tipo = $request->Tipo;
        $interconsultaDiagnostico->save();
        
        return new InterconsultaDiagnosticoResource($interconsultaDiagnostico);
        
    }

    public function update(InterconsultaDiagnosticoRequest $request, InterconsultaDiagnostico $interconsultaDiagnostico)
    {




        
        return response()->json($interconsultaDiagnostico);
        
    }
}
