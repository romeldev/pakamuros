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
            'IdTipoFinanciamiento'              => $this->IdTipoFinanciamiento,
            'IdTipo'                            => $this->IdTipo,
            'IdProducto'                        => $this->IdProducto,
            'IdFrecuencia'                      => $this->IdFrecuencia,
            'IdEstado'                          => $this->IdEstado,
            'IdTurno'                           => $this->IdTurno,
            'IdEmpleado'                        => $this->IdEmpleado,
            'Valor'                             => $this->Valor,
            'FechaHoraRegistro'                 => $this->FechaHoraRegistro->format('Y-m-d H:i:s'),
            'FechaHoraEjecucion'                => $this->FechaHoraEjecucion->format('Y-m-d H:i:s'),
            'Tipo'                              => $this->Tipo->Descripcion,
            'TipoIntervencion'                  => $this->IdTipo == 8 ?  $this->Servicio->CodigoNombre : $this->Tipo->Descripcion,
            'Turno'                             => $this->Turno->Descripcion,
            'Frecuencia'                        => $this->Frecuencia->Descripcion,
            'Estado'                            => $this->Estado->EstadoFmt,
            'EstadoColor'                       => $this->Estado->Color,
        ];
    }
}
