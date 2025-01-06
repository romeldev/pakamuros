<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KardexIntervencionesEjecutadaResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'IdIntervencionEjecutada'           => $this->IdIntervencionEjecutada,
            'IdSeguimiento'                     => $this->IdSeguimiento,
            'IdIntervencion'                    => $this->IdIntervencion,
            'IdTurno'                           => $this->IdTurno,
            'IdEstado'                          => $this->IdEstado,
            'Valor'                             => $this->Valor,
            'FechaHoraEjecucion'                => $this->FechaHoraEjecucion->format('Y-m-d H:i:s'),
            'FechaHoraRegistro'                 => $this->FechaHoraRegistro->format('Y-m-d H:i:s'),
            //
            'Turno'                             => $this->Turno->Descripcion,
            'Estado'                            => $this->Estado->Descripcion,
        ];
    }
}
