<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KardexShowResource extends JsonResource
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
            'IdKardex'              => $this->IdKardex,
            'IdAtencion'            => $this->IdAtencion,
            'IdEmpleado'            => $this->IdEmpleado,
            'IdServicio'            => $this->IdServicio,
            'SecuenciaEstancia'     => $this->SecuenciaEstancia,
            'Fecha'                 => $this->Fecha,
            'IdServicio'            => $this->Estancia->IdServicio,
            'Servicio'              => $this->Estancia->Servicio->Nombre,
            'Empleado'              => $this->Empleado->ApellidosNombres,
            'FechaRegistro'         => $this->FechaRegistro,
            'FechaApertura'         => $this->FechaApertura,
            'FechaCierre'           => $this->FechaCierre,

            // 'Detalles' => $this->KardexDetalles->map(function($kardexRegistro) {
            //     return [
            //         'IdKardexDetalle' => $kardexRegistro->IdKardexDetalle,
            //         'IdProducto' => $kardexRegistro->IdProducto,
            //         'NombreProducto' => $kardexRegistro->Producto->Nombre,
            //         'Via' => $kardexRegistro->Via->Descripcion,
            //         'Dosis' => (int) $kardexRegistro->Dosis->NumeroDosis,
            //         'Frecuencia' => $kardexRegistro->Frecuencia,
            //     ];
            // }),
        ];
    }
}
