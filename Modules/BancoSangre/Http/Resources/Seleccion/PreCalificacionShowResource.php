<?php

namespace Modules\BancoSangre\Http\Resources\Seleccion;

use Illuminate\Http\Resources\Json\JsonResource;

class PreCalificacionShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id'                        => $this->id,
            'SolicitudId'               => $this->solicitud_id,
            'PermanenciaId'             => $this->permanencia_id,
            'PrecalificacionId'         => $this->precalificacion_id,
            'FechaHabilitacion'         => $this->fecha_habilitacion ? $this->fecha_habilitacion->format('Y-m-d') : null,
            'Motivo'                    => $this->motivo,
            'Tiempo'                    => $this->tiempo,
            'CodigoDonante'             => (int)$this->solicitud->codigoDonante,
        ];
    }
}
