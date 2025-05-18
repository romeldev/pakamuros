<?php

namespace Modules\Obstetricia\Http\Resources;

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
            'IdEgreso' => $this->IdEgreso,
            'IdAtencion' => $this->IdAtencion,
            'IdResponsable' => $this->IdResponsable,
            'IdEstancia' => $this->IdEstancia,
            'SecEstancia' => $this->SecEstancia,
            'FechaRegistro' => $this->FechaRegistro,
            'Responsable' => $this->Responsable->UserAbrev,
            'Servicio' => $this->Estancia->Servicio->Nombre ?? '',
            'Detalles' => $this->Detalles->map(function($detalle) {
                return [
                    'Codigo' => $detalle->Codigo,
                    'Valor' => $detalle->Valor,
                    'Descripcion' => $detalle->Descripcion,
                ];
            }),
        ];
    }
}
