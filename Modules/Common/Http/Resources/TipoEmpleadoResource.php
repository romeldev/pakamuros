<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TipoEmpleadoResource extends JsonResource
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
            'IdTipoEmpleado' => $this->IdTipoEmpleado,
            'Descripcion' => $this->Descripcion,
            'TipoEmpleadoSis' => $this->TipoEmpleadoSIS,
            'TipoEmpleadoHis' => $this->TipoEmpleadoHIS,
            'TipoEmpleadoHisDescripcion' => $this->ProfesionHis->Descripcion ?? null,
            'EsColegiatura' => $this->EsColegiatura,
            'EsProgramado' => $this->EsProgramado,
            'Estado'  => $this->Estado,
            'CodigoProfesionRefcon' => $this->CodigoProfesionRefcon,
        ];
    }
}
