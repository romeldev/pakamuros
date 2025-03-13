<?php

namespace Modules\Docencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TipoConsentimientoResource  extends JsonResource
{

    public function toArray($request)
    {
        return [
            'Id'            => $this->Id,
            'Descripcion'   => $this->Descripcion,
            'Abreviatura'   => $this->Abreviatura,
            'Activo'        => $this->Activo,
        ];
    }
}
