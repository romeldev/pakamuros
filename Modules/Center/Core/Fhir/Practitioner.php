<?php

namespace Modules\Center\Core\Fhir;

use Modules\Common\Models\Empleado;

class Practitioner
{
    protected Empleado $entity;

    protected array $resource;

    protected string $baseUrl = 'https://center.pakamuros.pe/fhir';

    public function __construct(
        ?Organization $organization = null
    )
    {
        $this->resource = [];
        $this->entity = new Empleado();
        $this->setOrganization($organization?? new Organization());
    }

    public function setOrganization(Organization $organization)
    {
        $this->organization = $organization;
    }

    public function getOrganization()
    {
        return $this->organization;
    }
    
    public function setEntity(Empleado $entity)
    {
        $this->entity = $entity;
    }

    public function getFhirId()
    {
        return implode('-', [
            $this->organization->getFhirId(),
            $this->entity->idTipoDocumento,
            $this->entity->NroDocumento,
        ]);
    }

    public function getResource()
    {
        return $this->resource;
    }

    public function generate()
    {
        $this->resource = [
            "resourceType" => "Practitioner",
            "id" => $this->getFhirId(),
            "identifier" => $this->buildIdentifier(),
            "name" => $this->buildName(),
            "active" => true,
            "birthDate" => $this->buildBrithDate(),
            "gender" => $this->buildGender(),
            "telecom" => $this->buildTelecom(),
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

    public function buildName()
    {
        $apellidos = "";
        if(trim($this->entity->ApellidoPaterno) !== "") $apellidos .= " ".trim($this->entity->ApellidoPaterno);
        if(trim($this->entity->ApellidoMaterno) !== "") $apellidos .= " ".trim($this->entity->ApellidoMaterno);
        $apellidos = trim($apellidos);

        $nombres = [];
        if(trim($this->entity->Nombres) !== "") $nombres[] = trim($this->entity->Nombres);

        return [
            [
                "use" => "official",
                "family" => $apellidos,
                "given" => $nombres,
            ]
        ];
    }

    public function buildBrithDate()
    {
        return $this->entity->FechaNacimiento? $this->entity->FechaNacimiento->format('Y-m-d') : null;
    }

    public function buildGender()
    {
        return $this->entity->TipoSexo->CodigoFhir;
    }

    public function buildTelecom()
    {
        $data = [];

        if($this->entity->telefono){
            $data[] = [
                "system" => "phone",
                "value" => $this->entity->telefono,
                "use" => "mobile",
            ];
        }

        if($this->entity->correo){
            $data[] = [
                "system" => "email",
                "value" => $this->entity->correo,
                "use" => "home",
            ];
        }

        return $data;
    }
}
