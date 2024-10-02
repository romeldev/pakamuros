<?php

namespace Modules\Common\Http\Resources\Seguridad;

use Illuminate\Http\Resources\Json\JsonResource;

class RolResource extends JsonResource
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
            'IdRol' => $this->IdRol,
            'Nombre' => $this->Nombre,
            'ModulosCount' => $this->bar_items_count,
            'PermisosCount' => $this->permisos_count,
            'ReportesCount' => $this->reportes_count,
            'Estado'    => $this->Estado,
        ];
    }
}
