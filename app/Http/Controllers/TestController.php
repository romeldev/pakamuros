<?php
namespace App\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use Illuminate\Support\Facades\Http;
use Modules\Repositorio\Models\FhirServer;
use Modules\Repositorio\Models\FhirSync;
use Modules\Repositorio\Services\Fhir\FhirInterfaceService;
use Modules\Repositorio\Services\Fhir\RepositoryService;
use Modules\Repositorio\Services\Fhir\FhirSyncHandlerFactory;
use Modules\Repositorio\Services\Fhir\FhirSyncService;

class TestController extends Controller
{
    protected FhirInterfaceService $fhirInterfaceService;
    protected FhirSyncService $fhirSyncService;
    protected FhirSyncHandlerFactory $fhirSyncHandlerFactory;
    protected RepositoryService $repositoryService;

    public function __construct(
        FhirSyncService $fhirSyncService,
        FhirInterfaceService $fhirInterfaceService,
        FhirSyncHandlerFactory $fhirSyncHandlerFactory,
        RepositoryService $repositoryService
    )
    {
        $this->fhirSyncService = $fhirSyncService;
        $this->fhirInterfaceService = $fhirInterfaceService;
        $this->fhirSyncHandlerFactory = $fhirSyncHandlerFactory;
        $this->repositoryService = $repositoryService;
    }

    public function index()
    {

        $fhirSync = FhirSync::find(2);
        $this->fhirSyncHandlerFactory->make($fhirSync)->handle($fhirSync);

        dd('testing...');

        
        // $atenciones = $this->atencionesCeFinalizadas('27663381');
        // foreach($atenciones as $atencion)
        // {
        //     $this->fhirSyncService->register('Bundle:IPS','Atencion', $atencion->IdAtencion, 1);
        // }
        // dd('Sync registered successfully');


        // $this->fhirSyncService->register('Bundle:IPS','Atencion', "377734", 1);
        // dd('Sync registered successfully');


        // $idEntity = 718610;
        // $atencion = Atencion::find($idEntity);
        // $res = $this->fhirInterfaceService->client()->get('/Ips/718610');
        // dd($res->status(), $res->json());


        // $fhirSync = FhirSync::find(9);
        // $this->fhirSyncHandlerFactory->make($fhirSync)->handle($fhirSync);

        // dd($fhirSync->toArray());

       

        // $this->repositoryService->setFhirServer(FhirServer::find(2));

        // $docs = $this->repositoryService->getITI68('72918104');
        // dd($docs);

        // $doc = $this->repositoryService->getITI67('37');
        // dd($doc);


        // $atencionFull = Atencion::where('IdTipoServicio', 1)->where('idEstadoAtencion', '<>', '0')
        //     ->whereNotNull('FechaEgreso')
        //     ->has('AtencionDiagnosticos', '>', 1)
        //     ->has('Recetas', '>', 1)
        //     ->first();

        // dd($atencionFull->IdAtencion);

        // $this->deleteAllDocumentReference();
        // $this->deletePatientFormFhirServer();
        // dd('delete all documents, bundles and patients');

    }

    public function atencionesCeFinalizadas($nroDocumento)
    {
        $atenciones = Atencion::whereHas('Paciente', function($query) use ($nroDocumento) {
            $query->where('NroDocumento', $nroDocumento);
        })
        ->where('IdTipoServicio', 1) // 1 = Consulta Externa
        ->has('AtencionDiagnosticos')
        ->whereNotNull('FechaEgreso')
        ->get();

        return $atenciones;
    }

    public function deleteAllDocumentReference()
    {
        $resPatients = Http::get('http://localhost:81/fhir/DocumentReference');

        $entries = $resPatients->json()['entry'] ?? [];


        foreach($entries as $entry)
        {
            $pathBundle = $entry['resource']['content'][0]['attachment']['url'] ?? null;

            // eliminar el bundle asociado al documento
            $deleteBundle = Http::delete('http://localhost:81/fhir/'.$pathBundle);

            // eliminar el documento
            Http::delete($entry['fullUrl']);
        }
    }

    public function deletePatientFormFhirServer()
    {
        $resPatients = Http::get('http://localhost:81/fhir/Patient');

        $entries = $resPatients->json()['entry'] ?? [];

        foreach($entries as $entry)
        {
            $res = Http::delete($entry['fullUrl']);
            // dd($res->status(), $res->json());
        }
    }
}
