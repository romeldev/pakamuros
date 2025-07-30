<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TipoDocumentoResource extends JsonResource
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
            'IdDocIdentidad' => $this->IdDocIdentidad,
            'Descripcion' => $this->Descripcion,
            'CodigoSUNASA' => $this->CodigoSUNASA,
            'CodigoHIS' => $this->CodigoHIS,
            'CodigoSIS' => $this->CodigoSIS,
            'CodigoRefcon' => $this->CodigoRefcon,
            'CodigoDiabetes' => $this->CodigoDiabetes,
            'Codigo' => $this->Codigo,
            'CodigoPKC' => $this->CodigoPKC,
            'CodigoSuSalud' => $this->CodigoSuSalud, // Nuevo campo opcional
        ];
    }
}
