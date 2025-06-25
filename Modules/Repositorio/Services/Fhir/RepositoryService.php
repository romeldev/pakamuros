<?php

namespace Modules\Repositorio\Services\Fhir;

class RepositoryService
{
    protected FhirServerService $fhirServerService;

    public function __construct(FhirServerService $fhirServerService)
    {
        $this->fhirServerService = $fhirServerService;
    }

    public function getDocsCount(string $nroDocument): array
    {
        $res = $this->fhirServerService->client()->get("/DocumentReference", [
            'patient.identifier' => $nroDocument,
            '_summary' => 'count',
        ]);

        if (!$res->ok()) {
            throw new \Exception("Error fetching document count: " . $res->body());
        }

        $resData = $res->json();
        $total = $resData['total'] ?? 0;

        return [
            'total' => $total
        ];
    }

    public function getITI67(string $nroDocument, int $page = 1, int $size=3 ) : array
    {
        $offset = ($page - 1) * $size;

        // $res = $this->client()->get("/DocumentReference?patient.identifier={$nroDocument}&_count={$size}&_getpagesoffset={$offset}");

        $res = $this->fhirServerService->client()->get("/DocumentReference", [
            'patient.identifier' => $nroDocument,
            '_count' => $size,
            '_getpagesoffset' => $offset,
        ]);

        if (!$res->ok()) {
            throw new \Exception("Error fetching documents: " . $res->body());
        }

        $resData = $res->json(); 

        $entries = $resData['entry'] ?? [];


        $nextLink = collect($resData['link'] ?? [])
            ->where('relation', 'next')
            ->first();
        $hasMore = !empty($nextLink);

        $docs = [];

        foreach ($entries as $entry) {
            $resource = $entry['resource'] ?? [];

            $doc = [
                'id' => null,
                'version_id' => null,
                'last_updated' => null,
                'custodian_name' => null,
                'custodian_ipress' => null,
                'period_start' => null,
                'period_end' => null,
                'bundle_id' => null,
                'service_name' => null,
                'service_upss' => null,
            ];

            $doc['id'] = $resource['id'] ?? null;
            $doc['version_id'] = $resource['meta']['versionId'] ?? null;
            $doc['last_updated'] = $resource['meta']['lastUpdated'] ?? null;

            // Extract custodian information
            $custodiamReference = $resource['custodian']['reference'] ?? null;



            if($custodiamReference && strpos($custodiamReference, 'Organization/') === 0) {
                $organization = $this->getCustodian($custodiamReference);
                $doc['custodian_name'] = $organization['name'] ?? null;
                $doc['custodian_ipress'] = $organization['identifier'] ?? null;
            }else {

                $custodiamReferenceId = str_replace('#', '', $custodiamReference);
                $organization = collect($resource['contained']??[])->where('id', $custodiamReferenceId)->first();
                $doc['custodian_name'] = $organization['name'] ?? null;
                if($organization) {
                    $ipress = collect($organization['identifier'] ?? [])->where('system', 'https://www.gob.pe/minsa/RENHICE/fhir/CodeSystem/RENIPRESS')->first();
                    $doc['custodian_ipress'] = $ipress['value'] ?? null;
                }
            }


            // urn:sivsa:sid:documentreference:cita
            $identifierSystem = $resource['identifier'][0]['system'] ?? '';

            if(strpos($identifierSystem, 'urn:sivsa:sid:documentreference') === 0){
                $organization = $this->getCustodian('Organization/29');
                $doc['custodian_name'] = $organization['name'] ?? null;
                $doc['custodian_ipress'] = $organization['identifier'] ?? null;
            }


            // fecha de inicio y fin
            $period = $resource['context']['period'] ?? [];

            if(count($period)){
                $doc['period_start'] = $period['start'] ?? null;
                $doc['period_end'] = $period['end'] ?? null;
            }{
                $doc['period_start'] = $resource['meta']['lastUpdated'] ?? null;
                $doc['period_end'] = $resource['meta']['lastUpdated'] ?? null;
            }


            // servicio de atencion
            $service = $resource['context']['practiceSetting'] ?? null;
            if($service) {
                $ups = collect($service['coding'] ?? [])->first();
                $doc['service_upss'] = $ups['code'] ?? null;
                $doc['service_name'] = $ups['display'] ?? null;
            }

            $bundleUrl = $resource['content'][0]['attachment']['url'] ?? [];
            $bundleUrlParts = explode('/', $bundleUrl);
            $doc['bundle_id'] = $bundleUrlParts[1] ?? null;

            $docs[] = $doc;
        }

        return [
            'has_more' => $hasMore,
            'items' => $docs,
        ];
    }

