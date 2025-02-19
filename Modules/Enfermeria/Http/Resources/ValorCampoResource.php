<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ValorCampoResource extends JsonResource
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
            'IdValorCampo' => $this->IdValorCampo,
            'IdCampo' => $this->IdCampo,
            'Idsubescala' => $this->relaConCampo->Idsubescala,
            'nombreSubescala' => $this->relaConCampo->nombreSubescala,
            // 'nombreCampo' => $this->campo->Descripcion ?? null,
            'nombreCampo' => $this->relaConCampo->Descripcion ?? null,
            'nombreEscala' => $this->relaConCampo->subescalaCampo->Descripcion ?? null,
            'Descripcion' => $this->Descripcion,
            'Valor' => $this->Valor,

        ];


    }

}
