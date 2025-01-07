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
            'Valor'                             => $this->Valor,
            'Turno'                             => $this->Turno->Descripcion,
            'IdEstado'                          => $this->IdEstado,
            'Estado'                            => $this->Estado->EstadoFmt,
            'EstadoColor'                       => $this->Estado->Color,
            'Intervencion'                      => $this->IntervencionText,
            'FechaHoraRegistro'                 => $this->FechaHoraRegistro->format('Y-m-d H:i:s'),
            'FechaHoraEjecucion'                => $this->FechaHoraEjecucion->format('Y-m-d H:i:s'),
        ];
    }
}
