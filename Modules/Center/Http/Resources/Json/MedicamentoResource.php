<?php

namespace Modules\Center\Http\Resources\Json;

use Illuminate\Http\Resources\Json\JsonResource;

class MedicamentoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'codigo' => $this->Item->Codigo,
            'ciex_codigo' => $this->Diagnostico->Codigo,
            'cantidad_solicitada' => $this->CantidadPedida,
            'cantidad_despachada' => $this->CantidadDespachada,
            'indicaciones' => $this->Indicacion2,
        ];
    }
}
