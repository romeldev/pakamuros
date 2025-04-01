<?php

namespace Modules\Fhir\Transformers;

use Modules\Common\Models\Empleado as Model;

class PractitionerTransform
{
    public static function modelToResource(Model $model): array
    {
        return  [
            "resourceType" => "Practitioner",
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
                                "code" => $model->docIdentidad->IdDocIdentidad,
                                "display" => $model->docIdentidad->Descripcion
                            ]
                        ]
                    ],
                    "value" => $model->NroDocumento,
                ]
            ],
            "name" => [
                [
                    "family" => $model->Apellidos,
                    "given" => [
                        $model->Nombres
                    ]
                ]
            ],
            "qualification" => [
                [
                    "identifier" => [
                        [
                            "value" => $model->medico->Colegiatura,
                        ]
                    ],
                    "code" => [
                        "coding" => [
                            [
                                "code" => $model->medico->colegio->IdColegio,
                                "display" => $model->medico->colegio->Descripcion,
                            ]
                        ]
                    ]
                ]
            ]
        ];
    }

    public static function ResourceToModel(array $data): Model
    {
        return new Model();
    }
}
