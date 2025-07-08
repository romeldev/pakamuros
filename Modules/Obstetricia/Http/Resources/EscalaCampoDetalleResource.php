<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EscalaCampoDetalleResource extends JsonResource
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

            'IdEscalaCampoDetalle' => $this->IdEscalaCampoDetalle,
            'IdEscalaAtencionDetalle' => $this->IdEscalaAtencionDetalle,

            'IdCampo' => $this->IdCampo,
            'IdValorCampo' => $this->IdValorCampo,

            'nombreCampo' => $this->campo->Descripcion,

            'descripcionItem' => $this->valorCampo->Descripcion,
            'valorItem' => $this->valorCampo->Valor,
        ];

    }

}
