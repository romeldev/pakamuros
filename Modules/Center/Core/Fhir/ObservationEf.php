<?php

namespace Modules\Center\Core\Fhir;

use App\SIGH\Models\Common\Atencion;

class ObservationEf
{
    protected Atencion $entity;

    protected array $resource;

    protected string $baseUrl = 'https://center.pakamuros.pe/fhir';

    protected Organization $organization;

    protected Encounter $encounter;

    public function __construct(
        ?Organization $organization = null,
        ?Encounter $encounter = null
    )
    {
        $this->resource = [];
        $this->entity = new Atencion();

        $this->setOrganization($organization?? new Organization());
        $this->setEncounter($encounter?? new Encounter());
    }

    public function setEntity(Atencion $entity)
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

    public function getFhirId()
    {
        return implode('-', [
            $this->organization->getFhirId(),
            $this->entity->IdAtencion,
            'EF',
        ]);
    }

    public function getResource()
    {
        return $this->resource;
    }

    public function generate()
    {
        $this->resource = [
            "resourceType" => "Observation",
            "id" => $this->getFhirId(),
            "status" => "final",
            "category" => [
                [
                    "coding" => [
                        [
                            "system" => "http://terminology.hl7.org/CodeSystem/observation-category",
                            "code" => "exam",
                            "display" => "Physical Exam"
                        ]
                    ]
                ]
            ],
            "code" => [
                "coding" => [
                    [
                        "system" => "http://loinc.org",
                        "code" => "29545-1",
                        "display" => "Physical findings Narrative"
                    ]
                ],
                "text" => "Examen Físico"
            ],
            "encounter" => [
                "reference" => "Encounter/{$this->encounter->getFhirId()}"  // Referencia a la atención médica
            ],
            "subject" => [
                "reference" => "Patient/{$this->encounter->getPatient()->getFhirId()}"  // Referencia al paciente
            ],
            "effectiveDateTime" => $this->buildEffectiveDateTime(),

            "valueString" => $this->buildValueString(),
        ];

        return $this->resource;
    }

    public function buildValueString()
    {
        $examen = (array) $this->entity->AtencionCe->CitaExamenClinicoJson;

        $descripcionArray = array_map(function($value, $key) {
            return "{$key}: {$value}";
        }, $examen, array_keys($examen));

        return implode("\n", $descripcionArray);
    }

    public function buildEffectiveDateTime()
    {
        return $this->entity->FechaHoraEgreso
            ? $this->entity->FechaHoraEgreso->toIso8601ZuluString()
            : null;
    }
}
