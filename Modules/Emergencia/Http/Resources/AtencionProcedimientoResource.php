<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Common\Http\Resources\InterconsultaShowResource;
use Modules\Common\Http\Resources\RecetaFarmResource;
use Modules\Common\Http\Resources\RecetaServResource;

class AtencionProcedimientoResource extends JsonResource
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
            'IdAtencionProcedimiento' => $this->IdAtencionProcedimiento,
            'IdAtencion' => $this->IdAtencion,
            'IdProducto' => $this->IdProducto,
            'IdDiagnostico' => $this->IdDiagnostico,
            'CantidadSolicitada' => $this->CantidadSolicitada,
            'CantidadEjecutada' => $this->CantidadEjecutada,
            'Observacion' => $this->Observacion,
            'IdResponsable' => $this->IdResponsable,
            'FechaRegistro' => $this->FechaRegistro,
            'IdEvolucion' => $this->IdEvolucion,

            'CodigoProducto' => $this->Producto->Codigo,
            'NombreProducto' => $this->Producto->Nombre,
            'CodigoDx' => $this->Diagnostico->Codigo,
        ];
    }
}
