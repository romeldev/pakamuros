<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SolicitudInsumoResource extends JsonResource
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
            'IdSolicitudInsumo' => $this->IdSolicitudInsumo,
            'IdAtencion' => $this->IdAtencion,
            'IdEmpleado' => $this->IdEmpleado,
            'IdServicio' => $this->IdServicio,
            'SecuenciaEstancia' => $this->SecuenciaEstancia,
            'Fecha' => $this->Fecha,
            'Observacion' => $this->Observacion,

            'IdServicio' => $this->Estancia->IdServicio,
            'Servicio' => $this->Estancia->Servicio->Nombre,

            'Empleado' => $this->Empleado->ApellidosNombres,

            'Insumos' => $this->SolicitudInsumoDetalles->map(function($solicitudInsumoDetalle) {
                return [
                    'IdSolicitudInsumoDetalle' => $solicitudInsumoDetalle->IdSolicitudInsumoDetalle,
                    'IdProducto' => $solicitudInsumoDetalle->IdProducto,
                    'Cantidad' => $solicitudInsumoDetalle->Cantidad,
                    'NombreInsumo' => $solicitudInsumoDetalle->Producto->Nombre,
                    'CodigoInsumo' => $solicitudInsumoDetalle->Producto->Codigo,
                ];
            }),
        ];
    }
}
