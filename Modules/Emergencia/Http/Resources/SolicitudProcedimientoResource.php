<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SolicitudProcedimientoResource extends JsonResource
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
            'IdSolicitudProc' => $this->IdSolicitudProc,
            'IdCuenta' => $this->IdCuenta,
            'IdProducto' => $this->IdProducto,
            'Cantidad' => $this->Cantidad,
            'Observacion' => $this->Observación,
            'FechaRegistro' => $this->FechaRegistro,
            'Estado' => $this->Estado,
            'NombreProducto' => $this->producto->Nombre,
        ];
    }
}
