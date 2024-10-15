<?php

namespace Modules\Center\Core\Fhir;

use App\SIGH\Models\Common\Atencion;

class Encounter
{
    protected Atencion $entity;

    protected array $resource;

    protected string $baseUrl = 'https://center.pakamuros.pe/fhir';

    protected Organization $organization;

    protected Patient $patient;

    protected Practitioner $practitioner;

    public function __construct(
        ?Organization $organization = null,
        ?Patient $patient = null,
        ?Practitioner $practitioner = null
    )
    {
        $this->resource = [];
        $this->entity = new Atencion();

        $this->setOrganization($organization?? new Organization());
        $this->setPatient($patient?? new Patient());
        $this->setPractitioner($practitioner?? new Practitioner());
    }

    public function setOrganization(Organization $organization)
    {
        $this->organization = $organization;
    }

    public function setPatient(Patient $patient)
    {
        $this->patient = $patient;
    }

    public function setPractitioner(Practitioner $practitioner)
    {
        $this->practitioner = $practitioner;
    }

    public function getOrganization()
    {
        return $this->organization;
    }

    public function getPatient()
    {
        return $this->patient;
    }

    public function getPractitioner()
    {
        return $this->practitioner;
    }

    public function setEntity(Atencion $entity)
    {
        $this->entity = $entity;
    }

    public function getFhirId()
    {
        return implode('-', [
            $this->organization->getFhirId(),
            $this->entity->IdAtencion,
        ]);
    }

    public function getResource()
    {
        return $this->resource;
    }

    public function generate()
    {
        $upss = $this->entity->ServicioIngreso->Especialidad->ServicioCatalogo;

        $this->resource = [
            "resourceType" => "Encounter",
            "id" => $this->getFhirId(),
            "status" => "finished",
            "class" => [
                "system" => "http://terminology.hl7.org/CodeSystem/v3-ActCode",
                "code" => "AMB",
                "display" => "ambulatory"
            ],
            "type" => [
                [
                    "coding" => [
                        [
                            "system" => "http://snomed.info/sct",
                            "code" => "185345009",
                            "display" => "General outpatient encounter"
                        ]
                    ]
                ]
            ],
            "subject" => [
                "reference" => "Patient/{$this->patient->getFhirId()}"
            ],
            "period" => $this->buildPeriod(),
            "serviceProvider" => [
                "reference" => "Organization/IPRESS-{$this->organization->getFhirId()}"
            ],
            "location" => [
                "reference" => "HealthcareService/UPSS-{$upss->CodigoSuSalud}",
            ],
            "participant" => [
                [
                    "individual" => [
                        "reference" => "Practitioner/{$this->practitioner->getFhirId()}",
                    ]
                ]
            ],
            "extension" => $this->buildExtension(),
        ];

        return $this->resource;
    }

    public function buildIdentifier()
    {
        return [
            [
                "use" => "official",
                "type" => [
                    "coding" => [
                        [
                            "system" => "{$this->baseUrl}/CodeSystem/tipo-documento",
                            "code" => $this->entity->TipoDocumento->Codigo,
                            "display" => $this->entity->TipoDocumento->Descripcion,
                        ],
                    ],
                ],
                "system" => "{$this->baseUrl}/StructureDefinition/identidad",
                "value" => $this->entity->NroDocumento,
            ]
        ];
    }

    public function buildPeriod()
    {
        return [
            "start" => $this->entity->FechaHoraIngreso? $this->entity->FechaHoraIngreso->toIso8601ZuluString(): null,
            "end" => $this->entity->FechaHoraEgreso ? $this->entity->FechaHoraEgreso->toIso8601ZuluString() : null
        ];
    }

