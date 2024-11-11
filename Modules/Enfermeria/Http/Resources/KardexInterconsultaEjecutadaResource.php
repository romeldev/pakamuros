<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KardexInterconsultaEjecutadaResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'IdInterconsultaEjecutada'          => $this->IdInterconsultaEjecutada,
            'IdSeguimiento'                     => $this->IdSeguimiento,
            'IdInterconsulta'                   => $this->IdInterconsulta,
            'IdTurno'                           => $this->IdTurno,
            'IdEstado'                          => $this->IdEstado,
            'FechaHoraEjecucion'                => $this->FechaHoraEjecucion->format('Y-m-d H:i:s'),
            'FechaHoraRegistro'                 => $this->FechaHoraRegistro->format('Y-m-d H:i:s'),
            //
            'Turno'                             => $this->Turno->Descripcion,
            'Estado'                            => $this->Estado->Descripcion,
            'EspecialidadSolicitada'            => $this->EspecialidadSolicitada->Nombre,
            'ServicioSolicitado'                => $this->ServicioSolicitado->Nombre,
        ];
    }
}
