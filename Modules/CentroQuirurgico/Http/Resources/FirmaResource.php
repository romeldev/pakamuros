<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FirmaResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'IdDoc' => $this->IdDoc,
            'TipoReporte' => $this->TipoReporte,
            'IdReporte' => $this->IdReporte,
            'EstaFirmado' => $this->Firmado ? true : false,

        ];
    }
}
