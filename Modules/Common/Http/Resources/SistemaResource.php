<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Interop\Http\Resources\InteropResource;

class SistemaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'General' => $this->General,
            'Reniec' => $this->Reniec,
            'Logos' => $this->Logos,
            'ConsultaSis' => $this->ConsultaSis,
            'Facturacion' => $this->Facturacion,
            'Soasis' => $this->Soasis,
            'Refcon' => $this->Refcon,
            'PkCenter' => $this->PkCenter,
            'Arfsis' => $this->Arfsis,

            'Interop' => new InteropResource($this->getInterop()),
        ];
    }
}
