<?php

namespace Modules\Center\Core\Fhir;

use App\SIGH\Models\Common\Atencion;

class ObservationSv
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
            'SV',
        ]);
    }

    public function getResource()
    {
        return $this->resource;
    }

    public function getTriajeStruct()
    {
        $triaje = $this->entity->TriajeCe;

        $presion = explode('/', $triaje->TriajePresion);
        $presionSistolica = $presion[0] ?? null;
        $presionDiastolica = $presion[1] ?? null;

        $data = [];
        $data['Peso'] = trim($triaje->TriajePeso);
        $data['Talla'] = trim($triaje->TriajeTalla);
        $data['Temperatura'] = trim($triaje->TriajeTemperatura);
        $data['PresionSistolica'] = $presionSistolica;
        $data['PresionDiastolica'] = $presionDiastolica;

        $data['FrecuenciaCardiaca'] = trim($triaje->TriajeFrecCardiaca);
        $data['FrecuenciaRespiratoria'] = trim($triaje->TriajeFrecRespiratoria);

        $data['SaturacionOxigeno'] = trim($triaje->TriajeSaturacion);
        $data['PerimetroAbdominal'] = trim($triaje->TriajePab);

        return (object) $data;
    }

    public function generate()
    {
        $triaje = $this->getTriajeStruct();
        

        $this->resource = [
            "resourceType" => "Observation",
            "id" => $this->getFhirId(),
            "status" => "final",
            "category" => [
                [
                    "coding" => [
                        [
                            "system" => "http://terminology.hl7.org/CodeSystem/observation-category",
                            "code" => "vital-signs",
                            "display" => "Vital Signs"
                        ]
                    ]
                ]
            ],
            "code" => [
                "coding" => [
                    [
                        "system" => "http://loinc.org",
                        "code" => "8716-3",
                        "display" => "Vital signs"
                    ]
                ]
            ],
            "encounter" => [
                "reference" => "Encounter/{$this->encounter->getFhirId()}"  // Referencia a la atención médica
            ],
            "subject" => [
                "reference" => "Patient/{$this->encounter->getPatient()->getFhirId()}"  // Referencia al paciente
            ],
            "effectiveDateTime" => $this->buildEffectiveDateTime(),  // Fecha y hora de la medición
            "component" => [

                // Temperatura
                [
                    "code" => [
                        "coding" => [
                            [
                                "system" => "http://loinc.org",
                                "code" => "8310-5",
                                "display" => "Body temperature",
                            ],
                        ],
                        "text" => "Temperatura",
                    ],
                    "valueQuantity" => [
                        "value" => $triaje->Temperatura,
                        "unit" => "°C",
                        "system" => "http://unitsofmeasure.org",
                        "code" => "Cel"
                    ]
                ],

                // Peso
                [
                    "code" => [
                        "coding" => [
                            [
                                "system" => "http://loinc.org",
                                "code" => "3141-9",
                                "display" => "Body weight",
                            ],
                        ],
                        "text" => "Peso",
                    ],
                    "valueQuantity" => [
                        "value" => $triaje->Peso,
                        "unit" => "kg",
                        "system" => "http://unitsofmeasure.org",
                        "code" => "kg"
                    ]
                ],

                // Talla
                [
                    "code" => [
                        "coding" => [
                            [
                                "system" => "http://loinc.org",
                                "code" => "8302-2",
                                "display" => "Body height",
                            ],
                        ],
                        "text" => "Talla",
                    ],
                    "valueQuantity" => [
                        "value" => $triaje->Talla,
                        "unit" => "cm",
                        "system" => "http://unitsofmeasure.org",
                        "code" => "cm"
                    ]
                ],

                // Presion Diastolica
                [
                    "code" => [
                        "coding" => [
                            [
                                "system" => "http://loinc.org",
                                "code" => "8462-4",
                                "display" => "Diastolic blood pressure",
                            ],
                        ],
                        "text" => "Presión Diastólica",
                    ],
                    "valueQuantity" => [
                        "value" => $triaje->PresionDiastolica,
                        "unit" => "mmHg",
                        "system" => "http://unitsofmeasure.org",
                        "code" => "mm[Hg]"
                    ]
                ],

                // Presion Sistolica
                [
                    "code" => [
                        "coding" => [
                            [
                                "system" => "http://loinc.org",
                                "code" => "8480-6",
                                "display" => "Systolic blood pressure",
                            ],
                        ],
                        "text" => "Presión Sistólica",
                    ],
                    "valueQuantity" => [
                        "value" => $triaje->PresionSistolica,
                        "unit" => "mmHg",
                        "system" => "http://unitsofmeasure.org",
                        "code" => "mm[Hg]"
                    ]
                ],

                // Frecuencia Cardiaca
                [
                    "code" => [
                        "coding" => [
                            [
                                "system" => "http://loinc.org",
                                "code" => "8867-4",
                                "display" => "Heart rate",
                            ],
                        ],
                        "text" => "Frecuencia Cardiaca",
                    ],
                    "valueQuantity" => [
                        "value" => $triaje->FrecuenciaCardiaca,
                        "unit" => "lpm",
                        "system" => "http://unitsofmeasure.org",
                        "code" => "{beats}/min"
                    ]
                ],

                // Frecuencia Respiratoria
                [
                    "code" => [
                        "coding" => [
                            [
                                "system" => "http://loinc.org",
                                "code" => "9279-1",
                                "display" => "Respiratory rate",
                            ],
                        ],
                        "text" => "Frecuencia Respiratoria",
                    ],
                    "valueQuantity" => [
                        "value" => $triaje->FrecuenciaRespiratoria,
                        "unit" => "rpm",
                        "system" => "http://unitsofmeasure.org",
                        "code" => "{breaths}/min"
                    ]
                ],

                // Saturacion de Oxigeno
                [
                    "code" => [
                        "coding" => [
                            [
                                "system" => "http://loinc.org",
                                "code" => "2708-6",
                                "display" => "Oxygen saturation in Blood",
                            ],
                        ],
                        "text" => "Saturación de Oxígeno",
                    ],
                    "valueQuantity" => [
                        "value" => $triaje->SaturacionOxigeno,
                        "unit" => "%",
                        "system" => "http://unitsofmeasure.org",
                        "code" => "%"
                    ]
                ],

                // Perimetro Abdominal
                [
                    "code" => [
                        "coding" => [
                            [
                                "system" => "http://loinc.org",
                                "code" => "8280-0",
                                "display" => "Abdominal circumference",
                            ],
                        ],
                        "text" => "Perímetro Abdominal",
                    ],
                    "valueQuantity" => [
                        "value" => $triaje->PerimetroAbdominal,
                        "unit" => "cm",
                        "system" => "http://unitsofmeasure.org",
                        "code" => "cm"
                    ]
                ],
            ]
        ];

        // dd($this->resource);

        return $this->resource;
    }

    public function buildEffectiveDateTime()
    {
        return $this->entity->TriajeCe->TriajeFecha
            ? $this->entity->TriajeCe->TriajeFecha->toIso8601ZuluString()
            : null;
    }
}
