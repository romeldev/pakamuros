<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CondicionTrabajoResource extends JsonResource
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
            'IdCondicionTrabajo' => $this->IdCondicionTrabajo,
            'Descripcion' => $this->Descripcion,
            'Estado' => $this->Estado,
            'IdRegimenLaboral' => $this->IdRegimenLaboral,
            'NombreRegimen' => $this->tipoRegimen->Descripcion ?? null,
            'IdCondicionHis' => $this->IdCondicionHis,
            'CondicionHis' => $this->CondicionHis->Descripcion ?? null,

        ];
    }
}
