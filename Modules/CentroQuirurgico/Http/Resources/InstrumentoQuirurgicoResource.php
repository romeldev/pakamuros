<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InstrumentoQuirurgicoResource extends JsonResource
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
            'IdInstrumento' => $this->IdInstrumento,
            'Codigo' => $this->Codigo,
            'Nombre' => $this->Nombre,
          
            'IdTipoInstrumento' => $this->Tipo->IdTipoInstrumento ?? null,
         
          
        ];
    }
}
