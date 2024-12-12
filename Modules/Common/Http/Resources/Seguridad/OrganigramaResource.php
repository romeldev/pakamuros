<?php

namespace Modules\Common\Http\Resources\Seguridad;

use Illuminate\Http\Resources\Json\JsonResource;

class OrganigramaResource extends JsonResource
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
            'IdNodo' => $this->IdNodo,
            'IdTipoArea' => $this->IdTipoArea,
            'Nombre' => $this->Nombre,
            'IdPadre' => $this->IdPadre,

            //relaciones
            'TipoArea' => $this->tipoArea->Nivel,
            'NombreTipoArea' => $this->tipoArea->Descripcion,
            'AreaPadre' => $this->padre->Nombre ?? 'Área Raíz',

        ];
    }
}
