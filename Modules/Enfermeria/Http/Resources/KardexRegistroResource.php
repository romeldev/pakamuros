<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KardexRegistroResource extends JsonResource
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
            'IdRegistro' => $this->IdRegistro,
            'IdKardex' => $this->IdKardex,
            'Dieta' => $this->Dieta,
        ];
    }
}
