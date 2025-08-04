<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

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
            'Diabetes' => $this->Diabetes,
            'Migraciones' => $this->Migraciones,
            'HisMinsa' => $this->HisMinsa,
            'Firma' => $this->Firma,
            'Core' => $this->Core,
            'Susalud' => $this->Susalud,
        ];
    }
}
