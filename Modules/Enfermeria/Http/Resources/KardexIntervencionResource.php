<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KardexIntervencionResource extends JsonResource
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
            'IdIntervencion'             => $this->IdIntervencion,
            'IdKardex'                   => $this->IdKardex,
            'IdTipo'                     => $this->IdTipo,
            'IdProducto'                 => $this->IdProducto,
            'IdTipoFinanciamiento'       => $this->IdTipoFinanciamiento,
            'IdFrecuencia'               => $this->IdFrecuencia,
            'FrecuenciaPersonalizada'    => $this->FrecuenciaPersonalizada,
            'IdEmpleado'                 => $this->IdEmpleado,
            'Observaciones'              => $this->Observaciones,
            'FechaHoraRegistro'          => $this->FechaHoraRegistro,
            'Tipo'                       => $this->Tipo->Descripcion,
            'Producto'                   => $this->Servicio->Nombre,
            'Frecuencia'                 => $this->Frecuencia->Descripcion,
            'Empleado'                   => $this->Empleado->ApellidosNombres,
            //
            'Intervencion'               => $this->IdProducto ? $this->Servicio->Nombre : $this->Tipo->Descripcion,
        ];
    }
}
