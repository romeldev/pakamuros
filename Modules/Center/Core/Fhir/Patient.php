<?php

namespace Modules\Center\Core\Fhir;

use App\SIGH\Models\Common\Paciente;

class Patient
{
    protected array $resource;

    protected Organization $organization;	

    protected string $baseUrl = 'https://center.pakamuros.pe/fhir';

    public function __construct(
        ?Organization $organization = null
    )
    {
        $this->resource = [];
        $this->entity = new Paciente();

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

    public function setEntity(Paciente $entity)
    {
        $this->entity = $entity;
    }

    public function getFhirId()
    {
        return implode('-', [
            $this->organization->getFhirId(),
            $this->entity->IdDocIdentidad,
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
            "resourceType" => "Patient",
            "id" => $this->getFhirId(),
            "identifier" => $this->buildIdentifier(),
            "name" => $this->buildName(),
            "birthDate" => $this->buildBrithDate(),
            "gender" => $this->buildGender(),
            "maritalStatus" => $this->buildMaritalStatus(),
            "telecom" => $this->buildTelecom(),
            "address" => $this->buildAddress(),
            "communication" => $this->buildComunication(),
            "contact" => $this->buildContact(),
            "extension" => $this->buildExtension(),
        ];

        return $this->resource;
    }

    public function buildAddress()
    {
        $data = [];
        $data[] = $this->calDireccion("Nacimiento");
        $data[] = $this->calDireccion("Procedencia");
        $data[] = $this->calDireccion("Domicilio");
        return $data;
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
                            "code" => $this->entity->DocIdentidad->Codigo,
                            "display" => $this->entity->DocIdentidad->Descripcion,
                        ],
                    ],
                ],
                "system" => "{$this->baseUrl}/StructureDefinition/identidad",
                "value" => $this->entity->NroDocumento,
            ]
        ];
    }

    public function buildMaritalStatus()
    {
        if(!$this->entity->IdEstadoCivil) return null;

        return [
            "coding" => [
                [
                    "system" => "http://terminology.hl7.org/CodeSystem/v3-MaritalStatus",
                    "code" => $this->entity->EstadoCivil->CodigoFhir,
                    "display" => $this->entity->EstadoCivil->Descripcion,
                ]
            ]
        ];
    }

    public function buildTelecom()
    {
        $data = [];

        if($this->entity->Telefono){
            $data[] = [
                "system" => "phone",
                "value" => $this->entity->Telefono,
                "use" => "mobile",
            ];
        }

        if($this->entity->Email){
            $data[] = [
                "system" => "email",
                "value" => $this->entity->Email,
                "use" => "home",
            ];
        }

        return $data;
    }

    public function buildName()
    {
        $apellidos = "";
        if(trim($this->entity->ApellidoPaterno) !== "") $apellidos .= " ".trim($this->entity->ApellidoPaterno);
        if(trim($this->entity->ApellidoMaterno) !== "") $apellidos .= " ".trim($this->entity->ApellidoMaterno);
        $apellidos = trim($apellidos);

        $nombres = [];
        if(trim($this->entity->PrimerNombre) !== "") $nombres[] = trim($this->entity->PrimerNombre);
        if(trim($this->entity->SegundoNombre) !== "") $nombres[] = trim($this->entity->SegundoNombre);
        if(trim($this->entity->TercerNombre) !== "") $nombres[] = trim($this->entity->TercerNombre);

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
        return $this->entity->Sexo->CodigoFhir;
    }

    public function buildComunication()
    {
        $data = [];

        if($this->entity->IdIdioma) {
            $language['language']['text'] = trim($this->entity->Idioma->Lengua);

            $language['language']['coding'][] = [
                "system" => "{$this->baseUrl}/CodeSystem/idioma",
                "code" => $this->entity->IdIdioma,
                "display" => trim($this->entity->Idioma->Lengua)
            ];

            if($this->entity->IdIdioma==101){
                $language['language']['coding'][] = [
                    "system" => "urn:ietf:bcp:47",
                    "code" => 'es',
                    "display" => "Spanish"
                ];
            }
            $data[] = $language;
        }

        return $data;
    }

    public function calDireccion($context="Nacimiento")
    {
        $pueblo = null;
        $distrito = null;
        $pais = null;
        $use = null;

        switch($context)
        {
            case "Nacimiento":
                $use = "old";
                $pueblo = $this->entity->CentroPobladoNacimiento;
                $distrito = $this->entity->DistritoNacimiento;
                $pais = $this->entity->PaisNacimiento;
                break;
            case "Procedencia":
                $use = "temp";
                $pueblo = $this->entity->CentroPobladoProcedencia;
                $distrito = $this->entity->DistritoProcedencia;
                $pais = $this->entity->PaisProcedencia;
                break;
            case "Domicilio":
                $use = "home";
                $pueblo = $this->entity->CentroPobladoDomicilio;
                $distrito = $this->entity->DistritoDomicilio;
                $pais = $this->entity->PaisDomicilio;
                break;
            default:
                break;
        }

        $line = [];

        if($context=='Domicilio') {
            if($this->entity->DireccionDomicilio) {
                $line[] = "Dirección: {$this->entity->DireccionDomicilio}";
            }
        }

        if($pueblo->IdCentroPoblado) {
            $line[] = "Centro poblado: {$pueblo->Nombre}";
        }

        $data =  [
            "use" => $use,
            "line" => $line,
            "city" => $distrito->Nombre,
            "district" => $distrito->Provincia->Nombre,
            "state" => $distrito->Provincia->Departamento->Nombre,
            "country" => $pais->Nombre,
            "postalCode" => $distrito->IdDistrito,
        ];

        return $data;
    }

    public function buildContact()
    {
        // MADRE
        $madreApellidos = "";
        if($this->entity->madreApellidoPaterno) $madreApellidos .= $this->entity->madreApellidoPaterno;
        if($this->entity->madreApellidoMaterno) $madreApellidos .= ' '.$this->entity->madreApellidoMaterno;
        $madreApellidos = trim($madreApellidos);

        $madreNombres = [];
        if($this->entity->madrePrimerNombre) $madreNombres[] = $this->entity->madrePrimerNombre;
        if($this->entity->madreSegundoNombre) $madreNombres[] = $this->entity->madreSegundoNombre;

        $madreContact = [
            "relationship" => [
                [
                    "coding" => [
                        [
                            "system" => "http://terminology.hl7.org/CodeSystem/v3-RoleCode",
                            "code" => "MTH",
                            "display" => "Mother"
                        ]
                    ]
                ]
            ],
            "name" => [
                "family" => $madreApellidos,
                "given" => $madreNombres,
            ],
        ];

        if($this->entity->madreTipoDocumento && $this->entity->madreDocumento){
            $madreContact['identifier'] = [
                [
                    "system" => "{$this->baseUrl}/StructureDefinition/identidad",
                    "value" => $this->entity->madreDocumento,
                    "type" => [
                        "coding" => [
                            [
                                "system" => "http://localhost:88/fhir/CodeSystem/tipo-documento",
                                "code" => $this->entity->madreDocIdentidad->Codigo,
                                "display" => $this->entity->madreDocIdentidad->Descripcion,
                            ],
                        ],
                    ]
                ]
            ];
        }

        // PADRE
        $padreApellidos = "";
        if($this->entity->padreApellidoPaterno) $padreApellidos .= $this->entity->padreApellidoPaterno;
        if($this->entity->padreApellidoMaterno) $padreApellidos .= ' '.$this->entity->padreApellidoMaterno;
        $padreApellidos = trim($padreApellidos);

        $padreNombres = [];
        if($this->entity->padrePrimerNombre) $padreNombres[] = $this->entity->padrePrimerNombre;
        if($this->entity->padreSegundoNombre) $padreNombres[] = $this->entity->padreSegundoNombre;


        $padreContact = [
            "relationship" => [
                [
                    "coding" => [
                        [
                            "system" => "http://terminology.hl7.org/CodeSystem/v3-RoleCode",
                            "code" => "FTH",
                            "display" => "Father"
                        ]
                    ]
                ]
            ],
            "name" => [
                "family" => $padreApellidos,
                "given" => $padreNombres,
            ],
        ];

        if($this->entity->padreTipoDocumento && $this->entity->padreDocumento){
            $padreContact['identifier'] = [
                "system" => "{$this->baseUrl}/StructureDefinition/identidad",
                "value" => $this->entity->padreDocumento,
                "type" => [
                    "coding" => [
                        [
                            "system" => "http://localhost:88/fhir/CodeSystem/tipo-documento",
                            "code" => $this->entity->padreDocIdentidad->Codigo,
                            "display" => $this->entity->padreDocIdentidad->Descripcion,
                        ],
                    ],
                ]
            ];
        }

        $data = [];

        if($this->entity->madreApellidoPaterno || $this->entity->madreApellidoMaterno || $this->entity->madrePrimerNombre || $this->entity->madreSegundoNombre){
            $data[] = $madreContact;
        }

        if($this->entity->padreApellidoPaterno || $this->entity->padreApellidoMaterno || $this->entity->padrePrimerNombre || $this->entity->padreSegundoNombre){
            $data[] = $padreContact;
        }

        return $data;
    }

    public function buildExtension() {
        $data = [];

        // Religion
        if($this->entity->Religion){
            $data[] = [
                "url" => "http://hl7.org/fhir/StructureDefinition/patient-religion",
                "valueString" => $this->entity->Religion
            ];
        }

        // Grado de instruccion
        if($this->entity->IdGradoInstruccion){
            $data[] = [
                "url" => "{$this->baseUrl}/StructureDefinition/grado-instruccion",
                "valueCoding" => [
                    "system" => "{$this->baseUrl}/CodeSystem/grado-instruccion",
                    "code" => $this->entity->GradoInstruccion->IdGradoInstruccion,
                    "display" => $this->entity->GradoInstruccion->Descripcion
                ]
            ];
        }

        // Ocupacion
        if($this->entity->IdTipoOcupacion){
            $data[] = [
                "url" => "{$this->baseUrl}/StructureDefinition/ocupacion-paciente",

                "valueCodeableConcept" => [
                    "coding" => [
                        [
                            "system" => "{$this->baseUrl}/CodeSystem/ocupacion-paciente",
                            "code" => $this->entity->Ocupacion->IdTipoOcupacion,
                            "display" => $this->entity->Ocupacion->descripcion
                        ],
                    ],
                ]
            ];
        }

        // Grupo sanguineo y Factor Rh
        $grupoYFactor = $this->calGrupoYFactor();
        if($grupoYFactor) $data[] = $grupoYFactor;

        return $data;
    }

    public function calGrupoYFactor()
    {
        // https://browser.ihtsdotools.org/?perspective=full&conceptId1=278149003&edition=MAIN/SNOMEDCT-ES/2024-03-31&release=&languages=es,en
        $catalogo = collect([
            [ "code" => "A", "snomedCode" => "112144000", "display" => "Grupo sanguíneo A" ],
            [ "code" => "A-", "snomedCode" => "278152006", "display" => "Grupo sanguíneo A Rh(D) negativo" ],
            [ "code" => "A+", "snomedCode" => "278149003", "display" => "Grupo sanguíneo A Rh(D) positivo" ],
            [ "code" => "AB", "snomedCode" => "165743006", "display" => "Grupo sanguíneo AB" ],
            [ "code" => "AB-", "snomedCode" => "278154007", "display" => "Grupo sanguíneo AB Rh(D) negativo" ],
            [ "code" => "AB+", "snomedCode" => "278151004", "display" => "Grupo sanguíneo AB Rh(D) positivo" ],
            [ "code" => "B", "snomedCode" => "112149005", "display" => "Grupo sanguíneo B" ],
            [ "code" => "B-", "snomedCode" => "278153001", "display" => "Grupo sanguíneo B Rh(D) negativo" ],
            [ "code" => "B+", "snomedCode" => "278150003", "display" => "Grupo sanguíneo B Rh(D) positivo" ],
            [ "code" => "O", "snomedCode" => "58460004", "display" =>  "Grupo sanguíneo O" ],
            [ "code" => "O-", "snomedCode" => "278148006", "display" => "Grupo sanguíneo O Rh(D) negativo" ],
            [ "code" => "O+", "snomedCode" => "278147001", "display" => "Grupo sanguíneo O Rh(D) positivo" ],
        ]);


        $code = null;
        $grupo = trim($this->entity->GrupoSanguineo);
        $factor = trim($this->entity->FactorRh);


        if($grupo !== '') {
            $code = strtoupper($grupo);
            if($factor !== '') {
                $code = "{$code}{$factor}";
            }
        }

        $item = $catalogo->where('code', $code)->first();

        if($item===null) return null;

        return [
            "url" => "{$this->baseUrl}/StructureDefinition/grupo-sanguineo",
            "valueCodeableConcept" => [
                "coding" => [
                    [
                        "system" => "http://snomed.info/sct",
                        "code" => $item['snomedCode'],
                        "display" => $item['display'],
                    ],
                ],
                "text" => $item['display']
            ]
        ];
    }
}
