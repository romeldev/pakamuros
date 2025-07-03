<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CorteCamaResource extends JsonResource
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
            'IdCorteCama' => $this->IdCorteCama,
            'IdUsuarioCorte' => $this->IdUsuarioCorte,
            'UsuarioCorte' => $this->usuarioCorte->ApellidosNombres ?? null,
            'FechaCorte' => $this->FechaCorte ? $this->FechaCorte->format('Y-m-d H:i') : null,
            

        ];
    }
}
