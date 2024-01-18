<?php

namespace Modules\SISPRO\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FuaObservacionResource extends JsonResource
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
            'IdObservacion' => $this->IdObservacion,
            'IdFua' => $this->IdFua,
            'Fecha' => $this->Fecha,
            'Descripcion' => $this->Descripcion,
            'IdUsuario' => $this->IdUsuario,
            'Tipo' => $this->Tipo,

            'Usuario' => $this->Usuario->ApellidosNombres,
        ];
    }
}
