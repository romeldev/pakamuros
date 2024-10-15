<?php

namespace Modules\Center\Core\Fhir;

use Modules\Common\Models\Interconsulta;

class ServiceRequestInt
{
    protected Interconsulta $entity;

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
        $this->type = 'INT';
        $this->resource = [];
        $this->entity = new Interconsulta();

        $this->setOrganization($organization?? new Organization());
        $this->setEncounter($encounter?? new Encounter());
        $this->setPatient($patient?? new Patient());
        $this->setPractitioner($practitioner?? new Practitioner());
    }

    public function setType(string $type)
    {
        $this->type = $type;
    }

    public function setEntity(Interconsulta $entity)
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
            $this->type,
            $this->entity->IdInterconsulta,
        ]);
    }

    public function getResource()
    {
        return $this->resource;
    }

    public function generate()
    {
        $this->resource = [
            "resourceType" => "ServiceRequest",
            "id" => $this->getFhirId(),
            "status" => "active",
            "intent" => "order",
            "encounter" => [
                "reference" => "Encounter/{$this->encounter->getFhirId()}",
            ],
            "subject" => [
                "reference" => "Patient/{$this->patient->getFhirId()}",
            ],
            "requester" => [
                "reference" => "Practitioner/{$this->practitioner->getFhirId()}",
            ],
            "category" => $this->buildCategory(),
            "reasonCode" => $this->buildReasonCode(),
            'performerType' => $this->buildPerformerType(),
            "quantity" => $this->buildQuantity(),
            "authoredOn" => $this->buildAuthoredOn(),
            "note" => $this->buildNote(),
        ];

        return $this->resource;
    }

    public function buildIdentifier()
    {
        return [];
    }

    public function buildAuthoredOn()
    {
        return $this->entity->FechaSolicitud?
            $this->entity->FechaSolicitud->toIso8601ZuluString()
            : null;
    }

    public function buildCategory()
    {
        $catalogo = collect([
            [ 'type' => 'PRO', 'code' => '387713003', 'display' => 'Surgical procedure', 'text' => 'Solicitud de Procedimiento' ],
            [ 'type' => 'IMG', 'code' => '363679005', 'display' => 'Imaging', 'text' => 'Solicitud de Imagenes' ],
            [ 'type' => 'LAB', 'code' => '108252007', 'display' => 'Laboratory procedure', 'text' => 'Solicitud de Laboratorio' ],
            [ 'type' => 'INT', 'code' => '409063005', 'display' => 'Counselling', 'text' => 'Solicitud de Interconsulta' ],
        ]);

        $item = $catalogo->where('type', $this->type)->first();

        if($item) {
            return [
                [
                    "coding" => [
                        [
                            "system" => "http://terminology.hl7.org/CodeSystem/service-type",
                            "code" => $item['code'],
                            "display" => $item['display'],
                        ]
                    ],
                    "text" => $item['text'],
                ]
            ];
        }
    }

    public function buildReasonCode()
    {
        $dx = $this->entity->InterconsultaDiagnosticos->first();
        $diagnostico = $dx? $dx->Diagnostico: null;

        if(!$diagnostico) return;

        return [
            [
                "coding" => [
                    [
                        "system" => "http://hl7.org/fhir/sid/icd-10",
                        "code" => $diagnostico->Codigo,
                        "display" => $diagnostico->Descripcion,
                    ]
                ],
            ]
        ];
    }

    public function buildQuantity()
    {
        $catalogo = collect([
            [ 'type' => 'LAB', 'code' => 'test', 'unit' => 'analisis' ],
            [ 'type' => 'IMG', 'code' => 'study', 'unit' => 'estudio' ],
            [ 'type' => 'PRO', 'code' => 'proc', 'unit' => 'procedimiento' ],
            [ 'type' => 'INT', 'code' => 'consult', 'unit' => 'consulta' ],
        ]);

        $item = $catalogo->where('type', $this->type)->first();

        $quantity = 1;

        return [
            "value" => $quantity,
            "unit" => $item['unit'],
            "system" => "https://ucum.org",
            "code" => '{'.$item['code'].'}',
        ];
    }

    public function buildPerformerType()
    {
        return [
            "coding" => [
                [
                    "system" => "{$this->baseUrl}/CodeSystem/especialidad",
                    "code" => $this->entity->EspecialidadSolicitada->IdEspecialidad,
                    "display" => $this->entity->EspecialidadSolicitada->Nombre,
                ]
            ],
        ];
    }

    public function buildNote()
    {
        $motivo = $this->entity->MotivoInterconsulta->Descripcion;

        $resumen = $this->entity->Resumen;

        $indications[] = "Motivo: $motivo";

        if($resumen) $indications[] = "Resumen: $resumen";

        $indications = implode("\n", $indications);

        return [
            [
                "text" => $indications,
            ]
        ];
    }
}
