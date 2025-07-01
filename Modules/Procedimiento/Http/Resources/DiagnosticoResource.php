<?php

namespace Modules\Procedimiento\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DiagnosticoResource extends JsonResource
{

    public function toArray($request)
    {   
        return [
            'IdDiagnostico' => $this->IdDiagnostico,
            'IdSubClasificacionDx' => $this->IdSubClasificacionDx,
            'IdClasificacionDx' => $this->IdClasificacionDx,
            'Codigo' => $this->Diagnostico->CodigoCIE10,
            'Descripcion' => $this->Diagnostico->Descripcion,
        ];
    }

}
