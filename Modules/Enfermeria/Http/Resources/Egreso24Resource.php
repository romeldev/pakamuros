<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class Egreso24Resource extends JsonResource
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
            'IdAtencion' => $this->IdAtencion,
            'Diuresis' => $this->Diuresis,
            'Deposicion' => $this->Deposicion,
            'Vomito' => $this->Vomito,
            'Aspiracion' => $this->Aspiracion,
            'Drenaje' => $this->Drenaje,
            'Otros1' => $this->Otros1,
            'Otros2' => $this->Otros2,
            'IdEstancia' => $this->IdEstancia,
            'SecEstancia' => $this->SecEstancia,
            'IdResponsable' => $this->IdResponsable,
            'FechaRegistro' => $this->FechaRegistro,

            'Reponsable' => $this->Responsable->ApellidosNombres,
        ];
    }
}
