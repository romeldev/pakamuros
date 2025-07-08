<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CampoSubEscalaResource extends JsonResource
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
            'Idsubescala' => $this->Idsubescala,
            'IdCampo' => $this->IdCampo,
            'nombreSubEscalaCampo' => $this->subescalaCampo->Descripcion ?? null,
            'Descripcion' => $this->Descripcion,

        ];


    }

}
