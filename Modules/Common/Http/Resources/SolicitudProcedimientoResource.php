<?php

namespace Modules\Common\Http\Resources;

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
            'Observacion' => $this->Observacion,
            'FechaRegistro' => $this->FechaRegistro,
            'IdUsuario' => $this->IdUsuario,
            'Estado' => $this->Estado,
            'IdDiagnostico' => $this->IdDiagnostico,

            'CodigoProducto' => $this->Producto->Codigo,
            'NombreProducto' => $this->Producto->Nombre,

            'CodigoDx' => $this->Diagnostico->Codigo,
            'DescripcionDx' => $this->Diagnostico->Descripcion,
        ];
    }
}
