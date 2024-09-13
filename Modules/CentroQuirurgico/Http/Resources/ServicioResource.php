<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ServicioResource extends JsonResource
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
            'value' => $this->IdProducto,
            'text' => "({$this->Codigo}) {$this->Nombre}",
            'IdProducto' => $this->IdProducto,
            'Nombre' => $this->Nombre,
            'Codigo' => $this->Codigo,
            'Disabled' => $this->idEstado == 0,
        ];
    }
}
