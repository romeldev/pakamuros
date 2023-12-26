<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ParametroResource extends JsonResource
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
            'IdParametro' => $this->IdParametro,
            'Tipo' => $this->Tipo,
            'Codigo' => $this->Codigo,
            'ValorTexto' => $this->ValorTexto,
            'ValorInt' => $this->ValorInt,
            'ValorFloat' => $this->ValorFloat,
            'Descripcion' => $this->Descripcion,
            'Grupo' => $this->Grupo,
        ];
    }
}
