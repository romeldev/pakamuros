<?php

namespace Modules\His\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DocResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'IdDoc' => $this->IdDoc,
            'TipoReporte' => $this->TipoReporte,
            'IdReporte' => $this->IdReporte,
            'IsSigned' => !!$this->Firmado,

        ];
    }
}
