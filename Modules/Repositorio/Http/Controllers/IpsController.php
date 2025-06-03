<?php

namespace Modules\Repositorio\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Repositorio\Models\FhirServer;
use Modules\Repositorio\Services\Fhir\RepositoryService;

class IpsController extends Controller
{
    protected RepositoryService $repositoryService;

    public function __construct(RepositoryService $repositoryService)
    {
        $this->repositoryService = $repositoryService;
    }

    public function docsCount(Request $request)
    {
        $this->repositoryService->setFhirServer(FhirServer::findOrFail(2));
        return $this->repositoryService->getDocsCount($request->nroDocumento);
    }

    public function docs(Request $request)
    {
        $this->repositoryService->setFhirServer(FhirServer::findOrFail(2));
        return $this->repositoryService->getITI67($request->nroDocumento, $request->page ?? 1, $request->size ?? 3);
    }

    public function bundle(string $id)
    {
        $this->repositoryService->setFhirServer(FhirServer::findOrFail(2));
        $data = $this->repositoryService->getITI68($id);
        return response()->json(['data' => $data]);
    }
}
