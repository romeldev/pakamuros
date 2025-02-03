<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KardexSolucionAdministracionResource extends JsonResource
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
            'IdSolucionAdministracion'          => $this->IdSolucionAdministracion,
            'IdSolucion'                        => $this->IdSolucion,
            'IdSeguimiento'                     => $this->IdSeguimiento,
            'IdTurno'                           => $this->IdTurno,
            'Turno'                             => $this->Turno->Descripcion,
            'IdEstado'                          => $this->IdEstado,
            'Estado'                            => $this->Estado->EstadoFmt,
            'EstadoColor'                       => $this->Estado->Color,
            'FechaHoraRegistro'                 => $this->FechaHoraRegistro->format('Y-m-d H:i:s'),
            'FechaHoraInicio'                   => optional($this->FechaHoraInicio)->format('Y-m-d H:i:s'),
            'FechaHoraFin'                      => optional($this->FechaHoraFin)->format('Y-m-d H:i:s'),
        ];
    }
}
