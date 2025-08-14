<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InterconsultaEspecialistaResource extends JsonResource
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
            'IdMedico' => $this->IdMedico,
            'Colegiatura' => $this->Colegiatura,
            'Rne' => $this->rne,
            'IdEmpleado' => $this->IdEmpleado,
            'NroDocumento' => $this->Empleado->NroDocumento,
            'Nombre' => $this->Empleado->ApellidosNombres,
        ];
    }
}
