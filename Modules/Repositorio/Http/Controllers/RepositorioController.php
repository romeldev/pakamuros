<?php

namespace Modules\Repositorio\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Repositorio\Http\Requests\EnviarAtencionRequest;
use Modules\Repositorio\Services\Fhir\FhirSyncService;

class RepositorioController extends Controller
{
    protected FhirSyncService $fhirSyncService;

    public function __construct(FhirSyncService $fhirSyncService)
    {
        $this->fhirSyncService = $fhirSyncService;
    }

    public function send(EnviarAtencionRequest $request)
    {
        $fhirSync = $this->fhirSyncService->register('Bundle:IPS','Atencion', $request->IdAtencion, 2);

        return response()->json(['data' => $fhirSync]);

    }
}
