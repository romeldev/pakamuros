<?php

namespace Modules\SISPRO\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SyncCatalogoResource extends JsonResource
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
            'IdSyncCatalogo' => $this->IdSyncCatalogo,
            'Nombre' => $this->Nombre,
            'FechaActualizacion' => $this->FechaActualizacion->format('d/m/Y H:i'),
            'FechaConsulta' => $this->FechaConsulta->format('d/m/Y H:i'),
            'FechaSincronizacion' => $this->FechaSincronizacion? $this->FechaSincronizacion->format('d/m/Y H:i'): null,
            'Payload' => $this->Payload?? (object)[],
        ];
    }
}
