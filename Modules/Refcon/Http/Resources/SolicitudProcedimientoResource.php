<?php

namespace Modules\Refcon\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SolicitudProcedimientoResource extends JsonResource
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
            'Descripcion' => $this->Procedimiento->Nombre,
            'Codigo' => $this->Codigo,
            'Grupo' => $this->Grupo,
        ];
    }
}
