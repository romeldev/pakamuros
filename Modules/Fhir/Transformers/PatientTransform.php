<?php

namespace Modules\Fhir\Transformers;

use App\SIGH\Models\Common\Paciente as Model;

class PatientTransform
{
    public static function modelToResource(Model $model): array
    {
        return  [
            "resourceType" => "Patient",
            "meta" => [
                "profile" => [
                    "https://www.gob.pe/minsa/RENHICE/fhir/StructureDefinition/PacientePe"
                ]
            ],

            "identifier" => [
                [
                    "type" => [
                        "extension" => [
                            [
                                "url" => "https://www.gob.pe/minsa/RENHICE/fhir/StructureDefinition/pe-pais",
                                "valueCodeableConcept" => [
                                    "coding" => [
                                        [
                                            "system" => "https://www.gob.pe/minsa/RENHICE/fhir/CodeSystem/PaisesCS",
                                            "code" => "PER"
                                        ]
                                    ]
                                ]
                            ]
                        ],
                        "coding" => [
                            [
                                "system" => "https://www.gob.pe/minsa/RENHICE/fhir/CodeSystem/IdspersonaPeru",
                                "code" => "1",
                                "display" => "DNI"
                            ]
                        ]
                    ],
                    "value" => $model->NroDocumento,
                ]
            ],
            "name" => [
                [
                    "family" => $model->ApellidoPaterno,
                    "_family" => [
                        "extension" => [
                            [
                                "url" => "http://hl7.org/fhir/StructureDefinition/humanname-mothers-family",
                                "valueString" => $model->ApellidoMaterno
                            ],
                            [
                                "url" => "https://www.gob.pe/minsa/RENHICE/fhir/StructureDefinition/pe-tercerapellido",
                                "valueString" => ""
                            ]
                        ]
                    ],
                    "given" => [
                        $model->PrimerNombre,
                        $model->SegundoNombre,
                        $model->TercerNombre
                    ]
                ]
            ],
            "telecom" => [
                [
                    "system" => "email",
                    "value" => $model->Email,
                ],
                [
                    "system" => "phone",
                    "value" => $model->Telefono,
                ]
            ],
            "gender" => $model->IdTipoSexo == 1? 'male': ($model->IdTipoSexo == 2? 'female': null),
            "birthDate" => $model->FechaNacimiento? $model->FechaNacimiento->format("Y-m-d") : null,
            "_birthDate" => [
                "extension" => [
                    [
                        "url" => "https://www.gob.pe/minsa/RENHICE/fhir/StructureDefinition/pe-pais",
                        "valueCodeableConcept" => [
                            "coding" => [
                                [
                                    "system" => "https://www.gob.pe/minsa/RENHICE/fhir/CodeSystem/PaisesCS",
                                    "code" => "PER"
                                ]
                            ]
                        ]
                    ],
                    [
                        "url" => "https://www.gob.pe/minsa/RENHICE/fhir/StructureDefinition/pe-ubigeo",
                        "valueString" => $model->DistritoNacimiento->IdReniec,
                    ]
                ]
            ],
        ];
    }

    public static function ResourceToModel(array $data): Model
    {
        return new Model();
    }
}
