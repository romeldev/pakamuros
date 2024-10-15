<?php

namespace Modules\Center\Core\Fhir;

use Modules\ConsultaExterna\Models\AtencionProcedimiento;

class Procedure
{
    protected AtencionProcedimiento $entity;

    protected array $resource;

    protected string $baseUrl = 'https://center.pakamuros.pe/fhir';

    protected Organization $organization;

    protected Encounter $encounter;

    protected Patient $patient;

    protected Practitioner $practitioner;

    public function __construct(
        ?Organization $organization = null,
        ?Encounter $encounter = null,
        ?Patient $patient = null,
        ?Practitioner $practitioner = null
    )
    {
        $this->resource = [];
        $this->entity = new AtencionProcedimiento();

        $this->setOrganization($organization?? new Organization());
        $this->setEncounter($encounter?? new Encounter());
        $this->setPatient($patient?? new Patient());
        $this->setPractitioner($practitioner?? new Practitioner());
    }

    public function setEntity(AtencionProcedimiento $entity)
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
            'PRO',
            $this->entity->IdAtencionProcedimiento,
        ]);
    }

    public function getResource()
    {
        return $this->resource;
    }

    public function generate()
    {
        $this->resource = [
            "resourceType" => "Procedure",
            "id" => $this->getFhirId(),  // Código de la atención, asignado como ID
            "status" => "completed",   // Estado del procedimiento (por ejemplo, 'completed', 'in-progress', etc.)
            "category" => $this->buildCategory(),
            "subject" => [
                "reference" => "Patient/{$this->patient->getFhirId()}"  // Referencia al paciente
            ],
            "encounter" => [
                "reference" => "Encounter/{$this->encounter->getFhirId()}"  // Referencia a la atención médica
            ],
            "performer" => [
                [
                    "actor" => [
                        "reference" => "Practitioner/{$this->practitioner->getFhirId()}",  // Documento del responsable (médico)
                        // "display" => "Dr. Juan Pérez"
                    ]
                ]
            ],

            "performedDateTime" => $this->buildPerformedDateTime(),  // Fecha de ejecución
            "code" => $this->buildCode(),  // Código del procedimiento
            "reasonCode" => $this->buildReasonCode(),  // Código de diagnóstico
            "note" => $this->buildNote(),
            "outcome" => $this->buildOutCome(),
            "extension" => [
                $this->buildExecutedQuantity()
            ]
        ];

        return $this->resource;
    }

    public function buildCategory()
    {
        // TODO: aun no es posible detectar de que tipo es el procedimiento (quirurgico, laboratorio, imagen, psicologico, etc....)
        return null;
        return [
            "coding" => [
                [
                    "system" => "http://hl7.org/fhir/v3/ActCode",  // Ejemplo de sistema para categorizar el procedimiento
                    "code" => "PROC",  // Código para el tipo de procedimiento
                    "display" => "Procedure"
                ]
            ]
        ];
    }

    public function buildPerformedDateTime()
    {
        return $this->entity->FechaRegistro?
            $this->entity->FechaRegistro->toIso8601ZuluString()
            : null;
    }

    public function buildCode()
    {
        return [
            "coding" => [
                [
                    "system" => "{$this->baseUrl}/CodeSystem/cpms",
                    "code" => $this->entity->Producto->Codigo,
                    "display" => $this->entity->Producto->Nombre,
                ]
            ],
        ];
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

    public function buildNote()
    {
        $observacion = trim($this->entity->Observacion);

        if($observacion) {
            return [
                [
                    "text" => "Observacion: {$observacion}",
                ]
            ];
        }
    }

    public function buildOutcome()
    {
        $resultado = trim($this->entity->Resultado);

        if($resultado) {
            return [
                "text" => $resultado,
            ];
        }
    }

    public function buildExecutedQuantity()
    {
        $quantity = $this->entity->CantidadEjecutada?? 0;

        return [
            "url" => "{$this->baseUrl}/fhir/StructureDefinition/dispensed-quantity",
            "valueQuantity" => [
                "value" => $quantity,
                "unit" => 'procedimiento',
                "system" => "https://ucum.org/",
                "code" => "{proc}"
            ]
        ];
    }
}
