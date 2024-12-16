<?php

namespace Modules\ArchivoClinico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SeguimientoDiagnosticosResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'IdDiagnostico' => $this->IdDiagnostico,
            'Diagnostico' => $this->Diagnostico->Descripcion,
            'CIE10' => $this->Diagnostico->CodigoCIE10,
            'SubClasificacion' => $this->SubClasificacionDx->Descripcion,
        ];
    }
}
