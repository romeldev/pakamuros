<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CatalogoEspecialidadResource extends JsonResource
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
            'IdEspecialidad' => $this->IdEspecialidad,
            'Descripcion' => $this->Descripcion,
            'IdEspecialidadSis' => $this->IdEspecialidadSis,
            'CodigoProfesionRefcon' => $this->CodigoProfesionRefcon,
        ];
    }
}