    public function buildExtension()
    {
        $data = [];

        $anamnesis = (array)$this->entity->AtencionCe->CitaMotivoJson;

        $tiempo = $anamnesis['TiempoEnfermedad'] ?? null;
        $motivo = $anamnesis['MotivoConsulta'] ?? null;
        $relato = $anamnesis['Relato'] ?? null;

        // Tiempo de enfermedad
        if($tiempo) {
            $data[] = [
                "url" => "https://center.pakamuros.pe/fhir/StructureDefinition/duration-of-illness",
                "valueString" => $tiempo,
            ];
        }

        // Motivo de consulta
        if($motivo || $relato) {
            $value = [];
            if($motivo) $value[] = "Motivo: $motivo";
            if($relato) $value[] = "Relato: $relato";
            $value = trim(implode("\n", $value));
            $data[] = [
                "url" => "https://center.pakamuros.pe/fhir/StructureDefinition/consultation-reason",
                "valueString" => $value,
            ];
        }

        // Fecha proxima cita
        if($this->entity->DatosAdicionales->ProximaCita) {
            $data[] = [
                "url" => "https://center.pakamuros.pe/fhir/StructureDefinition/next-appointment-date",
                "valueDate" => $this->entity->DatosAdicionales->ProximaCita->format('Y-m-d'),
            ];
        }

        $extensionReferencia = $this->buildExtensionReferencia();
        foreach ($extensionReferencia as $value) $data[] = $value;

        $extensionFinanciador = $this->buildExtensionFinanciador();
        foreach ($extensionFinanciador as $value) $data[] = $value;

        return $data;
    }

    public function buildExtensionReferencia()
    {
        $data = [];

        if($this->entity->Origen->Codigo === 'R' && $this->entity->DatosAdicionales->IdEstablecimientoOrigen) {
            $origenEstabCodigo = $this->entity->DatosAdicionales->EstablecimientoOrigen->Codigo;
            $origenEstabNombre = $this->entity->DatosAdicionales->EstablecimientoOrigen->Nombre;
            $origenRefCodigo = $this->entity->DatosAdicionales->NroReferenciaOrigen;

            if($origenEstabCodigo) $origenEstabCodigo = str_pad($origenEstabCodigo, 8, '0', STR_PAD_LEFT);

            $data[] = [
                "url" =>  "{$this->baseUrl}/StructureDefinition/origin-reference",
                "extension" =>  [
                    [
                        "url" =>  "origin-establishment",
                        "valueReference" =>  [
                            "reference" =>  "Organization/IPRESS-{$origenEstabCodigo}",
                            "display" =>  $origenEstabNombre
                        ]
                    ],
                    [
                        "url" =>  "origin-reference-number",
                        "valueString" =>  $origenRefCodigo
                    ],
                    [
                        "url" =>  "origin-reference-status",
                        "valueCode" =>  "active"
                    ]
                ]
            ];
        }

        if(($this->entity->DestinoAtencion->Codigo==='R' || $this->entity->DestinoAtencion->Codigo==='C') && $this->entity->DatosAdicionales->IdEstablecimientoDestino) {
            $destinoEstabCodigo = $this->entity->DatosAdicionales->EstablecimientoDestino->Codigo;
            $destinoEstabNombre = $this->entity->DatosAdicionales->EstablecimientoDestino->Nombre;
            $destinoRefCodigo = $this->entity->DatosAdicionales->NroReferenciaDestino;

            if($destinoEstabCodigo) $destinoEstabCodigo = str_pad($destinoEstabCodigo, 8, '0', STR_PAD_LEFT);

            $data[] = [
                "url" =>  "{$this->baseUrl}/StructureDefinition/destination-reference",
                "extension" =>  [
                    [
                        "url" =>  "destination-establishment",
                        "valueReference" =>  [
                            "reference" =>  "Organization/IPRESS-{$destinoEstabCodigo}",
                            "display" =>  $destinoEstabNombre
                        ]
                    ],
                    [
                        "url" =>  "destination-reference-number",
                        "valueString" =>  $destinoRefCodigo
                    ],
                    [
                        "url" =>  "destination-reference-status",
                        "valueCode" =>  "active"
                    ]
                ]
            ];
        }

        return $data;
    }

    public function buildExtensionFinanciador()
    {
        $affiliationCode = "";

        if($this->entity->FuenteFinanciamiento->IdFuenteFinanciamiento==3) {
            $affiliationCode = $this->entity->DatosAdicionales->SisFiliacion->NroAfiliacion;
        }

        $data[] = [
            "url" => "{$this->baseUrl}/StructureDefinition/financing",
            "extension" => [
                [
                    "url" => "financing-code",
                    "valueString" => $this->entity->FuenteFinanciamiento->IdFuenteFinanciamiento,  // Código del financiador
                ],
                [
                    "url" => "financing-name",
                    "valueString" => $this->entity->FuenteFinanciamiento->Descripcion,  // Nombre del financiador
                ],
                [
                    "url" => "financing-affiliation-code",
                    "valueString" => $affiliationCode,
                ]
            ]
        ];

        return $data;
    }

}
