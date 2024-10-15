<?php

namespace Modules\Center\Core\Fhir;

use App\SIGH\Models\Common\AtencionDiagnostico;

class Condition
{
    protected AtencionDiagnostico $entity;

    protected array $resource;

    protected string $baseUrl = 'https://center.pakamuros.pe/fhir';

    protected Organization $organization;

    protected Encounter $encounter;

    protected Patient $patient;

    public function __construct(
        ?Organization $organization = null,
        ?Encounter $encounter = null,
        ?Patient $patient = null
    )
    {
        $this->resource = [];
        $this->entity = new AtencionDiagnostico();

        $this->setOrganization($organization?? new Organization());
        $this->setEncounter($encounter?? new Encounter());
        $this->setPatient($patient?? new Patient());
    }

    public function setOrganization(Organization $organization)
    {
        $this->organization = $organization;
    }

    public function setEntity(AtencionDiagnostico $entity)
    {
        $this->entity = $entity;
    }

    public function setEncounter(Encounter $encounter)
    {
        $this->encounter = $encounter;
    }

    public function setPatient(Patient $patient)
    {
        $this->patient = $patient;
    }

    public function getFhirId()
    {
        return implode('-', [
            $this->encounter->getOrganization()->getFhirId(),
            'DX',
            $this->entity->IdAtencionDiagnostico,
        ]);
    }

    public function getResource()
    {
        return $this->resource;
    }

    public function generate()
    {
        $status = $this->calStatus();

        $this->resource = [
            "resourceType" => "Condition",
            "id" => $this->getFhirId(),
            "clinicalStatus" => [
                "coding" => [
                    [
                        "system" => "http://terminology.hl7.org/CodeSystem/condition-clinical",
                        "code" => $status['clinical']
                    ]
                ]
            ],
            "verificationStatus" => [
                "coding" => [
                    [
                        "system" => "http://terminology.hl7.org/CodeSystem/condition-ver-status",
                        "code" => $status['verification']
                    ]
                ]
            ],
            "code" => [
                "coding" => [
                    [
                        "system" => "http =>//hl7.org/fhir/sid/icd-10",
                        "code" => $this->entity->Diagnostico->Codigo,
                        "display" => $this->entity->Diagnostico->Descripcion,
                    ]
                ]
            ],
            "subject" => [
                "reference" => "Patient/{$this->encounter->getPatient()->getFhirId()}"
            ],
            "encounter" => [
                "reference" => "Encounter/{$this->encounter->getFhirId()}"
            ],
        ];

        return $this->resource;
    }

    public function calStatus()
    {
        // P: presuntivo:     provisional   active  
        // D: confirmado:     confirmed     active
        // R: repetitivo:     confirmed     recurrence

        $clinical = "";
        $verification = "";
        switch($this->entity->SubClasificacionDx->Codigo) {
            case "P":
                $clinical = "active";
                $verification = "provisional";
                break;
            case "D":
                $clinical = "active";
                $verification = "confirmed";
                break;
            case "R":
                $clinical = "recurrence";
                $verification = "confirmed";
                break;
        }

        return [
            'clinical' => $clinical,
            'verification' => $verification
        ];
    }
}
