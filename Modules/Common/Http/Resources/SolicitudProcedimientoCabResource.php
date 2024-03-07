<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SolicitudProcedimientoCabResource extends JsonResource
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
            'Fecha' => $this->Fecha,
            'IdEstado' => $this->IdEstado,
            'IdEvolucion' => $this->IdEvolucion,
            'Indicaciones' => $this->Indicaciones,
            'IdCuenta' => $this->IdCuenta,
            'IdPaciente' => $this->IdPaciente,
            'IdUsuario' => $this->IdUsuario,
            'FechaRegistro' => $this->FechaRegistro,
            'FechaModificacion' => $this->FechaModificacion,
            'Detalles' => SolicitudProcedimientoResource::collection($this->detalles),
        ];
    }
}
