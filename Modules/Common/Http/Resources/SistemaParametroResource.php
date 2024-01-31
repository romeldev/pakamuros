<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SistemaParametroResource extends JsonResource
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
            'Clave' => $this->Clave,
            'Valor' => $this->Valor,
        ];
    }
}
