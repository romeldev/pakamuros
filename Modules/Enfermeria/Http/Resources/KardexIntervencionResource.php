<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KardexIntervencionResource extends JsonResource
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
            'IdIntervencion'             => $this->IdIntervencion,
            'IdKardex'                   => $this->IdKardex,
            'IdTipo'                     => $this->IdTipo,
            'IdProducto'                 => $this->IdProducto,
            'IdFrecuencia'               => $this->IdFrecuencia,
            'FrecuenciaPersonalizada'    => $this->FrecuenciaPersonalizada,
            'IdEmpleado'                 => $this->IdEmpleado,
            'Observaciones'              => $this->Observaciones,
            'FechaRegistro'              => $this->FechaRegistro,
            'Kardex'                     => $this->whenLoaded('kardex'),
            'Tipo'                       => $this->whenLoaded('tipo'),
            'Servicio'                   => $this->whenLoaded('servicio'),
            'Frecuencia'                 => $this->whenLoaded('frecuencia'),
            'Empleado'                   => $this->whenLoaded('empleado'),
        ];
    }
}
