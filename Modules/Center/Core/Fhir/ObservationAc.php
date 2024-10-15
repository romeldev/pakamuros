<?php

namespace Modules\Center\Core\Fhir;

use App\SIGH\Models\Common\Atencion;

class ObservationAc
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
            'AC',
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
                            "code" => "social-history",
                            "display" => "Social History"
                        ]
                    ]
                ]
            ],
            "code" => [
                "coding" => [
                    [
                        "system" => "http://loinc.org",
                        "code" => "11348-0",
                        "display" => "History of Past illness Narrative"
                    ]
                ],
                "text" => "Antecedentes Personales y Familiares"
            ],
            "encounter" => [
                "reference" => "Encounter/{$this->encounter->getFhirId()}"  // Referencia a la atención médica
            ],
            "subject" => [
                "reference" => "Patient/{$this->encounter->getPatient()->getFhirId()}"  // Referencia al paciente
            ],
            "effectiveDateTime" => $this->buildEffectiveDateTime(),
            "component" => [
                [
                    "code" => [
                        "coding" => [
                            [
                                "system" => "http://loinc.org",
                                "code" => "11348-0",
                                "display" => "History of Past illness Narrative"
                            ]
                        ],
                        "text" => "Antecedentes Personales"
                    ],
                    "valueString" => $this->entity->Paciente->DatosAdicionales->AntecedentesPersonalesText
                ],
                [
                    "code" => [
                        "coding" => [
                            [
                                "system" => "http://loinc.org",
                                "code" => "10157-6",
                                "display" => "History of family member diseases Narrative"
                            ]
                        ],
                        "text" => "Antecedentes Familiares"
                    ],
                    "valueString" => $this->entity->Paciente->DatosAdicionales->AntecedentesFamiliaresText
                ]
            ]

        ];

        return $this->resource;
    }

    public function buildEffectiveDateTime()
    {
        return $this->entity->FechaHoraIngreso
            ? $this->entity->FechaHoraIngreso->toIso8601ZuluString()
            : null;
    }
}
