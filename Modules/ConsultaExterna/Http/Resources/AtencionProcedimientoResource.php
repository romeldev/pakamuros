<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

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
            'DescripcionDx' => $this->Diagnostico->Descripcion,
            'IdSubclasificacionDx' => $this->IdSubclasificacionDx,
            'SubClasificacionDx' => $this->SubClasificacionDx->Descripcion,
            'labConfHIS' => $this->labConfHIS,
            'labConfHIS2' => $this->labConfHIS2,
            'labConfHIS3' => $this->labConfHIS3,
        ];
    }
}