    public function getITI68(string $bundleId) : array
    {
        $res = $this->fhirServerService->client()->get("/Bundle/{$bundleId}");

        if (!$res->ok()) {
            throw new \Exception("Error fetching bundle: " . $res->body());
        }

        $entries = collect($res->json()['entry'] ?? []);

        $allergies = $entries->where('resource.resourceType', 'AllergyIntolerance')->map(function ($entry) {
            return [
                'status' => $entry['resource']['clinicalStatus']['coding'][0]['code'] ?? null,
                'verification' => $entry['resource']['verificationStatus']['coding'][0]['code'] ?? null,
                'text' => $entry['resource']['code']['text'] ?? null,
            ];
        })->values()->toArray();

        $conditions = $entries->where('resource.resourceType', 'Condition')->map(function ($entry) {
            return [
                'verification' => $entry['resource']['verificationStatus']['coding'][0]['code'] ?? null,
                'cieCode' => $entry['resource']['code']['coding'][0]['code'] ?? null,
                'cieName' => $entry['resource']['code']['coding'][0]['display'] ?? null,
            ];
        })->values()->toArray();

        $medications = $entries->where('resource.resourceType', 'MedicationStatement')->map(function ($entry) {
            return [
                'status' => $entry['resource']['status'] ?? null,
                'text' => $entry['resource']['medicationCodeableConcept']['text'] ?? null,
                'dosageText' => $entry['resource']['dosage'][0]['text'] ?? null,
                'dosageRoute' => $entry['resource']['dosage'][0]['route']['text'] ?? null,
            ];
        })->values()->toArray();

        $practitioner = $entries->where('resource.resourceType', 'Practitioner')->first();

        if($practitioner) {
            $given = $practitioner['resource']['name'][0]['given'] ?? null;
            $practitioner = [
                'docTypeId' => $practitioner['resource']['identifier'][0]['type']['coding'][0]['code'] ?? null,
                'docNumber' => $practitioner['resource']['identifier'][0]['value'] ?? null,
                'lastName' => $practitioner['resource']['name'][0]['family'] ?? null,
                'firstName' => $given ? implode(' ', $given) : null,
                'qualId' => $practitioner['resource']['qualification'][0]['identifier'][0]['value'] ?? null,
                'qualCode' => $practitioner['resource']['qualification'][0]['code']['coding'][0]['code'] ?? null,
            ];
        }

        $patient = $entries->where('resource.resourceType', 'Patient')->first();

        if($patient) {
            $given = $patient['resource']['name'][0]['given'] ?? null;
            $patient = [
                'docTypeId' => $patient['resource']['identifier'][0]['type']['coding'][0]['code'] ?? null,
                'docNumber' => $patient['resource']['identifier'][0]['value'] ?? null,
                'lastName' => $patient['resource']['name'][0]['family'] ?? null,
                'firstName' => $given ? implode(' ', $given) : null,
                'gender' => $patient['resource']['gender'] ?? null,
                'birthDate' => $patient['resource']['birthDate'] ?? null,
            ];
        }

        return [
            'patient' => $patient,
            'practitioner' => $practitioner,
            'allergies' => $allergies,
            'conditions' => $conditions,
            'medications' => $medications,
        ];
    }

    

    public function getCustodian(string $pathId)
    {
        $res = $this->fhirServerService->client()->get("/{$pathId}");

        if (!$res->ok()) {
            throw new \Exception("Error fetching organization: " . $res->body());
        }

        $organization = $res->json();

        return [
            'id' => $organization['id'] ?? null,
            'name' => $organization['name'] ?? null,
            'type' => collect($organization['type'] ?? [])->pluck('text')->first(),
            'identifier' => collect($organization['identifier'] ?? [])->pluck('value')->first(),
        ];
    }
    
    
}
