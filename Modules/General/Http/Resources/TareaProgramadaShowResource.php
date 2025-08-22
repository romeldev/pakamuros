<?php

namespace Modules\General\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TareaProgramadaShowResource extends JsonResource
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
            'id'                => $this->IdTareaProgramada,
            'Class'             => $this->Class,
            'DiaEjecucion'      => $this->DiaEjecucion,
            'TiempoEjecucion'   => substr($this->TiempoEjecucion, 0, 5),
            'Output'            => $this->Output,
            'UltimaEjecucion'   => optional($this->UltimaEjecucion)->format('d-m-Y H:i:s'),
            'IdEmpleado'        => $this->IdEmpleado,
            'Empleado'        => $this->usuario->ApellidosNombres,
        ];
    }
}
