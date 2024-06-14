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
            'IdResponsable' => $this->IdResponsable,
            'IdEstancia' => $this->IdEstancia,
            'SecEstancia' => $this->SecEstancia,
            'FechaRegistro' => $this->FechaRegistro,
            'Reponsable' => $this->Responsable->ApellidosNombres,

            'Diuresis' => $this->getDetalle('DIUR'),
            'Deposicion' => $this->getDetalle('DEP'),
            'Vomito' => $this->getDetalle('VOM'),
            'Aspiracion' => $this->getDetalle('ASP'),
            'Drenaje' => $this->getDetalle('DRE01'),
            'Otros1' => $this->getDetalle('OE01'),
            'Otros2' => $this->getDetalle('OE02'),
        ];
    }

    public function getDetalle($codigo)
    {

    }
}
