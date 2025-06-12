<?php

namespace Modules\Repositorio\Services\Fhir\Handlers;

use App\SIGH\Models\Common\Atencion;
use Illuminate\Support\Facades\Http;
use Modules\Repositorio\Models\FhirSync;
use Modules\Repositorio\Services\Fhir\FhirInterfaceService;
use Modules\Repositorio\Services\Fhir\FhirServerService;

class BundleIpsSyncHandler implements FhirSyncHandler
{
    protected FhirInterfaceService $fhirInterfaceService;
    protected FhirServerService $fhirServerService;

    public function __construct(FhirInterfaceService $fhirInterfaceService, FhirServerService $fhirServerService)
    {
        $this->fhirInterfaceService = $fhirInterfaceService;
        $this->fhirServerService = $fhirServerService;
    }


    public function handle(FhirSync $sync): void
    {
        $atencion = Atencion::find($sync->entity_id);

        $reqResource = $this->fhirInterfaceService->client()->get('/Bundle/IPS/' . $sync->entity_id);

        if($reqResource->status() !== 200) {
            throw new \Exception('Failed to fetch Bundle IPS resource: HTTP_STATUS ' . $reqResource->status());
        }

        $payloadResource = $reqResource->json();

        // Obtener el paciente sincronizado (si existe en local)
        $syncPatient = FhirSync::firstOrNew([
            'res_type' => 'Patient',
            'entity_type' => 'Paciente',
            'entity_id' => $atencion->IdPaciente,
            'server_id' => $sync->server_id,
        ]);

        if($syncPatient->res_id) {
            $hasRequest = !!($payloadResource['entry'][2]['request'] ?? null);
            if($hasRequest) {
                $payloadResource['entry'][2]['request'] = [
                    'method' => 'PUT',
                    'url' => 'Patient/' . $syncPatient->res_id,
                ];
            }
        }

        // $res = $this->fhirServerService->client()->post("/", $payloadResource);
        // $res = $this->fhirServerService->client()->post("http://192.168.27.36:81/fhir", $payloadResource);

        // $res = Http::withHeaders(['Content-Type' => 'application/fhir+json'])
        //     ->post("/", $payloadResource);

        $res = Http::post($this->fhirServerService->getBaseUrl(), $payloadResource);
        // $res = Http::post("http://192.168.27.36:81/fhir", $payloadResource);

        if(!$res->successful()) {
            \Log::error('Failed to sync Bundle IPS', [
                'url' => $this->fhirServerService->getBaseUrl(),
                'status' => $res->status(),
                'body' => $res->body(),
                'payload' => $payloadResource,
            ]);
            throw new \Exception('Failed to sync Bundle IPS: HTTP_STATUS ' . $res->status());
        }

        $data = $res->json();

        // $data = $this->getBundleIpsResponseFake(); // only test

        $operations = $this->extractOperations($data);

        $opBundle = $operations->where('res_type', 'Bundle')->first();


        if(!$opBundle) {
            throw new \Exception('Bundle resource not found in the response');
        }

        $sync->status = FhirSync::STATUS_SUCCESS;
        $sync->res_id = $opBundle->res_id;
        $sync->res_version_id = $opBundle->res_version_id;
        $sync->res_last_modified = $opBundle->res_last_modified;
        $sync->save();

        $opPatient = $operations->where('res_type', 'Patient')->first();

        if($opPatient) {

            if(!$syncPatient->exists) {
                $syncPatient->status = FhirSync::STATUS_SUCCESS;
                $syncPatient->res_id = $opPatient->res_id;
                $syncPatient->res_version_id = $opPatient->res_version_id;
                $syncPatient->res_last_modified = $opPatient->res_last_modified;
                $syncPatient->save();
            }
        }
    }


    private function extractOperations($data) : \Illuminate\Support\Collection
    {
        $entries = collect($data['entry'] ?? []);

        $operations = $entries->map(function ($entry) {
            $response = $entry['response'] ?? [];
            $status = $response['status'] ?? 'Unknown';

            $status = $entry['response']['status'] ?? 'Unknown';
            $location = $entry['response']['location'] ?? '';
            $locationsParts = explode('/', $location);

            $resType = $locationsParts[0] ?? null;
            $resId = $locationsParts[1] ?? null;

            return (object) [
                'status' => $status,
                'res_type' => $resType,
                'res_id' => $resId,
                'res_version_id' => $response['etag'] ?? null,
                'res_last_modified' => $response['lastModified'] ?? null,
            ];

        });

        return $operations;
    }

    private function getBundleIpsResponseFake(): array
    {
        return [
            "resourceType" => "Bundle",
            "id" => "c8190b58-7347-4822-be3f-1e9afc307775",
            "type" => "transaction-response",
            "link" => [
                [
                    "relation" => "self",
                    "url" => "http://localhost:81/fhir"
                ]
            ],
            "entry" =>  [
                [
                    "response" =>  [
                        "status" => "201 Created",
                        "location" => "DocumentReference/1/_history/1",
                        "etag" => "1",
                        "lastModified" => "2025-06-02T15:53:59.324+00:00",
                        "outcome" =>  [
                            "resourceType" => "OperationOutcome",
                            "issue" => [
                                [
                                    "severity" => "information",
                                    "code" => "informational",
                                    "details" => [
                                    "coding" => [
                                            [
                                                "system" => "https://hapifhir.io/fhir/CodeSystem/hapi-fhir-storage-response-code",
                                                "code" => "SUCCESSFUL_CREATE",
                                                "display" => "Create succeeded.",
                                            ]
                                        ]
                                    ],
                                    "diagnostics" => "Successfully created resource \"DocumentReference/1/_history/1\". Took 75ms."
                                ]
                            ]
                        ]
                    ]
                ],
                [
                    "response" =>  [
                        "status" => "201 Created",
                        "location" => "Bundle/2/_history/1",
                        "etag" => "1",
                        "lastModified" => "2025-06-02T15:53:59.324+00:00",
                        "outcome" =>  [
                            "resourceType" => "OperationOutcome",
                            "issue" => [
                                [
                                    "severity" => "information",
                                    "code" => "informational",
                                    "details" => [
                                        "coding" => [
                                            [
                                                "system" => "https://hapifhir.io/fhir/CodeSystem/hapi-fhir-storage-response-code",
                                                "code" => "SUCCESSFUL_CREATE",
                                                "display" => "Create succeeded.",
                                            ]
                                        ]
                                    ],
                                    "diagnostics" => "Successfully created resource \"Bundle/2/_history/1\". Took 11ms.",
                                ]
                            ]
                        ]
                    ]
                ],
                [
                    "response" =>  [
                        "status" => "201 Created",
                        "location" => "Patient/3/_history/1",
                        "etag" => "1",
                        "lastModified" => "2025-06-02T15:53:59.324+00:00",
                        "outcome" =>  [
                            "resourceType" => "OperationOutcome",
                            "issue" => [
                                [
                                    "severity" => "information",
                                    "code" => "informational",
                                    "details" => [
                                        "coding" => [
                                            [
                                                "system" => "https://hapifhir.io/fhir/CodeSystem/hapi-fhir-storage-response-code",
                                                "code" => "SUCCESSFUL_CREATE",
                                                "display" => "Create succeeded.",
                                            ]
                                        ]
                                    ],
                                    "diagnostics" => "Successfully created resource \"Patient/3/_history/1\". Took 7ms.",
                                ]
                            ]
                        ]
                    ]   
                ]
            ]
        ];  
    }
}