<?php

namespace Modules\Center\Core\Fhir;

use App\SIGH\Models\Common\RecetaDetalleFarm;

class MedicationRequest
{
    protected RecetaDetalleFarm $entity;

    protected array $resource;

    protected string $baseUrl = 'https://center.pakamuros.pe/fhir';

    protected Organization $organization;

    protected Encounter $encounter;

    protected Patient $patient;

    protected Practitioner $practitioner;

    protected string $type;

    public function __construct(
        ?Organization $organization = null,
        ?Encounter $encounter = null,
        ?Patient $patient = null,
        ?Practitioner $practitioner = null
    )
    {
        $this->resource = [];
        $this->entity = new RecetaDetalleFarm();

        $this->setOrganization($organization?? new Organization());
        $this->setEncounter($encounter?? new Encounter());
        $this->setPatient($patient?? new Patient());
        $this->setPractitioner($practitioner?? new Practitioner());
    }

    public function setType(string $type)
    {
        $this->type = $type;
    }

    public function setEntity(RecetaDetalleFarm $entity)
    {
        $this->entity = $entity;
    }

    public function setOrganization(Organization $organization)
    {
        $this->organization = $organization;
    }

    public function setEncounter(Encounter $encounter)
    {
        $this->encounter = $encounter;
    }

    public function setPatient(Patient $patient)
    {
        $this->patient = $patient;
    }

    public function setPractitioner(Practitioner $practitioner)
    {
        $this->practitioner = $practitioner;
    }

    public function getFhirId()
    {
        return implode('-', [
            $this->organization->getFhirId(),
            'MED',
            $this->entity->RecetaFarm->idReceta,
            $this->entity->idItem,
        ]);
    }

    public function getResource()
    {
        return $this->resource;
    }

    public function generate()
    {
        $this->resource = [
            "resourceType" => "MedicationRequest",
            "id" => $this->getFhirId(),
            "status" => "active",
            "intent" => "order",
           
            "encounter" => [
                "reference" => "Encounter/{$this->encounter->getFhirId()}",
            ],
            "subject" => [
                "reference" => "Patient/{$this->patient->getFhirId()}"
            ],
            "requester" => [
                "reference" => "Practitioner/{$this->practitioner->getFhirId()}"
            ],
            "medicationReference" => [
                "reference" => "Medication/DIG-{$this->entity->Item->Codigo}",
            ],
            "reasonCode" => $this->buildReasonCode(),
            "authoredOn" => $this->buildAuthoredOn(),
            "dosageInstruction" => $this->buildDosageInstruction(),
            "dispenseRequest" => $this->buildDispensedRequest(),
            "extension" => [
                $this->buildDispensedQuantity(),
            ]

            // "medicationCodeableConcept" => $this->buildMedicationCodeableConcept(),
            // "reasonReference" => [
            //     [
            //         "reference" => "Condition/54321"
            //     ]
            // ]
        ];

        return $this->resource;
    }

    public function buildDosageInstruction()
    {
        return [
            "text" => $this->entity->Indicacion2,
        ];
    }

    public function buildDispensedRequest()
    {
        $quantity = $this->entity->CantidadPedida?? 0;

        $unit = trim($this->entity->Item->FormaFarmaceutica);

        if($unit==="") $unit = "unidad";

        return [
            "text" => $this->entity->Indicacion2,
            "quantity" => [
                "value" => $quantity,
                "unit" => $unit,
                "system" => "https://ucum.org/",
                "code" => "{{$unit}}"
            ]
        ];
    }

    public function buildDispensedQuantity()
    {
        $quantity = $this->entity->CantidadDespachada?? 0;

        $unit = trim($this->entity->Item->FormaFarmaceutica);

        if($unit==="") $unit = "item";

        return [
            "url" => "{$this->baseUrl}/fhir/StructureDefinition/dispensed-quantity",
            "valueQuantity" => [
                "value" => $quantity,
                "unit" => $unit,
                "system" => "https://ucum.org/",
                "code" => "{{$unit}}"
            ]
        ];
    }

    public function buildMedicationCodeableConcept()
    {
        return [
            "coding" => [
                [
                    "system" => "http://hl7.org/fhir/sid/ndc",
                    "code" => $this->entity->Item->Codigo,
                    "display" => $this->entity->Item->Nombre,
                ]
            ],
        ];
    }

    public function buildAuthoredOn()
    {
        return $this->entity->RecetaFarm->FechaReceta ?
            $this->entity->RecetaFarm->FechaReceta->toIso8601ZuluString()
            : null;
    }

    public function buildReasonCode()
    {
        return [
            [
                "coding" => [
                    [
                        "system" => "http://hl7.org/fhir/sid/icd-10",
                        "code" => $this->entity->Diagnostico->Codigo,
                        "display" => $this->entity->Diagnostico->Descripcion,
                    ]
                ],
            ]
        ];
    }
}
