<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Modules\Repositorio\Models\FhirServer;
use Modules\Repositorio\Services\Fhir\FhirInterfaceService;
use Modules\Repositorio\Services\Fhir\FhirRepositoryService;
use Modules\Repositorio\Services\Fhir\FhirSyncHandlerFactory;
use Modules\Repositorio\Services\Fhir\FhirSyncService;

class TestController extends Controller
{
    protected FhirInterfaceService $fhirInterfaceService;
    protected FhirSyncService $fhirSyncService;
    protected FhirSyncHandlerFactory $fhirSyncHandlerFactory;
    protected FhirRepositoryService $fhirRepositoryService;

    public function __construct(
        FhirSyncService $fhirSyncService,
        FhirInterfaceService $fhirInterfaceService,
        FhirSyncHandlerFactory $fhirSyncHandlerFactory,
        FhirRepositoryService $fhirRepositoryService
    )
    {
        $this->fhirSyncService = $fhirSyncService;
        $this->fhirInterfaceService = $fhirInterfaceService;
        $this->fhirSyncHandlerFactory = $fhirSyncHandlerFactory;
        $this->fhirRepositoryService = $fhirRepositoryService;
    }

    public function index()
    {
        // $idEntity = 718610;
        // $atencion = Atencion::find($idEntity);
        // $res = $this->fhirInterfaceService->client()->get('/Ips/718610');
        // dd($res->status(), $res->json());

        // 718610 ok
        // 719430 ok
        // 719415 ok
        // 719260 current

        // $this->fhirSyncService->register('Bundle:IPS','Atencion', '718610', 2);
        // $this->fhirSyncService->register('Bundle:IPS','Atencion', '719430', 2);
        // $this->fhirSyncService->register('Bundle:IPS','Atencion', '719260', 2);
        // $this->fhirSyncService->register('Bundle:IPS','Atencion', '743798', 2);
        // $this->fhirSyncService->register('Bundle:IPS','Atencion', '744431', 2);
        // $this->fhirSyncService->register('Bundle:IPS','Atencion', '961588', 2);
        // dd('Sync registered successfully');

        // $fhirSync = FhirSync::find(9);
        // $this->fhirSyncHandlerFactory->make($fhirSync)->handle($fhirSync);

        // dd($fhirSync->toArray());

        // $this->deleteAllDocumentReference();
        // $this->deletePatientFormFhirServer();
        // dd('delete all documents, bundles and patients');

        $this->fhirRepositoryService->setFhirServer(FhirServer::find(2));

        $docs = $this->fhirRepositoryService->getITI68('72918104');
        dd($docs);

        // $doc = $this->fhirRepositoryService->getITI67('37');
        // dd($doc);
    }

    public function deleteAllDocumentReference()
    {
        $resPatients = Http::get('http://localhost:81/fhir/DocumentReference');

        $entries = $resPatients->json()['entry'] ?? [];

        foreach($entries as $entry)
        {
            $pathBundle = $entry['resource']['content'][0]['attachment']['url'] ?? null;

            Http::delete('http://localhost:81/fhir/'.$pathBundle);

            Http::delete($entry['fullUrl']);
        }
    }

    public function deletePatientFormFhirServer()
    {
        $resPatients = Http::get('http://localhost:81/fhir/Patient');

        $entries = $resPatients->json()['entry'] ?? [];

        foreach($entries as $entry)
        {
            Http::delete($entry['fullUrl']);
        }
    }
}
